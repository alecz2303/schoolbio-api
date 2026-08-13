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
                 * PADRE
                 * =========================================
                 */

                $table->string(
                    'father_name',
                    180
                )
                    ->nullable()
                    ->after('postal_code');


                $table->string(
                    'father_phone',
                    30
                )
                    ->nullable()
                    ->after('father_name');


                $table->string(
                    'father_email',
                    150
                )
                    ->nullable()
                    ->after('father_phone');


                /*
                 * =========================================
                 * MADRE
                 * =========================================
                 */

                $table->string(
                    'mother_name',
                    180
                )
                    ->nullable()
                    ->after('father_email');


                $table->string(
                    'mother_phone',
                    30
                )
                    ->nullable()
                    ->after('mother_name');


                $table->string(
                    'mother_email',
                    150
                )
                    ->nullable()
                    ->after('mother_phone');
            }
        );
    }


    public function down(): void
    {
        Schema::table(
            'students',
            function (Blueprint $table) {

                $table->dropColumn([
                    'father_name',
                    'father_phone',
                    'father_email',

                    'mother_name',
                    'mother_phone',
                    'mother_email',
                ]);
            }
        );
    }
};