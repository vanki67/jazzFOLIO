# Ensayo de la presentación · jazzFOLIO

La pauta distribuye tres áreas entre tres integrantes. Esta propuesta reparte las tres áreas entre dos personas. Confirmen con el docente que acepta la adaptación.

## Antes de presentar

- Abran Docker Desktop y una terminal en la carpeta donde está `compose.yaml`. Construyan la imagen con anticipación para descargar las dependencias.
- Importen la colección de Postman. Tengan a mano las cuentas de prueba del README. Usen datos de demostración y eviten proyectar tokens completos.
- Comprueben que ambos perfiles cargan, que los enlaces funcionan y que la portada y el panel se pueden usar con la ventana estrecha.

## Integrante 1 · Modelo de datos e interfaz

1. Ejecuta `docker compose up -d` y `docker compose ps`. Cuando aparezca `healthy`, abre [la portada](http://localhost:8080) y visita ambos CV.
2. Abre `public/js/inicio.js`. Busca `fetch('/api/perfiles'` y explica cómo el navegador recibe una lista JSON y crea una tarjeta por cada elemento. En la pestaña Red del navegador, muestra la respuesta de la consulta.
3. En `app/Models/User.php`, muestra `hasOne`. En `app/Models/Perfil.php`, muestra `hasMany`. Explica cómo un usuario tiene un perfil y cómo ese perfil puede tener varios cursos.
4. Ingresa con la cuenta 1. Crea un curso llamado **Taller de prueba**, consulta el CV y edita el nombre a **Taller actualizado**. Muestra en `public/js/panel.js` cómo `api()` añade el token a las solicitudes.
5. Ejecuta `docker compose restart web`. Espera a que se recupere el servicio y recarga el CV. Señala el curso actualizado. Muestra en `compose.yaml` dónde se monta el volumen y explica por qué SQLite conserva los datos. Elimina el curso y cierra sesión.

## Integrante 2 · Backend con Laravel, API REST y autenticación JWT

Para explicar la arquitectura MVC, sigue una petición de creación de curso. La vista en `public/panel.html` recoge los datos, `public/js/panel.js` los envía a `POST /api/cursos` y la ruta dirige la petición a `PanelController::store`. El controlador valida los campos y usa la relación `cursos()` del modelo Perfil para guardar el curso con el propietario correcto.

1. En Postman ejecuta **Login 1** y luego **Me**. Explica que la colección guarda el token para las siguientes peticiones. Abre `routes/api.php` y distingue las rutas públicas del grupo protegido.
2. Muestra `app/Http/Middleware/VerificarJwt.php`. El middleware lee el token, pide al servicio Tokens que lo compruebe y busca al usuario. Si falla, devuelve 401. Si pasa, el controlador puede usar `$request->user()`.
3. Crea un curso en Postman, consulta la lista y edítalo. Conserva el ID. Ejecuta **Login 2** e intenta editar y borrar ese mismo curso. Ambas solicitudes deben devolver 404. En `PanelController::registros`, muestra cómo la consulta se limita al perfil conectado.
4. Ejecuta **Logout** y repite **Me** con el token anterior. El 401 muestra que el servidor invalidó la sesión. Vuelve a iniciar sesión con la cuenta 1 y elimina el curso. El estado 204 indica éxito sin cuerpo de respuesta.
5. En el navegador, entra con la cuenta 2, añade una habilidad temporal, comprueba que solo aparece en su CV, elimínala y cierra sesión.

## Preguntas para ambos

- **¿Por qué se puede leer el CV de otra persona?** Las rutas públicas permiten consultar ambos CV. Las operaciones de escritura requieren autenticación y se comprueba la propiedad en Laravel.
- **¿En qué se diferencian 401 y 403?** El primero indica que falta una sesión válida. El segundo aparece cuando una cuenta identificada intenta actualizar el perfil de otra.
- **¿Por qué guardar sesiones si el JWT ya tiene vencimiento?** El identificador de sesión permite anular un token antes de que transcurra la hora de vigencia.
- **¿Qué ocurre si se copia el ZIP a otro computador?** Las migraciones crean las tablas y el seeder carga los ejemplos en el primer arranque. Los cambios del panel permanecen en el volumen del equipo original.
