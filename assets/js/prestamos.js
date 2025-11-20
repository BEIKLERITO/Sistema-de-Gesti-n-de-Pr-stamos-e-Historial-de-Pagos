/**
 * JavaScript para gestión de préstamos
 * Maneja operaciones CRUD mediante AJAX
 */

let prestamoIdToDelete = null;
let prestamosData = [];

// Inicialización cuando el DOM está listo
document.addEventListener('DOMContentLoaded', function() {
    cargarClientes();
    cargarPrestamos();
    
    // Configurar evento del formulario
    document.getElementById('prestamoForm').addEventListener('submit', guardarPrestamo);
    
    // Configurar evento para calcular fecha de vencimiento
    document.getElementById('fecha_prestamo').addEventListener('change', calcularFechaVencimiento);
    document.getElementById('plazo_meses').addEventListener('change', calcularFechaVencimiento);
    
    // Configurar fecha de préstamo por defecto (hoy)
    document.getElementById('fecha_prestamo').valueAsDate = new Date();
});

/**
 * Carga la lista de clientes en el select
 */
function cargarClientes() {
    fetch('api/clientes.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('cliente_id');
                select.innerHTML = '<option value="">Seleccione un cliente</option>';
                data.data.forEach(cliente => {
                    const option = document.createElement('option');
                    option.value = cliente.id;
                    option.textContent = `${cliente.nombre} ${cliente.apellido} - ${cliente.dni}`;
                    select.appendChild(option);
                });
            }
        })
        .catch(error => {
            console.error('Error al cargar clientes:', error);
            mostrarAlerta('Error al cargar la lista de clientes', 'danger');
        });
}

/**
 * Carga todos los préstamos y los muestra en la tabla
 */
function cargarPrestamos() {
    fetch('api/prestamos.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                prestamosData = data.data;
                mostrarPrestamos(data.data);
            } else {
                mostrarAlerta('Error al cargar los préstamos', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarAlerta('Error al cargar los préstamos', 'danger');
        });
}

/**
 * Muestra los préstamos en la tabla
 */
