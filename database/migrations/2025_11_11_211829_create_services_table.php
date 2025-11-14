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
    Schema::create('services', function (Blueprint $table) {
        $table->id();

        // La "llave" que conecta este servicio con su negocio
        $table->foreignId('tenant_id')
              ->constrained('tenants') // Se conecta a la tabla 'tenants'
              ->onDelete('cascade'); // Si se borra el negocio, se borran sus servicios

        $table->string('name'); // ej. "Corte Mujer"
        $table->text('description')->nullable(); // Descripción (opcional)
        $table->decimal('price', 8, 2); // Precio (ej. 123456.78)
        $table->integer('duration_minutes'); // ej. 45 (minutos)

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
