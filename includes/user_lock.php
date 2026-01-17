<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Disable browser cache */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (isset($_SESSION['userLogin']) && $_SESSION['userLogin'] === true) {

    $uri = $_SERVER['REQUEST_URI'];

    // Pages USER is allowed to access
    $allowed = [
        "/rent/",
        "/rent/index.php",
        "/rent/user/",
        "/rent/includes/user_logout.php"
    ];

    $isAllowed = false;

    foreach ($allowed as $path) {
        if (strpos($uri, $path) !== false) {
            $isAllowed = true;
            break;
        }
    }

    // If user tries to go to admin / agent pages
    if (!$isAllowed) {
        header("Location: /rent/index.php");
        exit();
    }
}
?>
