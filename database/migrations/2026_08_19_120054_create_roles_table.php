<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();

            $table->string(
                'name',
                100
            );

            $table->string(
                'code',
                100
            )->unique();

            $table->string(
                'description',
                255
            )->nullable();

            /*
             * Indica que es un rol reservado del sistema.
             *
             * Por ejemplo:
             * superadmin
             * school_admin
             * operator
             * viewer
             */
            $table->boolean(
                'system'
            )->default(false);

            $table->boolean(
                'active'
            )->default(true);

            $table->timestamps();

            $table->index(
                'active'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'roles'
        );
    }
};