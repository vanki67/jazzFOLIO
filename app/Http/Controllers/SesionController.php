<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Tokens;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SesionController
{
    public function login(Request $request, Tokens $tokens)
    {
        $datos = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        $usuario = User::where('email', $datos['email'])->first();
        if (!$usuario || !Hash::check($datos['password'], $usuario->password)) {
            return response()->json(['message' => 'Correo o contraseña incorrectos.'], 401);
        }
        return response()->json(['token' => $tokens->emitir($usuario), 'expires_in' => 3600]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user()->load('perfil'));
    }

    public function logout(Request $request, Tokens $tokens)
    {
        $tokens->cerrar($request->attributes->get('jti'));
        return response()->json(['message' => 'Sesión cerrada.']);
    }
}
