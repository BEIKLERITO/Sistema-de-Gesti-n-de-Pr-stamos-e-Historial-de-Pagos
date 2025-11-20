/**
 * JavaScript para gestión de pagos
 * Maneja operaciones CRUD mediante AJAX
 */

let pagoIdToDelete = null;
let pagosData = [];

// Inicialización cuando el DOM está listo
document.addEventListener('DOMContentLoaded', function() {
    cargarPrestamos();
    cargarPagos();
    
    // Configurar evento del formulario
    document.getElementById('pagoForm').addEventListener('submit', guardarPago);
    
    // Configurar fecha de pago por defecto (hoy)
    document.getElementById('fecha_pago').valueAsDate = new Date();
    
    // Evento para actualizar información del préstamo seleccionado
    document.getElementById('prestamo_id').addEventListener('change', actualizarInfoPrestamo);
    
    // Evento para mostrar/ocultar número de cuota según tipo de pago
    document.getElementById('tipo_pago').addEventListener('change', function() {
        const numeroCuotaField = document.getElementById('numero_cuota');
        if (this.value === 'cuota') {
            numeroCuotaField.parentElement.style.display = 'block';
        } else {
            numeroCuotaField.parentElement.style.display = 'none';
            numeroCuotaField.value = '';
        }
    });
});

/**
 * Carga la lista de préstamos en el select
 */
function cargarPrestamos() {
    fetch('api/prestamos_list.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('prestamo_id');
                select.innerHTML = '<option value="">Seleccione un préstamo</option>';
                data.data.forEach(prestamo => {
                    const option = document.createElement('option');
                    option.value = prestamo.id;
                    const saldo = parseFloat(prestamo.saldo_pendiente).toFixed(2);
                    option.textContent = `Préstamo #${prestamo.id} - ${prestamo.nombre} ${prestamo.apellido} (DNI: ${prestamo.dni}) - Saldo: S/ ${saldo}`;
                    option.setAttribute('data-monto', prestamo.monto);
                    option.setAttribute('data-saldo', prestamo.saldo_pendiente);
                    option.setAttribute('data-cliente', `${prestamo.nombre} ${prestamo.apellido}`);
                    select.appendChild(option);
                });
            }
        })
        .catch(error => {
            console.error('Error al cargar préstamos:', error);
            mostrarAlerta('Error al cargar la lista de préstamos', 'danger');
        });
}

/**
 * Actualiza la información del préstamo seleccionado
 */
function actualizarInfoPrestamo() {
    const select = document.getElementById('prestamo_id');
    const selectedOption = select.options[select.selectedIndex];
    const infoDiv = document.getElementById('prestamo_info');
    
    if (selectedOption.value) {
        const monto = parseFloat(selectedOption.getAttribute('data-monto')).toFixed(2);
        const saldo = parseFloat(selectedOption.getAttribute('data-saldo')).toFixed(2);
        const cliente = selectedOption.getAttribute('data-cliente');
        infoDiv.innerHTML = `<strong>Cliente:</strong> ${cliente} | <strong>Monto:</strong> S/ ${monto} | <strong>Saldo pendiente:</strong> S/ ${saldo}`;
    } else {
        infoDiv.innerHTML = '';
    }
}

/**
 * Carga todos los pagos y los muestra en la tabla
 */
function cargarPagos() {
    fetch('api/pagos.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                pagosData = data.data;
                mostrarPagos(data.data);
            } else {
                mostrarAlerta('Error al cargar los pagos', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarAlerta('Error al cargar los pagos', 'danger');
        });
}

/**
 * Muestra los pagos en la tabla
 */
