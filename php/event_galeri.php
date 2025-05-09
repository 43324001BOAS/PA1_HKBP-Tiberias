<?php
include "koneksi.php";

// Proses hapus data jika action = delete dan id tersedia
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Cek apakah ID valid
    if ($id > 0) {
        // Ambil nama file gambar sebelum hapus dari database
        $query = "SELECT gambar FROM event_galeri WHERE id = $id";
        $img_result = mysqli_query($conn, $query);

        if ($img_data = mysqli_fetch_assoc($img_result)) {
            $stmt = $conn->prepare("DELETE FROM event_galeri WHERE id = ?");
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                // Hapus file gambar dari folder uploads
                if (!empty($img_data['gambar']) && file_exists("uploads/" . $img_data['gambar'])) {
                    unlink("uploads/" . $img_data['gambar']);
                }
                header("Location: event_galeri.php?status=success&message=" . urlencode("Event Galeri berhasil dihapus"));
                exit;
            } else {
                die("Gagal menghapus data: " . $stmt->error);
            }
        } else {
            header("Location: event_galeri.php?status=error&message=" . urlencode("Data tidak ditemukan"));
            exit;
        }
    } else {
        header("Location: event_galeri.php?status=error&message=" . urlencode("ID tidak valid"));
        exit;
    }
}

// Ambil semua data event galeri
$result = mysqli_query($conn, "SELECT * FROM event_galeri ORDER BY id DESC");

// Cek halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel Gereja - Galeri</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="stylesheet" href="style.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Merriweather:wght@400;700&display=swap"
        rel="stylesheet">
        <style>
            .gallery-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    margin-top: 20px;
}

