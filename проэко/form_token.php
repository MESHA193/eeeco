<?php
session_start();
header('Content-Type: application/json; charset=UTF-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

try {
    $token = bin2hex(random_bytes(32));
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Token generation failed']);
    exit;
}

$_SESSION['form_token'] = $token;
$_SESSION['form_issued_at'] = time();
$_SESSION['form_ua'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
$_SESSION['form_ip'] = $_SERVER['REMOTE_ADDR'] ?? '';

echo json_encode([
    'status' => 'ok',
    'token' => $token,
    'issuedAt' => $_SESSION['form_issued_at']
]);
?>
