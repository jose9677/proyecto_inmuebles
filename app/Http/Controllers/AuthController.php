<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Registrar un nuevo usuario y emitir su token de acceso.
     */
    public function register(Request $request): JsonResponse
    {
        // Registra la petición en storage/logs/laravel.log (opcional, ocultando contraseñas).
        Log::info('Intento de registro:', $request->except(['password', 'password_confirmation']));

        // Valida los datos de entrada (devuelve el array $data ya validado).
        $data = $request->validate([
            'v_e' => ['required', 'string', 'size:1', Rule::in(['V', 'E'])],
            'ced' => [
                'required',
                'integer',
                'digits_between:1,8',
                Rule::unique('users', 'ced')->where('v_e', $request->v_e),
            ],
            'p_a' => ['required', 'string', 'max:255'],
            's_a' => ['nullable', 'string', 'max:255'],
            'p_n' => ['required', 'string', 'max:255'],
            's_n' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => [
                'required',
                //'confirmed', // Exige el campo 'password_confirmation' idéntico
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
            'rol_id' => ['required', 'integer', 'exists:roles,rol_id'],
            'landline' => ['nullable', 'string', 'max:11'],
            'mobile_phone' => ['required', 'string', 'max:11'],

        ]);

        // Crea el usuario; el cast 'hashed' del modelo cifra la contraseña.
        DB::beginTransaction();
        try {
            $user = User::create($data);
            $token = $user->createToken('auth_token')->plainTextToken;

            DB::commit();

            return response()->json([
                'message' => 'Usuario registrado correctamente.',
                'user' => $user,
                'token' => $token,
            ], 201);
        } catch (\Throwable $th) {
            DB::rollBack();

            // Guarda el detalle técnico en storage/logs/laravel.log sin exponerlo al cliente
            Log::error('Error to create user: ' . $th->getMessage(), [
                'trace' => $th->getTraceAsString(),
            ]);

            return response()->json([
                'message' => 'Error to create user.',
                // Opcional: muestra el error técnico solo si APP_DEBUG=true en tu .env
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    public function getAllUsers()
    {
        $data = User::all();

        return response()->json($data, 200);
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
