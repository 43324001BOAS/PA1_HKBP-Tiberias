<?php

if (session_status() === PHP_SESSION_NONE) {
    $https = isset($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_start();
}

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field()
{
    return '<input type="hidden" name="_csrf_token" value="' .
        htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function csrf_token_is_valid($token)
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function verify_csrf_or_reject()
{
    $token = isset($_POST['_csrf_token']) ? $_POST['_csrf_token'] : '';
    if (csrf_token_is_valid($token)) {
        return;
    }

    http_response_code(400);
    exit('Permintaan tidak valid. Muat ulang halaman, lalu coba lagi.');
}

function store_uploaded_image($file, $subdirectory, $maxBytes, &$error)
{
    $error = '';
    if (!is_array($file) || !isset($file['error'], $file['tmp_name'], $file['size'])) {
        $error = 'Berkas gambar tidak ditemukan.';
        return false;
    }

    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        $error = 'Unggahan gambar gagal. Pilih berkas kembali.';
        return false;
    }

    if ((int) $file['size'] <= 0 || (int) $file['size'] > $maxBytes) {
        $error = 'Ukuran gambar melebihi batas yang diizinkan.';
        return false;
    }

    $image = @getimagesize($file['tmp_name']);
    $extensions = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG => 'png',
        IMAGETYPE_GIF => 'gif',
    ];
    if ($image === false || !isset($extensions[$image[2]])) {
        $error = 'Gunakan gambar JPG, PNG, atau GIF yang valid.';
        return false;
    }

    $directory = trim(str_replace('\\', '/', (string) $subdirectory), '/');
    if ($directory !== '' && !preg_match('/^[A-Za-z0-9_-]+(?:\/[A-Za-z0-9_-]+)*$/', $directory)) {
        $error = 'Lokasi penyimpanan unggahan tidak valid.';
        return false;
    }

    $relativeDirectory = 'uploads' . ($directory === '' ? '' : '/' . $directory);
    $absoluteDirectory = __DIR__ . DIRECTORY_SEPARATOR .
        str_replace('/', DIRECTORY_SEPARATOR, $relativeDirectory);
    if (!is_dir($absoluteDirectory) && !mkdir($absoluteDirectory, 0755, true) && !is_dir($absoluteDirectory)) {
        $error = 'Folder penyimpanan gambar tidak dapat dibuat.';
        return false;
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$image[2]];
    $absolutePath = $absoluteDirectory . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($file['tmp_name'], $absolutePath)) {
        $error = 'Gambar gagal disimpan. Silakan coba lagi.';
        return false;
    }

    return $relativeDirectory . '/' . $filename;
}

function store_uploaded_pdf($file, $subdirectory, $maxBytes, &$error)
{
    $error = '';
    if (!is_array($file) || !isset($file['error'], $file['tmp_name'], $file['size'], $file['name'])) {
        $error = 'Berkas PDF tidak ditemukan.';
        return false;
    }

    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        $error = 'Unggahan PDF gagal. Pilih berkas kembali.';
        return false;
    }

    if ((int) $file['size'] <= 0 || (int) $file['size'] > $maxBytes) {
        $error = 'Ukuran PDF melebihi batas yang diizinkan.';
        return false;
    }

    if (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'pdf') {
        $error = 'Hanya berkas PDF yang diperbolehkan.';
        return false;
    }

    $handle = fopen($file['tmp_name'], 'rb');
    $signature = $handle === false ? false : fread($handle, 5);
    if (is_resource($handle)) {
        fclose($handle);
    }
    if ($signature !== '%PDF-') {
        $error = 'Berkas yang dipilih bukan PDF yang valid.';
        return false;
    }

    $directory = trim(str_replace('\\', '/', (string) $subdirectory), '/');
    if ($directory !== '' && !preg_match('/^[A-Za-z0-9_-]+(?:\/[A-Za-z0-9_-]+)*$/', $directory)) {
        $error = 'Lokasi penyimpanan unggahan tidak valid.';
        return false;
    }

    $relativeDirectory = 'uploads' . ($directory === '' ? '' : '/' . $directory);
    $absoluteDirectory = __DIR__ . DIRECTORY_SEPARATOR .
        str_replace('/', DIRECTORY_SEPARATOR, $relativeDirectory);
    if (!is_dir($absoluteDirectory) && !mkdir($absoluteDirectory, 0755, true) && !is_dir($absoluteDirectory)) {
        $error = 'Folder penyimpanan PDF tidak dapat dibuat.';
        return false;
    }

    $filename = bin2hex(random_bytes(16)) . '.pdf';
    $absolutePath = $absoluteDirectory . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($file['tmp_name'], $absolutePath)) {
        $error = 'PDF gagal disimpan. Silakan coba lagi.';
        return false;
    }

    return $relativeDirectory . '/' . $filename;
}

function delete_uploaded_file($relativePath)
{
    if (!is_string($relativePath)) {
        return false;
    }

    $relativePath = str_replace('\\', '/', $relativePath);
    if (!preg_match('/^uploads(?:\/[A-Za-z0-9_-]+)*\/[A-Za-z0-9_.-]+$/', $relativePath)) {
        return false;
    }

    $uploadsRoot = realpath(__DIR__ . DIRECTORY_SEPARATOR . 'uploads');
    $absolutePath = realpath(
        __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath)
    );
    if ($uploadsRoot === false || $absolutePath === false) {
        return false;
    }

    $prefix = $uploadsRoot . DIRECTORY_SEPARATOR;
    if (strncasecmp($absolutePath, $prefix, strlen($prefix)) !== 0 || !is_file($absolutePath)) {
        return false;
    }

    return unlink($absolutePath);
}

function require_database_table($connection, $tableName)
{
    $statement = $connection->prepare(
        'SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ? LIMIT 1'
    );
    $statement->bind_param('s', $tableName);
    $statement->execute();

    if ($statement->get_result()->num_rows === 0) {
        http_response_code(503);
        exit(
            'Fitur ini belum tersedia karena tabel basis data belum dibuat. ' .
            'Jalankan berkas migrasi basis data yang disertakan, lalu muat ulang halaman.'
        );
    }
}
