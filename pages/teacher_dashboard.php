<?php
/**
 * Teacher Dashboard
 * Student Grade Viewer CMS
 */

require_once '../config/config.php';
require_once '../includes/database_utils.php';

// Require teacher role
requireRole('teacher');

$db = new DatabaseUtils();

// Get teacher's courses
$courses = $db->getCoursesByTeacher($_SESSION['user_id']);

// Get recent grades for overview
$recentGrades = [];
foreach ($courses as $course) {
    $courseGrades = $db->getCourseGrades($course['id']);
    $recentGrades = array_merge($recentGrades, array_slice($courseGrades, 0, 5));
}

// Sort recent grades by date
usort($recentGrades, function($a, $b) {
    return strtotime($b['date_recorded']) - strtotime($a['date_recorded']);
});
$recentGrades = array_slice($recentGrades, 0, 10);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - <?php echo APP_NAME; ?></title>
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
            <h2>Teacher Dashboard</h2>
            <p>Manage your courses and student grades</p>
        </div>

        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($courses); ?></div>
                <div class="stat-label">Courses</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($recentGrades); ?></div>
                <div class="stat-label">Recent Grades</div>
            </div>
        </div>

        <div class="dashboard-content">
            <div class="content-section">
                <div class="section-header">
                    <h3>My Courses</h3>
                    <a href="add_course.php" class="btn btn-primary btn-sm">Add Course</a>
                </div>
                
                <?php if (empty($courses)): ?>
                    <div class="empty-state">
                        <p>You don't have any courses assigned yet.</p>
                        <a href="add_course.php" class="btn btn-primary">Add Your First Course</a>
                    </div>
                <?php else: ?>
                    <div class="courses-grid">
                        <?php foreach ($courses as $course): ?>
                            <div class="course-card">
                                <div class="course-header">
                                    <h4><?php echo htmlspecialchars($course['course_name']); ?></h4>
                                    <span class="course-code"><?php echo htmlspecialchars($course['course_code']); ?></span>
                                </div>
                                <div class="course-description">
                                    <?php echo htmlspecialchars($course['description'] ?: 'No description available'); ?>
                                </div>
                                <div class="course-actions">
                                    <a href="manage_grades.php?course_id=<?php echo $course['id']; ?>" 
                                       class="btn btn-primary btn-sm">Manage Grades</a>
                                    <a href="view_students.php?course_id=<?php echo $course['id']; ?>" 
                                       class="btn btn-secondary btn-sm">View Students</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($recentGrades)): ?>
            <div class="content-section">
                <div class="section-header">
                    <h3>Recent Grades</h3>
                    <a href="all_grades.php" class="btn btn-secondary btn-sm">View All</a>
                </div>
                
                <div class="grades-table-container">
                    <table class="grades-table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Assignment</th>
                                <th>Grade</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentGrades as $grade): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($grade['first_name'] . ' ' . $grade['last_name']); ?></td>
                                    <td>
                                        <?php 
                                        // Get course info for this grade
                                        foreach ($courses as $course) {
                                            if ($course['id'] == $grade['course_id']) {
                                                echo htmlspecialchars($course['course_code']);
                                                break;
                                            }
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($grade['assignment_name']); ?></td>
                                    <td>
                                        <span class="grade-badge grade-<?php echo strtolower(str_replace(['+', '-'], ['plus', 'minus'], $grade['grade'])); ?>">
                                            <?php echo htmlspecialchars($grade['grade']); ?>
                                        </span>
                                        <?php if ($grade['points']): ?>
                                            <small>(<?php echo $grade['points']; ?>%)</small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($grade['date_recorded'])); ?></td>
                                    <td>
                                        <a href="edit_grade.php?id=<?php echo $grade['id']; ?>" 
                                           class="btn btn-sm btn-secondary">Edit</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

