<?php
// Este script usa la API HTTP del contenedor. Solo crea y elimina datos temporales.
require __DIR__.'/smoke.php';

function pedir($metodo, $ruta, $esperado, $token = null, $datos = null) {
    $headers = ['Accept: application/json', 'Content-Type: application/json', 'Connection: close'];
    if ($token) $headers[] = 'Authorization: Bearer '.$token;
    $opciones = ['method' => $metodo, 'header' => $headers, 'ignore_errors' => true, 'timeout' => 10];
    if ($datos !== null) $opciones['content'] = json_encode($datos);
    $texto = file_get_contents('http://127.0.0.1/api/'.$ruta, false, stream_context_create(['http' => $opciones]));
    $estado = (int) explode(' ', $http_response_header[0] ?? 'HTTP 0')[1];
    verificar($estado === $esperado, "$metodo $ruta devuelve $estado (esperado $esperado)");
    return $estado === 204 ? null : json_decode($texto, true, 512, JSON_THROW_ON_ERROR);
}

function ingresar($n) {
    return pedir('POST', 'login', 200, null, [
        'email' => "integrante$n@example.test", 'password' => "Demo-Equipo$n-2026!"
    ])['token'];
}

pedir('GET', 'me', 401);
pedir('GET', 'me', 401, 'invalido');
$a = ingresar(1);
$b = ingresar(2);
$c = ingresar(3);
$propio = pedir('GET', 'me', 200, $a)['perfil'];
$otro = pedir('GET', 'me', 200, $b)['perfil'];
$tercero = pedir('GET', 'me', 200, $c)['perfil'];
verificar(count(array_unique([$propio['id'], $otro['id'], $tercero['id']])) === 3, 'Tres perfiles diferentes');
pedir('PUT', 'perfiles/'.$propio['id'], 403, $c, []);
pedir('PUT', 'perfiles/'.$propio['id'], 403, $b, []);
pedir('POST', 'cursos', 422, $a, ['nombre' => '']);
$ejemplos = [
    'cursos' => ['nombre' => 'Curso temporal'],
    'habilidades' => ['nombre' => 'Habilidad temporal'],
    'experiencias' => ['cargo' => 'Puesto temporal', 'organizacion' => 'Ejemplo'],
    'proyectos' => ['nombre' => 'Proyecto temporal', 'descripcion' => 'Registro de prueba'],
];
foreach ($ejemplos as $tipo => $datos) {
    $id = pedir('POST', $tipo, 201, $a, $datos)['id'];
    $ruta = "$tipo/$id";
    $campo = array_key_first($datos);
    $datos[$campo] .= ' actualizado';
    pedir('PUT', $ruta, 404, $b, $datos);
    pedir('DELETE', $ruta, 404, $b);
    verificar(!in_array($id, array_column(pedir('GET', $tipo, 200, $b), 'id')), 'Lista privada separada');
    $editado = pedir('PUT', $ruta, 200, $a, $datos);
    verificar($editado[$campo] === $datos[$campo], 'Cambio guardado');
    verificar(in_array($id, array_column(pedir('GET', $tipo, 200, $a), 'id')), 'Registro disponible');
    pedir('DELETE', $ruta, 204, $a);
    verificar(!in_array($id, array_column(pedir('GET', $tipo, 200, $a), 'id')), 'Registro eliminado');
}
foreach ([$a, $b, $c] as $token) {
    pedir('POST', 'logout', 200, $token);
    pedir('GET', 'me', 401, $token);
}
echo "Pruebas del panel completadas.\n";
