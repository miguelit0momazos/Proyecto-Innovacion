// Views/js/reportes_ajax.js

document.addEventListener('DOMContentLoaded', function() {
    const btnAnterior = document.getElementById('btn-anterior');
    const btnSiguiente = document.getElementById('btn-siguiente');
    const resumenContainer = document.getElementById('resumen-filtrado-container');
    const tablaContainer = document.getElementById('tabla-listado-container');
    const spinner = document.getElementById('loading-spinner');
    const rangoFechasSpan = document.getElementById('rango-fechas-actual');
    
    // Verifica que las variables PHP globales estén definidas
    if (typeof currentGrado === 'undefined' || typeof currentSeccion === 'undefined') {
        console.error("Error: Variables PHP (grado/seccion) no definidas en la vista.");
        return;
    }

    // ----------------------------------------------------
    // BOTONES NUEVOS PARA ALTERNAR ENTRE VISTAS
    // ----------------------------------------------------
    const btnVistaDia = document.getElementById('btn-vista-dia');
    const btnVistaAnalitica = document.getElementById('btn-vista-analitica');

    const contVistaDia = document.getElementById('vista-dia');
    const contVistaAnalitica = document.getElementById('vista-analitica');

    if (btnVistaDia && btnVistaAnalitica && contVistaDia && contVistaAnalitica) {
        btnVistaDia.addEventListener('click', () => {
            contVistaDia.style.display = 'block';
            contVistaAnalitica.style.display = 'none';

            btnVistaDia.classList.add('active-switch');
            btnVistaAnalitica.classList.remove('active-switch');
        });

        btnVistaAnalitica.addEventListener('click', () => {
            contVistaDia.style.display = 'none';
            contVistaAnalitica.style.display = 'block';

            btnVistaAnalitica.classList.add('active-switch');
            btnVistaDia.classList.remove('active-switch');
        });
    }

    // ----------------------------------------------------
    // FUNCIÓN PRINCIPAL: Llama al endpoint AJAX y actualiza el DOM
    // ----------------------------------------------------
    function cargarReporte(nuevaSemana) {
        // 1. Mostrar spinner y limpiar contenedores
        if (spinner) spinner.style.display = 'block';
        if (resumenContainer) resumenContainer.innerHTML = '';
        if (tablaContainer) tablaContainer.innerHTML = '';

        // 2. Construir la URL de la petición AJAX
        // 💡 ¡AJUSTA LA RUTA A TU ENDPOINT get_reporte_ajax.php!
        const urlEndpoint = 'get_reporte_ajax.php'; 
        const params = new URLSearchParams({
            grado: currentGrado,
            seccion: currentSeccion,
            semana: nuevaSemana,
            // Puedes añadir fecha_dia: 'si corresponde'
        });

        fetch(`${urlEndpoint}?${params.toString()}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                // 3. Inyectar el nuevo HTML en los contenedores
                if (resumenContainer) resumenContainer.innerHTML = data.html_resumen;
                if (tablaContainer) tablaContainer.innerHTML = data.html_tabla;

                // 4. Actualizar el rango de fechas visible
                // 💡 Nota: Necesitarás una función en PHP para formatear estas fechas
                if (rangoFechasSpan) {
                     rangoFechasSpan.textContent = `${data.fecha_inicio} - ${data.fecha_fin}`;
                }
                
                // 5. Actualizar la variable global de la semana actual (clave para la navegación)
                semanaFiltro = nuevaSemana;
                
            })
            .catch(error => {
                console.error("Error al cargar el reporte:", error);
                if (resumenContainer) resumenContainer.innerHTML = `<p class="error">Error al cargar datos: ${error.message}</p>`;
            })
            .finally(() => {
                // 6. Ocultar el spinner
                if (spinner) spinner.style.display = 'none';
            });
    }

    // ----------------------------------------------------
    // LÓGICA DE NAVEGACIÓN (PRÓXIMA/ANTERIOR SEMANA)
    // ----------------------------------------------------

    // Función auxiliar para manipular la semana (usa la librería dayjs si la tienes, o una lógica simple)
    function manipularSemana(semanaActual, incremento) {
        // Implementación simple basada en la estructura 'YYYY-Wnn'
        let [year, weekStr] = semanaActual.split('-W');
        let week = parseInt(weekStr);
        let yearInt = parseInt(year);
        
        week += incremento;

        if (week > 52) {
            yearInt += 1;
            week = 1;
        } else if (week < 1) {
            yearInt -= 1;
            week = 52; // Asumimos 52 semanas
        }
        
        // Formato 'YYYY-Wnn' (asegura el '0' inicial si es < 10)
        return `${yearInt}-W${String(week).padStart(2, '0')}`;
    }

    if (btnAnterior) {
        btnAnterior.addEventListener('click', () => {
            const nuevaSemana = manipularSemana(semanaFiltro, -1);
            cargarReporte(nuevaSemana);
        });
    }

    if (btnSiguiente) {
        btnSiguiente.addEventListener('click', () => {
            const nuevaSemana = manipularSemana(semanaFiltro, 1);
            cargarReporte(nuevaSemana);
        });
    }
    
    // Carga inicial al iniciar (puede ser útil si la carga inicial no usa AJAX)
    // cargarReporte(semanaFiltro);
});