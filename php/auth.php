<?php

require_once __DIR__ . '/bootstrap.php';

$userId = filter_var(
    isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);
$loggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

if (!$loggedIn || $userId === false) {
    header('Location: login.php');
    exit;
}

$sessionLifetime = 1800;
$lastActivity = isset($_SESSION['last_activity']) ? (int) $_SESSION['last_activity'] : 0;
if ($lastActivity > 0 && time() - $lastActivity > $sessionLifetime) {
    $_SESSION = [];
    session_regenerate_id(true);
    session_destroy();
    header('Location: login.php?timeout=1');
    exit;
}

$_SESSION['user_id'] = $userId;
$_SESSION['last_activity'] = time();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_or_reject();
}
