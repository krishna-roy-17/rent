<?php
// session_start();

// Disable browser cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (isset($_SESSION['agentLogin']) && $_SESSION['agentLogin'] === true) {

    $uri = $_SERVER['REQUEST_URI'];

    // Pages agent IS allowed to access
    $allowed = [
        "/rent/agent/",
        "/rent/includes/agent_logout.php"
    ];

    $isAllowed = false;
    foreach ($allowed as $path) {
        if (strpos($uri, $path) !== false) {
            $isAllowed = true;
            break;
        }
    }

    if (!$isAllowed) {
        header("Location: /rent/agent/agent_dashboard.php");
        exit();
    }
}
