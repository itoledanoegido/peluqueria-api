<?php

namespace App\Http\Controllers\Api;

use App\Models\Employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    /**
     * Muestra una lista de TODOS los empleados
     * del NEGOCIO del usuario logueado.
     */
    public function index()
    {
        $tenantId = Auth::user()->tenant_id;
        $employees = Employee::where('tenant_id', $tenantId)->get();
        return response()->json($employees);
    }

    /**
     * Guarda un NUEVO empleado
     * para el NEGOCIO del usuario logueado.
     */
    public function store(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        // Validamos los datos
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        // Creamos el empleado y le asignamos el tenant_id
        $employee = Employee::create($validatedData + ['tenant_id' => $tenantId]);

        return response()->json($employee, 201); // 201 = "Creado"
    }

    /**
     * Muestra UN empleado específico.
     */
    public function show(Employee $employee)
    {
        // Comprobación de seguridad:
        if ($employee->tenant_id !== Auth::user()->tenant_id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        return response()->json($employee);
    }

    /**
     * Actualiza UN empleado específico.
     */
    public function update(Request $request, Employee $employee)
    {
        // Comprobación de seguridad
        if ($employee->tenant_id !== Auth::user()->tenant_id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        // Validamos los datos
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        // Actualizamos el empleado
        $employee->update($validatedData);

        return response()->json($employee);
    }

    /**
     * Borra UN empleado específico.
     */
    public function destroy(Employee $employee)
    {
        // Comprobación de seguridad
        if ($employee->tenant_id !== Auth::user()->tenant_id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $employee->delete();

        return response()->json(null, 204); // 204 = "Sin Contenido" (Éxito)
    }
}
