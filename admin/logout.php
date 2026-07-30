<?php
// admin/logout.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Wipe out session storage array elements
$_SESSION = array();

// Completely clear the tracking cookie
if (ini_get("session_use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

header("Location: login.php");
exit;