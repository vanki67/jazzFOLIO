<?php
// Ejecutar dentro del contenedor: docker compose exec web php tests/smoke.php
function verificar(bool $condicion, string $mensaje): void {
    if (!$condicion) {
        fwrite(STDERR, "ERROR: $mensaje\n");
        exit(1);
    }
    echo "OK: $mensaje\n";
}

function consultar(string $ruta): array {
    $json = file_get_contents('http://127.0.0.1'.$ruta);
    if ($json === false) throw new RuntimeException('No se pudo consultar '.$ruta);
    return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
}

$perfiles = consultar('/api/perfiles');
verificar(count($perfiles) === 3, 'La API devuelve tres perfiles');
foreach ($perfiles as $resumen) {
    $perfil = consultar('/api/perfiles/'.$resumen['id']);
    verificar($perfil['id'] === $resumen['id'], 'Se obtiene el perfil '.$resumen['id']);
    foreach (['cursos', 'habilidades', 'experiencias', 'proyectos'] as $campo) {
        verificar(isset($perfil[$campo]) && is_array($perfil[$campo]), 'Relación '.$campo.' presente');
    }
    verificar(!isset($perfil['password'], $perfil['email']) && !array_key_exists('password', $perfil) && !array_key_exists('email', $perfil) && !array_key_exists('user_id', $perfil), 'Sin credenciales en respuesta pública');
}
echo "Pruebas de la primera etapa completadas.\n";
