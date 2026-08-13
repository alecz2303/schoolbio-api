<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'student_biometrics',
            function (Blueprint $table) {
                $table->id();

                $table->foreignId('school_id')
                    ->constrained('schools')
                    ->cascadeOnDelete();

                $table->foreignId('student_id')
                    ->constrained('students')
                    ->cascadeOnDelete();

                /*
                 * Template DigitalPersona cifrado con APP_KEY.
                 * Nunca almacenamos la imagen de la huella.
                 */
                $table->longText('template_encrypted');

                /*
                 * SHA-256 del template original.
                 * Sirve para saber si una terminal ya tiene
                 * exactamente la misma versión.
                 */
                $table->string(
                    'template_hash',
                    64
                );

                $table->string(
                    'format',
                    50
                )->default(
                    'digitalpersona'
                );

                $table->unsignedInteger(
                    'version'
                )->default(1);

                $table->foreignId(
                    'uploaded_by_device_id'
                )
                    ->nullable()
                    ->constrained('devices')
                    ->nullOnDelete();

                $table->timestamps();

                $table->unique(
                    'student_id',
                    'student_biometrics_student_unique'
                );

                $table->index(
                    [
                        'school_id',
                        'updated_at',
                    ],
                    'student_biometrics_school_updated_idx'
                );

                $table->index(
                    'template_hash',
                    'student_biometrics_hash_idx'
                );
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'student_biometrics'
        );
    }
};