const estado = document.querySelector('#estado');
const contenedor = document.querySelector('#perfiles');
const plantilla = document.querySelector('#plantilla');

async function cargarPerfiles() {
    try {
        const respuesta = await fetch('/api/perfiles', { headers: { Accept: 'application/json' } });
        if (!respuesta.ok) throw new Error('No fue posible consultar la API.');
        const perfiles = await respuesta.json();
        document.querySelector('#cantidad').textContent = '(' + perfiles.length + ')';
        if (!perfiles.length) {
            estado.textContent = 'No hay perfiles disponibles.';
            return;
        }
        for (const perfil of perfiles) {
            const tarjeta = plantilla.content.cloneNode(true);
            tarjeta.querySelector('h3').textContent = perfil.nombre;
            presentarPerfil(perfil, tarjeta);
            const enlace = tarjeta.querySelector('a');
            enlace.href = '/perfil.html?id=' + encodeURIComponent(perfil.id);
            enlace.setAttribute('aria-label', 'Ver currículum de ' + perfil.nombre);
            contenedor.append(tarjeta);
        }
        estado.hidden = true;
    } catch (error) {
        estado.textContent = 'No pudimos cargar los perfiles. Comprueba que Docker esté funcionando y vuelve a cargar.';
        console.error(error);
    }
}

cargarPerfiles();
