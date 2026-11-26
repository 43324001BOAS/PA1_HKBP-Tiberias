<?php
require_once __DIR__ . '/auth.php';

include 'koneksi.php'; // pastikan variabelnya adalah $koneksi atau ganti jadi $conn di seluruh file

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = filter_var($_POST['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        http_response_code(400);
        exit('ID tidak valid.');
    }

    // Ambil nama file gambar
    $stmt = $conn->prepare("SELECT gambar FROM galeri WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $get = $stmt->get_result();
    $data = mysqli_fetch_assoc($get);

    // Pastikan file gambar ada dan hapus
    $delete = $conn->prepare("DELETE FROM galeri WHERE id = ?");
    $delete->bind_param("i", $id);
    $delete->execute();
    if ($delete->affected_rows === 1 && $data && !empty($data['gambar'])) {
        $fileName = basename($data['gambar']);
        $filePath = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $fileName;
        if (is_file($filePath) && !unlink($filePath)) {
            error_log('Gagal menghapus berkas galeri: ' . $fileName);
        }
    }
}

header("Location: galeri.php");
exit;
