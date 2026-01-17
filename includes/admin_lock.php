<?php
session_start();

// Disable browser cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (isset($_SESSION['adminLogin']) && $_SESSION['adminLogin'] === true) {

    $uri = $_SERVER['REQUEST_URI'];

    // Pages admin IS allowed to access
    $allowed = [
        "/rent/admin/",
        "/rent/includes/admin_logout.php"
    ];

    $isAllowed = false;
    foreach ($allowed as $path) {
        if (strpos($uri, $path) !== false) {
            $isAllowed = true;
            break;
        }
    }

    if (!$isAllowed) {
        header("Location: /rent/admin/admin_dashboard.php");
        exit();
    }
}
