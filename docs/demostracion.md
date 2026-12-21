# Ensayo de la presentación · jazzFOLIO

Propuesta de nueve minutos. Cada integrante dispone de tres minutos. Sigan el recorrido de un curso desde la pantalla hasta la base de datos.

## Antes de presentar

- Abran Docker Desktop y una terminal en la carpeta donde está `compose.yaml`. Construyan la imagen con anticipación para descargar las dependencias.
- Importen la colección de Postman. Tengan a mano las cuentas de prueba del README. Usen datos de demostración y eviten proyectar tokens completos.
- Comprueben que las tres fotografías cargan, que los enlaces funcionan y que la portada y el panel se pueden usar con la ventana estrecha.

## Matías · Interfaz y demostración del panel

1. Abre [la portada](http://localhost:8080). «En jazzFOLIO cualquiera puede consultar los tres currículums. Para modificar el mío, tengo que iniciar sesión». Muestra tu CV y vuelve a la portada.
2. Abre `public/js/inicio.js` en VS Code. Señala `fetch('/api/perfiles'` y el bucle `for`. «JavaScript pide los perfiles a Laravel. Por cada perfil que recibe en JSON, completa una copia de la plantilla HTML con el nombre, la foto y el enlace al CV». Muestra la respuesta en la pestaña Red del navegador.
3. Ingresa con la cuenta 3. Crea **Taller de prueba**, abre tu CV, cambia el nombre a **Taller actualizado** en el panel y vuelve a consultar el CV. Deja el curso guardado. En `public/js/panel.js`, muestra cómo `api()` añade el token.
4. Dale el paso a Alexis. «Ya vimos el cambio en pantalla. ¿Dónde se guarda este curso y cómo sabe el sistema que es mío?».

## Alexis · SQLite, modelos y Docker

1. Abre la migración de cursos y señala `perfil_id`. En `app/Models/User.php` muestra `hasOne` y en `app/Models/Perfil.php`, `hasMany`. «Cada cuenta tiene un perfil. Varios cursos pueden apuntar al mismo perfil».
2. Muestra `DatabaseSeeder.php` y `MatiasSeeder.php`. Explica que las migraciones crean las tablas y los seeders cargan los datos iniciales. El curso que acaba de crear Matías se guardó desde el panel.
3. Señala el volumen montado en `/data` en `compose.yaml`. Ejecuta `docker compose restart web` y espera a que `docker compose ps` indique `healthy`. Recarga el CV de Matías. El curso sigue ahí porque el archivo SQLite está en el volumen.
4. Desde la cuenta de Matías, elimina el curso temporal y cierra sesión. «Si los perfiles son públicos, ¿qué impide que otra persona edite mis cursos?».

## Mauricio · Backend con Laravel, API REST y autenticación JWT

Para explicar la arquitectura MVC, sigue una petición de creación de curso. La vista en `public/panel.html` recoge los datos, `public/js/panel.js` los envía a `POST /api/cursos` y la ruta dirige la petición a `PanelController::store`. El controlador valida los campos y usa la relación `cursos()` del modelo Perfil para guardar el curso con el propietario correcto.

1. En Postman ejecuta **Login 1** y luego **Me**. Explica que la colección guarda el token para las siguientes peticiones. Abre `routes/api.php` y distingue las rutas públicas del grupo protegido.
2. Muestra `app/Http/Middleware/VerificarJwt.php`. El middleware lee el token, pide al servicio Tokens que lo compruebe y busca al usuario. Si falla, devuelve 401. Si pasa, el controlador puede usar `$request->user()`.
3. Crea un curso en Postman, consulta la lista y edítalo. Conserva el ID. Ejecuta **Login 2** e intenta editar y borrar ese mismo curso. Ambas solicitudes deben devolver 404. En `PanelController::registros`, muestra cómo la consulta se limita al perfil conectado.
4. Ejecuta **Logout** y repite **Me** con el token anterior. El 401 muestra que el servidor invalidó la sesión. Vuelve a iniciar sesión con la cuenta 1 y elimina el curso. El estado 204 indica éxito sin cuerpo de respuesta.
5. En el navegador, entra con la cuenta 2, añade una habilidad temporal, comprueba que solo aparece en su CV, elimínala y cierra sesión.

## Otras opciones para Matías

- **Base de datos**. Si prefiere explicar tablas, intercambia su bloque con Alexis. Puede seguir un curso desde `cursos.perfil_id` hasta `perfiles.id`.
- **API y pruebas**. Si prefiere Postman, intercambia su bloque con Mauricio. Conviene ensayar primero Login, Me, Logout y el rechazo 401, y después las pruebas de permisos.

## Preguntas para los tres

- **¿Por qué se puede leer el CV de otra persona?** Las rutas públicas permiten consultar los tres CV. Las operaciones de escritura requieren autenticación y se comprueba la propiedad en Laravel.
- **¿En qué se diferencian 401 y 403?** El primero indica que falta una sesión válida. El segundo aparece cuando una cuenta identificada intenta actualizar el perfil de otra.
- **¿Por qué guardar sesiones si el JWT ya tiene vencimiento?** El identificador de sesión permite anular un token antes de que transcurra la hora de vigencia.
- **¿Qué ocurre si se copia el ZIP a otro computador?** Las migraciones crean las tablas y el seeder carga los ejemplos en el primer arranque. Los cambios del panel permanecen en el volumen del equipo original.
