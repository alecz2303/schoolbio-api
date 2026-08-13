<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'promotion_runs',
            function (Blueprint $table) {

                $table->id();

                $table->foreignId('school_id')
                    ->constrained()
                    ->cascadeOnDelete();

                $table->foreignId(
                    'source_period_id'
                )
                    ->constrained(
                        'academic_periods'
                    )
                    ->cascadeOnDelete();

                $table->foreignId(
                    'destination_period_id'
                )
                    ->constrained(
                        'academic_periods'
                    )
                    ->cascadeOnDelete();

                $table->string(
                    'status',
                    30
                )->default('processing');

                $table->unsignedInteger(
                    'total_students'
                )->default(0);

                $table->unsignedInteger(
                    'resolved_students'
                )->default(0);

                $table->unsignedInteger(
                    'pending_students'
                )->default(0);

                $table->timestamp(
                    'executed_at'
                )->nullable();

                $table->timestamps();

                $table->index(
                    [
                        'school_id',
                        'source_period_id',
                        'destination_period_id',
                    ],
                    'promotion_run_periods_idx'
                );
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'promotion_runs'
        );
    }
};