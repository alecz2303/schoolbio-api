<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\Device;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\School;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $school = School::query()
            ->where('active', true)
            ->orderBy('id')
            ->firstOrFail();


        $periods = AcademicPeriod::query()
            ->where('school_id', $school->id)
            ->orderByDesc('start_date')
            ->get();


        $activePeriod =
            $periods->firstWhere(
                'active',
                true
            );


        $selectedPeriod =
            $request->filled('period_id')
                ? $periods->firstWhere(
                    'id',
                    $request->integer('period_id')
                )
                : $activePeriod;


        /*
         * Si no existe periodo activo y tampoco
         * se seleccionó uno, no podemos calcular
         * el resumen.
         */
        if (!$selectedPeriod) {

            abort(
                404,
                'No existe un periodo académico disponible.'
            );
        }


        $groups = Group::query()
            ->where('school_id', $school->id)
            ->where('active', true)
            ->orderBy('name')
            ->get();


        $devices = Device::query()
            ->where('school_id', $school->id)
            ->orderBy('name')
            ->get();


        /*
         * Para consultas históricas no limitamos
         * el selector a alumnos actualmente activos.
         */
        $students = Student::query()
            ->where('school_id', $school->id)
            ->orderBy('full_name')
            ->get();


        /*
         * ---------------------------------------------------------
         * RANGO DE CONSULTA
         * ---------------------------------------------------------
         *
         * Sin fechas explícitas mostramos HOY.
         * Así la pantalla principal funciona como
         * tablero operativo del día.
         */
        $dateFrom =
            $request->filled('date_from')
                ? Carbon::parse(
                    $request->date_from
                )->startOfDay()
                : today()->startOfDay();


        $dateTo =
            $request->filled('date_to')
                ? Carbon::parse(
                    $request->date_to
                )->endOfDay()
                : today()->endOfDay();


        if ($dateFrom->greaterThan($dateTo)) {

            [$dateFrom, $dateTo] =
                [
                    $dateTo->copy()->startOfDay(),
                    $dateFrom->copy()->endOfDay(),
                ];
        }


        $singleDay =
            $dateFrom->toDateString() ===
            $dateTo->toDateString();


        $selectedGroup =
            $request->filled('group_id')
                ? $groups->firstWhere(
                    'id',
                    $request->integer('group_id')
                )
                : null;


        /*
         * ---------------------------------------------------------
         * RESUMEN GENERAL POR GRUPO
         * ---------------------------------------------------------
         *
         * Solo se calcula cuando todavía no hemos
         * entrado al detalle de un grupo.
         */
        $groupSummaries =
            collect();


        if (!$selectedGroup) {

            $groupsForSummary =
                Group::query()
                    ->where(
                        'school_id',
                        $school->id
                    )
                    ->where('active', true)
                    ->whereHas(
                        'enrollments',
                        function ($query)
                            use ($selectedPeriod) {

                            $query
                                ->where(
                                    'academic_period_id',
                                    $selectedPeriod->id
                                )
                                ->where(
                                    'status',
                                    'active'
                                );
                        }
                    )
                    ->orderBy('name')
                    ->get();


            foreach (
                $groupsForSummary
                as $group
            ) {

                /*
                 * Alumnos válidos del grupo.
                 */
                $studentQuery =
                    Student::query()
                        ->where(
                            'school_id',
                            $school->id
                        )
                        ->whereHas(
                            'enrollments',
                            function ($query)
                                use (
                                    $selectedPeriod,
                                    $group
                                ) {

                                $query
                                    ->where(
                                        'academic_period_id',
                                        $selectedPeriod->id
                                    )
                                    ->where(
                                        'group_id',
                                        $group->id
                                    )
                                    ->where(
                                        'status',
                                        'active'
                                    );
                            }
                        );


                $this->applyStudentFilters(
                    $studentQuery,
                    $request
                );


                $groupStudentIds =
                    $studentQuery
                        ->pluck('id');


                $studentsCount =
                    $groupStudentIds->count();


                $attendanceQuery =
                    Attendance::query()
                        ->where(
                            'school_id',
                            $school->id
                        )
                        ->where(
                            'academic_period_id',
                            $selectedPeriod->id
                        )
                        ->whereIn(
                            'student_id',
                            $groupStudentIds
                        )
                        ->whereBetween(
                            'registered_at',
                            [
                                $dateFrom,
                                $dateTo,
                            ]
                        );


                if (
                    $request->filled(
                        'device_id'
                    )
                ) {

                    $attendanceQuery->where(
                        'device_id',
                        $request->integer(
                            'device_id'
                        )
                    );
                }


                $rawRecords =
                    (clone $attendanceQuery)
                        ->count();


                $presentStudents =
                    (clone $attendanceQuery)
                        ->distinct()
                        ->count(
                            'student_id'
                        );


                /*
                 * Días-asistencia:
                 * una combinación alumno + fecha
                 * cuenta una sola vez.
                 */
                $dailyAttendances =
                    (clone $attendanceQuery)
                        ->selectRaw(
                            "
                            COUNT(
                                DISTINCT CONCAT(
                                    student_id,
                                    '|',
                                    DATE(registered_at)
                                )
                            ) AS aggregate
                            "
                        )
                        ->value('aggregate')
                    ?? 0;


                $absentStudents =
                    $singleDay
                        ? max(
                            0,
                            $studentsCount -
                            $presentStudents
                        )
                        : null;


                $groupSummaries->push([
                    'group' =>
                        $group,

                    'students_count' =>
                        $studentsCount,

                    'present_students' =>
                        $presentStudents,

                    'absent_students' =>
                        $absentStudents,

                    'daily_attendances' =>
                        (int) $dailyAttendances,

                    'raw_records' =>
                        $rawRecords,
                ]);
            }
        }


        /*
         * ---------------------------------------------------------
         * DETALLE DEL GRUPO
         * ---------------------------------------------------------
         */
        $groupStudents =
            null;


        $groupAttendanceSummary =
            null;


        if ($selectedGroup) {

            $groupStudentQuery =
                Student::query()
                    ->where(
                        'school_id',
                        $school->id
                    )
                    ->whereHas(
                        'enrollments',
                        function ($query)
                            use (
                                $selectedPeriod,
                                $selectedGroup
                            ) {

                            $query
                                ->where(
                                    'academic_period_id',
                                    $selectedPeriod->id
                                )
                                ->where(
                                    'group_id',
                                    $selectedGroup->id
                                )
                                ->where(
                                    'status',
                                    'active'
                                );
                        }
                    );


            $this->applyStudentFilters(
                $groupStudentQuery,
                $request
            );


            $groupStudents =
                $groupStudentQuery
                    ->orderBy('full_name')
                    ->paginate(50)
                    ->withQueryString();


            $pageStudentIds =
                $groupStudents
                    ->getCollection()
                    ->pluck('id');


            $records =
                Attendance::query()
                    ->with('device')
                    ->where(
                        'school_id',
                        $school->id
                    )
                    ->where(
                        'academic_period_id',
                        $selectedPeriod->id
                    )
                    ->whereIn(
                        'student_id',
                        $pageStudentIds
                    )
                    ->whereBetween(
                        'registered_at',
                        [
                            $dateFrom,
                            $dateTo,
                        ]
                    )
                    ->when(
                        $request->filled(
                            'device_id'
                        ),
                        function ($query)
                            use ($request) {

                            $query->where(
                                'device_id',
                                $request->integer(
                                    'device_id'
                                )
                            );
                        }
                    )
                    ->orderBy(
                        'registered_at'
                    )
                    ->get()
                    ->groupBy(
                        'student_id'
                    );


            foreach (
                $groupStudents
                as $student
            ) {

                $studentRecords =
                    $records->get(
                        $student->id,
                        collect()
                    );


                $dailyRecords =
                    $studentRecords
                        ->groupBy(
                            fn (Attendance $attendance) =>
                                $attendance
                                    ->registered_at
                                    ->format(
                                        'Y-m-d'
                                    )
                        )
                        ->map(
                            function (
                                $dayRecords
                            ) {

                                $sorted =
                                    $dayRecords
                                        ->sortBy(
                                            'registered_at'
                                        )
                                        ->values();


                                return [
                                    'first' =>
                                        $sorted->first(),

                                    'count' =>
                                        $sorted->count(),

                                    'records' =>
                                        $sorted,
                                ];
                            }
                        )
                        ->sortKeysDesc();


                $student->attendance_daily_records =
                    $dailyRecords;


                $student->attendance_days_count =
                    $dailyRecords->count();


                $student->attendance_records_count =
                    $studentRecords->count();


                $student->first_attendance =
                    $studentRecords
                        ->sortBy(
                            'registered_at'
                        )
                        ->first();


                $student->last_attendance =
                    $studentRecords
                        ->sortByDesc(
                            'registered_at'
                        )
                        ->first();


                $student->is_present =
                    $studentRecords
                        ->isNotEmpty();
            }


            /*
             * Totales del grupo completo,
             * no solamente de la página actual.
             */
            $allGroupStudentIds =
                (clone $groupStudentQuery)
                    ->pluck('id');


            $fullGroupAttendanceQuery =
                Attendance::query()
                    ->where(
                        'school_id',
                        $school->id
                    )
                    ->where(
                        'academic_period_id',
                        $selectedPeriod->id
                    )
                    ->whereIn(
                        'student_id',
                        $allGroupStudentIds
                    )
                    ->whereBetween(
                        'registered_at',
                        [
                            $dateFrom,
                            $dateTo,
                        ]
                    )
                    ->when(
                        $request->filled(
                            'device_id'
                        ),
                        function ($query)
                            use ($request) {

                            $query->where(
                                'device_id',
                                $request->integer(
                                    'device_id'
                                )
                            );
                        }
                    );


            $allStudentsCount =
                $allGroupStudentIds->count();


            $presentStudentsCount =
                (clone $fullGroupAttendanceQuery)
                    ->distinct()
                    ->count(
                        'student_id'
                    );


            $groupAttendanceSummary = [
                'students_count' =>
                    $allStudentsCount,

                'present_students' =>
                    $presentStudentsCount,

                'absent_students' =>
                    $singleDay
                        ? max(
                            0,
                            $allStudentsCount -
                            $presentStudentsCount
                        )
                        : null,

                'daily_attendances' =>
                    (int) (
                        (clone $fullGroupAttendanceQuery)
                            ->selectRaw(
                                "
                                COUNT(
                                    DISTINCT CONCAT(
                                        student_id,
                                        '|',
                                        DATE(registered_at)
                                    )
                                ) AS aggregate
                                "
                            )
                            ->value('aggregate')
                        ?? 0
                    ),

                'raw_records' =>
                    (clone $fullGroupAttendanceQuery)
                        ->count(),
            ];
        }


        return view(
            'admin.attendances.index',
            compact(
                'school',
                'periods',
                'activePeriod',
                'selectedPeriod',
                'groups',
                'students',
                'devices',
                'dateFrom',
                'dateTo',
                'singleDay',
                'selectedGroup',
                'groupSummaries',
                'groupStudents',
                'groupAttendanceSummary'
            )
        );
    }


    private function applyStudentFilters(
        Builder $query,
        Request $request
    ): void {
        if (
            $request->filled(
                'student_id'
            )
        ) {

            $query->where(
                'id',
                $request->integer(
                    'student_id'
                )
            );
        }


        if (
            $request->filled(
                'search'
            )
        ) {

            $search =
                trim(
                    $request->search
                );


            $query->where(
                function ($studentQuery)
                    use ($search) {

                    $studentQuery
                        ->where(
                            'full_name',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhere(
                            'enrollment',
                            'like',
                            "%{$search}%"
                        );
                }
            );
        }
    }
}