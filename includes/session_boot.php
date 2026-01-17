<?php
ini_set('session.use_strict_mode', 1);

session_start([
    'cookie_lifetime' => 60 * 60 * 24 * 30,   // 30 days
   // expires when browser closes
    'cookie_httponly' => true,
    'cookie_secure' => isset($_SERVER['HTTPS']),
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true
]);

// Prevent page caching (very important)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Regenerate session every 5 min (anti hijack)
if (!isset($_SESSION['CREATED'])) {
    $_SESSION['CREATED'] = time();
} elseif (time() - $_SESSION['CREATED'] > 6000) {
    session_regenerate_id(true);
    $_SESSION['CREATED'] = time();
}

// Auto logout after 15 min idle
$inactive = 6000;
if (isset($_SESSION['LAST_ACTIVITY']) && time() - $_SESSION['LAST_ACTIVITY'] > $inactive) {
    session_unset();
    session_destroy();
    header("Location: /rent/includes/login.php");
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time();
