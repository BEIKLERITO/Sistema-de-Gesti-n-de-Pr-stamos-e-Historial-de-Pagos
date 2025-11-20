/**
 * JavaScript para la página principal
 * Carga estadísticas de préstamos
 */

document.addEventListener('DOMContentLoaded', function() {
    cargarEstadisticas();
});

/**
 * Carga las estadísticas de préstamos
 */
function cargarEstadisticas() {
    fetch('api/prestamos.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const prestamos = data.data;
                
                // Total de préstamos activos (vigentes)
                const totalVigentes = prestamos.filter(p => p.estado === 'vigente').length;
                document.getElementById('total-prestamos').textContent = totalVigentes;
                
                // Préstamos pagados
                const totalPagados = prestamos.filter(p => p.estado === 'pagado').length;
                document.getElementById('prestamos-pagados').textContent = totalPagados;
                
                // Préstamos vencidos
                const totalVencidos = prestamos.filter(p => p.estado === 'vencido').length;
                document.getElementById('prestamos-vencidos').textContent = totalVencidos;
            }
        })
        .catch(error => {
            console.error('Error al cargar estadísticas:', error);
        });
}