.gallery-card {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.gallery-image {
    width: 100%;
    height: 250px;
    object-fit: cover;
}

.image-placeholder {
    width: 100%;
    height: 250px;
    background: #f0f0f0;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
}

.gallery-caption {
    padding: 10px 15px;
}

.gallery-title {
    font-size: 16px;
    font-weight: bold;
    margin: 8px 0 5px;
}

.gallery-description {
    font-size: 14px;
    color: #555;
    margin-bottom: 10px;
}

.gallery-actions {
    margin-bottom: 15px;
}

.btn-edit, .btn-delete {
    background: #007bff;
    border: none;
    padding: 8px 12px;
    color: white;
    font-size: 14px;
    margin: 3px;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-delete {
    background: #dc3545;
}

.btn-edit:hover, .btn-delete:hover {
    opacity: 0.8;
}

/* Responsive */
@media (max-width: 768px) {
    .gallery-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .gallery-grid {
        grid-template-columns: 1fr;
    }
}

        </style>
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <i class="fas fa-church fa-2x"></i>
                <h3>Admin Gereja</h3>
            </div>
            <ul class="sidebar-menu">
                <li>
                    <a href="dashboard.php" class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="ayat_harian_admin.php" class="<?= ($current_page == 'ayat_harian_admin.php') ? 'active' : '' ?>">
                        <i class="fas fa-book-bible"></i> Ayat Harian
                    </a>
                </li>
                <li>
                    <a href="jadwal_ibadah.php" class="<?= ($current_page == 'jadwal_ibadah.php') ? 'active' : '' ?>">
                        <i class="fas fa-calendar-alt"></i> Jadwal Ibadah
                    </a>
                </li>
                <li>
                    <a href="program_pelayanan.php" class="<?= ($current_page == 'program_pelayanan.php') ? 'active' : '' ?>">
                    <i class="fas fa-solid fa-folder "></i> Program Pelayanan
                    </a>
                </li>
                <li>
                    <a href="galeri.php" class="<?= ($current_page == 'galeri.php') ? 'active' : '' ?>">
                    <i class="fas  fa-light fa-file "></i>Galeri
                    </a>
                </li>
                <li>
                    <a href="jemaat.php" class="<?= ($current_page == 'jemaat.php') ? 'active' : '' ?>">
                    <i class="fas fa-users"></i>Jemaat
                    </a>
                </li>
                <li>
                    <a href="warta_jemaat.php" class="<?= ($current_page == 'warta_jemaat.php') ? 'active' : '' ?>">
                    <i class="fas fa-solid fa-address-book"></i>Warta Jemaat
                    </a>
                </li>
                <li>
                    <a href="struktur_gereja.php" class="<?= ($current_page == 'struktur_gereja.php') ? 'active' : '' ?>">
                    <i class="fas fa-solid fa-landmark"></i>Struktur Gereja
                    </a>
                </li>
                
                <li>
                    <a href="kategori_struktur_gereja.php" class="<?= ($current_page == 'kategori_struktur_gereja.php') ? 'active' : '' ?>">
                    <i class="fas fa-solid fa-landmark"></i>kategori struktur gereja
                    </a>
                </li>
                <li>
                    <a href="koor.php" class="<?= ($current_page == 'koor.php') ? 'active' : '' ?>">
                    <i class="fas fa-solid fa-folder"></i>Koor
                    </a>
                </li>
                <li>
                    <a href="acara_koor.php" class="<?= ($current_page == 'acara_koor.php') ? 'active' : '' ?>">
                    <i class="fas fa-solid fa-folder"></i>Acara Koor
                    </a>
                </li>
                <li>
                    <a href="event_galeri.php" class="<?= ($current_page == 'event_galeri.php') ? 'active' : '' ?>">
                    <i class="fas fa-solid fa-folder"></i>Event Galeri
                    </a>
                </li>
                <li>
                    <a href="remaja_naposo.php" class="<?= ($current_page == 'remaja_naposo.php') ? 'active' : '' ?>">
                    <i class="fas fa-solid fa-folder"></i>Remaja Naposo
                    </a>
                </li>
                <li>
                    <a href="peta.php" class="<?= ($current_page == 'peta.php') ? 'active' : '' ?>">
                    <i class="fas fa-solid fa-location-dot"></i>peta/maps
                    </a>
                </li>
                <li>
                    <a href="pengaturan.php" class="<?= ($current_page == 'pengaturan.php') ? 'active' : '' ?>">
                        <i class="fas fa-cog"></i> Pengaturan
                    </a>
                </li>
                <li>
                    <a href="logout.php">
                        <i class="fas fa-sign-out-alt"></i> Keluar
                    </a>
                </li>
            </ul>
            
        </nav>
        <!-- Content Area -->
        <div class="content">
            <div class="content-header">
                <h1>Kelola Event Galeri</h1>
                <div class="user-info">
                    <span>Selamat datang, Admin</span>
                </div>
            </div>

            <div class="main-content">
                <div class="section-header">
                    <h2 class="section-title">Dokumentasi Kegiatan HKBP Tiberias</h2>
                    <a href="tambah_event_galeri.php" class="btn btn-primary btn-tambah">
                        <i class="fas fa-plus"></i> Tambah Event Galeri
                    </a>
                </div>

                <div class="gallery-grid">
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <div class="gallery-card">
                                <?php
                                $imagePath = "uploads/" . htmlspecialchars($row['gambar']);
                                if (!empty($row['gambar']) && file_exists($imagePath)) {
                                    echo '<img src="'.$imagePath.'" alt="'.htmlspecialchars($row['nama']).'" class="gallery-image">';
                                } else {
                                    echo '<div class="image-placeholder">
                                        <i class="fas fa-image fa-3x"></i>
                                        <p>Gambar tidak ditemukan</p>
                                    </div>';
                                }
                                ?>
                                <div class="gallery-caption">
                                    <h3 class="gallery-title"><?php echo htmlspecialchars($row['nama']); ?></h3>
                                    <p class="gallery-description"><?php echo htmlspecialchars($row['deskripsi']); ?></p>
                                </div>
                                <div class="gallery-actions">
                                    <button class="btn-edit" onclick="window.location.href='edit_event_galeri.php?id=<?php echo $row['id']; ?>'">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn-delete" onclick="confirmDelete(<?php echo $row['id']; ?>)">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>Belum ada galeri ditambahkan.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Tambahkan skrip confirm delete di bawah sini -->
    <script>
    function confirmDelete(id) {
        if (confirm('Apakah Anda yakin ingin menghapus event galeri ini?')) {
            window.location.href = 'event_galeri.php?action=delete&id=' + id;
        }
    }
    </script>
</body>
</html>