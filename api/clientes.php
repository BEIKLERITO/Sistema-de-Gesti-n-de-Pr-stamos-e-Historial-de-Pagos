<?php
/**
 * API REST para operaciones CRUD de clientes
 * Maneja las peticiones AJAX desde el frontend
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../models/Cliente.php';

$method = $_SERVER['REQUEST_METHOD'];
$cliente = new Cliente();

// Obtener datos del cuerpo de la petición
$data = json_decode(file_get_contents('php://input'), true);

// Si no hay datos JSON, usar POST normal
if (empty($data) && $method === 'POST') {
    $data = $_POST;
}

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            // Obtener un cliente específico
            $result = $cliente->getById($_GET['id']);
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Cliente no encontrado'
                ], JSON_UNESCAPED_UNICODE);
            }
        } else {
            // Obtener todos los clientes
            $result = $cliente->getAll();
            echo json_encode([
                'success' => true,
                'data' => $result
            ], JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'POST':
        // Validación de datos
        $errors = validateClienteData($data);
        
        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $errors
            ], JSON_UNESCAPED_UNICODE);
            break;
        }

        // Verificar si el DNI ya existe
        $existing = $cliente->getByDni($data['dni']);
        if ($existing) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'El DNI ya está registrado',
                'errors' => ['dni' => 'Este DNI ya existe en el sistema']
            ], JSON_UNESCAPED_UNICODE);
            break;
        }

        // Asignar datos al modelo
        $cliente->dni = $data['dni'];
        $cliente->nombre = $data['nombre'];
        $cliente->apellido = $data['apellido'];
        $cliente->genero = $data['genero'] ?? 'masculino';
        $cliente->telefono = $data['telefono'] ?? '';
        $cliente->email = $data['email'] ?? '';
        $cliente->direccion = $data['direccion'] ?? '';
        $cliente->estado = $data['estado'] ?? 'activo';

        try {
            if ($cliente->create()) {
                http_response_code(201);
                echo json_encode([
                    'success' => true,
                    'message' => 'Cliente creado exitosamente',
                    'id' => $cliente->id
                ], JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Error al crear el cliente'
                ], JSON_UNESCAPED_UNICODE);
            }
        } catch (PDOException $e) {
            http_response_code(500);
            $errorMessage = 'Error al crear el cliente';
            // Si el error es por columna faltante, dar mensaje más específico
            if (strpos($e->getMessage(), 'genero') !== false || strpos($e->getMessage(), 'Unknown column') !== false) {
                $errorMessage = 'Error: Falta la columna "genero" en la base de datos. Por favor ejecuta el script de actualización.';
            }
            echo json_encode([
                'success' => false,
                'message' => $errorMessage,
                'error' => $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'PUT':
        // Validación de datos
        if (!isset($data['id'])) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID de cliente requerido'
            ], JSON_UNESCAPED_UNICODE);
            break;
        }

        $errors = validateClienteData($data);
        
        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $errors
            ], JSON_UNESCAPED_UNICODE);
            break;
        }

        // Verificar si el DNI ya existe en otro cliente
        $existing = $cliente->getByDni($data['dni']);
        if ($existing && $existing['id'] != $data['id']) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'El DNI ya está registrado',
                'errors' => ['dni' => 'Este DNI ya existe en el sistema']
            ], JSON_UNESCAPED_UNICODE);
            break;
        }

        // Asignar datos al modelo
        $cliente->id = $data['id'];
        $cliente->dni = $data['dni'];
        $cliente->nombre = $data['nombre'];
        $cliente->apellido = $data['apellido'];
        $cliente->genero = $data['genero'] ?? 'masculino';
        $cliente->telefono = $data['telefono'] ?? '';
        $cliente->email = $data['email'] ?? '';
        $cliente->direccion = $data['direccion'] ?? '';
        $cliente->estado = $data['estado'] ?? 'activo';

        if ($cliente->update()) {
            echo json_encode([
                'success' => true,
                'message' => 'Cliente actualizado exitosamente'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al actualizar el cliente'
            ], JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'DELETE':
        if (!isset($_GET['id'])) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID de cliente requerido'
            ], JSON_UNESCAPED_UNICODE);
            break;
        }

        if ($cliente->delete($_GET['id'])) {
            echo json_encode([
                'success' => true,
                'message' => 'Cliente eliminado exitosamente'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'No se puede eliminar el cliente porque tiene préstamos asociados'
            ], JSON_UNESCAPED_UNICODE);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Método no permitido'
        ], JSON_UNESCAPED_UNICODE);
        break;
}

/**
 * Valida los datos del cliente
 * @param array $data
 * @return array
 */
function validateClienteData($data) {
    $errors = [];

    if (empty($data['dni']) || strlen($data['dni']) < 3) {
        $errors['dni'] = 'El DNI es requerido y debe tener al menos 3 caracteres';
    }

    if (empty($data['nombre']) || strlen(trim($data['nombre'])) < 2) {
        $errors['nombre'] = 'El nombre es requerido y debe tener al menos 2 caracteres';
    }

    if (empty($data['apellido']) || strlen(trim($data['apellido'])) < 2) {
        $errors['apellido'] = 'El apellido es requerido y debe tener al menos 2 caracteres';
    }

    if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'El formato del email no es válido';
    }

    if (isset($data['genero']) && !in_array($data['genero'], ['masculino', 'femenino', 'otro'])) {
        $errors['genero'] = 'El género seleccionado no es válido';
    }

    return $errors;
}
