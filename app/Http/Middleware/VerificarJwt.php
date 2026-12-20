<?php
namespace App\Http\Middleware;

use App\Models\User;
use App\Services\Tokens;
use Closure;
use Illuminate\Http\Request;

class VerificarJwt
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();
        $datos = $token ? app(Tokens::class)->verificar($token) : null;
        $usuario = $datos ? User::find($datos->sub) : null;
        if (!$usuario) {
            return response()->json(['message' => 'Sesión inválida o vencida. Vuelve a ingresar.'], 401);
        }
        $request->setUserResolver(fn () => $usuario);
        $request->attributes->set('jti', $datos->jti);
        return $next($request);
    }
}
