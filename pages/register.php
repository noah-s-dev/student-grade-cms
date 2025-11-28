<?php
/**
 * Registration Page
 * Student Grade Viewer CMS
 */

require_once '../config/config.php';
require_once '../includes/database_utils.php';

// Redirect if already logged in
if (isLoggedIn()) {
    if (hasRole('teacher')) {
        header('Location: teacher_dashboard.php');
    } else {
        header('Location: student_dashboard.php');
    }
    exit();
}

$error = '';
$formData = [];

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['register'])) {
        // Collect and sanitize form data
        $formData = [
            'username' => sanitize($_POST['username']),
            'email' => sanitize($_POST['email']),
            'password' => $_POST['password'],
            'confirm_password' => $_POST['confirm_password'],
            'role' => sanitize($_POST['role']),
            'first_name' => sanitize($_POST['first_name']),
            'last_name' => sanitize($_POST['last_name'])
        ];
        
        // Validation
        if (empty($formData['username']) || empty($formData['email']) || 
            empty($formData['password']) || empty($formData['first_name']) || 
            empty($formData['last_name']) || empty($formData['role'])) {
            $error = 'All fields are required.';
        } elseif (!isValidEmail($formData['email'])) {
            $error = 'Please enter a valid email address.';
        } elseif (strlen($formData['password']) < PASSWORD_MIN_LENGTH) {
            $error = 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long.';
        } elseif ($formData['password'] !== $formData['confirm_password']) {
            $error = 'Passwords do not match.';
        } elseif (!in_array($formData['role'], ['student', 'teacher'])) {
            $error = 'Please select a valid role.';
        } else {
            $db = new DatabaseUtils();
            
            // Check if user already exists
            if ($db->userExists($formData['username'], $formData['email'])) {
                $error = 'Username or email already exists.';
            } else {
                // Create new user
                $userId = $db->createUser($formData);
                
                if ($userId) {
                    // Registration successful, redirect to login
                    header('Location: login.php?registered=1');
                    exit();
                } else {
                    $error = 'Registration failed. Please try again.';
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Create Account</h1>
                <p>Join <?php echo APP_NAME; ?></p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="auth-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" required 
                               value="<?php echo htmlspecialchars($formData['first_name'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" required 
                               value="<?php echo htmlspecialchars($formData['last_name'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required 
                           value="<?php echo htmlspecialchars($formData['username'] ?? ''); ?>">
                    <small>Choose a unique username for login</small>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="role">I am a:</label>
                    <select id="role" name="role" required>
                        <option value="">Select your role</option>
                        <option value="student" <?php echo (($formData['role'] ?? '') === 'student') ? 'selected' : ''; ?>>
                            Student
                        </option>
                        <option value="teacher" <?php echo (($formData['role'] ?? '') === 'teacher') ? 'selected' : ''; ?>>
                            Teacher
                        </option>
                    </select>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                        <small>Minimum <?php echo PASSWORD_MIN_LENGTH; ?> characters</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                </div>
                
                <button type="submit" name="register" class="btn btn-primary btn-full">
                    Create Account
                </button>
            </form>
            
            <div class="auth-footer">
                <p>Already have an account? <a href="login.php">Sign in here</a></p>
            </div>
        </div>
    </div>
    
    <script>
        // Password confirmation validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            
            if (password !== confirmPassword) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
</body>
</html>