function mostrarPrestamos(prestamos) {
    const tbody = document.getElementById('prestamosTableBody');
    
    if (prestamos.length === 0) {
        tbody.innerHTML = '<tr><td colspan="11" class="text-center">No hay préstamos registrados</td></tr>';
        return;
    }
    
    tbody.innerHTML = prestamos.map(prestamo => {
        const estadoClass = `badge-${prestamo.estado}`;
        const saldoPendiente = parseFloat(prestamo.saldo_pendiente || prestamo.monto);
        const saldoClass = saldoPendiente <= 0 ? 'text-success' : 'text-danger';
        
        return `
            <tr>
                <td>${prestamo.id}</td>
                <td>${prestamo.cliente_nombre} ${prestamo.cliente_apellido}</td>
                <td>${prestamo.cliente_dni}</td>
                <td>S/ ${parseFloat(prestamo.monto).toFixed(2)}</td>
                <td>${parseFloat(prestamo.tasa_interes).toFixed(2)}%</td>
                <td>${prestamo.plazo_meses}</td>
                <td>${formatearFecha(prestamo.fecha_prestamo)}</td>
                <td>${formatearFecha(prestamo.fecha_vencimiento)}</td>
                <td class="${saldoClass} fw-bold">S/ ${saldoPendiente.toFixed(2)}</td>
                <td><span class="badge ${estadoClass}">${prestamo.estado.toUpperCase()}</span></td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="editarPrestamo(${prestamo.id})" title="Editar">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="confirmarEliminar(${prestamo.id})" title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    }).join('');
}

/**
 * Prepara el formulario para crear un nuevo préstamo
 */
function nuevoPrestamo() {
    document.getElementById('prestamoModalLabel').innerHTML = '<i class="bi bi-cash-stack"></i> Nuevo Préstamo';
    document.getElementById('prestamoForm').reset();
    document.getElementById('prestamo_id').value = '';
    document.getElementById('fecha_prestamo').valueAsDate = new Date();
    
    // Limpiar mensajes de error
    limpiarErrores();
}

/**
 * Carga los datos de un préstamo para editar
 */
function editarPrestamo(id) {
    fetch(`api/prestamos.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const prestamo = data.data;
                document.getElementById('prestamoModalLabel').innerHTML = '<i class="bi bi-pencil"></i> Editar Préstamo';
                document.getElementById('prestamo_id').value = prestamo.id;
                document.getElementById('cliente_id').value = prestamo.cliente_id;
                document.getElementById('monto').value = prestamo.monto;
                document.getElementById('tasa_interes').value = prestamo.tasa_interes;
                document.getElementById('plazo_meses').value = prestamo.plazo_meses;
                document.getElementById('fecha_prestamo').value = prestamo.fecha_prestamo;
                document.getElementById('fecha_vencimiento').value = prestamo.fecha_vencimiento;
                document.getElementById('estado').value = prestamo.estado;
                document.getElementById('descripcion').value = prestamo.descripcion || '';
                
                limpiarErrores();
                
                const modal = new bootstrap.Modal(document.getElementById('prestamoModal'));
                modal.show();
            } else {
                mostrarAlerta('Error al cargar el préstamo', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarAlerta('Error al cargar el préstamo', 'danger');
        });
}

/**
 * Guarda o actualiza un préstamo
 */
function guardarPrestamo(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Validación frontend
    if (!validarFormulario(data)) {
        return;
    }
    
    const isEdit = data.id !== '';
    const url = 'api/prestamos.php';
    const method = isEdit ? 'PUT' : 'POST';
    
    // Mostrar loading
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Guardando...';
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            mostrarAlerta(result.message, 'success');
            const modal = bootstrap.Modal.getInstance(document.getElementById('prestamoModal'));
            modal.hide();
            cargarPrestamos();
        } else {
            if (result.errors) {
                mostrarErrores(result.errors);
            } else {
                mostrarAlerta(result.message || 'Error al guardar el préstamo', 'danger');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('Error al guardar el préstamo', 'danger');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
}

/**
 * Valida el formulario en el frontend
 */
function validarFormulario(data) {
    let isValid = true;
    limpiarErrores();
    
    if (!data.cliente_id || data.cliente_id === '') {
        mostrarError('cliente_id', 'Debe seleccionar un cliente');
        isValid = false;
    }
    
    if (!data.monto || parseFloat(data.monto) <= 0) {
        mostrarError('monto', 'El monto debe ser mayor a cero');
        isValid = false;
    }
    
    if (!data.tasa_interes || parseFloat(data.tasa_interes) < 0 || parseFloat(data.tasa_interes) > 100) {
        mostrarError('tasa_interes', 'La tasa de interés debe estar entre 0 y 100');
        isValid = false;
    }
    
    if (!data.plazo_meses || parseInt(data.plazo_meses) <= 0) {
        mostrarError('plazo_meses', 'El plazo debe ser mayor a cero');
        isValid = false;
    }
    
    if (!data.fecha_prestamo) {
        mostrarError('fecha_prestamo', 'La fecha de préstamo es requerida');
        isValid = false;
    }
    
    if (!data.fecha_vencimiento) {
        mostrarError('fecha_vencimiento', 'La fecha de vencimiento es requerida');
        isValid = false;
    }
    
    if (data.fecha_prestamo && data.fecha_vencimiento) {
        if (new Date(data.fecha_vencimiento) <= new Date(data.fecha_prestamo)) {
            mostrarError('fecha_vencimiento', 'La fecha de vencimiento debe ser posterior a la fecha de préstamo');
            isValid = false;
        }
    }
    
    return isValid;
}

/**
 * Calcula la fecha de vencimiento basada en la fecha de préstamo y el plazo
 */
function calcularFechaVencimiento() {
    const fechaPrestamo = document.getElementById('fecha_prestamo').value;
    const plazoMeses = parseInt(document.getElementById('plazo_meses').value);
    
    if (fechaPrestamo && plazoMeses > 0) {
        const fecha = new Date(fechaPrestamo);
        fecha.setMonth(fecha.getMonth() + plazoMeses);
        document.getElementById('fecha_vencimiento').value = fecha.toISOString().split('T')[0];
    }
}

/**
 * Confirma la eliminación de un préstamo
 */
function confirmarEliminar(id) {
    prestamoIdToDelete = id;
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
    
    document.getElementById('confirmDeleteBtn').onclick = eliminarPrestamo;
}

/**
 * Elimina un préstamo
 */
function eliminarPrestamo() {
    if (!prestamoIdToDelete) return;
    
    fetch(`api/prestamos.php?id=${prestamoIdToDelete}`, {
        method: 'DELETE'
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            mostrarAlerta(result.message, 'success');
            const modal = bootstrap.Modal.getInstance(document.getElementById('deleteModal'));
            modal.hide();
            cargarPrestamos();
        } else {
            mostrarAlerta(result.message || 'Error al eliminar el préstamo', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('Error al eliminar el préstamo', 'danger');
    });
    
    prestamoIdToDelete = null;
}

/**
 * Muestra un error en un campo específico
 */
function mostrarError(fieldName, message) {
    const field = document.getElementById(fieldName);
    field.classList.add('is-invalid');
    const feedback = field.parentElement.querySelector('.invalid-feedback');
    if (feedback) {
        feedback.textContent = message;
    }
}

/**
 * Muestra múltiples errores
 */
function mostrarErrores(errors) {
    Object.keys(errors).forEach(fieldName => {
        mostrarError(fieldName, errors[fieldName]);
    });
}

/**
 * Limpia todos los errores del formulario
 */
function limpiarErrores() {
    document.querySelectorAll('.is-invalid').forEach(field => {
        field.classList.remove('is-invalid');
    });
}

/**
 * Muestra una alerta
 */
function mostrarAlerta(mensaje, tipo) {
    const alertContainer = document.getElementById('alert-container');
    const alertId = 'alert-' + Date.now();
    const alert = `
        <div id="${alertId}" class="alert alert-${tipo} alert-dismissible fade show" role="alert">
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    alertContainer.innerHTML = alert;
    
    // Auto-cerrar después de 5 segundos
    setTimeout(() => {
        const alertElement = document.getElementById(alertId);
        if (alertElement) {
            const bsAlert = new bootstrap.Alert(alertElement);
            bsAlert.close();
        }
    }, 5000);
}

/**
 * Formatea una fecha
 */
function formatearFecha(fecha) {
    if (!fecha) return '-';
    const date = new Date(fecha);
    return date.toLocaleDateString('es-ES', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit'
    });
}

