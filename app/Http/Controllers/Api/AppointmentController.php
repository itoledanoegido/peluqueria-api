<?php

namespace App\Http\Controllers\Api;

use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    /**
     * Muestra una lista de citas.
     * ¡ACTUALIZADO! Con la lógica de fechas correcta.
     */
    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        $query = Appointment::where('tenant_id', $tenantId)
                    ->with(['client:id,name,phone', 'employee:id,name', 'services:id,name,duration_minutes']);

        // --- ¡LÓGICA DE FILTRADO DE FECHAS CORREGIDA! ---
        // Buscamos citas que "choquen" con la ventana de tiempo.
        // (La cita empieza ANTES de que la ventana TERMINE)
        // Y (La cita termina DESPUÉS de que la ventana EMPIECE)
        if ($request->has('start') && $request->has('end')) {
            $query->where('start_time', '<', $request->end)
                  ->where('end_time', '>', $request->start);
        }
        // -----------------------------------------------

        // --- Lógica de Empleado (Esta ya estaba bien) ---
        if ($request->has('employee_id') && $request->employee_id != 'all') {
            $query->where('employee_id', $request->employee_id);
        }

        $appointments = $query->get();

        return response()->json($appointments);
    }

    /**
     * Guarda una NUEVA cita.
     */
    public function store(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        $validatedData = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'employee_id' => 'required|exists:employees,id',
            'service_ids' => 'required|array',
            'service_ids.*' => 'required|exists:services,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'notes' => 'nullable|string',
            'status' => 'nullable|string|in:booked,completed,cancelled',
        ]);

        // 1. Creamos la cita
        $appointment = Appointment::create([
            'tenant_id' => $tenantId,
            'client_id' => $validatedData['client_id'],
            'employee_id' => $validatedData['employee_id'],
            'start_time' => $validatedData['start_time'],
            'end_time' => $validatedData['end_time'],
            'notes' => $validatedData['notes'] ?? null,
            'status' => $validatedData['status'] ?? 'booked',
        ]);

        // 2. Conectamos todos los servicios
        $appointment->services()->attach($validatedData['service_ids']);

        // 3. Devolvemos la cita creada
        $appointment->load(['client:id,name,phone', 'employee:id,name', 'services:id,name,duration_minutes']);

        return response()->json($appointment, 201);
    }

    /**
     * Muestra UNA cita específica.
     */
    public function show(Appointment $appointment)
    {
        if ($appointment->tenant_id !== Auth::user()->tenant_id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        $appointment->load(['client:id,name,phone', 'employee:id,name', 'services:id,name,duration_minutes']);
        return response()->json($appointment);
    }

    /**
     * Actualiza UNA cita específica.
     */
    public function update(Request $request, Appointment $appointment)
    {
        if ($appointment->tenant_id !== Auth::user()->tenant_id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $validatedData = $request->validate([
            'client_id' => 'sometimes|required|exists:clients,id',
            'employee_id' => 'sometimes|required|exists:employees,id',
            'service_ids' => 'sometimes|required|array',
            'service_ids.*' => 'required|exists:services,id',
            'start_time' => 'sometimes|required|date',
            'end_time' => 'sometimes|required|date|after:start_time',
            'notes' => 'nullable|string',
            'status' => 'sometimes|required|string|in:booked,completed,cancelled',
        ]);

        // 1. Actualizamos los datos principales
        $appointment->update($validatedData);

        // 2. Sincronizamos los servicios
        if ($request->has('service_ids')) {
            $appointment->services()->sync($validatedData['service_ids']);
        }

        // 3. Devolvemos la cita actualizada
        $appointment->load(['client:id,name,phone', 'employee:id,name', 'services:id,name,duration_minutes']);
        return response()->json($appointment);
    }

    /**
     * Borra UNA cita específica.
     */
    public function destroy(Appointment $appointment)
    {
        if ($appointment->tenant_id !== Auth::user()->tenant_id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        $appointment->delete();
        return response()->json(null, 204);
    }
}
