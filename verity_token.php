<?php
require_once __DIR__. 'verity_token.php';
use Src\Helpers\JwtHelper;

header('Content-Type: application/json');

// ambil token dari header Authorization atau query string
$headers = getallheaders();
$token = '';

if (isset($headers['Authorization'])) {
    // format: Bearer <token>
    $token = trim(str_replace('Bearer', '', $headers['Authorization']));
} elseif (isset($_GET['token'])) {
    $token = $_GET['token'];
}

if (!$token) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Token tidak ditemukan.'
    ], JSON_PRETTY_PRINT);
    exit;
}

try {
    // verifikasi token
    $payload = JwtHelper::verifyToken($token);

    echo json_encode([
        'status' => 'valid',
        'message' => 'Token masih berlaku.',
        'expired_at' => date('Y-m-d H:i:s', $payload['exp']),
        'payload' => $payload
    ], JSON_PRETTY_PRINT);

} catch (Exception $e) {
    echo json_encode([
        'status' => 'invalid',
        'message' => 'Token tidak valid atau telah kedaluwarsa.',
        'error' => $e->getMessage()
    ], JSON_PRETTY_PRINT);
}