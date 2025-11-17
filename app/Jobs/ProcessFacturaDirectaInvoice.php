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

    public function __construct(Sale $sale)
    {
        $this->saleId = $sale->id;
    }

    public function handle(): void
    {
        $sale = Sale::with(['tenant', 'client', 'items'])->findOrFail($this->saleId);
        $apiKey = config('app.facturadirecta_api_key');

        // --- ¡LA GRAN CORRECCIÓN! ---

        // 1. Usamos tu idCompany (la v3)
        $idCompany = 'com_sandbox_3_b5a75550-0664-4eef-85fe-ba48e6d28074';

        // 2. Construimos la URL EXACTA que te dio el soporte
        $apiUrl = "https://app.facturadirecta.com/api/{$idCompany}/invoices";

        // --------------------------------

        $lines = [];
        foreach ($sale->items as $item) {
            $lines[] = [
                'concept' => $item->description,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'taxes' => [['name' => 'IVA', 'percent' => $item->tax_percent]]
            ];
        }

        $payload = [
            'document_type' => 'simplified_invoice',
            'client' => [
                'name' => $sale->client->name,
                'fiscal_number' => $sale->client->fiscal_number,
                'fiscal_address' => $sale->client->fiscal_address,
            ],
            'lines' => $lines,
            'payment_method' => $sale->payment_method,
        ];

        try {
            $response = Http::withoutVerifying()
                            ->withHeaders([
                                'facturadirecta-api-key' => $apiKey,
                                'Content-Type' => 'application/json',
                                'Accept' => 'application/json',
                            ])->post($apiUrl, $payload);

            if ($response->successful()) {
                Sale::where('id', $this->saleId)->update([
                    'status' => 'completed',
                    'facturadirecta_id' => $response->json()['id']
                ]);
            } else {
                Sale::where('id', $this->saleId)->update([
                    'status' => 'failed',
                    'facturadirecta_error' => $response->body()
                ]);
            }

        } catch (Throwable $e) {
            Sale::where('id', $this->saleId)->update([
                'status' => 'failed',
                'facturadirecta_error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
}
