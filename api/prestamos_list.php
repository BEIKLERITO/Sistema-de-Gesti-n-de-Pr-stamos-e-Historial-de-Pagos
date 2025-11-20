<?php
/**
 * API para obtener lista de préstamos (para select en pagos)
 */

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../models/Pago.php';

$pago = new Pago();
$prestamos = $pago->getPrestamos();

echo json_encode([
    'success' => true,
    'data' => $prestamos
], JSON_UNESCAPED_UNICODE);

