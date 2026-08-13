<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\Device;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class PrepaPeriodChangeDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment([
            'local',
            'testing',
        ])) {
            throw new RuntimeException(
                'Este seeder solo puede ejecutarse en local/testing.'
            );
        }


        /*
         * Faker en español de México.
         */
        $faker = Faker::create('es_MX');


        /*
         * Reiniciamos el control interno de unique().
         */
        $faker->unique(true);


        $attendanceDates = [];
        $dailyPresenceCount = 0;
        $attendanceRecordsCreated = 0;
        $devicesCountForConsole = 0;


        DB::transaction(function () use (
            $faker,
            &$attendanceDates,
            &$dailyPresenceCount,
            &$attendanceRecordsCreated,
            &$devicesCountForConsole
        ) {

            /*
             * =====================================================
             * CONFIGURACIÓN DE LA PRUEBA
             * =====================================================
             */

            $studentsPerGroup = 30;

            $sourceGrades = [
                1,
                3,
                5,
            ];

            $destinationGrades = [
                2,
                4,
                6,
            ];

            $letters = range(
                'A',
                'J'
            );


            /*
             * =====================================================
             * USUARIO ADMINISTRADOR
             * =====================================================
             */

            User::query()->create([
                'name' =>
                    'Administrador SchoolBio',

                'email' =>
                    'alejandro@hostlat.com',

                'password' =>
                    Hash::make(
                        '20_Fenix_15'
                    ),
            ]);


            /*
             * =====================================================
             * ESCUELA
             * =====================================================
             */

            $school =
                School::query()
                    ->create([
                        'name' =>
                            'Preparatoria Demo SchoolBio',

                        'code' =>
                            'PREPA-DEMO',

                        'active' =>
                            true,

                        // 'status' =>
                        //     AcademicPeriod::
                        //         STATUS_ACTIVE,

                        // 'closed_at' =>
                        //     null,

                        // 'closed_by' =>
                        //     null,
                    ]);


            /*
             * =====================================================
             * PERIODOS ACADÉMICOS
             * =====================================================
             *
             * Periodo A:
             * Agosto - Diciembre 2026
             *
             * Grados:
             * 1, 3 y 5
             *
             *
             * Periodo B:
             * Enero - Junio 2027
             *
             * Grados:
             * 2, 4 y 6
             */

            $periodA =
                AcademicPeriod::query()
                    ->create([
                        'school_id' =>
                            $school->id,

                        'name' =>
                            'Agosto - Diciembre 2026',

                        'start_date' =>
                            '2026-08-01',

                        'end_date' =>
                            '2026-12-20',

                        'active' =>
                            true,
                    ]);


            $periodB =
                AcademicPeriod::query()
                    ->create([
                        'school_id' =>
                            $school->id,

                        'name' =>
                            'Enero - Junio 2027',

                        'start_date' =>
                            '2027-01-08',

                        'end_date' =>
                            '2027-06-30',

                        'active' =>
                            false,

                        'status' =>
                            AcademicPeriod::
                                STATUS_UPCOMING,

                        'closed_at' =>
                            null,

                        'closed_by' =>
                            null,
                    ]);


            /*
             * =====================================================
             * DISPOSITIVOS DE PRUEBA
             * =====================================================
             *
             * Creamos 3 dispositivos para distribuir los
             * marcajes biométricos de la simulación.
             *
             * Los tokens son únicamente para ambiente local.
             */

            $deviceDefinitions = [
                [
                    'name' =>
                        'Entrada principal',

                    'device_code' =>
                        'SB-ENTRADA-01',

                    'plain_token' =>
                        'SB_DEMO_ENTRADA_01',
                ],

                [
                    'name' =>
                        'Entrada secundaria',

                    'device_code' =>
                        'SB-ENTRADA-02',

                    'plain_token' =>
                        'SB_DEMO_ENTRADA_02',
                ],

                [
                    'name' =>
                        'Edificio B',

                    'device_code' =>
                        'SB-EDIFICIO-B-01',

                    'plain_token' =>
                        'SB_DEMO_EDIFICIO_B_01',
                ],
            ];


            $devices = collect();


            foreach (
                $deviceDefinitions
                as $deviceDefinition
            ) {

                $devices->push(
                    Device::query()
                        ->create([
                            'school_id' =>
                                $school->id,

                            'name' =>
                                $deviceDefinition[
                                    'name'
                                ],

                            'device_code' =>
                                $deviceDefinition[
                                    'device_code'
                                ],

                            'token_hash' =>
                                hash(
                                    'sha256',
                                    $deviceDefinition[
                                        'plain_token'
                                    ]
                                ),

                            'active' =>
                                true,

                            'last_seen_at' =>
                                null,

                            'app_version' =>
                                '1.0.0-demo',

                            'ip_address' =>
                                null,
                        ])
                );
            }


            $devicesCountForConsole =
                $devices->count();


            /*
             * =====================================================
             * GRUPOS
             * =====================================================
             *
             * Vamos a crear:
             *
             * 1A ... 1J
             * 2A ... 2J
             * 3A ... 3J
             * 4A ... 4J
             * 5A ... 5J
             * 6A ... 6J
             *
             * Total:
             *
             * 6 grados × 10 grupos = 60 grupos.
             *
             * Aunque todos existen en el catálogo,
             * el periodo A solamente tendrá alumnos
             * inscritos en 1, 3 y 5.
             */

            $groups = [];


            foreach (
                range(1, 6)
                as $grade
            ) {

                foreach (
                    $letters
                    as $letter
                ) {

                    $groupName =
                        $grade .
                        $letter;


                    $groups[$groupName] =
                        Group::query()
                            ->create([
                                'school_id' =>
                                    $school->id,

                                'name' =>
                                    $groupName,

                                'grade_name' =>
                                    (string) $grade,

                                'shift_name' =>
                                    'Matutino',

                                'program_name' =>
                                    'Bachillerato General',

                                'active' =>
                                    true,
                            ]);
                }
            }


            /*
             * =====================================================
             * ALUMNOS
             * =====================================================
             *
             * Periodo A:
             *
             * 1A - 1J
             * 3A - 3J
             * 5A - 5J
             *
             * 30 grupos.
             *
             * 30 alumnos por grupo.
             *
             * TOTAL:
             *
             * 900 alumnos.
             */

            $studentCounter = 1;


            /*
             * Además de unique() de Faker,
             * mantenemos nuestro propio índice.
             *
             * Esto garantiza que jamás insertemos
             * dos full_name iguales durante esta
             * ejecución.
             */

            $usedNames = [];


            /*
             * Guardamos referencias de los alumnos
             * para generar asistencias después.
             */
            $students = collect();


            foreach (
                $sourceGrades
                as $grade
            ) {

                foreach (
                    $letters
                    as $letter
                ) {

                    $groupName =
                        $grade .
                        $letter;


                    $group =
                        $groups[
                            $groupName
                        ];


                    for (
                        $studentIndex = 1;
                        $studentIndex <=
                            $studentsPerGroup;
                        $studentIndex++
                    ) {

                        /*
                         * ============================
                         * NOMBRE ÚNICO
                         * ============================
                         */

                        $attempts = 0;


                        do {

                            $fullName =
                                trim(
                                    $faker->name()
                                );


                            $normalizedName =
                                mb_strtolower(
                                    $fullName,
                                    'UTF-8'
                                );


                            $attempts++;


                            /*
                             * Protección adicional.
                             *
                             * En caso extremadamente
                             * improbable de demasiadas
                             * colisiones, no dejamos
                             * un ciclo infinito.
                             */

                            if ($attempts > 100) {

                                $fullName =
                                    trim(
                                        $faker->firstName() .
                                        ' ' .
                                        $faker->lastName() .
                                        ' ' .
                                        $faker->lastName()
                                    );


                                $normalizedName =
                                    mb_strtolower(
                                        $fullName,
                                        'UTF-8'
                                    );
                            }


                        } while (
                            isset(
                                $usedNames[
                                    $normalizedName
                                ]
                            )
                        );


                        /*
                         * Marcamos el nombre como usado.
                         */

                        $usedNames[
                            $normalizedName
                        ] = true;


                        /*
                         * ============================
                         * MATRÍCULA
                         * ============================
                         *
                         * PREPA00001
                         * PREPA00002
                         * ...
                         * PREPA00900
                         */

                        $enrollmentNumber =
                            'PREPA' .
                            str_pad(
                                (string)
                                $studentCounter,
                                5,
                                '0',
                                STR_PAD_LEFT
                            );


                        /*
                         * ============================
                         * CREAR ALUMNO
                         * ============================
                         */

                        $student =
                            Student::query()
                                ->create([
                                    'school_id' =>
                                        $school->id,

                                    'enrollment' =>
                                        $enrollmentNumber,

                                    'full_name' =>
                                        $fullName,

                                    'active' =>
                                        true,

                                    'academic_status' =>
                                        Student::
                                            STATUS_ACTIVE,
                                ]);


                        $students->push(
                            $student
                        );


                        /*
                         * ============================
                         * INSCRIPCIÓN PERIODO A
                         * ============================
                         */

                        Enrollment::query()
                            ->create([
                                'school_id' =>
                                    $school->id,

                                'student_id' =>
                                    $student->id,

                                'academic_period_id' =>
                                    $periodA->id,

                                'group_id' =>
                                    $group->id,

                                'status' =>
                                    'active',

                                'enrolled_at' =>
                                    $periodA
                                        ->start_date,
                            ]);


                        $studentCounter++;
                    }
                }
            }


            /*
             * =====================================================
             * ASISTENCIAS DE PRUEBA
             * =====================================================
             *
             * Generamos 10 días hábiles:
             *
             * 03/08/2026 al 14/08/2026
             *
             * Reglas:
             *
             * - alrededor de 93% de asistencia diaria;
             * - primer marcaje entre 06:40 y 07:25;
             * - 32% de presentes genera segundo marcaje;
             * - 8% de quienes tienen segundo genera tercero;
             * - todos los marcajes se almacenan;
             * - SchoolBio debe considerar como asistencia
             *   únicamente el primer marcaje del día.
             */

            $attendanceDates = [];


            $dateCursor =
                Carbon::create(
                    2026,
                    8,
                    3
                )
                ->startOfDay();


            $attendanceEnd =
                Carbon::create(
                    2026,
                    8,
                    14
                )
                ->startOfDay();


            while (
                $dateCursor->lte(
                    $attendanceEnd
                )
            ) {

                if (
                    $dateCursor
                        ->isWeekday()
                ) {

                    $attendanceDates[] =
                        $dateCursor
                            ->copy();
                }


                $dateCursor
                    ->addDay();
            }


            $attendanceBuffer = [];

            $attendanceRecordsCreated = 0;

            $dailyPresenceCount = 0;


            foreach (
                $attendanceDates
                as $attendanceDate
            ) {

                foreach (
                    $students
                    as $student
                ) {

                    /*
                     * 93% de probabilidad de presencia.
                     */
                    $isPresent =
                        $faker
                            ->numberBetween(
                                1,
                                100
                            )
                        <=
                        93;


                    if (!$isPresent) {
                        continue;
                    }


                    $dailyPresenceCount++;


                    /*
                     * Primer dispositivo aleatorio.
                     */
                    $firstDevice =
                        $devices[
                            $faker
                                ->numberBetween(
                                    0,
                                    $devices
                                        ->count() - 1
                                )
                        ];


                    /*
                     * PRIMER MARCAJE DEL DÍA.
                     */
                    $firstMark =
                        $attendanceDate
                            ->copy()
                            ->setTime(
                                6,
                                40,
                                0
                            )
                            ->addMinutes(
                                $faker
                                    ->numberBetween(
                                        0,
                                        45
                                    )
                            )
                            ->addSeconds(
                                $faker
                                    ->numberBetween(
                                        0,
                                        59
                                    )
                            );


                    $attendanceBuffer[] =
                        $this->attendanceRow(
                            schoolId:
                                $school->id,

                            deviceId:
                                $firstDevice->id,

                            studentId:
                                $student->id,

                            periodId:
                                $periodA->id,

                            registeredAt:
                                $firstMark,

                            sequence:
                                1
                        );


                    $attendanceRecordsCreated++;


                    /*
                     * SEGUNDO MARCAJE.
                     */
                    $hasSecondMark =
                        $faker
                            ->numberBetween(
                                1,
                                100
                            )
                        <=
                        32;


                    if ($hasSecondMark) {

                        $secondDevice =
                            $devices[
                                $faker
                                    ->numberBetween(
                                        0,
                                        $devices
                                            ->count() - 1
                                    )
                            ];


                        $secondMark =
                            $attendanceDate
                                ->copy()
                                ->setTime(
                                    11,
                                    30,
                                    0
                                )
                                ->addMinutes(
                                    $faker
                                        ->numberBetween(
                                            0,
                                            210
                                        )
                                )
                                ->addSeconds(
                                    $faker
                                        ->numberBetween(
                                            0,
                                            59
                                        )
                                );


                        $attendanceBuffer[] =
                            $this->attendanceRow(
                                schoolId:
                                    $school->id,

                                deviceId:
                                    $secondDevice->id,

                                studentId:
                                    $student->id,

                                periodId:
                                    $periodA->id,

                                registeredAt:
                                    $secondMark,

                                sequence:
                                    2
                            );


                        $attendanceRecordsCreated++;
                    }


                    /*
                     * TERCER MARCAJE.
                     */
                    $hasThirdMark =
                        $hasSecondMark &&
                        (
                            $faker
                                ->numberBetween(
                                    1,
                                    100
                                )
                            <=
                            8
                        );


                    if ($hasThirdMark) {

                        $thirdDevice =
                            $devices[
                                $faker
                                    ->numberBetween(
                                        0,
                                        $devices
                                            ->count() - 1
                                    )
                            ];


                        $thirdMark =
                            $attendanceDate
                                ->copy()
                                ->setTime(
                                    14,
                                    30,
                                    0
                                )
                                ->addMinutes(
                                    $faker
                                        ->numberBetween(
                                            0,
                                            120
                                        )
                                )
                                ->addSeconds(
                                    $faker
                                        ->numberBetween(
                                            0,
                                            59
                                        )
                                );


                        $attendanceBuffer[] =
                            $this->attendanceRow(
                                schoolId:
                                    $school->id,

                                deviceId:
                                    $thirdDevice->id,

                                studentId:
                                    $student->id,

                                periodId:
                                    $periodA->id,

                                registeredAt:
                                    $thirdMark,

                                sequence:
                                    3
                            );


                        $attendanceRecordsCreated++;
                    }


                    /*
                     * Insertamos por bloques para hacer
                     * la prueba más eficiente.
                     */
                    if (
                        count(
                            $attendanceBuffer
                        )
                        >=
                        1000
                    ) {

                        Attendance::query()
                            ->insert(
                                $attendanceBuffer
                            );


                        $attendanceBuffer = [];
                    }
                }
            }


            /*
             * Insertamos el último bloque.
             */
            if (
                !empty(
                    $attendanceBuffer
                )
            ) {

                Attendance::query()
                    ->insert(
                        $attendanceBuffer
                    );
            }


            /*
             * Reflejamos actividad reciente histórica
             * de cada dispositivo.
             */
            foreach (
                $devices
                as $device
            ) {

                $lastDeviceAttendance =
                    Attendance::query()
                        ->where(
                            'device_id',
                            $device->id
                        )
                        ->orderByDesc(
                            'registered_at'
                        )
                        ->first();


                if (
                    $lastDeviceAttendance
                ) {

                    $device->forceFill([
                        'last_seen_at' =>
                            $lastDeviceAttendance
                                ->registered_at,

                        'ip_address' =>
                            '192.168.1.' .
                            $faker
                                ->numberBetween(
                                    20,
                                    80
                                ),
                    ])->save();
                }
            }


            /*
             * =====================================================
             * VALIDACIONES DEL ESCENARIO
             * =====================================================
             */

            $expectedStudents =
                count($sourceGrades) *
                count($letters) *
                $studentsPerGroup;


            $createdStudents =
                Student::query()
                    ->where(
                        'school_id',
                        $school->id
                    )
                    ->count();


            if (
                $createdStudents !==
                $expectedStudents
            ) {

                throw new RuntimeException(
                    'La cantidad de alumnos generados no coincide. ' .
                    "Esperados: {$expectedStudents}. " .
                    "Generados: {$createdStudents}."
                );
            }


            $createdEnrollments =
                Enrollment::query()
                    ->where(
                        'school_id',
                        $school->id
                    )
                    ->where(
                        'academic_period_id',
                        $periodA->id
                    )
                    ->count();


            if (
                $createdEnrollments !==
                $expectedStudents
            ) {

                throw new RuntimeException(
                    'La cantidad de inscripciones no coincide. ' .
                    "Esperadas: {$expectedStudents}. " .
                    "Generadas: {$createdEnrollments}."
                );
            }


            /*
             * =====================================================
             * VALIDAR NOMBRES DUPLICADOS
             * =====================================================
             */

            $duplicatedNames =
                Student::query()
                    ->select(
                        'full_name',
                        DB::raw(
                            'COUNT(*) as total'
                        )
                    )
                    ->where(
                        'school_id',
                        $school->id
                    )
                    ->groupBy(
                        'full_name'
                    )
                    ->havingRaw(
                        'COUNT(*) > 1'
                    )
                    ->count();


            if ($duplicatedNames > 0) {

                throw new RuntimeException(
                    'Se detectaron nombres de alumnos duplicados.'
                );
            }


            /*
             * =====================================================
             * VALIDAR 30 ALUMNOS POR GRUPO
             * =====================================================
             */

            foreach (
                $sourceGrades
                as $grade
            ) {

                foreach (
                    $letters
                    as $letter
                ) {

                    $groupName =
                        $grade .
                        $letter;


                    $group =
                        $groups[
                            $groupName
                        ];


                    $groupStudents =
                        Enrollment::query()
                            ->where(
                                'school_id',
                                $school->id
                            )
                            ->where(
                                'academic_period_id',
                                $periodA->id
                            )
                            ->where(
                                'group_id',
                                $group->id
                            )
                            ->where(
                                'status',
                                'active'
                            )
                            ->count();


                    if (
                        $groupStudents !==
                        $studentsPerGroup
                    ) {

                        throw new RuntimeException(
                            "El grupo {$groupName} " .
                            "debería tener " .
                            "{$studentsPerGroup} alumnos, " .
                            "pero tiene {$groupStudents}."
                        );
                    }
                }
            }


            /*
             * =====================================================
             * MAPEO ESPERADO PARA PROMOCIÓN
             * =====================================================
             *
             * El sistema deberá permitir:
             *
             * 1A -> 2A
             * 1B -> 2B
             * ...
             * 1J -> 2J
             *
             * 3A -> 4A
             * ...
             * 3J -> 4J
             *
             * 5A -> 6A
             * ...
             * 5J -> 6J
             *
             * Periodo B inicialmente queda SIN
             * inscripciones.
             */


            /*
             * Evitamos warnings por variable
             * intencionalmente creada para el
             * escenario siguiente.
             */

            unset(
                $periodB,
                $destinationGrades
            );
        });


        /*
         * =====================================================
         * INFORMACIÓN EN CONSOLA
         * =====================================================
         */

        $this->command?->newLine();


        $this->command?->info(
            '=============================================='
        );

        $this->command?->info(
            ' ESCENARIO SCHOOLBIO CREADO CORRECTAMENTE'
        );

        $this->command?->info(
            '=============================================='
        );


        $this->command?->newLine();


        $this->command?->info(
            'Escuela: Preparatoria Demo SchoolBio'
        );


        $this->command?->info(
            'Periodo actual: Agosto - Diciembre 2026'
        );


        $this->command?->info(
            'Periodo próximo: Enero - Junio 2027'
        );


        $this->command?->newLine();


        $this->command?->info(
            'GRUPOS DEL PERIODO ACTUAL'
        );

        $this->command?->line(
            '1A - 1J = 300 alumnos'
        );

        $this->command?->line(
            '3A - 3J = 300 alumnos'
        );

        $this->command?->line(
            '5A - 5J = 300 alumnos'
        );


        $this->command?->newLine();


        $this->command?->info(
            'TOTAL: 900 alumnos'
        );

        $this->command?->info(
            'TOTAL: 30 grupos con alumnos'
        );

        $this->command?->info(
            'TOTAL: 60 grupos en catálogo'
        );


        $this->command?->newLine();


        $this->command?->info(
            'ASISTENCIAS GENERADAS'
        );


        $this->command?->line(
            'Días hábiles simulados: ' .
            count(
                $attendanceDates
            )
        );


        $this->command?->line(
            'Presencias alumno/día: ' .
            number_format(
                $dailyPresenceCount
            )
        );


        $this->command?->line(
            'Marcajes biométricos creados: ' .
            number_format(
                $attendanceRecordsCreated
            )
        );


        $this->command?->line(
            'Dispositivos de prueba: ' .
            $devicesCountForConsole
        );


        $this->command?->newLine();


        $this->command?->info(
            'PROMOCIÓN ESPERADA'
        );

        $this->command?->line(
            '1A-1J -> 2A-2J'
        );

        $this->command?->line(
            '3A-3J -> 4A-4J'
        );

        $this->command?->line(
            '5A-5J -> 6A-6J'
        );


        $this->command?->newLine();


        $this->command?->info(
            'Los 900 nombres fueron verificados como únicos.'
        );


        $this->command?->newLine();
    }

    /*
     * =========================================================
     * CONSTRUIR FILA DE ASISTENCIA
     * =========================================================
     *
     * Como se usa insert() masivo, created_at y updated_at
     * se agregan manualmente.
     */
    private function attendanceRow(
        int $schoolId,
        int $deviceId,
        int $studentId,
        int $periodId,
        Carbon $registeredAt,
        int $sequence
    ): array {
        $now =
            now();


        return [
            'school_id' =>
                $schoolId,

            'device_id' =>
                $deviceId,

            'student_id' =>
                $studentId,

            'academic_period_id' =>
                $periodId,

            'client_event_id' =>
                'SEED-' .
                $studentId .
                '-' .
                $registeredAt
                    ->format(
                        'YmdHis'
                    ) .
                '-' .
                $sequence .
                '-' .
                Str::lower(
                    Str::random(8)
                ),

            'type' =>
                'entry',

            'registered_at' =>
                $registeredAt,

            'far_achieved' =>
                null,

            'created_at' =>
                $now,

            'updated_at' =>
                $now,
        ];
    }

}