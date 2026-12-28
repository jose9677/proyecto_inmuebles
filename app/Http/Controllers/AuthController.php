<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Registrar un nuevo usuario y emitir su token de acceso.
     */
    public function register(Request $request): JsonResponse
    {
        // Valida los datos mínimos requeridos para crear la cuenta.
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Crea el usuario; el cast 'hashed' del modelo cifra la contraseña.
        $user = User::create($data);

        // Emite un token Sanctum para consumir la API.
        $token = $user->createToken('auth_token')->plainTextToken;

        // Devuelve el usuario y el token en claro (solo se muestra una vez).
        return response()->json([
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    /**
     * Autenticar al usuario y emitir un nuevo token de acceso.
     */
    public function login(Request $request): JsonResponse
    {
        // Valida las credenciales recibidas.
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Busca al usuario por correo electrónico.
        $user = User::where('email', $data['email'])->first();

        // Rechaza credenciales inválidas sin revelar cuál dato falló.
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Credenciales incorrectas.'], 401);
        }

        // Emite un token nuevo para la sesión autenticada.
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

    /**
     * Revocar el token actual del usuario autenticado.
     */
    public function logout(Request $request): JsonResponse
    {
        // Elimina únicamente el token usado en esta petición.
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesión cerrada correctamente.']);
    }
}
