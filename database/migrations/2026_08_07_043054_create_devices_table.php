<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('school_id')
                ->constrained('schools')
                ->cascadeOnDelete();

            $table->string('name', 150);

            $table->string('device_code', 100)
                ->unique();

            $table->string('token_hash', 64)
                ->nullable()
                ->unique();

            $table->boolean('active')
                ->default(true);

            $table->timestamp('last_seen_at')
                ->nullable();

            $table->string('app_version', 30)
                ->nullable();

            $table->string('ip_address', 45)
                ->nullable();

            $table->timestamps();

            $table->index([
                'school_id',
                'active',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};