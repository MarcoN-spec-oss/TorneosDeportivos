document.addEventListener('DOMContentLoaded', () => {
    const alerta = document.querySelector('.alerta-exito');
    if (alerta) {
        setTimeout(() => {
            alerta.style.transition = 'opacity 0.5s ease';
            alerta.style.opacity = '0';
            setTimeout(() => alerta.remove(), 500);
        }, 5000);
    }

    // 2. Insertar buscador dinámico en tiempo real sobre la primera tabla de datos
    const primeraTabla = document.querySelector('.tabla-datos');
    if (primeraTabla) {
        const contenedorBuscador = document.createElement('div');
        contenedorBuscador.className = 'buscador-contenedor';

        const inputFiltro = document.createElement('input');
        inputFiltro.type = 'text';
        inputFiltro.className = 'input-buscador';
        inputFiltro.placeholder = '🔍 Filtrar equipos, torneos o partidos...';

        contenedorBuscador.appendChild(inputFiltro);
        primeraTabla.parentNode.insertBefore(contenedorBuscador, primeraTabla);

        inputFiltro.addEventListener('keyup', () => {
            const termino = inputFiltro.value.toLowerCase();
            const filas = primeraTabla.querySelectorAll('tbody tr');

            filas.forEach(fila => {
                const textoFila = fila.textContent.toLowerCase();
                fila.style.display = textoFila.includes(termino) ? '' : 'none';
            });
        });
    }

    const formularios = document.querySelectorAll('form');
    formularios.forEach(form => {
        form.addEventListener('submit', () => {
            const boton = form.querySelector('button[type="submit"].btn-acento');
            if (boton) {
                boton.textContent = 'Procesando registro...';
                boton.style.opacity = '0.75';
            }
        });
    });
});