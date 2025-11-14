<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\SaleController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- RUTAS PÚBLICAS ---
// Estas rutas no requieren que el usuario esté logueado
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


// --- RUTAS PRIVADAS ---
// Todo lo que esté dentro de este "grupo" SÍ requiere estar logueado (con el token)
Route::middleware('auth:sanctum')->group(function () {

    // Ruta para cerrar sesión
    Route::post('/logout', [AuthController::class, 'logout']);

    // Ruta de prueba para ver los datos del usuario logueado
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // --- AQUÍ IRÁN NUESTRAS FUTURAS RUTAS ---
    // CRUD de Servicios
    Route::apiResource('services', ServiceController::class);
    // CRUD de Empleados
    Route::apiResource('employees', EmployeeController::class);
        // CRUD de Clientes
    Route::apiResource('clients', ClientController::class);
    // CRUD de Citas
    Route::apiResource('appointments', AppointmentController::class);
    // TPV (Cobro)
    Route::post('/sales', [SaleController::class, 'store']);

});
