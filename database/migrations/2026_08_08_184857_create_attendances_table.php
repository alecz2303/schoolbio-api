<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('school_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('device_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('student_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('academic_period_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('client_event_id', 64);

            $table->string('type', 30)
                ->default('Entrada');

            $table->timestamp('registered_at');

            $table->integer('far_achieved')
                ->nullable();

            $table->timestamps();

            $table->unique([
                'device_id',
                'client_event_id',
            ]);

            $table->index([
                'school_id',
                'student_id',
                'registered_at',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};