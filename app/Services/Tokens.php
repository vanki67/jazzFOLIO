<?php
namespace App\Services;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Tokens
{
    private function clave(): string
    {
        $key = config('app.key');
        if (!$key) throw new \RuntimeException('Falta APP_KEY');
        return hash_hkdf('sha256', $key, 32, 'portfolio-jwt');
    }

    public function emitir(User $usuario): string
    {
        $ahora = time();
        $id = (string) Str::uuid();
        $vence = $ahora + 3600;
        $token = JWT::encode([
            'iss' => 'portfolio', 'sub' => (string) $usuario->id,
            'jti' => $id, 'iat' => $ahora, 'exp' => $vence,
        ], $this->clave(), 'HS256');

        // Guardamos el identificador de la sesión para poder cerrarla antes de que venza.
        DB::table('sesiones_jwt')->where('vence', '<=', $ahora)->delete();
        DB::table('sesiones_jwt')->insert([
            'jti' => $id, 'user_id' => $usuario->id, 'vence' => $vence,
        ]);
        return $token;
    }

    public function verificar(string $token): ?object
    {
        try {
            $datos = JWT::decode($token, new Key($this->clave(), 'HS256'));
        } catch (\UnexpectedValueException | \InvalidArgumentException | \DomainException $error) {
            return null;
        }
        if (($datos->iss ?? '') !== 'portfolio' || !isset($datos->sub, $datos->jti, $datos->exp)) {
            return null;
        }
        $activa = DB::table('sesiones_jwt')->where('jti', $datos->jti)
            ->where('user_id', $datos->sub)->where('vence', '>', time())->exists();
        return $activa ? $datos : null;
    }

    public function cerrar(string $id): void
    {
        DB::table('sesiones_jwt')->where('jti', $id)->delete();
    }
}
