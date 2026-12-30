<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Rutas públicas de autenticación.
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas que requieren un token Sanctum válido y accion asignada...
Route::middleware(['auth:sanctum', 'pass'])->group(function () {
    Route::prefix('auth')->controller(AuthController::class)->group(function (){
        Route::post('/logout', [AuthController::class, 'logout'])->withoutMiddleware(['pass']);
        Route::get('/', [AuthController::class, 'getAllUsers']);
        //Route::put('active-user/{email}', 'activeUser');
        //Route::put('desactive-user/{email}', 'desactiveUser');
        //Route::get('/{email}', [AuthController::class, 'getUserById']);
    });
});

// Rutas protegidas que requieren un token Sanctum válido.
/* Route::middleware('auth:sanctum')->group(function () {
    // Cierra la sesión revocando el token actual.
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
 */