<?php
require_once __DIR__ . '/auth.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Pengecekan login yang lebih ketat
if (!isset($_SESSION['user_id']) || !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Tambahkan waktu timeout session (30 menit)
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    // Jika lebih dari 30 menit tidak aktif, logout
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=true");
    exit;
}
$_SESSION['last_activity'] = time();

// Koneksi database untuk mengambil data dashboard
include "koneksi.php";
$user_id = (int) $_SESSION['user_id'];
$user_query = $conn->prepare("SELECT username FROM users WHERE id = ? LIMIT 1");
$user_query->bind_param("i", $user_id);
$user_query->execute();
$user = $user_query->get_result()->fetch_assoc();
if (!$user) {
    $_SESSION = [];
    session_destroy();
    header("Location: login.php");
    exit;
}

$countQueries = [
    'total_jemaat' => "SELECT COUNT(*) AS total FROM jemaat",
    'total_ayat' => "SELECT COUNT(*) AS total FROM ayat_harian",
    'total_pelayanan' => "SELECT COUNT(*) AS total FROM program_pelayanan",
];
foreach ($countQueries as $key => $countQuery) {
    $countResult = $conn->query($countQuery);
    $$key = (int) $countResult->fetch_assoc()['total'];
}

$latestAyatResult = $conn->query(
    "SELECT ayat, referensi, tanggal_dibuat FROM ayat_harian ORDER BY tanggal_dibuat DESC, id DESC LIMIT 1"
);
$latestAyat = $latestAyatResult->fetch_assoc();
$jadwalResult = $conn->query(
    "SELECT ibadah, hari, keterangan FROM jadwal_ibadah ORDER BY id ASC LIMIT 4"
);
$jadwalIbadah = $jadwalResult->fetch_all(MYSQLI_ASSOC);

