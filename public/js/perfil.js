// El ID viaja en la URL y permite reutilizar esta página para ambos CV.
const estado = document.querySelector('#estado');
const id = new URLSearchParams(window.location.search).get('id');

function texto(id, valor) {
    document.getElementById(id).textContent = valor;
}

function fecha(valor) {
    return valor ? valor.split('-').reverse().join('/') : '';
}

function mostrarSeccion(id, registros, titulo, detalle) {
    const destino = document.getElementById(id);
    if (!registros.length) {
        const vacio = document.createElement('p');
        vacio.textContent = 'Sin registros por el momento.';
        destino.append(vacio);
        return;
    }
    for (const registro of registros) {
        const bloque = document.createElement('div');
        bloque.className = 'registro';
        const encabezado = document.createElement('h3');
        encabezado.textContent = registro[titulo];
        const descripcion = document.createElement('p');
        descripcion.textContent = detalle(registro);
        bloque.append(encabezado, descripcion);
        if (id === 'proyectos' && registro.enlace) {
            try {
                const url = new URL(registro.enlace);
                if (['https:', 'http:'].includes(url.protocol)) {
                    const enlace = document.createElement('a');
                    enlace.href = url.href;
                    enlace.textContent = 'Ver proyecto';
                    bloque.appendChild(enlace);
                }
            } catch {}
        }
        destino.appendChild(bloque);
    }
}

async function cargarPerfil() {
    if (!id || !/^\d+$/.test(id)) {
        estado.textContent = 'Selecciona un integrante desde la página principal.';
        return;
    }
    try {
        const respuesta = await fetch('/api/perfiles/' + encodeURIComponent(id), { headers: { Accept: 'application/json' } });
        if (!respuesta.ok) throw new Error('Perfil no disponible.');
        const perfil = await respuesta.json();

        texto('nombre', perfil.nombre);
        texto('formacion', perfil.formacion);
        presentarPerfil(perfil, document.getElementById('perfil'));
        perfil.cursos.sort((a, b) => a.nombre.localeCompare(b.nombre, 'es'));
        mostrarSeccion('cursos', perfil.cursos, 'nombre', r => [r.institucion, fecha(r.fecha)].filter(Boolean).join(' · '));
        prepararBusqueda(document.getElementById('buscar-curso'), document.getElementById('cursos'));
        mostrarSeccion('habilidades', perfil.habilidades, 'nombre', r => r.nivel || '');
        mostrarSeccion('experiencias', perfil.experiencias, 'cargo', r => [r.organizacion, fecha(r.inicio), fecha(r.fin), r.descripcion].filter(Boolean).join(' · '));
        mostrarSeccion('proyectos', perfil.proyectos, 'nombre', r => r.descripcion);
        estado.hidden = true;
        document.getElementById('perfil').hidden = false;
        document.title = perfil.nombre + ' | jazzFOLIO';
    } catch (error) {
        estado.textContent = 'No pudimos cargar este currículum. Vuelve a la página principal e inténtalo otra vez.';
        console.error(error);
    }
}

document.getElementById('imprimir').onclick = () => window.print();
cargarPerfil();
