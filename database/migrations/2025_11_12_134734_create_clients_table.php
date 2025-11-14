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
    Schema::create('clients', function (Blueprint $table) {
        $table->id();

        // La "llave" que conecta al cliente con su negocio
        $table->foreignId('tenant_id')
              ->constrained('tenants') // Se conecta a la tabla 'tenants'
              ->onDelete('cascade'); // Si se borra el negocio, se borran sus clientes

        // Datos de contacto
        $table->string('name'); // ej. "María López"
        $table->string('email')->nullable();
        $table->string('phone')->nullable();

        // Datos Fiscales (para Verifactu) - Opcionales
        $table->string('fiscal_name')->nullable(); // ej. "María López S.L."
        $table->string('fiscal_number')->nullable(); // ej. "12345678Z"
        $table->string('fiscal_address')->nullable(); // ej. "Calle Falsa 123"

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