$bulanIndonesia = [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
];
$tanggalHariIni = date('j') . ' ' . $bulanIndonesia[(int) date('n')] . ' ' . date('Y');
$jamSekarang = (int) date('G');
$salam = $jamSekarang < 11 ? 'Selamat pagi' : ($jamSekarang < 15 ? 'Selamat siang' : ($jamSekarang < 18 ? 'Selamat sore' : 'Selamat malam'));
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Gereja - Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3b5998;
            --primary-dark: #2d4373;
            --secondary-color: #f5f7fa;
            --text-color: #333;
            --text-light: #ffffff;
            --border-color: #e3e6f0;
            --accent-color: #4e73df;
            --danger-color: #e74a3b;
            --success-color: #1cc88a;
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
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: var(--text-light);
            padding-top: 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        
        .sidebar-header {
            display: flex;
            align-items: center;
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }
        
        .sidebar-header h2 {
            font-size: 22px;
            margin-left: 10px;
            font-weight: 600;
        }
        
        .nav-item {
            width: 100%;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s;
            margin: 2px 0;
            border-radius: 5px;
        }
        
        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            font-weight: 600;
        }
        
        .nav-icon {
            width: 20px;
            text-align: center;
            margin-right: 15px;
            font-size: 18px;
        }
        
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 25px;
            background-color: #fff;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border-radius: 5px;
            margin-bottom: 25px;
        }
        
        .header h1 {
            font-size: 24px;
            color: var(--primary-dark);
        }
        
        .user-welcome {
            font-size: 16px;
            color: var(--text-color);
        }
        
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 25px;
        }
        
        .card {
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            padding: 25px;
        }
        
        .card-header {
            font-size: 18px;
            font-weight: 600;
            color: var(--primary-dark);
            margin-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 10px;
        }
        
        .card-content {
            min-height: 150px;
        }
        
        .stat-card {
            display: flex;
            align-items: center;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            background-color: #fff;
            margin-bottom: 20px;
        }
        
        .stat-icon {
            font-size: 30px;
            margin-right: 20px;
            padding: 15px;
            border-radius: 50%;
            color: white;
        }
        
        .stat-icon.blue {
            background-color: var(--accent-color);
        }
        
        .stat-icon.red {
            background-color: var(--danger-color);
        }
        
        .stat-icon.green {
            background-color: var(--success-color);
        }
        
        .stat-info h3 {
            font-size: 22px;
            margin-bottom: 5px;
        }
        
        .stat-info p {
            color: #6c757d;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            
            .sidebar-header h2, .nav-item span {
                display: none;
            }
            
            .nav-icon {
                margin-right: 0;
            }
            
            .main-content {
                margin-left: 70px;
            }
        }

        :root {
            --primary-color: #203c5a;
            --primary-dark: #152b43;
            --secondary-color: #f3f5f8;
            --text-color: #26384b;
            --border-color: #e5eaf0;
            --accent-color: #5279ad;
            --danger-color: #bf6d68;
            --success-color: #588a72;
            --gold-color: #c49a52;
        }

        body {
            background: var(--secondary-color);
            color: var(--text-color);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .sidebar {
            z-index: 20;
            width: 258px;
            padding: 22px 14px;
            background: linear-gradient(165deg, #203c5a 0%, #172f49 58%, #12253a 100%);
            box-shadow: 8px 0 30px rgba(20, 39, 61, .12);
        }

        .sidebar-header {
            gap: 12px;
            padding: 5px 12px 22px;
            margin-bottom: 18px;
        }

        .sidebar-header .fa-church {
            display: grid;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            place-items: center;
            border: 1px solid rgba(240, 211, 155, .45);
            border-radius: 13px;
            color: #f0d39b;
            font-size: 19px;
        }

        .sidebar-header h2 {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 17px;
            line-height: 1.25;
        }

        .sidebar nav {
            display: grid;
            gap: 5px;
        }

        .nav-link {
            min-height: 46px;
            padding: 11px 14px;
            border: 1px solid transparent;
            border-radius: 11px;
            color: rgba(255, 255, 255, .82);
            font-size: 13px;
        }

        .nav-link:hover,
        .nav-link.active {
            border-color: rgba(255, 255, 255, .1);
            background: rgba(255, 255, 255, .12);
            color: #fff;
        }

        .nav-link.active {
            box-shadow: inset 3px 0 0 var(--gold-color);
        }

        .nav-icon {
            width: 20px;
            margin-right: 12px;
            color: #e6c98f;
            font-size: 15px;
        }

        .main-content {
            min-width: 0;
            margin-left: 258px;
            padding: clamp(20px, 3vw, 42px);
        }

        .header {
            min-height: 66px;
            padding: 12px 20px;
            border: 1px solid rgba(32, 60, 90, .06);
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(28, 45, 66, .05);
        }

        .header h1 {
            color: var(--primary-dark);
            font-family: Georgia, "Times New Roman", serif;
            font-size: 23px;
        }

        .user-welcome {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #536477;
            font-size: 13px;
        }

        .user-welcome::before {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border-radius: 50%;
            background: #e9eef4;
            color: var(--primary-color);
            content: "\f2bd";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
        }

        .dashboard-hero {
            position: relative;
            display: flex;
            min-height: 215px;
            align-items: center;
            overflow: hidden;
            margin-bottom: 24px;
            padding: clamp(26px, 4vw, 46px);
            border-radius: 20px;
            background:
                linear-gradient(100deg, rgba(18, 39, 61, .92), rgba(24, 55, 81, .78) 58%, rgba(24, 55, 81, .32)),
                url("../assets/pages/img/frontend-slider/Gambar%208.jpg") center 48% / cover;
            box-shadow: 0 16px 38px rgba(24, 42, 63, .15);
            color: #fff;
        }

        .dashboard-hero::after {
            position: absolute;
            right: -80px;
            bottom: -180px;
            width: 400px;
            height: 400px;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .hero-copy {
            position: relative;
            z-index: 1;
            max-width: 650px;
        }

        .hero-date {
            margin: 0 0 12px;
            color: #f0d39b;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .hero-copy h2 {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(26px, 3.2vw, 38px);
            font-weight: 500;
            line-height: 1.2;
        }

        .hero-copy p:last-child {
            max-width: 500px;
            margin: 12px 0 0;
            color: rgba(255, 255, 255, .83);
            font-size: 14px;
            line-height: 1.7;
        }

        .section-heading {
            margin: 0 0 14px;
            color: var(--primary-dark);
            font-size: 14px;
            font-weight: 750;
            letter-spacing: .02em;
        }

        .row {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 27px;
        }

        .stat-card {
            position: relative;
            min-width: 0;
            min-height: 128px;
            gap: 16px;
            margin: 0;
            padding: 22px;
            border: 1px solid rgba(32, 60, 90, .06);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(28, 45, 66, .05);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 30px rgba(28, 45, 66, .1);
        }

        .stat-icon {
            display: grid;
            width: 52px;
            height: 52px;
            flex: 0 0 52px;
            place-items: center;
            margin: 0;
            border-radius: 15px;
            font-size: 20px;
        }

        .stat-icon.blue { background: #e8eff8; color: #5279ad; }
        .stat-icon.green { background: #e8f1eb; color: #588a72; }
        .stat-icon.red { background: #f6eaea; color: #bf6d68; }

        .stat-info h3 {
            margin-bottom: 4px;
            color: var(--primary-dark);
            font-size: clamp(24px, 2.5vw, 31px);
            font-weight: 750;
            line-height: 1;
        }

        .stat-info p {
            color: #758293;
            font-size: 12px;
            font-weight: 600;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: 1fr 1fr 1.15fr;
            gap: 18px;
            margin: 0;
        }

        .card {
            min-width: 0;
            padding: 21px;
            border: 1px solid rgba(32, 60, 90, .06);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(28, 45, 66, .05);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
            padding-bottom: 13px;
            color: var(--primary-dark);
            font-size: 14px;
        }

        .card-header i { color: var(--gold-color); }

        .card-content {
            min-height: 0;
            color: #647184;
            font-size: 13px;
            line-height: 1.7;
        }

        .card-content p + p { margin-top: 8px; }

        .verse-reference {
            color: #a77c37;
            font-size: 12px;
            font-weight: 750;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .verse-text {
            color: #34485e;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 16px;
            font-style: italic;
            line-height: 1.65;
        }

        .schedule-list {
            display: grid;
            gap: 12px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .schedule-list li {
            padding: 0 0 12px;
            border-bottom: 1px solid #edf0f3;
        }

        .schedule-list li:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .schedule-list strong {
            display: block;
            color: #34485e;
            font-size: 13px;
        }

        .schedule-list span {
            color: #778596;
            font-size: 12px;
        }

        @media (max-width: 1100px) {
            .dashboard-cards { grid-template-columns: 1fr 1fr; }
            .dashboard-cards .card:last-child { grid-column: 1 / -1; }
        }

        @media (max-width: 768px) {
            .sidebar { width: 70px; padding: 18px 8px; }
            .sidebar-header { justify-content: center; padding: 0 0 18px; }
            .sidebar-header .fa-church { width: 40px; height: 40px; flex-basis: 40px; }
            .nav-link { justify-content: center; padding: 12px 8px; }
            .nav-icon { margin: 0; }
            .main-content { margin-left: 70px; padding: 18px; }
            .header { gap: 12px; padding: 12px 15px; }
            .row { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
            .stat-card { min-height: 110px; padding: 16px; }
            .dashboard-hero { min-height: 190px; }
        }

        @media (max-width: 560px) {
            .main-content { padding: 14px 12px; }
            .header { align-items: flex-start; flex-direction: column; }
            .header h1 { font-size: 20px; }
            .dashboard-hero { min-height: 180px; margin-bottom: 19px; padding: 23px; }
            .hero-copy h2 { font-size: 25px; }
            .hero-copy p:last-child { font-size: 12px; }
            .row { grid-template-columns: 1fr; gap: 10px; }
            .stat-card { min-height: 94px; }
            .dashboard-cards { grid-template-columns: 1fr; gap: 12px; }
            .dashboard-cards .card:last-child { grid-column: auto; }
        }

        @media (prefers-reduced-motion: reduce) {
            .stat-card { transition: none; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-church fa-2x"></i>
            <h2>Admin Gereja</h2>
        </div>
        
        <nav>
            <div class="nav-item">
                <a href="dashboard.php" class="nav-link active">
                    <i class="fas fa-tachometer-alt nav-icon"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="ayat_harian_admin.php" class="nav-link">
                    <i class="fas fa-bible nav-icon"></i>
                    <span>Ayat Harian</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="jadwal_ibadah.php" class="nav-link">
                    <i class="fas fa-calendar-alt nav-icon"></i>
                    <span>Jadwal Ibadah</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="program_pelayanan.php" class="nav-link">
                    <i class="fas fa-solid fa-folder nav-icon"></i>
                    <span>Program Pelayanan</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="galeri.php" class="nav-link">
                    <i class="fas  fa-light fa-file nav-icon"></i>
                    <span>Galeri</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="jemaat.php" class="nav-link">
                    <i class="fas fa-users nav-icon"></i>
                    <span>Jemaat</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="warta_jemaat.php" class="nav-link">
                    <i class="fas fa-solid fa-address-book nav-icon"></i>
                    <span>Warta Jemaat</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="struktur_gereja.php" class="nav-link">
                    <i class="fas fa-solid fa-landmark nav-icon"></i>
                    <span>Struktur Gereja</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="kategori_struktur_gereja.php" class="nav-link">
                    <i class="fas fa-bible nav-icon"></i>
                    <span>kategori </span>
                </a>
            </div>

            <div class="nav-item">
                <a href="koor.php" class="nav-link">
                    <i class="fas fa-solid fa-folder nav-icon"></i>
                    <span>Koor</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="acara_koor.php" class="nav-link">
                    <i class="fas fa-solid fa-folder nav-icon"></i>
                    <span>Acara Koor</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="event_galeri.php" class="nav-link">
                    <i class="fas fa-solid fa-folder nav-icon"></i>
                    <span>Event Galeri</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="remaja_naposo.php" class="nav-link">
                    <i class="fas fa-solid fa-folder nav-icon"></i>
                    <span>Remaja Naposo</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="logout.php" class="nav-link">
                    <i class="fas fa-sign-out-alt nav-icon"></i>
                    <span>Keluar</span>
                </a>
            </div>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1>Dashboard</h1>
            <div class="user-welcome"><?= htmlspecialchars($salam . ', ' . $user['username'], ENT_QUOTES, 'UTF-8'); ?></div>
        </div>

        <section class="dashboard-hero">
            <div class="hero-copy">
                <p class="hero-date"><?= htmlspecialchars($tanggalHariIni, ENT_QUOTES, 'UTF-8'); ?></p>
                <h2>Selamat datang di panel pelayanan.</h2>
                <p>Kelola informasi gereja dan pelayanan jemaat dengan mudah dari satu tempat.</p>
            </div>
        </section>

        <h2 class="section-heading">Ringkasan data</h2>
        <div class="row">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $total_jemaat; ?></h3>
                    <p>Total Jemaat</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-info">
                    <h3><?= number_format($total_pelayanan); ?></h3>
                    <p>Program Pelayanan</p>
                </div>
            </div>
                
            <div class="stat-card">
                <div class="stat-icon red">
                    <i class="fas fa-bible"></i>
                </div>
                <div class="stat-info">
                    <h3><?= number_format($total_ayat); ?></h3>
                    <p>Ayat Harian</p>
                </div>
            </div>
        </div>
        
        <div class="dashboard-cards">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-hand-holding-heart"></i>
                    Kelola Pelayanan
                </div>
                <div class="card-content">
                    <p>Pastikan informasi jemaat, jadwal ibadah, dan kegiatan gereja selalu diperbarui.</p>
                    <p><a href="program_pelayanan.php">Buka program pelayanan <i class="fas fa-arrow-right"></i></a></p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-bible"></i>
                    Ayat Harian Terbaru
                </div>
                <div class="card-content">
                    <?php if ($latestAyat): ?>
                        <p class="verse-reference"><?= htmlspecialchars($latestAyat['referensi'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <p class="verse-text">“<?= htmlspecialchars($latestAyat['ayat'], ENT_QUOTES, 'UTF-8'); ?>”</p>
                    <?php else: ?>
                        <p>Belum ada ayat harian yang ditambahkan.</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-calendar-alt"></i>
                    Jadwal Ibadah
                </div>
                <div class="card-content">
                    <?php if ($jadwalIbadah): ?>
                        <ul class="schedule-list">
                            <?php foreach ($jadwalIbadah as $jadwal): ?>
                                <li>
                                    <strong><?= htmlspecialchars($jadwal['ibadah'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                    <span><?= htmlspecialchars($jadwal['hari'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>Jadwal ibadah belum tersedia.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>