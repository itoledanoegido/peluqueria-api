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
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();

        // --- LAS LLAVES DE CONEXIÓN ---
        $table->foreignId('tenant_id')   // A qué negocio pertenece
              ->constrained('tenants')
              ->onDelete('cascade');

        $table->foreignId('client_id')   // Para qué cliente es
              ->constrained('clients')
              ->onDelete('cascade');

        $table->foreignId('employee_id') // Qué empleado la atiende
              ->constrained('employees')
              ->onDelete('cascade');

        $table->foreignId('service_id')  // Qué servicio se realiza
              ->constrained('services')
              ->onDelete('cascade');

        // --- EL HORARIO ---
        $table->dateTime('start_time'); // Cuándo empieza
        $table->dateTime('end_time');   // Cuándo termina

        // --- INFO ADICIONAL ---
        $table->text('notes')->nullable(); // Notas (ej. "alergia a...")

        // Estado de la cita (vital para el TPV)
        $table->string('status')->default('booked'); // booked | completed | cancelled

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
