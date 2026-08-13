<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'school_settings',
            function (Blueprint $table) {

                $table->id();

                $table->foreignId(
                    'school_id'
                )
                    ->constrained()
                    ->cascadeOnDelete();

                $table->string(
                    'timezone',
                    60
                )
                    ->default(
                        'America/Mexico_City'
                    );

                $table->time(
                    'entry_time'
                )
                    ->nullable();

                $table->unsignedSmallInteger(
                    'late_tolerance_minutes'
                )
                    ->default(10);

                $table->decimal(
                    'minimum_attendance_percentage',
                    5,
                    2
                )
                    ->default(80);

                $table->unsignedSmallInteger(
                    'device_offline_minutes'
                )
                    ->default(15);

                $table->string(
                    'daily_attendance_rule',
                    30
                )
                    ->default(
                        'first_mark'
                    );

                $table->boolean(
                    'keep_all_biometric_records'
                )
                    ->default(true);

                $table->timestamps();

                $table->unique(
                    'school_id',
                    'school_setting_unique'
                );
            }
        );
    }


    public function down(): void
    {
        Schema::dropIfExists(
            'school_settings'
        );
    }
};