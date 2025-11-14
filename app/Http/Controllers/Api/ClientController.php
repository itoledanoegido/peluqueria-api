<?php

namespace App\Http\Controllers\Api;

use App\Models\Client;
use Illuminate\Http\Request; // ¡Asegúrate de que Request está importado!
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    /**
     * Muestra una lista de clientes.
     * ¡ACTUALIZADO! Ahora filtra si recibe un ?search=...
     */
    public function index(Request $request) // <-- Añadimos Request
    {
        $tenantId = Auth::user()->tenant_id;

        // Empezamos la consulta
        $query = Client::where('tenant_id', $tenantId);

        // --- ¡NUEVA LÓGICA DE BÚSQUEDA! ---
        if ($request->has('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('phone', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }
        // ---------------------------------

        $clients = $query->get();
        return response()->json($clients);
    }

    /**
     * Guarda un NUEVO cliente
     */
    public function store(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255',
            'phone' => 'nullable|string|max:20',
            'fiscal_name' => 'nullable|string|max:255',
            'fiscal_number' => 'nullable|string|max:50',
            'fiscal_address' => 'nullable|string|max:255',
        ]);

        $client = Client::create($validatedData + ['tenant_id' => $tenantId]);
        return response()->json($client, 201);
    }

    /**
     * Muestra UN cliente específico.
     */
    public function show(Client $client)
    {
        if ($client->tenant_id !== Auth::user()->tenant_id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        return response()->json($client);
    }

    /**
     * Actualiza UN cliente específico.
     */
    public function update(Request $request, Client $client)
    {
        if ($client->tenant_id !== Auth::user()->tenant_id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255',
            'phone' => 'nullable|string|max:20',
            'fiscal_name' => 'nullable|string|max:255',
            'fiscal_number' => 'nullable|string|max:50',
            'fiscal_address' => 'nullable|string|max:255',
        ]);

        $client->update($validatedData);
        return response()->json($client);
    }

    /**
     * Borra UN cliente específico.
     */
    public function destroy(Client $client)
    {
        if ($client->tenant_id !== Auth::user()->tenant_id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        $client->delete();
        return response()->json(null, 204);
    }
}
