<?php
/**
 * Add Course Page
 * Student Grade Viewer CMS
 */

require_once '../config/config.php';
require_once '../includes/database_utils.php';

// Require teacher role
requireRole('teacher');

$db = new DatabaseUtils();
$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_course'])) {
        $courseCode = sanitize($_POST['course_code']);
        $courseName = sanitize($_POST['course_name']);
        $description = sanitize($_POST['description']);
        
        // Validation
        if (empty($courseCode) || empty($courseName)) {
            $error = 'Course code and course name are required.';
        } elseif (strlen($courseCode) > 20) {
            $error = 'Course code must be 20 characters or less.';
        } elseif (strlen($courseName) > 100) {
            $error = 'Course name must be 100 characters or less.';
        } else {
            try {
                // Check if course code already exists
                $existingCourse = $db->getCourseByCode($courseCode);
                if ($existingCourse) {
                    $error = 'A course with this code already exists.';
                } else {
                    // Add the course
                    $courseData = [
                        'course_code' => $courseCode,
                        'course_name' => $courseName,
                        'description' => $description,
                        'teacher_id' => $_SESSION['user_id']
                    ];
                    
                    $courseId = $db->createCourse($courseData);
                    
                    if ($courseId) {
                        $success = 'Course added successfully!';
                        // Clear form data
                        $_POST = [];
                    } else {
                        $error = 'Failed to add course. Please try again.';
                    }
                }
            } catch (Exception $e) {
                $error = 'An error occurred while adding the course.';
                error_log("Add course error: " . $e->getMessage());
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
    <title>Add Course - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard">
    <nav class="navbar">
        <div class="nav-brand">
            <h1><?php echo APP_NAME; ?></h1>
        </div>
        <div class="nav-user">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']); ?></span>
            <a href="logout.php" class="btn btn-secondary btn-sm">Logout</a>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <div class="header-content">
                <h2>Add New Course</h2>
                <p>Create a new course for your students</p>
            </div>
            <div class="header-actions">
                <a href="teacher_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </div>

        <div class="dashboard-content">
            <div class="content-section">
                <div class="form-container">
                    <?php if ($error): ?>
                        <div class="alert alert-error">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="form">
                        <div class="form-group">
                            <label for="course_code">Course Code *</label>
                            <input type="text" id="course_code" name="course_code" 
                                   value="<?php echo isset($_POST['course_code']) ? htmlspecialchars($_POST['course_code']) : ''; ?>" 
                                   required maxlength="20" placeholder="e.g., MATH101">
                            <small>Unique identifier for the course (max 20 characters)</small>
                        </div>

                        <div class="form-group">
                            <label for="course_name">Course Name *</label>
                            <input type="text" id="course_name" name="course_name" 
                                   value="<?php echo isset($_POST['course_name']) ? htmlspecialchars($_POST['course_name']) : ''; ?>" 
                                   required maxlength="100" placeholder="e.g., Introduction to Mathematics">
                            <small>Full name of the course (max 100 characters)</small>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" rows="4" 
                                      placeholder="Optional description of the course content, objectives, and requirements"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                            <small>Provide details about what students will learn</small>
                        </div>

                        <div class="form-actions">
                            <button type="submit" name="add_course" class="btn btn-primary">Add Course</button>
                            <a href="teacher_dashboard.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-generate course code from course name
        document.getElementById('course_name').addEventListener('input', function() {
            const courseName = this.value;
            const courseCodeField = document.getElementById('course_code');
            
            if (courseName && !courseCodeField.value) {
                // Generate a simple course code
                const words = courseName.split(' ');
                let code = '';
                
                if (words.length >= 2) {
                    code = words[0].substring(0, 3).toUpperCase() + 
                           words[1].substring(0, 3).toUpperCase();
                } else if (words.length === 1) {
                    code = words[0].substring(0, 6).toUpperCase();
                }
                
                // Add a number if the code is too short
                if (code.length < 4) {
                    code += '101';
                }
                
                courseCodeField.value = code;
            }
        });
    </script>
</body>
</html>
