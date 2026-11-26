<?php
require_once __DIR__ . '/bootstrap.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }
include "koneksi.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    verify_csrf_or_reject();
    $username = trim(isset($_POST['username']) ? (string) $_POST['username'] : '');
    $password = isset($_POST['password']) ? (string) $_POST['password'] : '';

    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi!";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['logged_in'] = true;
                $_SESSION['last_activity'] = time();
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                header("Location: dashboard.php");
                exit;
        } else {
            $error = "Username atau password tidak valid.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#172d45">
    <title>Login Admin | HKBP Tiberias</title>
    <style>
        :root {
            color-scheme: light;
            --navy: #172d45;
            --navy-soft: #294966;
            --gold: #c59c5b;
            --paper: #f5f3ee;
            --ink: #26384b;
            --muted: #788493;
        }

        * { box-sizing: border-box; }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            color: var(--ink);
            background: var(--paper);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .login-page {
            display: grid;
            min-height: 100vh;
            grid-template-columns: minmax(0, 1.15fr) minmax(420px, .85fr);
        }

        .login-visual {
            position: relative;
            display: flex;
            min-height: 680px;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: clamp(36px, 5vw, 76px);
            color: #fff;
            background:
                linear-gradient(145deg, rgba(17, 39, 61, .48), rgba(17, 39, 61, .86)),
                url("../assets/pages/img/frontend-slider/Gambar%208.jpg") center 48% / cover;
        }

        .login-visual::after {
            position: absolute;
            right: -120px;
            bottom: -240px;
            width: 520px;
            height: 520px;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .visual-brand,
        .visual-copy,
        .visual-caption {
            position: relative;
            z-index: 1;
        }

        .visual-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #fff;
            text-decoration: none;
        }

        .visual-brand img {
            width: 54px;
            height: 54px;
            object-fit: contain;
            padding: 5px;
            border-radius: 50%;
            background: #fff;
        }

        .visual-brand strong,
        .visual-brand span {
            display: block;
        }

        .visual-brand strong {
            font-family: Georgia, "Times New Roman", serif;
            font-size: 19px;
            letter-spacing: .02em;
        }

        .visual-brand span {
            margin-top: 3px;
            color: rgba(255, 255, 255, .78);
            font-size: 13px;
        }

        .visual-copy {
            max-width: 600px;
            margin: 56px 0;
        }

        .visual-kicker {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 20px;
            color: #f0d39b;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .18em;
            text-transform: uppercase;
        }

        .visual-kicker::before {
            width: 30px;
            height: 1px;
            background: var(--gold);
            content: "";
        }

        .visual-copy h1 {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(38px, 5vw, 68px);
            font-weight: 500;
            line-height: 1.08;
            letter-spacing: -.025em;
        }

        .visual-copy p {
            max-width: 430px;
            margin: 22px 0 0;
            color: rgba(255, 255, 255, .84);
            font-size: 16px;
            line-height: 1.8;
        }

        .visual-caption {
            margin: 0;
            color: rgba(255, 255, 255, .74);
            font-size: 12px;
            letter-spacing: .08em;
        }

        .login-panel {
            display: grid;
            min-height: 100vh;
            place-items: center;
            padding: clamp(24px, 4vw, 64px);
            background:
                radial-gradient(ellipse at 100% 0, rgba(197, 156, 91, .1), transparent 40%),
                var(--paper);
        }

        .login-container {
            width: min(100%, 430px);
            padding: clamp(28px, 4vw, 46px);
            border: 1px solid rgba(32, 60, 90, .08);
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 24px 70px rgba(24, 42, 63, .12);
        }

        .login-eyebrow {
            margin: 0 0 10px;
            color: var(--gold);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .login-container h2 {
            margin: 0;
            color: var(--navy);
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(28px, 3vw, 36px);
            font-weight: 600;
            letter-spacing: -.02em;
        }

        .login-intro {
            margin: 10px 0 28px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .error {
            margin: 0 0 20px;
            padding: 12px 14px;
            border: 1px solid #f1c7c7;
            border-radius: 10px;
            background: #fff5f4;
            color: #a43838;
            font-size: 13px;
            line-height: 1.5;
        }

        .form-group { margin-bottom: 19px; }

        label {
            display: block;
            margin-bottom: 8px;
            color: #35485d;
            font-size: 13px;
            font-weight: 650;
        }

        input[type="text"],
        input[type="password"] {
            display: block;
            width: 100%;
            min-height: 50px;
            padding: 12px 14px;
            border: 1px solid #dfe5ea;
            border-radius: 10px;
            outline: none;
            background: #fbfcfd;
            color: var(--ink);
            font: inherit;
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: var(--gold);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(197, 156, 91, .14);
        }

        button[type="submit"] {
            display: inline-flex;
            width: 100%;
            min-height: 51px;
            align-items: center;
            justify-content: center;
            margin-top: 5px;
            border: 0;
            border-radius: 10px;
            background: var(--navy);
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .02em;
            transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
        }

        button[type="submit"]:hover {
            transform: translateY(-1px);
            background: var(--navy-soft);
            box-shadow: 0 9px 20px rgba(23, 45, 69, .18);
        }

        button[type="submit"]:focus-visible,
        .home-link:focus-visible {
            outline: 3px solid rgba(197, 156, 91, .55);
            outline-offset: 3px;
        }

        .register-link {
            margin: 22px 0 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.65;
            text-align: center;
        }

        .home-link {
            display: inline-block;
            margin-top: 22px;
            color: var(--navy-soft);
            font-size: 13px;
            font-weight: 650;
            text-decoration: none;
        }

        .home-link:hover { color: #936c32; }

        @media (max-width: 900px) {
            .login-page {
                display: block;
                padding: 24px;
                background:
                    linear-gradient(145deg, rgba(17, 39, 61, .62), rgba(17, 39, 61, .88)),
                    url("../assets/pages/img/frontend-slider/Gambar%208.jpg") center / cover fixed;
            }

            .login-visual {
                min-height: 0;
                padding: 18px 10px 26px;
                background: none;
            }

            .visual-copy { display: none; }
            .visual-caption { display: none; }

            .login-panel {
                min-height: auto;
                padding: 0;
                background: transparent;
            }

            .login-container {
                width: min(100%, 460px);
                padding: clamp(26px, 7vw, 40px);
            }
        }

        @media (max-width: 480px) {
            .login-page { padding: 16px; }
            .visual-brand img { width: 46px; height: 46px; }
            .visual-brand strong { font-size: 17px; }
            .login-container { border-radius: 17px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <main class="login-page">
        <section class="login-visual" aria-label="HKBP Tiberias Lumban Bulbul">
            <a class="visual-brand" href="../index.php">
                <img src="../assets/corporate/img/logos/LOGO HKBP.png" alt="">
                <span><strong>HKBP Tiberias</strong><span>Lumban Bulbul</span></span>
            </a>
            <div class="visual-copy">
                <p class="visual-kicker">Portal pelayanan</p>
                <h1>Melayani dengan iman dan kasih.</h1>
                <p>Kelola informasi, kegiatan, dan pelayanan jemaat HKBP Tiberias Lumban Bulbul.</p>
            </div>
            <p class="visual-caption">SEGALA KEMULIAAN HANYA BAGI ALLAH</p>
        </section>

        <section class="login-panel">
            <div class="login-container">
                <p class="login-eyebrow">Area administrator</p>
                <h2>Selamat datang</h2>
                <p class="login-intro">Masuk untuk melanjutkan ke panel pengelolaan gereja.</p>

                <?php if ($error): ?>
                    <div class="error" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>

                <form method="post">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input id="username" type="text" name="username" autocomplete="username" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" autocomplete="current-password" required>
                    </div>

                    <button type="submit">Masuk ke panel</button>
                </form>

                <p class="register-link">Akun admin hanya dapat dibuat oleh administrator gereja.</p>
                <a class="home-link" href="../index.php">← Kembali ke halaman utama</a>
            </div>
        </section>
    </main>
</body>
</html>