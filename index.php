<?php
/**
 * Main Entry Point
 * Student Grade Viewer CMS
 */

require_once 'config/config.php';

// Check if user is logged in and redirect accordingly
if (isLoggedIn()) {
    // Redirect based on user role
    if (hasRole('teacher')) {
        header('Location: pages/teacher_dashboard.php');
    } elseif (hasRole('student')) {
        header('Location: pages/student_dashboard.php');
    }
    exit();
} else {
    // Redirect to login page
    header('Location: pages/login.php');
    exit();
}
?>
