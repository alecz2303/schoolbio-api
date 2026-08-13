<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table(
            'students',
            function (Blueprint $table) {

                /*
                 * =========================================
                 * IDENTIDAD
                 * =========================================
                 */

                $table->string(
                    'first_name',
                    100
                )
                    ->nullable()
                    ->after('enrollment');


                $table->string(
                    'paternal_last_name',
                    100
                )
                    ->nullable()
                    ->after('first_name');


                $table->string(
                    'maternal_last_name',
                    100
                )
                    ->nullable()
                    ->after('paternal_last_name');


                $table->string(
                    'curp',
                    18
                )
                    ->nullable()
                    ->after('full_name');


                $table->date(
                    'birth_date'
                )
                    ->nullable()
                    ->after('curp');


                $table->string(
                    'sex',
                    20
                )
                    ->nullable()
                    ->after('birth_date');


                /*
                 * =========================================
                 * CONTACTO
                 * =========================================
                 */

                $table->string(
                    'phone',
                    30
                )
                    ->nullable()
                    ->after('sex');


                $table->string(
                    'email',
                    150
                )
                    ->nullable()
                    ->after('phone');


                /*
                 * =========================================
                 * DOMICILIO
                 * =========================================
                 */

                $table->string(
                    'address_street',
                    150
                )
                    ->nullable();


                $table->string(
                    'address_number',
                    30
                )
                    ->nullable();


                $table->string(
                    'address_neighborhood',
                    120
                )
                    ->nullable();


                $table->string(
                    'address_city',
                    120
                )
                    ->nullable();


                $table->string(
                    'address_state',
                    120
                )
                    ->nullable();


                $table->string(
                    'postal_code',
                    10
                )
                    ->nullable();


                /*
                 * =========================================
                 * TUTOR / RESPONSABLE
                 * =========================================
                 */

                $table->string(
                    'guardian_name',
                    180
                )
                    ->nullable();


                $table->string(
                    'guardian_relationship',
                    80
                )
                    ->nullable();


                $table->string(
                    'guardian_phone',
                    30
                )
                    ->nullable();


                $table->string(
                    'guardian_email',
                    150
                )
                    ->nullable();
            }
        );
    }


    public function down(): void
    {
        Schema::table(
            'students',
            function (Blueprint $table) {

                $table->dropColumn([
                    'first_name',
                    'paternal_last_name',
                    'maternal_last_name',
                    'curp',
                    'birth_date',
                    'sex',
                    'phone',
                    'email',
                    'address_street',
                    'address_number',
                    'address_neighborhood',
                    'address_city',
                    'address_state',
                    'postal_code',
                    'guardian_name',
                    'guardian_relationship',
                    'guardian_phone',
                    'guardian_email',
                ]);
            }
        );
    }
};