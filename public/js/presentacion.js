// Las iniciales se mantienen visibles si la foto no carga.
function presentarPerfil(perfil, destino) {
    const avatar = destino.querySelector('.avatar');
    const nombres = perfil.nombre.trim().split(/\s+/);
    const segundo = nombres.length >= 4 ? nombres[2] : nombres[1];
    avatar.textContent = (nombres[0][0] + (segundo?.[0] || '')).toUpperCase();
    avatar.setAttribute('aria-hidden', 'true');

    const descripcion = perfil.descripcion.replace(/^Perfil de demostración · Área de interés: (.+)\.$/, '$1');
    const resumen = destino.querySelector('.resumen p');
    if (resumen) {
        resumen.textContent = descripcion.split(/(?<=\.)\s+/)[0];
    } else {
        destino.querySelector('#descripcion').textContent = descripcion;
    }

    if (perfil.foto) {
        const foto = new Image();
        foto.alt = 'Fotografía de ' + perfil.nombre;
        foto.onload = () => {
            avatar.removeAttribute('aria-hidden');
            avatar.replaceChildren(foto);
        };
        foto.src = perfil.foto;
    }
}
