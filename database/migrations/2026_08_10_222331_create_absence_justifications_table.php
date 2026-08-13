<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'absence_justifications',
            function (Blueprint $table) {

                $table->id();

                $table->foreignId(
                    'school_id'
                )
                    ->constrained()
                    ->cascadeOnDelete();

                $table->foreignId(
                    'student_id'
                )
                    ->constrained()
                    ->cascadeOnDelete();

                $table->foreignId(
                    'academic_period_id'
                )
                    ->constrained()
                    ->cascadeOnDelete();

                $table->date(
                    'absence_date'
                );

                $table->string(
                    'type',
                    40
                )
                    ->default('other');

                $table->string(
                    'reason',
                    255
                );

                $table->text(
                    'notes'
                )
                    ->nullable();

                $table->timestamp(
                    'justified_at'
                )
                    ->nullable();

                $table->timestamps();

                $table->unique(
                    [
                        'student_id',
                        'academic_period_id',
                        'absence_date',
                    ],
                    'absence_just_student_period_date_unique'
                );

                $table->index(
                    [
                        'school_id',
                        'academic_period_id',
                    ],
                    'absence_just_school_period_idx'
                );
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'absence_justifications'
        );
    }
};