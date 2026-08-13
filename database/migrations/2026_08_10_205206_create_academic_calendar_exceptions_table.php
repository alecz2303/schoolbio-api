<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'academic_calendar_exceptions',
            function (Blueprint $table) {

                $table->id();

                $table->foreignId(
                    'school_id'
                )->constrained()
                    ->cascadeOnDelete();

                $table->foreignId(
                    'academic_period_id'
                )->constrained()
                    ->cascadeOnDelete();

                $table->date('date');

                $table->string(
                    'type',
                    30
                );

                $table->string(
                    'name',
                    150
                );

                $table->text(
                    'notes'
                )->nullable();

                $table->timestamps();

                $table->unique(
                    [
                        'academic_period_id',
                        'date',
                    ],
                    'acad_cal_exception_date_unique'
                );
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'academic_calendar_exceptions'
        );
    }
};