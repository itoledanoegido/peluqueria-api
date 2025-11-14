<?php

namespace App\Http\Controllers\Api;

use App\Models\Service;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    /**
     * Muestra una lista de TODOS los servicios
     * del NEGOCIO del usuario logueado.
     */
    public function index()
    {
        $tenantId = Auth::user()->tenant_id;

        $services = Service::where('tenant_id', $tenantId)->get();

        return response()->json($services);
    }

    /**
     * Guarda un NUEVO servicio
     * para el NEGOCIO del usuario logueado.
     */
    public function store(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        // Validamos los datos
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
        ]);

        // Creamos el servicio y le asignamos el tenant_id
        $service = Service::create($validatedData + ['tenant_id' => $tenantId]);

        return response()->json($service, 201); // 201 = "Creado"
    }

    /**
     * Muestra UN servicio específico.
     */
    public function show(Service $service)
    {
        // Comprobación de seguridad:
        // ¿Este servicio pertenece al negocio del usuario?
        if ($service->tenant_id !== Auth::user()->tenant_id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        return response()->json($service);
    }

    /**
     * Actualiza UN servicio específico.
     */
    public function update(Request $request, Service $service)
    {
        // Comprobación de seguridad
        if ($service->tenant_id !== Auth::user()->tenant_id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        // Validamos los datos
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
        ]);

        // Actualizamos el servicio
        $service->update($validatedData);

        return response()->json($service);
    }

    /**
     * Borra UN servicio específico.
     */
    public function destroy(Service $service)
    {
        // Comprobación de seguridad
        if ($service->tenant_id !== Auth::user()->tenant_id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $service->delete();

        return response()->json(null, 204); // 204 = "Sin Contenido" (Éxito)
    }
}
