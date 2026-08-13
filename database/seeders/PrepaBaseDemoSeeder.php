<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\Device;
use App\Models\Group;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class PrepaBaseDemoSeeder extends Seeder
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

        $devicesCountForConsole = 0;

        DB::transaction(function () use (
            &$devicesCountForConsole
        ) {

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
                    ]);


            /*
             * =====================================================
             * PERIODOS ACADÉMICOS
             * =====================================================
             *
             * Periodo actual:
             * Agosto - Diciembre 2026
             *
             * Periodo próximo:
             * Enero - Junio 2027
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

                        'status' =>
                            AcademicPeriod::
                                STATUS_ACTIVE,

                        'closed_at' =>
                            null,

                        'closed_by' =>
                            null,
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


            foreach (
                $deviceDefinitions
                as $deviceDefinition
            ) {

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
                    ]);
            }


            $devicesCountForConsole =
                count(
                    $deviceDefinitions
                );


            /*
             * =====================================================
             * GRUPOS
             * =====================================================
             *
             * Se crea el catálogo completo:
             *
             * 1A ... 1J
             * 2A ... 2J
             * 3A ... 3J
             * 4A ... 4J
             * 5A ... 5J
             * 6A ... 6J
             *
             * Total:
             * 60 grupos.
             *
             * Los alumnos NO se crean aquí.
             * Serán cargados mediante la importación CSV.
             */

            $letters =
                range(
                    'A',
                    'J'
                );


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
             * VALIDACIONES
             * =====================================================
             */

            $groupsCount =
                Group::query()
                    ->where(
                        'school_id',
                        $school->id
                    )
                    ->count();


            if ($groupsCount !== 60) {

                throw new RuntimeException(
                    'La cantidad de grupos creados ' .
                    'no coincide. Esperados: 60. ' .
                    "Generados: {$groupsCount}."
                );
            }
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
            ' BASE DE SCHOOLBIO CREADA CORRECTAMENTE'
        );

        $this->command?->info(
            '=============================================='
        );


        $this->command?->newLine();


        $this->command?->info(
            'Escuela: Preparatoria Demo SchoolBio'
        );


        $this->command?->line(
            'Código: PREPA-DEMO'
        );


        $this->command?->newLine();


        $this->command?->info(
            'PERIODOS ACADÉMICOS'
        );


        $this->command?->line(
            'Actual: Agosto - Diciembre 2026'
        );

        $this->command?->line(
            'Próximo: Enero - Junio 2027'
        );


        $this->command?->newLine();


        $this->command?->info(
            'CATÁLOGO DE GRUPOS'
        );


        $this->command?->line(
            '1A - 1J'
        );

        $this->command?->line(
            '2A - 2J'
        );

        $this->command?->line(
            '3A - 3J'
        );

        $this->command?->line(
            '4A - 4J'
        );

        $this->command?->line(
            '5A - 5J'
        );

        $this->command?->line(
            '6A - 6J'
        );


        $this->command?->info(
            'TOTAL: 60 grupos'
        );


        $this->command?->newLine();


        $this->command?->info(
            'DISPOSITIVOS'
        );


        $this->command?->line(
            'Dispositivos creados: ' .
            $devicesCountForConsole
        );


        $this->command?->newLine();


        $this->command?->info(
            'ALUMNOS'
        );


        $this->command?->line(
            'No se generaron alumnos.'
        );

        $this->command?->line(
            'Los alumnos deberán cargarse mediante CSV.'
        );


        $this->command?->newLine();
    }
}