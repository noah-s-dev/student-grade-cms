<?php
/**
 * View Students Page
 * Student Grade Viewer CMS
 */

require_once '../config/config.php';
require_once '../includes/database_utils.php';

// Require teacher role
requireRole('teacher');

$db = new DatabaseUtils();
$error = '';
$course = null;
$students = [];

// Get course ID from URL
$courseId = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

if (!$courseId) {
    $error = 'No course specified.';
} else {
    // Get course details
    $course = $db->getCourseById($courseId);
    
    if (!$course) {
        $error = 'Course not found.';
    } else {
        // Check if the current teacher owns this course
        if ($course['teacher_id'] != $_SESSION['user_id']) {
            $error = 'You can only view students in your own courses.';
        } else {
            // Get enrolled students
            $students = $db->getEnrolledStudents($courseId);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students - <?php echo APP_NAME; ?></title>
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
                <h2>Course Students</h2>
                <?php if ($course): ?>
                    <p><?php echo htmlspecialchars($course['course_name']); ?> (<?php echo htmlspecialchars($course['course_code']); ?>)</p>
                <?php endif; ?>
            </div>
            <div class="header-actions">
                <?php if ($course): ?>
                    <a href="manage_grades.php?course_id=<?php echo $courseId; ?>" class="btn btn-primary">Manage Grades</a>
                <?php endif; ?>
                <a href="teacher_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </div>

        <div class="dashboard-content">
            <?php if ($error): ?>
                <div class="content-section">
                    <div class="alert alert-error">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                    <div class="form-actions">
                        <a href="teacher_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                    </div>
                </div>
            <?php elseif ($course): ?>
                <div class="content-section">
                    <div class="section-header">
                        <h3>Enrolled Students</h3>
                        <span class="student-count"><?php echo count($students); ?> student(s)</span>
                    </div>
                    
                    <?php if (empty($students)): ?>
                        <div class="empty-state">
                            <p>No students are currently enrolled in this course.</p>
                            <p>Students will appear here once they enroll.</p>
                        </div>
                    <?php else: ?>
                        <div class="students-table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Student Name</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Enrollment Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($students as $student): ?>
                                        <tr>
                                            <td>
                                                <div class="student-name">
                                                    <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($student['username']); ?></td>
                                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                                            <td><?php echo date('M j, Y', strtotime($student['enrollment_date'])); ?></td>
                                            <td>
                                                <span class="status-badge status-<?php echo $student['status']; ?>">
                                                    <?php echo ucfirst($student['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="view_student_grades.php?student_id=<?php echo $student['id']; ?>&course_id=<?php echo $courseId; ?>" 
                                                       class="btn btn-secondary btn-sm">View Grades</a>
                                                    <a href="add_grade.php?student_id=<?php echo $student['id']; ?>&course_id=<?php echo $courseId; ?>" 
                                                       class="btn btn-primary btn-sm">Add Grade</a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="course-summary">
                            <h4>Course Information</h4>
                            <div class="summary-grid">
                                <div class="summary-item">
                                    <label>Course Code:</label>
                                    <span><?php echo htmlspecialchars($course['course_code']); ?></span>
                                </div>
                                <div class="summary-item">
                                    <label>Course Name:</label>
                                    <span><?php echo htmlspecialchars($course['course_name']); ?></span>
                                </div>
                                <div class="summary-item">
                                    <label>Description:</label>
                                    <span><?php echo htmlspecialchars($course['description'] ?: 'No description available'); ?></span>
                                </div>
                                <div class="summary-item">
                                    <label>Total Students:</label>
                                    <span><?php echo count($students); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
