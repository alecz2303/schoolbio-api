<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();

            $table->foreignId('school_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('enrollment', 50);

            $table->string('full_name', 180);

            $table->boolean('active')
                ->default(true);

            $table->timestamps();

            $table->unique([
                'school_id',
                'enrollment',
            ]);

            $table->index([
                'school_id',
                'active',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};