<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'mensaje' => 'Credenciales incorrectas'
            ], 401);
        }

        // Token de solo lectura
        $tokenLectura = $user->createToken(
            'token-lectura',
            ['ver']
        )->plainTextToken;

        // Token de escritura completa
        $tokenEscritura = $user->createToken(
            'token-escritura',
            ['ver', 'crear', 'editar', 'eliminar']
        )->plainTextToken;

        return response()->json([
            'usuario'         => $user,
            'token_lectura'   => $tokenLectura,
            'token_escritura' => $tokenEscritura,
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'mensaje' => 'Sesión cerrada correctamente'
        ], 200);
    }

    public function perfil(Request $request)
    {
        return response()->json([
            'success' => true,
            'usuario' => $request->user(),
        ], 200);
    }
}