# jazzFOLIO · Equipo de tres

Portafolio académico de Alexis Andres Castro Martinez, Mauricio Javier Jaure Sepúlveda y Matías Mauricio Vallejos Valdivia, estudiantes de Ingeniería Civil Informática de la Universidad de Playa Ancha. Cada integrante administra su currículum con una cuenta independiente. La configuración está pensada para una demostración local.

## Cómo empezar en Windows

1. Inicia Docker Desktop con contenedores Linux. Clona este repositorio o descarga y descomprime el ZIP de GitHub. Abre la carpeta que contiene compose.yaml en Visual Studio Code.
2. En Terminal → Nueva terminal, ejecuta `docker compose up --build -d`. El primer arranque requiere internet para descargar las imágenes y las dependencias. PHP y Composer se instalan dentro de la imagen.
3. Ejecuta `docker compose ps`. Espera a que web marque healthy. Si falla, consulta `docker compose logs --tail=80 web`.
4. Abre [la portada](http://localhost:8080) y pulsa **Ingresar al panel**. Elige una de las cuentas de prueba.

| Correo | Contraseña de demostración |
|---|---|
| integrante1@example.test | Demo-Equipo1-2026! |
| integrante2@example.test | Demo-Equipo2-2026! |
| integrante3@example.test | Demo-Equipo3-2026! |

5. En Cursos, guarda «Curso de prueba». Comprueba que aparece en Ver mi CV. Vuelve al panel, modifica el nombre y guarda.
6. Ejecuta `docker compose restart`, espera a que vuelva a estar saludable y recarga la página. Comprueba que el cambio sigue ahí. Después elimina el curso de prueba.
7. Ejecuta `docker compose exec web php tests/panel.php` para verificar la API desde el contenedor. El script crea y elimina registros temporales con las cuentas de ejemplo. Si se interrumpe, revisa si quedaron registros temporales.

El proyecto Compose se llama `jazzfolio`. Si ejecutaste la versión anterior con perfiles ficticios, detén sus contenedores con `docker compose -p jazzfolio-demo stop` antes de iniciar esta versión. Los datos de ambos proyectos se guardan en volúmenes separados.

## Cómo leer el código siguiendo el botón Guardar

1. **Vista**. public/panel.html contiene los formularios. public/js/panel.js toma sus datos y usa Fetch para enviar JSON. public/css contiene los estilos. La interfaz usa HTML, CSS y JavaScript puro.
2. **Ruta**. routes/api.php conecta el método y la dirección con una función de un controlador. Por ejemplo, POST /api/cursos llama a store en PanelController.
3. **Identificación**. app/Http/Middleware/VerificarJwt.php solicita a app/Services/Tokens.php que compruebe la firma, el vencimiento y la sesión activa. El middleware entrega al controlador el usuario identificado.
4. **Controlador**. app/Http/Controllers/PanelController.php valida los datos y obtiene la relación cursos del perfil autenticado. El servidor decide quién es el dueño del registro.
5. **Modelo**. app/Models/Perfil.php define las relaciones de Laravel. Eloquent guarda el curso con el perfil_id correcto y devuelve el registro creado. El controlador responde con JSON y el panel vuelve a consultar la lista.

## Datos y ejecución

Laravel 12 y PHP 8.3 con Apache. SQLite evita un segundo servicio de base de datos y permite conservar el archivo en un volumen. Dockerfile construye la imagen. compose.yaml publica el puerto local 8080 y monta portfolio_data en /data. docker/start.sh prepara .env a partir de .env.example, conserva APP_KEY, ejecuta migraciones y carga los datos iniciales una sola vez. Para reconstruir después de editar el código usa `docker compose up --build -d`.

Las migraciones están en database/migrations. El seeder está en database/seeders/DatabaseSeeder.php. User tiene un Perfil mediante user_id único. Cada Perfil tiene muchos cursos, habilidades, experiencias y proyectos mediante perfil_id. La séptima tabla, sesiones_jwt, vincula el identificador de cada sesión con un usuario y su vencimiento. Las contraseñas se guardan con hash en el modelo User. Las credenciales públicas son solo para la demo local. No publiques .env, bases de datos, secretos ni credenciales personales.

## API y pruebas en Postman

Importa UPLA.postman_collection.json. La colección usa http://localhost:8080 como base. Ejecuta Login 1 para guardar el token en la colección local de Postman. Crear curso guarda su ID para las siguientes peticiones. Ejecuta las solicitudes en orden. Para probar permisos, usa Login 2 después de crear el curso con la primera cuenta y prueba editarlo o eliminarlo. Espera 404 porque el curso queda fuera de la consulta del segundo usuario. Cierra la segunda sesión, ingresa con la primera y elimina el registro. No compartas una exportación con tokens activos.

| Método y ruta | Uso |
|---|---|
| GET /api/perfiles y GET /api/perfiles/{id} | Portada y CV públicos |
| POST /api/login | Enviar email y password para obtener un JWT |
| GET /api/me | Consultar la cuenta conectada y su perfil |
| POST /api/logout | Invalidar el identificador de sesión del JWT |
| PUT /api/perfiles/{id} | Editar nombre, foto local o por URL HTTPS, descripción y formación propias |
| GET y POST /api/{seccion} | Listar registros propios o crear uno |
| PUT y DELETE /api/{seccion}/{id} | Editar o borrar un registro propio |

Las secciones son cursos, habilidades, experiencias y proyectos. Las rutas privadas requieren la cabecera `Authorization: Bearer <token>`. El token dura una hora. La interfaz guarda el JWT en localStorage y lo quita al salir. Tras Logout, repite Me con el token anterior en Postman para comprobar el rechazo 401. Un perfil ajeno devuelve 403 al intentar actualizarlo. Los datos inválidos devuelven 422.

## Personalizar los tres currículums

El panel guarda los cambios en el volumen local de Docker. El ZIP y GitHub contienen el código que crea los datos iniciales. Para que los CV aparezcan en una instalación nueva, edita [DatabaseSeeder.php](database/seeders/DatabaseSeeder.php) antes de preparar la entrega.

1. En `$integrantes` se definen el nombre, las credenciales, la presentación y la formación. Conserva los correos y claves de demostración para las pruebas.
2. El seeder carga los cursos y habilidades de Alexis y Mauricio. [MatiasSeeder.php](database/seeders/MatiasSeeder.php) crea la tercera cuenta con habilidades básicas y los cursos iniciales de Alexis, salvo Estructura de Datos. Cada perfil guarda sus propios cursos. Al reconstruir una instalación anterior, el arranque completa los cursos de Matías una sola vez.
3. El panel acepta las rutas `/img/alexis.jpg`, `/img/mauricio.jpg` y `/img/matias.jpg` o un enlace HTTPS directo.
4. En una instalación existente, actualiza también los datos desde el panel. El arranque respeta los cambios previos. Evita eliminar el volumen.

## Material para la presentación

- [Documento técnico imprimible](docs/documento-tecnico.html).
- [Guion para tres integrantes](docs/demostracion.md) con pruebas y preguntas de ensayo.
- [Colección de Postman](UPLA.postman_collection.json) con cuentas de demostración.

## Verificación y uso de IA

En Docker se probaron la consulta de los tres perfiles, el acceso independiente, las cuatro secciones del panel mediante la API, el rechazo de modificaciones ajenas y la invalidación del token al salir. Un curso temporal y la sesión se conservaron al reiniciar el contenedor. Después se eliminó el curso. El archivo `composer.lock` fija las versiones de dependencias probadas.

El equipo utilizó ChatGPT y Codex como apoyo para planificar el proyecto, generar y revisar código, diseñar la interfaz, documentar la arquitectura y ejecutar pruebas en Chrome y Docker. La tipografía DM Sans se sirve desde el proyecto. La licencia de la fuente está en `public/fonts/LICENSE`.
