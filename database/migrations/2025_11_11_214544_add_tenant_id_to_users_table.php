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
        Schema::table('users', function (Blueprint $table) {
            // Creamos la "llave" que conecta al usuario con su negocio
            $table->foreignId('tenant_id')
                  ->nullable() // Dejamos que sea nulo por ahora
                  ->constrained('tenants') // Se conecta a la tabla 'tenants'
                  ->onDelete('set null'); // Si se borra el negocio, el usuario queda "sin negocio"
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropColumn('tenant_id');
        });
    }
};
