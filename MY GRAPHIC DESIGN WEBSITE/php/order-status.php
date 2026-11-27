<?php
require_once __DIR__.'/config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error'=>'Use POST to look up an order.']);
    exit;
}

$referenceInput = $_POST['reference'] ?? null;
$phoneInput = $_POST['phone'] ?? null;
if (!is_string($referenceInput) || !is_string($phoneInput)) {
    http_response_code(400);
    echo json_encode(['error'=>'Enter a valid order reference and phone number.']);
    exit;
}

$reference = strtoupper(trim($referenceInput));
$phone = preg_replace('/\D+/', '', $phoneInput);
if ($reference === '' || strlen($reference) > 32 || strlen($phone) < 8 || strlen($phone) > 16) {
    http_response_code(400);
    echo json_encode(['error'=>'Enter a valid order reference and phone number.']);
    exit;
}

$stmt = $db->prepare('SELECT order_ref,service,status,note,updated_at FROM orders WHERE order_ref=? AND customer_phone=?');
$stmt->execute([$reference,$phone]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    http_response_code(404);
    echo json_encode(['error'=>'No order matched those details. Please check the reference and phone number.']);
    exit;
}

echo json_encode(['order'=>$order],JSON_UNESCAPED_UNICODE);
