<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('employees', function (Blueprint $table) {
        $table->id();

        // La "llave" que conecta al empleado con su negocio
        $table->foreignId('tenant_id')
              ->constrained('tenants') // Se conecta a la tabla 'tenants'
              ->onDelete('cascade'); // Si se borra el negocio, se borran sus empleados

        $table->string('name'); // ej. "Ana García"
        $table->string('email')->nullable();
        $table->string('phone')->nullable();
        // (Más adelante añadiremos su 'horario', pero para el MVP no)

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
