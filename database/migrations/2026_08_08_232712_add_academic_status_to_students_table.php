<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {

            $table->string(
                'academic_status',
                30
            )
                ->default('active')
                ->after('active');

            $table->date(
                'graduation_date'
            )
                ->nullable()
                ->after('academic_status');

            $table->date(
                'inactive_date'
            )
                ->nullable()
                ->after('graduation_date');

            $table->string(
                'inactive_reason',
                255
            )
                ->nullable()
                ->after('inactive_date');

            $table->index([
                'school_id',
                'academic_status',
            ]);

        });

        /*
         * Los alumnos existentes ya estaban activos,
         * así que explícitamente quedan con estado
         * académico activo.
         */
        \DB::table('students')
            ->where('active', true)
            ->update([
                'academic_status' => 'active',
            ]);
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {

            $table->dropIndex([
                'school_id',
                'academic_status',
            ]);

            $table->dropColumn([
                'academic_status',
                'graduation_date',
                'inactive_date',
                'inactive_reason',
            ]);

        });
    }
};