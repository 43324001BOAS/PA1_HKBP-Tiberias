<?php
require_once __DIR__ . '/auth.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }
include "koneksi.php";

$status = "";
$message = "";

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
    die("Anda harus login dulu.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = trim(isset($_POST['judul']) ? (string) $_POST['judul'] : '');
    $keterangan = trim(isset($_POST['keterangan']) ? (string) $_POST['keterangan'] : '');
    $uploadError = '';
    $filePath = store_uploaded_pdf(
        isset($_FILES['file_pdf']) ? $_FILES['file_pdf'] : null,
        'warta_jemaat',
        15728640,
        $uploadError
    );

    if ($judul === '' || $keterangan === '') {
        $status = "error";
        $message = "Judul dan keterangan wajib diisi.";
    } elseif ($filePath === false) {
        $status = "error";
        $message = $uploadError;
    } else {
        $fileName = basename($filePath);
        $userId = (int) $_SESSION['user_id'];
        try {
            $stmt = $conn->prepare(
                "INSERT INTO warta_jemaat (judul, keterangan, user_id, file_pdf) VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param("ssis", $judul, $keterangan, $userId, $fileName);
            $stmt->execute();
            header("Location: warta_jemaat.php?status=success&message=" . urlencode("Warta jemaat berhasil ditambahkan"));
            exit;
        } catch (mysqli_sql_exception $exception) {
            error_log("Gagal menyimpan warta jemaat: " . $exception->getMessage());
            delete_uploaded_file($filePath);
            $status = "error";
            $message = "Warta jemaat gagal disimpan. Silakan coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Warta Jemaat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #f8f9fc;
            --text-color: #5a5c69;
            --success-color: #1cc88a;
            --border-color: #e3e6f0;
            --error-color: #e74a3b;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: var(--secondary-color);
            color: var(--text-color);
            line-height: 1.6;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            padding: 25px;
        }
        
        .header {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        h2 {
            color: #333;
            font-weight: 600;
        }
        
        .back-link {
            text-decoration: none;
            color: var(--primary-color);
            display: inline-flex;
            align-items: center;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .back-link:hover {
            opacity: 0.8;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }
        
        textarea, input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        textarea:focus, input[type="text"]:focus {
            outline: none;
            border-color: var(--primary-color);
        }
        
        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        
        button {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 24px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        button:hover {
            background-color: #2e59d9;
        }
        
        .cancel-btn {
            background-color: #e74a3b;
        }
        
        .cancel-btn:hover {
            background-color: #c23321;
        }
        
        .alert {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-icon {
            font-size: 18px;
        }
        
        .help-text {
            font-size: 14px;
            color: #6c757d;
            margin-top: 5px;
        }
    </style>
<link rel="stylesheet" href="admin-theme.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Tambah Warta Jemaat</h2>
        <a href="warta_jemaat.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <?php if ($status == "error"): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle alert-icon"></i>
        <?php echo $message; ?>
    </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data"><?php echo csrf_field(); ?>
        <div class="form-group">
            <label for="judul">Judul:</label>
            <textarea name="judul" id="judul" required><?php echo isset($_POST['judul']) ? htmlspecialchars($_POST['judul']) : ''; ?></textarea>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan:</label>
            <input type="text" name="keterangan" id="keterangan" value="<?php echo isset($_POST['keterangan']) ? htmlspecialchars($_POST['keterangan']) : ''; ?>" required>
        </div>

        <div class="form-group">
            <label for="file_pdf">Unggah File PDF:</label>
            <input type="file" name="file_pdf" id="file_pdf" accept=".pdf" required>
        </div>

        <div class="button-group">
            <a href="warta_jemaat.php" class="back-link">
                <button type="button" class="cancel-btn"><i class="fas fa-times"></i> Batal</button>
            </a>
            <button type="submit"><i class="fas fa-save"></i> Simpan</button>
        </div>
    </form>
</div>
</body>
</html>
