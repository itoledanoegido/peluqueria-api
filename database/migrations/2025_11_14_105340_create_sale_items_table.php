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
    Schema::create('sale_items', function (Blueprint $table) {
        $table->id();

        // Conexión al "ticket" principal
        $table->foreignId('sale_id')->constrained('sales')->onDelete('cascade');

        // Hacemos una "copia" de los datos en el momento de la venta
        // (por si el precio del servicio cambia en el futuro)
        $table->string('description'); // ej. "Servicio: Corte Mujer" o "Producto: Champú X"
        $table->integer('quantity')->default(1);
        $table->decimal('unit_price', 10, 2); // Precio unitario (sin IVA)
        $table->decimal('tax_percent', 5, 2)->default(21.00); // El % de IVA
        $table->decimal('total_line', 10, 2); // Precio total de esta línea
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};
