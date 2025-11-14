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
    Schema::create('sales', function (Blueprint $table) {
        $table->id();

        // Conexiones
        $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
        $table->foreignId('client_id')->constrained('clients');
        $table->foreignId('employee_id')->constrained('employees');
        $table->foreignId('appointment_id')->nullable()->constrained('appointments')->onDelete('set null'); // De qué cita viene (si viene de una)

        // Datos del TPV
        $table->decimal('total_amount', 10, 2); // Total pagado
        $table->string('payment_method'); // ej. "card", "cash"

        // Datos de FacturaDirecta (para Verifactu)
        $table->string('status')->default('pending'); // pending | processing | completed | failed
        $table->string('facturadirecta_id')->nullable(); // El ID que nos devuelve FacturaDirecta
        $table->text('facturadirecta_error')->nullable(); // Si falla, guardamos el error

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
