<?php
/**
 * Application Configuration
 * Student Grade Viewer CMS
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Application settings
define('APP_NAME', 'Student Grade Viewer CMS');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/student-grade-cms'); // Change for production

// Security settings
define('PASSWORD_MIN_LENGTH', 6);
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds

// Pagination settings
define('RECORDS_PER_PAGE', 10);

// Grade scale settings
define('GRADE_SCALE', [
    'A+' => ['min' => 97, 'max' => 100],
    'A'  => ['min' => 93, 'max' => 96],
    'A-' => ['min' => 90, 'max' => 92],
    'B+' => ['min' => 87, 'max' => 89],
    'B'  => ['min' => 83, 'max' => 86],
    'B-' => ['min' => 80, 'max' => 82],
    'C+' => ['min' => 77, 'max' => 79],
    'C'  => ['min' => 73, 'max' => 76],
    'C-' => ['min' => 70, 'max' => 72],
    'D+' => ['min' => 67, 'max' => 69],
    'D'  => ['min' => 63, 'max' => 66],
    'D-' => ['min' => 60, 'max' => 62],
    'F'  => ['min' => 0, 'max' => 59]
]);

// Include database configuration
require_once __DIR__ . '/database.php';

/**
 * Utility Functions
 */

/**
 * Sanitize input data
 * @param string $data
 * @return string
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Validate email format
 * @param string $email
 * @return bool
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

/**
 * Check if user has specific role
 * @param string $role
 * @return bool
 */
function hasRole($role) {
    return isLoggedIn() && $_SESSION['role'] === $role;
}

/**
 * Redirect to login if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Require specific role
 * @param string $role
 */
function requireRole($role) {
    requireLogin();
    if (!hasRole($role)) {
        header('Location: unauthorized.php');
        exit();
    }
}

/**
 * Generate CSRF token
 * @return string
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * @param string $token
 * @return bool
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Convert numeric grade to letter grade
 * @param float $points
 * @return string
 */
function pointsToGrade($points) {
    foreach (GRADE_SCALE as $grade => $range) {
        if ($points >= $range['min'] && $points <= $range['max']) {
            return $grade;
        }
    }
    return 'F';
}
?>

