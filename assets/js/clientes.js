/**
 * JavaScript para gestión de clientes
 * Maneja operaciones CRUD mediante AJAX
 */

let clienteIdToDelete = null;
let clientesData = [];

// Inicialización cuando el DOM está listo
document.addEventListener('DOMContentLoaded', function() {
    cargarClientes();
    
    // Configurar evento del formulario
    document.getElementById('clienteForm').addEventListener('submit', guardarCliente);
    
    // Inicializar preview del icono de género
    actualizarIconoGenero();
});

/**
 * Carga todos los clientes y los muestra en la tabla
 */
function cargarClientes() {
    fetch('api/clientes.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                clientesData = data.data;
                mostrarClientes(data.data);
            } else {
                mostrarAlerta('Error al cargar los clientes', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarAlerta('Error al cargar los clientes', 'danger');
        });
}

/**
 * Muestra los clientes en la tabla
 */
function mostrarClientes(clientes) {
    const tbody = document.getElementById('clientesTableBody');
    
    if (clientes.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" class="text-center">No hay clientes registrados</td></tr>';
        return;
    }
    
    tbody.innerHTML = clientes.map(cliente => {
        // Icono de género - Perfil de usuario
        let generoIcon = '';
        const genero = cliente.genero || 'masculino'; // Default a masculino si no existe
        
        if (genero === 'masculino') {
            generoIcon = `<div class="genero-icon masculino"><i class="bi bi-person-fill"></i></div>`;
        } else if (genero === 'femenino') {
            generoIcon = `<div class="genero-icon femenino"><i class="bi bi-person-fill"></i></div>`;
        } else {
            generoIcon = `<div class="genero-icon otro"><i class="bi bi-person-fill"></i></div>`;
        }
        
        const estadoClass = cliente.estado === 'activo' ? 'badge-success' : 'badge-secondary';
        const prestamosVigentes = cliente.prestamos_vigentes || 0;
        const totalPrestamos = cliente.total_prestamos || 0;
        
        return `
            <tr>
                <td>${cliente.id}</td>
                <td class="text-center">${generoIcon}</td>
                <td>${cliente.dni}</td>
                <td>${cliente.nombre} ${cliente.apellido}</td>
                <td>${cliente.telefono || '-'}</td>
                <td>${cliente.email || '-'}</td>
                <td>
                    <span class="badge bg-info">${totalPrestamos} total</span>
                    ${prestamosVigentes > 0 ? `<span class="badge bg-warning">${prestamosVigentes} vigentes</span>` : ''}
                </td>
                <td><span class="badge ${estadoClass}">${cliente.estado.toUpperCase()}</span></td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="editarCliente(${cliente.id})" title="Editar">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="confirmarEliminar(${cliente.id})" title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    }).join('');
}

/**
 * Actualiza el icono de género en el preview del formulario
 */
function actualizarIconoGenero() {
    const generoSelect = document.getElementById('genero');
    const previewDiv = document.getElementById('genero-icon-preview');
    
    if (generoSelect && previewDiv) {
        const genero = generoSelect.value;
        // Remover todas las clases de género
        previewDiv.classList.remove('masculino', 'femenino', 'otro');
        // Agregar la clase correspondiente
        previewDiv.classList.add(genero);
    }
}

/**
 * Prepara el formulario para crear un nuevo cliente
 */
function nuevoCliente() {
    document.getElementById('clienteModalLabel').innerHTML = '<i class="bi bi-person-plus"></i> Nuevo Cliente';
    document.getElementById('clienteForm').reset();
    document.getElementById('cliente_id').value = '';
    document.getElementById('estado').value = 'activo';
    document.getElementById('genero').value = 'masculino';
    
    // Actualizar icono de género
    actualizarIconoGenero();
    
    // Limpiar mensajes de error
    limpiarErrores();
}

/**
 * Carga los datos de un cliente para editar
 */
function editarCliente(id) {
    fetch(`api/clientes.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const cliente = data.data;
                document.getElementById('clienteModalLabel').innerHTML = '<i class="bi bi-pencil"></i> Editar Cliente';
                document.getElementById('cliente_id').value = cliente.id;
                document.getElementById('dni').value = cliente.dni;
                document.getElementById('nombre').value = cliente.nombre;
                document.getElementById('apellido').value = cliente.apellido;
                document.getElementById('genero').value = cliente.genero || 'masculino';
                document.getElementById('telefono').value = cliente.telefono || '';
                document.getElementById('email').value = cliente.email || '';
                document.getElementById('direccion').value = cliente.direccion || '';
                document.getElementById('estado').value = cliente.estado;
                
                // Actualizar icono de género
                actualizarIconoGenero();
                
                limpiarErrores();
                
                const modal = new bootstrap.Modal(document.getElementById('clienteModal'));
                modal.show();
            } else {
                mostrarAlerta('Error al cargar el cliente', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarAlerta('Error al cargar el cliente', 'danger');
        });
}

/**
 * Guarda o actualiza un cliente
 */
function guardarCliente(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Validación frontend
    if (!validarFormulario(data)) {
        return;
    }
    
    const isEdit = data.id !== '';
    const url = 'api/clientes.php';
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
            const modal = bootstrap.Modal.getInstance(document.getElementById('clienteModal'));
            modal.hide();
            cargarClientes();
        } else {
            if (result.errors) {
                mostrarErrores(result.errors);
            } else {
                mostrarAlerta(result.message || 'Error al guardar el cliente', 'danger');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('Error al guardar el cliente', 'danger');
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
    
    if (!data.dni || data.dni.trim().length < 3) {
        mostrarError('dni', 'El DNI debe tener al menos 3 caracteres');
        isValid = false;
    }
    
    if (!data.nombre || data.nombre.trim().length < 2) {
        mostrarError('nombre', 'El nombre debe tener al menos 2 caracteres');
        isValid = false;
    }
    
    if (!data.apellido || data.apellido.trim().length < 2) {
        mostrarError('apellido', 'El apellido debe tener al menos 2 caracteres');
        isValid = false;
    }
    
    if (data.email && !validarEmail(data.email)) {
        mostrarError('email', 'El formato del email no es válido');
        isValid = false;
    }
    
    return isValid;
}

/**
 * Valida formato de email
 */
function validarEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

/**
 * Confirma la eliminación de un cliente
 */
function confirmarEliminar(id) {
    clienteIdToDelete = id;
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
    
    document.getElementById('confirmDeleteBtn').onclick = eliminarCliente;
}

/**
 * Elimina un cliente
 */
function eliminarCliente() {
    if (!clienteIdToDelete) return;
    
    fetch(`api/clientes.php?id=${clienteIdToDelete}`, {
        method: 'DELETE'
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            mostrarAlerta(result.message, 'success');
            const modal = bootstrap.Modal.getInstance(document.getElementById('deleteModal'));
            modal.hide();
            cargarClientes();
        } else {
            mostrarAlerta(result.message || 'Error al eliminar el cliente', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('Error al eliminar el cliente', 'danger');
    });
    
    clienteIdToDelete = null;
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

