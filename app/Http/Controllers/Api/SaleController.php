<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // ¡Importante para las Transacciones!
use App\Models\Appointment;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Jobs\ProcessFacturaDirectaInvoice;
// (Próximamente importaremos el Job de FacturaDirecta)
// use App\Jobs\ProcessFacturaDirectaInvoice;

class SaleController extends Controller
{
    /**
     * Crea una nueva Venta (Ticket) a partir de una Cita.
     * Esta es la lógica principal del TPV.
     */
    public function store(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        // 1. Validamos la entrada (el ID de la cita y el método de pago)
        $validatedData = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'payment_method' => 'required|string|in:cash,card,other', // 'cash' (efectivo), 'card' (tarjeta)
        ]);

        try {
            // 2. Usamos una "transacción"
            // Si algo falla aquí dentro (ej. al guardar las líneas), se deshace todo.
            $sale = DB::transaction(function () use ($validatedData, $tenantId) {

                // 3. Cargamos la cita y sus relaciones
                $appointment = Appointment::with(['client', 'employee', 'services'])
                    ->where('id', $validatedData['appointment_id'])
                    ->where('tenant_id', $tenantId)
                    ->firstOrFail();

                // 4. Calculamos el total
                $total = 0;
                foreach ($appointment->services as $service) {
                    $total += $service->price;
                }

                // 5. Creamos el "Ticket" (Sale)
                $sale = Sale::create([
                    'tenant_id' => $tenantId,
                    'client_id' => $appointment->client_id,
                    'employee_id' => $appointment->employee_id,
                    'appointment_id' => $appointment->id,
                    'total_amount' => $total,
                    'payment_method' => $validatedData['payment_method'],
                    'status' => 'pending', // "Pendiente" de enviar a FacturaDirecta
                ]);

                // 6. Creamos las "Líneas" (SaleItem)
                foreach ($appointment->services as $service) {
                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'description' => "Servicio: " . $service->name,
                        'quantity' => 1,
                        'unit_price' => $service->price, // (El precio que tiene ahora)
                        'tax_percent' => 21.00, // (Hardcodeado por ahora, luego lo haremos configurable)
                        'total_line' => $service->price,
                    ]);
                }

                // 7. Marcamos la cita como "Completada"
                $appointment->status = 'completed';
                $appointment->save();

                return $sale; // Devolvemos la venta creada
            });

            // 8. (FUTURO) Ponemos el trabajo en la cola
            ProcessFacturaDirectaInvoice::dispatch($sale);

            // 9. Devolvemos la venta creada
            return response()->json($sale->load('items'), 201); // 201 = Creado

        } catch (\Exception $e) {
            // Si algo en la transacción falló
            return response()->json(['message' => 'Error al crear la venta.', 'error' => $e->getMessage()], 500);
        }
    }
}
