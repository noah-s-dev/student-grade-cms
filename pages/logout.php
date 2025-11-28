<?php
/**
 * Logout Page
 * Student Grade Viewer CMS
 */

require_once '../config/config.php';

// Destroy session and redirect to login
session_start();
session_unset();
session_destroy();

// Clear session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Redirect to login page
header('Location: login.php');
exit();
?>

