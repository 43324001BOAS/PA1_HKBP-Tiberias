<?php
require_once __DIR__ . '/auth.php';

include "koneksi.php";
require_database_table($conn, 'gambar_ayat');

$status = "";
$message = "";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $referensi = trim(isset($_POST['referensi']) ? (string) $_POST['referensi'] : '');
    $tanggalDibuat = date('Y-m-d');
    $uploadError = '';
    $imagePath = store_uploaded_image(
        isset($_FILES['gambar']) ? $_FILES['gambar'] : null,
        'ayat',
        5000000,
        $uploadError
    );

    if ($referensi === '') {
        $status = "error";
        $message = "Referensi ayat wajib diisi.";
    } elseif ($imagePath === false) {
        $status = "error";
        $message = $uploadError;
    } else {
        $userId = (int) $_SESSION['user_id'];
        try {
            $stmt = $conn->prepare(
                "INSERT INTO gambar_ayat (user_id, referensi, gambar, tanggal_dibuat) VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param("isss", $userId, $referensi, $imagePath, $tanggalDibuat);
            $stmt->execute();
            header("Location: gambar_ayat.php?status=success&message=Gambar ayat berhasil ditambahkan");
            exit;
        } catch (mysqli_sql_exception $exception) {
            error_log("Gagal menyimpan gambar ayat: " . $exception->getMessage());
            $absolutePath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $imagePath);
            if (is_file($absolutePath) && !unlink($absolutePath)) {
                error_log("Gagal membersihkan unggahan gambar ayat.");
            }
            $status = "error";
            $message = "Gambar ayat gagal disimpan. Silakan coba lagi.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Ayat Harian</title>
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
        /* [Styles tetap sama] */
        .preview-container {
            margin: 20px 0;
            text-align: center;
        }
        .preview-image {
            max-width: 100%;
            max-height: 300px;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 5px;
        }
    
    </style>
<link rel="stylesheet" href="admin-theme.css">
</head>
<body>
<div class="container">
        <div class="header">
            <h2>Tambah Gambar Ayat</h2>
            <a href="gambar_ayat.php" class="back-link">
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
                <label for="referensi">Referensi:</label>
                <input type="text" name="referensi" id="referensi" value="<?php echo isset($_POST['referensi']) ? htmlspecialchars($_POST['referensi']) : ''; ?>" required>
                <div class="help-text">Contoh format: Ulangan 8:18</div>
            </div>
            
            <div class="form-group">
                <label for="gambar">Gambar Ayat:</label>
                <input type="file" name="gambar" id="gambar" accept="image/*" required>
                <div class="help-text">Format: JPG, JPEG, PNG, GIF (maks 5MB)</div>
            </div>
            
            <div class="form-group">
                <label for="tanggal_dibuat">Tanggal Dibuat:</label>
                 <input type="date" name="tanggal_dibuat" id="tanggal_dibuat" value="<?php echo isset($_POST['tanggal_dibuat']) ? htmlspecialchars($_POST['tanggal_dibuat']) : ''; ?>" required>
            </div>

            <div class="preview-container">
                <img id="preview" class="preview-image" style="display: none;">
            </div>
            
            <div class="button-group">
                <a href="gambar_ayat.php" class="back-link">
                    <button type="button" class="cancel-btn">
                        <i class="fas fa-times"></i> Batal
                    </button>
                </a>
                <button type="submit">
                    <i class="fas fa-save"></i> Simpan Gambar
                </button>
            </div>
        </form>
    </div>
    
    <script>
        // Preview gambar sebelum upload
        document.getElementById('gambar').addEventListener('change', function(e) {
            const preview = document.getElementById('preview');
            const file = e.target.files[0];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            
            if (file) {
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>