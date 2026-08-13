<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'promotion_group_results',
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
                 * Regla general:
                 *
                 * promote
                 * keep
                 * graduate
                 * skip
                 */
                $table->string(
                    'action',
                    30
                );

                /*
                 * pending
                 * partial
                 * completed
                 */
                $table->string(
                    'status',
                    30
                )->default('pending');

                $table->unsignedInteger(
                    'total_students'
                )->default(0);

                $table->unsignedInteger(
                    'resolved_students'
                )->default(0);

                $table->unsignedInteger(
                    'pending_students'
                )->default(0);

                $table->timestamps();

                $table->unique([
                    'promotion_run_id',
                    'source_group_id',
                ]);
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'promotion_group_results'
        );
    }
};