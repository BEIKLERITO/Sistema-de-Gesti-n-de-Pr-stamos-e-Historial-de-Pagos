<?php
/**
 * API REST para operaciones CRUD de pagos
 * Maneja las peticiones AJAX desde el frontend
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../models/Pago.php';

$method = $_SERVER['REQUEST_METHOD'];
$pago = new Pago();

// Obtener datos del cuerpo de la petición
$data = json_decode(file_get_contents('php://input'), true);

// Si no hay datos JSON, usar POST normal
if (empty($data) && $method === 'POST') {
    $data = $_POST;
}

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            // Obtener un pago específico
            $result = $pago->getById($_GET['id']);
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Pago no encontrado'
                ], JSON_UNESCAPED_UNICODE);
            }
        } else if (isset($_GET['prestamo_id'])) {
            // Obtener pagos de un préstamo específico
            $result = $pago->getByPrestamo($_GET['prestamo_id']);
            echo json_encode([
                'success' => true,
                'data' => $result
            ], JSON_UNESCAPED_UNICODE);
        } else {
            // Obtener todos los pagos
            $result = $pago->getAll();
            echo json_encode([
                'success' => true,
                'data' => $result
            ], JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'POST':
        // Validación de datos
        $errors = validatePagoData($data);
        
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
        $pago->prestamo_id = $data['prestamo_id'];
        $pago->monto_pago = $data['monto_pago'];
        $pago->fecha_pago = $data['fecha_pago'];
        $pago->tipo_pago = $data['tipo_pago'] ?? 'cuota';
        $pago->numero_cuota = $data['numero_cuota'] ?? null;
        $pago->observaciones = $data['observaciones'] ?? '';

        if ($pago->create()) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Pago registrado exitosamente',
                'id' => $pago->id
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al registrar el pago'
            ], JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'PUT':
        // Validación de datos
        if (!isset($data['id'])) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID de pago requerido'
            ], JSON_UNESCAPED_UNICODE);
            break;
        }

        $errors = validatePagoData($data);
        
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
        $pago->id = $data['id'];
        $pago->prestamo_id = $data['prestamo_id'];
        $pago->monto_pago = $data['monto_pago'];
        $pago->fecha_pago = $data['fecha_pago'];
        $pago->tipo_pago = $data['tipo_pago'] ?? 'cuota';
        $pago->numero_cuota = $data['numero_cuota'] ?? null;
        $pago->observaciones = $data['observaciones'] ?? '';

        if ($pago->update()) {
            echo json_encode([
                'success' => true,
                'message' => 'Pago actualizado exitosamente'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al actualizar el pago'
            ], JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'DELETE':
        if (!isset($_GET['id'])) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID de pago requerido'
            ], JSON_UNESCAPED_UNICODE);
            break;
        }

        if ($pago->delete($_GET['id'])) {
            echo json_encode([
                'success' => true,
                'message' => 'Pago eliminado exitosamente'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al eliminar el pago'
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
 * Valida los datos del pago
 * @param array $data
 * @return array
 */
function validatePagoData($data) {
    $errors = [];

    if (empty($data['prestamo_id']) || !is_numeric($data['prestamo_id'])) {
        $errors['prestamo_id'] = 'Debe seleccionar un préstamo válido';
    }

    if (empty($data['monto_pago']) || !is_numeric($data['monto_pago']) || $data['monto_pago'] <= 0) {
        $errors['monto_pago'] = 'El monto del pago debe ser mayor a cero';
    }

    if (empty($data['fecha_pago'])) {
        $errors['fecha_pago'] = 'La fecha de pago es requerida';
    }

    if (isset($data['tipo_pago']) && !in_array($data['tipo_pago'], ['cuota', 'abono', 'pago_total'])) {
        $errors['tipo_pago'] = 'El tipo de pago no es válido';
    }

    return $errors;
}

