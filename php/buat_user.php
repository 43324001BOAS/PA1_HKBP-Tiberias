<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/koneksi.php';

$username = getenv('HKBP_ADMIN_USERNAME');
$password = getenv('HKBP_ADMIN_PASSWORD');

if (!is_string($username) || trim($username) === '' || !is_string($password) || $password === '') {
    fwrite(STDERR, "Set HKBP_ADMIN_USERNAME dan HKBP_ADMIN_PASSWORD sebelum menjalankan skrip ini.\n");
    exit(1);
}

$username = trim($username);
if (strlen($username) < 5 || strlen($password) < 12) {
    fwrite(STDERR, "Username harus minimal 5 karakter dan password minimal 12 karakter.\n");
    exit(1);
}

$check = $conn->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
$check->bind_param("s", $username);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    fwrite(STDERR, "Username sudah terdaftar.\n");
    exit(1);
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$insert = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$insert->bind_param("ss", $username, $passwordHash);
$insert->execute();

fwrite(STDOUT, "Akun admin berhasil dibuat.\n");
