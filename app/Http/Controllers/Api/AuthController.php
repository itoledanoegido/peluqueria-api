<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Registra un nuevo usuario.
     */
    public function register(Request $request)
    {
        // Validamos los datos de entrada
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed', // 'confirmed' busca un campo 'password_confirmation'
        ]);

        // Creamos el usuario
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Devolvemos una respuesta
        return response()->json(['message' => 'Usuario creado con éxito!'], 201);
    }

    /**
     * Inicia sesión (Login).
     */
    public function login(Request $request)
    {
        // Validamos
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Intentamos autenticar
        if (!Auth::attempt($request->only('email', 'password'))) {
            // Si falla, devolvemos error
            throw ValidationException::withMessages([
                'email' => ['Las credenciales no son correctas.'],
            ]);
        }

        // Si tiene éxito, buscamos al usuario
        $user = User::where('email', $request->email)->firstOrFail();

        // Creamos un "token" (la llave de seguridad)
        $token = $user->createToken('auth_token')->plainTextToken;

        // Devolvemos el usuario y su token
        return response()->json([
            'message' => 'Login exitoso',
            'user' => $user,
            'access_token' => $token,
        ]);
    }

    /**
     * Cierra sesión (Logout).
     */
    public function logout(Request $request)
    {
        // Revocamos el token actual
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesión cerrada con éxito']);
    }
}