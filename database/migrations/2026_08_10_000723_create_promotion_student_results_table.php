<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'promotion_student_results',
            function (Blueprint $table) {

                $table->id();

                $table->foreignId(
                    'promotion_run_id'
                )
                    ->constrained(
                        'promotion_runs'
                    )
                    ->cascadeOnDelete();

                $table->foreignId(
                    'promotion_group_result_id'
                )
                    ->constrained(
                        'promotion_group_results'
                    )
                    ->cascadeOnDelete();

                $table->foreignId(
                    'student_id'
                )
                    ->constrained()
                    ->cascadeOnDelete();

                $table->foreignId(
                    'source_group_id'
                )
                    ->constrained('groups')
                    ->cascadeOnDelete();

                $table->foreignId(
                    'destination_group_id'
                )
                    ->nullable()
                    ->constrained('groups')
                    ->nullOnDelete();

                /*
                 * pending
                 * promoted
                 * kept
                 * graduated
                 * temporary_leave
                 * withdrawn
                 * skipped
                 */
                $table->string(
                    'resolution',
                    30
                )->default('pending');

                /*
                 * Si el alumno fue una excepción
                 * respecto a la regla general.
                 */
                $table->boolean(
                    'is_exception'
                )->default(false);

                $table->string(
                    'reason',
                    255
                )->nullable();

                $table->timestamp(
                    'processed_at'
                )->nullable();

                $table->timestamps();

                $table->unique(
                    [
                        'promotion_run_id',
                        'student_id',
                    ],
                    'promotion_student_run_student_unique'
                );

                $table->index(
                    [
                        'promotion_group_result_id',
                        'resolution',
                    ],
                    'promo_student_group_resolution_idx'
                );
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'promotion_student_results'
        );
    }
};