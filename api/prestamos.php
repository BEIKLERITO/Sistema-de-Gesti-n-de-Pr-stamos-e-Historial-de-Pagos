<?php
/**
 * API REST para operaciones CRUD de préstamos
 * Maneja las peticiones AJAX desde el frontend
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../models/Prestamo.php';

$method = $_SERVER['REQUEST_METHOD'];
$prestamo = new Prestamo();

// Obtener datos del cuerpo de la petición
$data = json_decode(file_get_contents('php://input'), true);

// Si no hay datos JSON, usar POST normal
if (empty($data) && $method === 'POST') {
    $data = $_POST;
}

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            // Obtener un préstamo específico
            $result = $prestamo->getById($_GET['id']);
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Préstamo no encontrado'
                ], JSON_UNESCAPED_UNICODE);
            }
        } else {
            // Obtener todos los préstamos
            $result = $prestamo->getAll();
            echo json_encode([
                'success' => true,
                'data' => $result
            ], JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'POST':
        // Validación de datos
        $errors = validatePrestamoData($data);
        
        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $errors
            ], JSON_UNESCAPED_UNICODE);
            break;
        }

        // Asignar datos al modelo
        $prestamo->cliente_id = $data['cliente_id'];
        $prestamo->monto = $data['monto'];
        $prestamo->tasa_interes = $data['tasa_interes'];
        $prestamo->plazo_meses = $data['plazo_meses'];
        $prestamo->fecha_prestamo = $data['fecha_prestamo'];
        $prestamo->fecha_vencimiento = $data['fecha_vencimiento'];
        $prestamo->estado = $data['estado'] ?? 'vigente';
        $prestamo->descripcion = $data['descripcion'] ?? '';

        if ($prestamo->create()) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Préstamo creado exitosamente',
                'id' => $prestamo->id
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al crear el préstamo'
            ], JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'PUT':
        // Validación de datos
        if (!isset($data['id'])) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID de préstamo requerido'
            ], JSON_UNESCAPED_UNICODE);
            break;
        }

        $errors = validatePrestamoData($data);
        
        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $errors
            ], JSON_UNESCAPED_UNICODE);
            break;
        }

        // Asignar datos al modelo
        $prestamo->id = $data['id'];
        $prestamo->cliente_id = $data['cliente_id'];
        $prestamo->monto = $data['monto'];
        $prestamo->tasa_interes = $data['tasa_interes'];
        $prestamo->plazo_meses = $data['plazo_meses'];
        $prestamo->fecha_prestamo = $data['fecha_prestamo'];
        $prestamo->fecha_vencimiento = $data['fecha_vencimiento'];
        $prestamo->estado = $data['estado'] ?? 'vigente';
        $prestamo->descripcion = $data['descripcion'] ?? '';

        if ($prestamo->update()) {
            echo json_encode([
                'success' => true,
                'message' => 'Préstamo actualizado exitosamente'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al actualizar el préstamo'
            ], JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'DELETE':
        if (!isset($_GET['id'])) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID de préstamo requerido'
            ], JSON_UNESCAPED_UNICODE);
            break;
        }

        if ($prestamo->delete($_GET['id'])) {
            echo json_encode([
                'success' => true,
                'message' => 'Préstamo eliminado exitosamente'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al eliminar el préstamo'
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
 * Valida los datos del préstamo
 * @param array $data
 * @return array
 */
function validatePrestamoData($data) {
    $errors = [];

    if (empty($data['cliente_id']) || !is_numeric($data['cliente_id'])) {
        $errors['cliente_id'] = 'Debe seleccionar un cliente válido';
    }

    if (empty($data['monto']) || !is_numeric($data['monto']) || $data['monto'] <= 0) {
        $errors['monto'] = 'El monto debe ser un número mayor a cero';
    }

    if (empty($data['tasa_interes']) || !is_numeric($data['tasa_interes']) || $data['tasa_interes'] < 0 || $data['tasa_interes'] > 100) {
        $errors['tasa_interes'] = 'La tasa de interés debe ser un número entre 0 y 100';
    }

    if (empty($data['plazo_meses']) || !is_numeric($data['plazo_meses']) || $data['plazo_meses'] <= 0) {
        $errors['plazo_meses'] = 'El plazo en meses debe ser un número mayor a cero';
    }

    if (empty($data['fecha_prestamo'])) {
        $errors['fecha_prestamo'] = 'La fecha de préstamo es requerida';
    }

    if (empty($data['fecha_vencimiento'])) {
        $errors['fecha_vencimiento'] = 'La fecha de vencimiento es requerida';
    }

    if (!empty($data['fecha_prestamo']) && !empty($data['fecha_vencimiento'])) {
        if (strtotime($data['fecha_vencimiento']) <= strtotime($data['fecha_prestamo'])) {
            $errors['fecha_vencimiento'] = 'La fecha de vencimiento debe ser posterior a la fecha de préstamo';
        }
    }

    return $errors;
}

