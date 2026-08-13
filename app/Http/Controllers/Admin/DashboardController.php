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
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $school = School::query()
            ->where('active', true)
            ->orderBy('id')
            ->firstOrFail();


        $activePeriod = AcademicPeriod::query()
            ->where('school_id', $school->id)
            ->where('active', true)
            ->orderByDesc('start_date')
            ->first();


        $studentsCount = Student::query()
            ->where('school_id', $school->id)
            ->where('active', true)
            ->count();


        $enrolledStudentsCount = 0;
        $todayAttendancesCount = 0;
        $todayStudentsCount = 0;
        $todayAbsentCount = 0;
        $todayAttendanceRate = 0.0;
        $groupStats = collect();


        /*
         * ---------------------------------------------------------
         * MÉTRICAS DEL PERIODO ACTIVO
         * ---------------------------------------------------------
         */
        if ($activePeriod) {

            $activeEnrollments = Enrollment::query()
                ->with('group')
                ->where('school_id', $school->id)
                ->where(
                    'academic_period_id',
                    $activePeriod->id
                )
                ->where('status', 'active')
                ->get();


            $enrolledStudentsCount =
                $activeEnrollments
                    ->pluck('student_id')
                    ->unique()
                    ->count();


            $todayAttendancesQuery = Attendance::query()
                ->where('school_id', $school->id)
                ->where(
                    'academic_period_id',
                    $activePeriod->id
                )
                ->whereDate(
                    'registered_at',
                    today()
                );


            /*
             * Marcajes biométricos crudos.
             */
            $todayAttendancesCount =
                (clone $todayAttendancesQuery)
                    ->count();


            /*
             * Asistencia diaria:
             * un alumno cuenta una sola vez.
             */
            $todayStudentIds =
                (clone $todayAttendancesQuery)
                    ->distinct()
                    ->pluck('student_id');


            $todayStudentsCount =
                $todayStudentIds->count();


            $todayAbsentCount =
                max(
                    0,
                    $enrolledStudentsCount -
                    $todayStudentsCount
                );


            $todayAttendanceRate =
                $enrolledStudentsCount > 0
                    ? round(
                        (
                            $todayStudentsCount /
                            $enrolledStudentsCount
                        ) * 100,
                        1
                    )
                    : 0.0;


            /*
             * -----------------------------------------------------
             * RESUMEN POR GRUPO
             * -----------------------------------------------------
             */
            $todayStudentIdsSet =
                $todayStudentIds
                    ->flip();


            $groupStats =
                $activeEnrollments
                    ->filter(
                        fn (Enrollment $enrollment) =>
                            $enrollment->group
                    )
                    ->groupBy('group_id')
                    ->map(
                        function (
                            Collection $groupEnrollments
                        ) use ($todayStudentIdsSet) {

                            $group =
                                $groupEnrollments
                                    ->first()
                                    ->group;


                            $studentIds =
                                $groupEnrollments
                                    ->pluck('student_id')
                                    ->unique();


                            $enrolled =
                                $studentIds->count();


                            $present =
                                $studentIds
                                    ->filter(
                                        fn ($studentId) =>
                                            $todayStudentIdsSet
                                                ->has($studentId)
                                    )
                                    ->count();


                            $absent =
                                max(
                                    0,
                                    $enrolled -
                                    $present
                                );


                            $rate =
                                $enrolled > 0
                                    ? round(
                                        (
                                            $present /
                                            $enrolled
                                        ) * 100,
                                        1
                                    )
                                    : 0.0;


                            return [
                                'group' =>
                                    $group,

                                'enrolled' =>
                                    $enrolled,

                                'present' =>
                                    $present,

                                'absent' =>
                                    $absent,

                                'rate' =>
                                    $rate,
                            ];
                        }
                    )
                    ->sortBy(
                        fn ($item) =>
                            $item['group']->name
                    )
                    ->values();
        }


        /*
         * ---------------------------------------------------------
         * TENDENCIA DE ASISTENCIA: ÚLTIMOS 7 DÍAS
         * ---------------------------------------------------------
         *
         * Mostramos días calendario para que la gráfica conserve
         * continuidad visual. Los días sin registros aparecen en 0.
         */
        $trendStart =
            today()
                ->copy()
                ->subDays(6)
                ->startOfDay();


        $trendEnd =
            today()
                ->copy()
                ->endOfDay();


        $trendRows =
            Attendance::query()
                ->selectRaw(
                    '
                    DATE(registered_at) AS attendance_date,
                    COUNT(DISTINCT student_id) AS students_count,
                    COUNT(*) AS records_count
                    '
                )
                ->where(
                    'school_id',
                    $school->id
                )
                ->when(
                    $activePeriod,
                    fn ($query) =>
                        $query->where(
                            'academic_period_id',
                            $activePeriod->id
                        )
                )
                ->whereBetween(
                    'registered_at',
                    [
                        $trendStart,
                        $trendEnd,
                    ]
                )
                ->groupByRaw(
                    'DATE(registered_at)'
                )
                ->orderByRaw(
                    'DATE(registered_at)'
                )
                ->get()
                ->keyBy('attendance_date');


        $trendLabels = [];
        $trendStudents = [];
        $trendRecords = [];


        foreach (
            CarbonPeriod::create(
                $trendStart->copy()->startOfDay(),
                $trendEnd->copy()->startOfDay()
            )
            as $date
        ) {

            $key =
                $date->format('Y-m-d');


            $row =
                $trendRows->get($key);


            $trendLabels[] =
                ucfirst(
                    $date
                        ->locale('es')
                        ->translatedFormat('D d')
                );


            $trendStudents[] =
                (int) (
                    $row?->students_count
                    ?? 0
                );


            $trendRecords[] =
                (int) (
                    $row?->records_count
                    ?? 0
                );
        }


        /*
         * ---------------------------------------------------------
         * ASISTENCIAS RECIENTES CONSOLIDADAS
         * ---------------------------------------------------------
         *
         * Una sola fila por alumno/día: el primer marcaje.
         */
        $recentAttendances = Attendance::query()
            ->with([
                'student',
                'device',
                'academicPeriod',
            ])
            ->where(
                'attendances.school_id',
                $school->id
            )
            ->when(
                $activePeriod,
                fn ($query) =>
                    $query->where(
                        'attendances.academic_period_id',
                        $activePeriod->id
                    )
            )
            ->whereRaw(
                '
                attendances.id = (
                    SELECT a2.id
                    FROM attendances AS a2
                    WHERE
                        a2.school_id =
                            attendances.school_id

                        AND a2.student_id =
                            attendances.student_id

                        AND a2.academic_period_id
                            <=>
                            attendances.academic_period_id

                        AND DATE(a2.registered_at) =
                            DATE(attendances.registered_at)

                    ORDER BY
                        a2.registered_at ASC,
                        a2.id ASC

                    LIMIT 1
                )
                '
            )
            ->orderByDesc(
                'attendances.registered_at'
            )
            ->limit(8)
            ->get();


        /*
         * Obtenemos grupos sin generar una consulta por fila.
         */
        $recentStudentIds =
            $recentAttendances
                ->pluck('student_id')
                ->filter()
                ->unique()
                ->values();


        $recentPeriodIds =
            $recentAttendances
                ->pluck('academic_period_id')
                ->filter()
                ->unique()
                ->values();


        $recentEnrollments =
            Enrollment::query()
                ->with('group')
                ->whereIn(
                    'student_id',
                    $recentStudentIds
                )
                ->whereIn(
                    'academic_period_id',
                    $recentPeriodIds
                )
                ->get()
                ->keyBy(
                    fn (Enrollment $enrollment) =>
                        $enrollment->student_id .
                        '|' .
                        $enrollment->academic_period_id
                );


        foreach (
            $recentAttendances
            as $attendance
        ) {

            $key =
                $attendance->student_id .
                '|' .
                $attendance->academic_period_id;


            $attendance
                ->dashboard_group_name =
                $recentEnrollments
                    ->get($key)
                    ?->group
                    ?->name;
        }


        /*
         * ---------------------------------------------------------
         * DISPOSITIVOS
         * ---------------------------------------------------------
         */
        $activeDevicesCount = Device::query()
            ->where('school_id', $school->id)
            ->where('active', true)
            ->count();


        $devices = Device::query()
            ->where('school_id', $school->id)
            ->orderByDesc('last_seen_at')
            ->limit(6)
            ->get();


        return view(
            'admin.dashboard',
            compact(
                'school',
                'activePeriod',
                'studentsCount',
                'enrolledStudentsCount',
                'todayAttendancesCount',
                'todayStudentsCount',
                'todayAbsentCount',
                'todayAttendanceRate',
                'activeDevicesCount',
                'recentAttendances',
                'devices',
                'trendLabels',
                'trendStudents',
                'trendRecords',
                'groupStats'
            )
        );
    }
}