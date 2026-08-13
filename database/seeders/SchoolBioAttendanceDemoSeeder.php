<?php

namespace Database\Seeders;

use App\Models\AcademicCalendarException;
use App\Models\AcademicCalendarSetting;
use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\Device;
use App\Models\Enrollment;
use App\Models\School;
use App\Models\Student;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class SchoolBioAttendanceDemoSeeder extends Seeder
{
    public function run(): void
    {
        /*
         * Este seeder está pensado únicamente
         * para desarrollo / pruebas.
         */
        if (!app()->environment([
            'local',
            'testing',
        ])) {
            throw new RuntimeException(
                'SchoolBioAttendanceDemoSeeder solo puede ejecutarse en local/testing.'
            );
        }


        $school = School::query()
            ->where('active', true)
            ->orderBy('id')
            ->firstOrFail();


        $period = AcademicPeriod::query()
            ->where(
                'school_id',
                $school->id
            )
            ->where('active', true)
            ->orderByDesc('start_date')
            ->firstOrFail();


        $device = Device::query()
            ->where(
                'school_id',
                $school->id
            )
            ->orderBy('id')
            ->first();


        if (!$device) {
            throw new RuntimeException(
                'Debe existir al menos un dispositivo SchoolBio antes de ejecutar el seeder.'
            );
        }


        /*
         * Tomamos únicamente los alumnos
         * creados con el CSV de prueba.
         */
        $students = Student::query()
            ->where(
                'school_id',
                $school->id
            )
            ->where(
                'enrollment',
                'like',
                'SBTEST%'
            )
            ->orderBy('enrollment')
            ->get();


        if ($students->count() < 100) {
            throw new RuntimeException(
                'Se esperaban al menos 100 alumnos SBTEST. Importa primero el CSV de prueba.'
            );
        }


        $studentIds =
            $students->pluck('id');


        $enrollments = Enrollment::query()
            ->where(
                'school_id',
                $school->id
            )
            ->where(
                'academic_period_id',
                $period->id
            )
            ->where(
                'status',
                'active'
            )
            ->whereIn(
                'student_id',
                $studentIds
            )
            ->get()
            ->keyBy('student_id');


        $students =
            $students
                ->filter(
                    fn (Student $student) =>
                        $enrollments->has(
                            $student->id
                        )
                )
                ->values();


        if ($students->count() < 100) {
            throw new RuntimeException(
                'Los 100 alumnos SBTEST deben tener inscripción activa en el periodo activo.'
            );
        }


        /*
         * Generamos los últimos 10 días
         * efectivos de clase hasta hoy,
         * respetando calendario y excepciones.
         */
        $classDays =
            $this->getRecentClassDays(
                $school->id,
                $period,
                10
            );


        if ($classDays->isEmpty()) {
            throw new RuntimeException(
                'No se encontraron días de clase disponibles para generar asistencias.'
            );
        }


        /*
         * Permite ejecutar el seeder varias veces:
         * elimina únicamente los marcajes demo.
         */
        Attendance::query()
            ->where(
                'school_id',
                $school->id
            )
            ->where(
                'client_event_id',
                'like',
                'demo-%'
            )
            ->delete();


        $createdRecords = 0;
        $createdDailyAttendances = 0;


        DB::transaction(
            function () use (
                $school,
                $period,
                $device,
                $students,
                $classDays,
                &$createdRecords,
                &$createdDailyAttendances
            ) {

                foreach ($classDays as $dayIndex => $date) {

                    /*
                     * Cada día tendrá entre 85% y 95%
                     * de alumnos presentes.
                     */
                    $attendanceRate =
                        random_int(
                            85,
                            95
                        ) / 100;


                    foreach ($students as $student) {

                        $present =
                            (random_int(
                                1,
                                10000
                            ) / 10000)
                            <=
                            $attendanceRate;


                        if (!$present) {
                            continue;
                        }


                        $createdDailyAttendances++;


                        /*
                         * Entre 1 y 4 marcajes:
                         *
                         * - el primero funciona como
                         *   asistencia oficial del día;
                         * - los demás sirven para probar
                         *   el detalle/auditoría.
                         */
                        $recordsForDay =
                            random_int(
                                1,
                                4
                            );


                        $firstTime =
                            Carbon::parse(
                                $date->format(
                                    'Y-m-d'
                                )
                                . ' 06:50:00'
                            )
                                ->addMinutes(
                                    random_int(
                                        0,
                                        35
                                    )
                                )
                                ->addSeconds(
                                    random_int(
                                        0,
                                        59
                                    )
                                );


                        $times =
                            collect([
                                $firstTime,
                            ]);


                        for (
                            $recordIndex = 1;
                            $recordIndex <
                                $recordsForDay;
                            $recordIndex++
                        ) {

                            /*
                             * Marcajes extra repartidos
                             * durante la jornada.
                             */
                            $extraTime =
                                Carbon::parse(
                                    $date->format(
                                        'Y-m-d'
                                    )
                                    . ' 09:30:00'
                                )
                                    ->addMinutes(
                                        random_int(
                                            0,
                                            300
                                        )
                                    )
                                    ->addSeconds(
                                        random_int(
                                            0,
                                            59
                                        )
                                    );


                            $times->push(
                                $extraTime
                            );
                        }


                        $times =
                            $times
                                ->sort()
                                ->values();


                        foreach (
                            $times
                            as $time
                        ) {

                            Attendance::create([
                                'school_id' =>
                                    $school->id,

                                'device_id' =>
                                    $device->id,

                                'student_id' =>
                                    $student->id,

                                'academic_period_id' =>
                                    $period->id,

                                'client_event_id' =>
                                    'demo-' .
                                    Str::uuid(),

                                'type' =>
                                    'attendance',

                                'registered_at' =>
                                    $time,
                            ]);


                            $createdRecords++;
                        }
                    }
                }
            }
        );


        $this->command?->info(
            'Prueba SchoolBio creada correctamente.'
        );

        $this->command?->info(
            'Alumnos: ' .
            $students->count()
        );

        $this->command?->info(
            'Días de clase simulados: ' .
            $classDays->count()
        );

        $this->command?->info(
            'Días-asistencia generados: ' .
            $createdDailyAttendances
        );

        $this->command?->info(
            'Marcajes biométricos generados: ' .
            $createdRecords
        );
    }


    private function getRecentClassDays(
        int $schoolId,
        AcademicPeriod $period,
        int $limit
    ): Collection {
        $setting =
            AcademicCalendarSetting::query()
                ->where(
                    'school_id',
                    $schoolId
                )
                ->where(
                    'academic_period_id',
                    $period->id
                )
                ->first();


        $exceptions =
            AcademicCalendarException::query()
                ->where(
                    'school_id',
                    $schoolId
                )
                ->where(
                    'academic_period_id',
                    $period->id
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


        $start =
            $period
                ->start_date
                ->copy()
                ->startOfDay();


        $end =
            today()->lessThan(
                $period->end_date
            )
                ? today()
                : $period
                    ->end_date
                    ->copy()
                    ->startOfDay();


        if ($start->greaterThan($end)) {
            return collect();
        }


        $days =
            collect();


        foreach (
            CarbonPeriod::create(
                $start,
                $end
            )
            as $date
        ) {

            $dateKey =
                $date->format(
                    'Y-m-d'
                );


            $exception =
                $exceptions->get(
                    $dateKey
                );


            if (
                $exception &&
                $exception->type ===
                    AcademicCalendarException::
                        TYPE_SCHOOL_DAY
            ) {
                $days->push(
                    $date->copy()
                );

                continue;
            }


            if (
                $exception &&
                in_array(
                    $exception->type,
                    [
                        AcademicCalendarException::
                            TYPE_HOLIDAY,

                        AcademicCalendarException::
                            TYPE_VACATION,

                        AcademicCalendarException::
                            TYPE_SUSPENSION,
                    ],
                    true
                )
            ) {
                continue;
            }


            if (
                $this->isNormalClassDay(
                    $date,
                    $setting
                )
            ) {
                $days->push(
                    $date->copy()
                );
            }
        }


        return $days
            ->sortDesc()
            ->take($limit)
            ->sort()
            ->values();
    }


    private function isNormalClassDay(
        Carbon $date,
        ?AcademicCalendarSetting $setting
    ): bool {
        if (!$setting) {
            return $date->isWeekday();
        }


        return match (
            $date->dayOfWeekIso
        ) {
            1 => $setting->monday,
            2 => $setting->tuesday,
            3 => $setting->wednesday,
            4 => $setting->thursday,
            5 => $setting->friday,
            6 => $setting->saturday,
            7 => $setting->sunday,
            default => false,
        };
    }
}