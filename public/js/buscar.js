// Para listas largas, permite encontrar "Álgebra" escribiendo "algebra".
function prepararBusqueda(campo, lista) {
    const mensaje = document.getElementById('sin-resultados');
    const normalizar = texto => texto.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
    campo.value = '';
    campo.parentElement.hidden = lista.children.length <= 6;
    mensaje.hidden = true;
    campo.oninput = () => {
        const termino = normalizar(campo.value.trim());
        let visibles = 0;
        for (const fila of lista.children) {
            fila.hidden = !normalizar(fila.querySelector('h3').textContent).includes(termino);
            if (!fila.hidden) visibles++;
        }
        mensaje.hidden = visibles > 0;
    };
}
