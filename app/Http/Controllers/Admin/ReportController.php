<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AbsenceJustification;
use App\Models\AcademicCalendarException;
use App\Models\AcademicCalendarSetting;
use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\School;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function index(
        Request $request
    ): View {
        $data =
            $this->buildReportData(
                $request
            );


        /*
         * =========================================================
         * PAGINACIÓN DEL DETALLE POR ALUMNO
         * =========================================================
         *
         * Los cálculos y totales usan TODOS los alumnos.
         * La paginación solo afecta la tabla que se muestra
         * en la pantalla web.
         */
        $studentsPerPage =
            max(
                10,
                min(
                    100,
                    $request->integer(
                        'per_page',
                        25
                    )
                )
            );


        $currentPage =
            LengthAwarePaginator::resolveCurrentPage(
                'page'
            );


        /** @var Collection $studentRows */
        $studentRows =
            $data[
                'studentRows'
            ];


        $studentRowsPaginated =
            new LengthAwarePaginator(
                $studentRows
                    ->forPage(
                        $currentPage,
                        $studentsPerPage
                    )
                    ->values(),

                $studentRows->count(),

                $studentsPerPage,

                $currentPage,

                [
                    'path' =>
                        $request->url(),

                    'pageName' =>
                        'page',
                ]
            );


        $studentRowsPaginated
            ->appends(
                $request->except(
                    'page'
                )
            );


        $data[
            'studentRowsPaginated'
        ] =
            $studentRowsPaginated;


        return view(
            'admin.reports.index',
            $data
        );
    }


    public function pdf(
        Request $request
    ): Response {
        $data =
            $this->buildReportData(
                $request
            );


        /*
         * El PDF utiliza studentRows completo.
         * Nunca usamos studentRowsPaginated aquí.
         */
        $fileName =
            'reporte-asistencias-'
            . now()->format(
                'Ymd-His'
            )
            . '.pdf';


        return Pdf::loadView(
            'admin.reports.pdf',
            $data
        )
            ->setPaper(
                'letter',
                'landscape'
            )
            ->download(
                $fileName
            );
    }


    private function buildReportData(
        Request $request
    ): array {
        $school =
            School::query()
                ->where(
                    'active',
                    true
                )
                ->orderBy('id')
                ->firstOrFail();


        $periods =
            AcademicPeriod::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->orderByDesc(
                    'start_date'
                )
                ->get();


        $activePeriod =
            $periods->firstWhere(
                'active',
                true
            );


        $selectedPeriod =
            $request->filled(
                'period_id'
            )
                ? $periods->firstWhere(
                    'id',
                    $request->integer(
                        'period_id'
                    )
                )
                : $activePeriod;


        if (!$selectedPeriod) {
            abort(
                404,
                'No existe un periodo académico disponible.'
            );
        }


        $groups =
            Group::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->orderBy('name')
                ->get();


        $students =
            Student::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->orderBy(
                    'full_name'
                )
                ->get();


        /*
         * =========================================================
         * RANGO
         * =========================================================
         */

        $dateFrom =
            $request->filled(
                'date_from'
            )
                ? Carbon::parse(
                    $request->date_from
                )->startOfDay()
                : $selectedPeriod
                    ->start_date
                    ->copy()
                    ->startOfDay();


        $dateTo =
            $request->filled(
                'date_to'
            )
                ? Carbon::parse(
                    $request->date_to
                )->endOfDay()
                : min(
                    now()->endOfDay(),
                    $selectedPeriod
                        ->end_date
                        ->copy()
                        ->endOfDay()
                );


        if (
            $dateFrom->greaterThan(
                $dateTo
            )
        ) {
            [
                $dateFrom,
                $dateTo,
            ] = [
                $dateTo
                    ->copy()
                    ->startOfDay(),

                $dateFrom
                    ->copy()
                    ->endOfDay(),
            ];
        }


        /*
         * Nunca permitimos consultar fuera del periodo.
         */
        if (
            $dateFrom->lessThan(
                $selectedPeriod
                    ->start_date
                    ->copy()
                    ->startOfDay()
            )
        ) {
            $dateFrom =
                $selectedPeriod
                    ->start_date
                    ->copy()
                    ->startOfDay();
        }


        if (
            $dateTo->greaterThan(
                $selectedPeriod
                    ->end_date
                    ->copy()
                    ->endOfDay()
            )
        ) {
            $dateTo =
                $selectedPeriod
                    ->end_date
                    ->copy()
                    ->endOfDay();
        }


        /*
         * =========================================================
         * FILTROS
         * =========================================================
         */

        $selectedGroup =
            $request->filled(
                'group_id'
            )
                ? $groups->firstWhere(
                    'id',
                    $request->integer(
                        'group_id'
                    )
                )
                : null;


        $selectedStudent =
            $request->filled(
                'student_id'
            )
                ? $students->firstWhere(
                    'id',
                    $request->integer(
                        'student_id'
                    )
                )
                : null;


        /*
         * =========================================================
         * CALENDARIO REAL DEL PERIODO
         * =========================================================
         */

        $calendarSetting =
            AcademicCalendarSetting::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'academic_period_id',
                    $selectedPeriod->id
                )
                ->first();


        $calendarExceptions =
            AcademicCalendarException::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'academic_period_id',
                    $selectedPeriod->id
                )
                ->whereBetween(
                    'date',
                    [
                        $dateFrom
                            ->copy()
                            ->startOfDay(),

                        $dateTo
                            ->copy()
                            ->endOfDay(),
                    ]
                )
                ->orderBy(
                    'date'
                )
                ->get()
                ->keyBy(
                    fn (
                        AcademicCalendarException $exception
                    ) =>
                        $exception
                            ->date
                            ->format(
                                'Y-m-d'
                            )
                );


        $schoolDays =
            $this->buildSchoolDays(
                $dateFrom,
                $dateTo,
                $calendarSetting,
                $calendarExceptions
            );


        /*
         * =========================================================
         * ALUMNOS E INSCRIPCIONES
         * =========================================================
         */

        $enrollmentQuery =
            Enrollment::query()
                ->with([
                    'student',
                    'group',
                ])
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'academic_period_id',
                    $selectedPeriod->id
                )
                ->where(
                    'status',
                    'active'
                );


        if ($selectedGroup) {
            $enrollmentQuery->where(
                'group_id',
                $selectedGroup->id
            );
        }


        if ($selectedStudent) {
            $enrollmentQuery->where(
                'student_id',
                $selectedStudent->id
            );
        }


        $this->applyEnrollmentSearchFilter(
            $enrollmentQuery,
            $request
        );


        $enrollments =
            $enrollmentQuery
                ->orderBy(
                    Student::select(
                        'full_name'
                    )
                        ->whereColumn(
                            'students.id',
                            'enrollments.student_id'
                        )
                )
                ->get();


        $studentIds =
            $enrollments
                ->pluck(
                    'student_id'
                )
                ->unique()
                ->values();


        /*
         * =========================================================
         * ASISTENCIAS
         * =========================================================
         */

        $attendanceRecords =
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
                    $studentIds
                )
                ->whereBetween(
                    'registered_at',
                    [
                        $dateFrom,
                        $dateTo,
                    ]
                )
                ->orderBy(
                    'registered_at'
                )
                ->get()
                ->groupBy(
                    function (
                        Attendance $attendance
                    ) {
                        return
                            $attendance->student_id
                            . '|'
                            . $attendance
                                ->registered_at
                                ->format(
                                    'Y-m-d'
                                );
                    }
                );


        /*
         * =========================================================
         * JUSTIFICACIONES
         * =========================================================
         */

        $justifications =
            AbsenceJustification::query()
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
                    $studentIds
                )
                ->whereBetween(
                    'absence_date',
                    [
                        $dateFrom
                            ->toDateString(),

                        $dateTo
                            ->toDateString(),
                    ]
                )
                ->get()
                ->keyBy(
                    function (
                        AbsenceJustification $justification
                    ) {
                        return
                            $justification->student_id
                            . '|'
                            . $justification
                                ->absence_date
                                ->format(
                                    'Y-m-d'
                                );
                    }
                );


        /*
         * =========================================================
         * CONSTRUCCIÓN DEL REPORTE
         * =========================================================
         */

        $studentRows =
            collect();


        $totals = [
            'students' =>
                0,

            'expected_attendance_days' =>
                0,

            'present_days' =>
                0,

            'justified_absences' =>
                0,

            'unjustified_absences' =>
                0,

            'biometric_records' =>
                0,

            'attendance_percentage' =>
                0,
        ];


        foreach (
            $enrollments
            as $enrollment
        ) {
            $student =
                $enrollment->student;


            if (!$student) {
                continue;
            }


            $studentSchoolDays =
                $schoolDays
                    ->filter(
                        function (
                            Carbon $day
                        ) use (
                            $enrollment
                        ) {
                            if (
                                !$enrollment
                                    ->enrolled_at
                            ) {
                                return true;
                            }


                            return $day
                                ->copy()
                                ->startOfDay()
                                ->greaterThanOrEqualTo(
                                    $enrollment
                                        ->enrolled_at
                                        ->copy()
                                        ->startOfDay()
                                );
                        }
                    )
                    ->values();


            $expectedDays =
                $studentSchoolDays
                    ->count();


            $presentDays =
                0;


            $justifiedAbsences =
                0;


            $unjustifiedAbsences =
                0;


            $biometricRecords =
                0;


            $dailyStatus =
                collect();


            foreach (
                $studentSchoolDays
                as $schoolDay
            ) {
                $dateKey =
                    $schoolDay
                        ->format(
                            'Y-m-d'
                        );


                $attendanceKey =
                    $student->id
                    . '|'
                    . $dateKey;


                $dayRecords =
                    $attendanceRecords->get(
                        $attendanceKey,
                        collect()
                    );


                $justification =
                    $justifications->get(
                        $attendanceKey
                    );


                $status =
                    'absent';


                if (
                    $dayRecords->isNotEmpty()
                ) {
                    $status =
                        'present';


                    $presentDays++;


                    $biometricRecords +=
                        $dayRecords
                            ->count();
                }
                elseif ($justification) {
                    $status =
                        'justified';


                    $justifiedAbsences++;
                }
                else {
                    $unjustifiedAbsences++;
                }


                $dailyStatus->push([
                    'date' =>
                        $dateKey,

                    'status' =>
                        $status,

                    'records_count' =>
                        $dayRecords
                            ->count(),

                    'first_attendance' =>
                        $dayRecords
                            ->sortBy(
                                'registered_at'
                            )
                            ->first(),

                    'last_attendance' =>
                        $dayRecords
                            ->sortByDesc(
                                'registered_at'
                            )
                            ->first(),

                    'justification' =>
                        $justification,
                ]);
            }


            $attendancePercentage =
                $expectedDays > 0
                    ? round(
                        (
                            $presentDays
                            /
                            $expectedDays
                        )
                        *
                        100,
                        2
                    )
                    : 0;


            $studentRows->push([
                'student' =>
                    $student,

                'enrollment' =>
                    $enrollment,

                'group' =>
                    $enrollment->group,

                'expected_days' =>
                    $expectedDays,

                'present_days' =>
                    $presentDays,

                'justified_absences' =>
                    $justifiedAbsences,

                'unjustified_absences' =>
                    $unjustifiedAbsences,

                'biometric_records' =>
                    $biometricRecords,

                'attendance_percentage' =>
                    $attendancePercentage,

                'daily_status' =>
                    $dailyStatus,
            ]);


            $totals[
                'expected_attendance_days'
            ] +=
                $expectedDays;


            $totals[
                'present_days'
            ] +=
                $presentDays;


            $totals[
                'justified_absences'
            ] +=
                $justifiedAbsences;


            $totals[
                'unjustified_absences'
            ] +=
                $unjustifiedAbsences;


            $totals[
                'biometric_records'
            ] +=
                $biometricRecords;
        }


        $totals['students'] =
            $studentRows->count();


        $totals[
            'attendance_percentage'
        ] =
            $totals[
                'expected_attendance_days'
            ] > 0
                ? round(
                    (
                        $totals[
                            'present_days'
                        ]
                        /
                        $totals[
                            'expected_attendance_days'
                        ]
                    )
                    *
                    100,
                    2
                )
                : 0;


        /*
         * =========================================================
         * RESUMEN POR GRUPO
         * =========================================================
         */

        $groupSummaries =
            $studentRows
                ->groupBy(
                    function (
                        array $row
                    ) {
                        return
                            $row['group']
                                ?->id
                            ?? 0;
                    }
                )
                ->map(
                    function (
                        Collection $rows
                    ) {
                        $group =
                            $rows
                                ->first()[
                                    'group'
                                ];


                        $expected =
                            $rows->sum(
                                'expected_days'
                            );


                        $present =
                            $rows->sum(
                                'present_days'
                            );


                        return [
                            'group' =>
                                $group,

                            'students' =>
                                $rows->count(),

                            'expected_days' =>
                                $expected,

                            'present_days' =>
                                $present,

                            'justified_absences' =>
                                $rows->sum(
                                    'justified_absences'
                                ),

                            'unjustified_absences' =>
                                $rows->sum(
                                    'unjustified_absences'
                                ),

                            'biometric_records' =>
                                $rows->sum(
                                    'biometric_records'
                                ),

                            'attendance_percentage' =>
                                $expected > 0
                                    ? round(
                                        (
                                            $present
                                            /
                                            $expected
                                        )
                                        *
                                        100,
                                        2
                                    )
                                    : 0,
                        ];
                    }
                )
                ->sortBy(
                    function (
                        array $summary
                    ) {
                        return mb_strtolower(
                            $summary['group']?->name
                            ?? 'zzzzzzzz'
                        );
                    }
                )
                ->values();

        return [
            'school' =>
                $school,

            'periods' =>
                $periods,

            'activePeriod' =>
                $activePeriod,

            'selectedPeriod' =>
                $selectedPeriod,

            'groups' =>
                $groups,

            'students' =>
                $students,

            'selectedGroup' =>
                $selectedGroup,

            'selectedStudent' =>
                $selectedStudent,

            'dateFrom' =>
                $dateFrom,

            'dateTo' =>
                $dateTo,

            'calendarSetting' =>
                $calendarSetting,

            'calendarExceptions' =>
                $calendarExceptions,

            'schoolDays' =>
                $schoolDays,

            'studentRows' =>
                $studentRows,

            'groupSummaries' =>
                $groupSummaries,

            'totals' =>
                $totals,
        ];
    }


    /*
     * =============================================================
     * CALENDARIO ESCOLAR REAL
     * =============================================================
     */

    private function buildSchoolDays(
        Carbon $dateFrom,
        Carbon $dateTo,
        ?AcademicCalendarSetting $setting,
        Collection $exceptions
    ): Collection {
        $days =
            collect();


        $period =
            CarbonPeriod::create(
                $dateFrom
                    ->copy()
                    ->startOfDay(),
                $dateTo
                    ->copy()
                    ->startOfDay()
            );


        foreach (
            $period
            as $date
        ) {
            $day =
                Carbon::instance(
                    $date
                );


            $dateKey =
                $day->format(
                    'Y-m-d'
                );


            $exception =
                $exceptions->get(
                    $dateKey
                );


            /*
             * Una excepción explícita tiene prioridad
             * sobre el calendario semanal.
             */
            if ($exception) {
                if (
                    $exception->type ===
                    AcademicCalendarException::TYPE_SCHOOL_DAY
                ) {
                    $days->push(
                        $day->copy()
                    );


                    continue;
                }


                if (
                    in_array(
                        $exception->type,
                        [
                            AcademicCalendarException::TYPE_HOLIDAY,
                            AcademicCalendarException::TYPE_VACATION,
                            AcademicCalendarException::TYPE_SUSPENSION,
                        ],
                        true
                    )
                ) {
                    continue;
                }


                /*
                 * TYPE_EVENT no altera por sí solo
                 * la condición lectiva del día.
                 */
            }


            if (
                $this->isRegularSchoolDay(
                    $day,
                    $setting
                )
            ) {
                $days->push(
                    $day->copy()
                );
            }
        }


        return $days
            ->unique(
                fn (
                    Carbon $day
                ) =>
                    $day->format(
                        'Y-m-d'
                    )
            )
            ->sortBy(
                fn (
                    Carbon $day
                ) =>
                    $day->timestamp
            )
            ->values();
    }


    private function isRegularSchoolDay(
        Carbon $date,
        ?AcademicCalendarSetting $setting
    ): bool {
        /*
         * Si aún no existe configuración explícita,
         * usamos lunes a viernes como comportamiento
         * seguro por defecto.
         */
        if (!$setting) {
            return in_array(
                $date->dayOfWeekIso,
                [
                    1,
                    2,
                    3,
                    4,
                    5,
                ],
                true
            );
        }


        return match (
            $date->dayOfWeekIso
        ) {
            1 =>
                (bool) $setting->monday,

            2 =>
                (bool) $setting->tuesday,

            3 =>
                (bool) $setting->wednesday,

            4 =>
                (bool) $setting->thursday,

            5 =>
                (bool) $setting->friday,

            6 =>
                (bool) $setting->saturday,

            7 =>
                (bool) $setting->sunday,

            default =>
                false,
        };
    }


    /*
     * =============================================================
     * FILTROS
     * =============================================================
     */

    private function applyEnrollmentSearchFilter(
        Builder $query,
        Request $request
    ): void {
        if (
            !$request->filled(
                'search'
            )
        ) {
            return;
        }


        $search =
            trim(
                $request->search
            );


        $query->whereHas(
            'student',
            function (
                Builder $studentQuery
            ) use (
                $search
            ) {
                $studentQuery->where(
                    function (
                        Builder $inner
                    ) use (
                        $search
                    ) {
                        $inner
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
        );
    }
}