function mostrarPagos(pagos) {
    const tbody = document.getElementById('pagosTableBody');
    
    if (pagos.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" class="text-center">No hay pagos registrados</td></tr>';
        return;
    }
    
    tbody.innerHTML = pagos.map(pago => {
        const tipoClass = {
            'cuota': 'badge-primary',
            'abono': 'badge-info',
            'pago_total': 'badge-success'
        }[pago.tipo_pago] || 'badge-secondary';
        
        return `
            <tr>
                <td>${pago.id}</td>
                <td>Préstamo #${pago.prestamo_id}</td>
                <td>${pago.cliente_nombre} ${pago.cliente_apellido}<br><small class="text-muted">DNI: ${pago.cliente_dni}</small></td>
                <td class="fw-bold text-success">S/ ${parseFloat(pago.monto_pago).toFixed(2)}</td>
                <td>${formatearFecha(pago.fecha_pago)}</td>
                <td><span class="badge ${tipoClass}">${pago.tipo_pago.toUpperCase()}</span></td>
                <td>${pago.numero_cuota || '-'}</td>
                <td>${pago.observaciones || '-'}</td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="editarPago(${pago.id})" title="Editar">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="confirmarEliminar(${pago.id})" title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    }).join('');
}

/**
 * Prepara el formulario para crear un nuevo pago
 */
function nuevoPago() {
    document.getElementById('pagoModalLabel').innerHTML = '<i class="bi bi-receipt"></i> Nuevo Pago';
    document.getElementById('pagoForm').reset();
    document.getElementById('pago_id').value = '';
    document.getElementById('fecha_pago').valueAsDate = new Date();
    document.getElementById('tipo_pago').value = 'cuota';
    document.getElementById('prestamo_info').innerHTML = '';
    
    // Limpiar mensajes de error
    limpiarErrores();
}

/**
 * Carga los datos de un pago para editar
 */
function editarPago(id) {
    fetch(`api/pagos.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const pago = data.data;
                document.getElementById('pagoModalLabel').innerHTML = '<i class="bi bi-pencil"></i> Editar Pago';
                document.getElementById('pago_id').value = pago.id;
                document.getElementById('prestamo_id').value = pago.prestamo_id;
                document.getElementById('monto_pago').value = pago.monto_pago;
                document.getElementById('fecha_pago').value = pago.fecha_pago;
                document.getElementById('tipo_pago').value = pago.tipo_pago;
                document.getElementById('numero_cuota').value = pago.numero_cuota || '';
                document.getElementById('observaciones').value = pago.observaciones || '';
                
                // Actualizar info del préstamo
                actualizarInfoPrestamo();
                
                // Mostrar/ocultar número de cuota
                const numeroCuotaField = document.getElementById('numero_cuota');
                if (pago.tipo_pago === 'cuota') {
                    numeroCuotaField.parentElement.style.display = 'block';
                } else {
                    numeroCuotaField.parentElement.style.display = 'none';
                }
                
                limpiarErrores();
                
                const modal = new bootstrap.Modal(document.getElementById('pagoModal'));
                modal.show();
            } else {
                mostrarAlerta('Error al cargar el pago', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarAlerta('Error al cargar el pago', 'danger');
        });
}

/**
 * Guarda o actualiza un pago
 */
function guardarPago(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Limpiar número_cuota si está vacío
    if (!data.numero_cuota || data.numero_cuota === '') {
        data.numero_cuota = null;
    }
    
    // Validación frontend
    if (!validarFormulario(data)) {
        return;
    }
    
    const isEdit = data.id !== '';
    const url = 'api/pagos.php';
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
            const modal = bootstrap.Modal.getInstance(document.getElementById('pagoModal'));
            modal.hide();
            cargarPagos();
            cargarPrestamos(); // Recargar para actualizar saldos
        } else {
            if (result.errors) {
                mostrarErrores(result.errors);
            } else {
                mostrarAlerta(result.message || 'Error al guardar el pago', 'danger');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('Error al guardar el pago', 'danger');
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
    
    if (!data.prestamo_id || data.prestamo_id === '') {
        mostrarError('prestamo_id', 'Debe seleccionar un préstamo');
        isValid = false;
    }
    
    if (!data.monto_pago || parseFloat(data.monto_pago) <= 0) {
        mostrarError('monto_pago', 'El monto debe ser mayor a cero');
        isValid = false;
    }
    
    if (!data.fecha_pago) {
        mostrarError('fecha_pago', 'La fecha de pago es requerida');
        isValid = false;
    }
    
    if (data.tipo_pago === 'cuota' && (!data.numero_cuota || parseInt(data.numero_cuota) <= 0)) {
        mostrarError('numero_cuota', 'El número de cuota es requerido para pagos tipo cuota');
        isValid = false;
    }
    
    return isValid;
}

/**
 * Confirma la eliminación de un pago
 */
function confirmarEliminar(id) {
    pagoIdToDelete = id;
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
    
    document.getElementById('confirmDeleteBtn').onclick = eliminarPago;
}

/**
 * Elimina un pago
 */
function eliminarPago() {
    if (!pagoIdToDelete) return;
    
    fetch(`api/pagos.php?id=${pagoIdToDelete}`, {
        method: 'DELETE'
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            mostrarAlerta(result.message, 'success');
            const modal = bootstrap.Modal.getInstance(document.getElementById('deleteModal'));
            modal.hide();
            cargarPagos();
            cargarPrestamos(); // Recargar para actualizar saldos
        } else {
            mostrarAlerta(result.message || 'Error al eliminar el pago', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('Error al eliminar el pago', 'danger');
    });
    
    pagoIdToDelete = null;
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

