<?php
// Token JWT yang ingin diperiksa
$token = "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOjIsIm5hbWUiOiJtYXJpYW5pIiwicm9sZSI6ImFkbWluIiwiaWF0IjoxNzYxODg4NTk2LCJleHAiOjE3NjE4ODg3MTZ9.DZdOu-2pMIEkXsBvFoqINlgTByNYBTQRFzXbXRPJVjs8";

// Fungsi untuk decode Base64URL
function base64url_decode($data) {
    return base64_decode(strtr($data, '-_', '+/'));
}

// Pisahkan token jadi 3 bagian
list($header, $payload, $signature) = explode('.', $token);

// Decode payload
$decoded_payload = json_decode(base64url_decode($payload), true);

// Ambil waktu sekarang (dalam detik)
$now = time();

// Ambil waktu expired dari token
$exp = $decoded_payload['exp'];

// Format waktu biar mudah dibaca
date_default_timezone_set('Asia/Makassar');
$now_formatted = date('Y-m-d H:i:s', $now);
$exp_formatted = date('Y-m-d H:i:s', $exp);

// Logika pengecekan status
if ($now < $exp) {
    $status = "ACTIVE ✅ (Token masih berlaku)";
} else {
    $status = "EXPIRED ❌ (Token sudah kedaluwarsa)";
}

// Tampilkan hasil
echo "============================\n";
echo "Nama Pengguna : " . $decoded_payload['name'] . "\n";
echo "Role Pengguna : " . $decoded_payload['role'] . "\n";
echo "Waktu Sekarang: " . $now_formatted . " (WITA)\n";
echo "Expired Pada  : " . $exp_formatted . " (WITA)\n";
echo "============================\n";
echo "Status Token  : " . $status . "\n";
?>