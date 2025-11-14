<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use App\Models\Sale;
use Throwable;

class ProcessFacturaDirectaInvoice implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $saleId;

    /**
     * Create a new job instance.
     */
    public function __construct(Sale $sale)
    {
        $this->saleId = $sale->id;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // 1. Cargamos la venta FRESCA desde la BBDD
        $sale = Sale::with(['tenant', 'client', 'items'])->findOrFail($this->saleId);

        // 2. Obtenemos la API Key y la URL
        $apiKey = config('app.facturadirecta_api_key');

        // --- ¡URL CORREGIDA (basada en la documentación)! ---
        // (Si te dan otra, la cambiamos aquí)
        $apiUrl = 'https://api.sandbox.facturadirecta.com/api/v1/invoices.json';

        // 3. "Traducimos" nuestra Venta al formato que FacturaDirecta espera
        $lines = [];
        foreach ($sale->items as $item) {
            $lines[] = [
                'concept' => $item->description,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price, // Precio sin IVA
                'taxes' => [
                    ['name' => 'IVA', 'percent' => $item->tax_percent]
                ]
            ];
        }

        $payload = [
            'document_type' => 'simplified_invoice', // Ticket Verifactu
            'client' => [
                'name' => $sale->client->name,
                'fiscal_number' => $sale->client->fiscal_number,
                'fiscal_address' => $sale->client->fiscal_address,
            ],
            'lines' => $lines,
            'payment_method' => $sale->payment_method,
        ];

        try {
            // 4. ¡Llamamos a la API Externa!
            // --- ¡AUTENTICACIÓN CORREGIDA (basada en la documentación)! ---
            $response = Http::withHeaders([
                'Authorization' => 'Token token=' . $apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($apiUrl, $payload);

            // 5. Analizamos la respuesta
            if ($response->successful()) {
                // ¡ÉXITO!
                Sale::where('id', $this->saleId)->update([
                    'status' => 'completed',
                    'facturadirecta_id' => $response->json()['id']
                ]);
            } else {
                // Fallo (ej. 400, 401, 422)
                Sale::where('id', $this->saleId)->update([
                    'status' => 'failed',
                    'facturadirecta_error' => $response->body()
                ]);
            }

        } catch (Throwable $e) {
            // Fallo catastrófico
            Sale::where('id', $this->saleId)->update([
                'status' => 'failed',
                'facturadirecta_error' => $e->getMessage()
            ]);

            throw $e;
        }
    }
}
