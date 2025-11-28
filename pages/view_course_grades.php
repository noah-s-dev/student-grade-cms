<?php
/**
 * View Course Grades Page
 * Student Grade Viewer CMS
 */

require_once '../config/config.php';
require_once '../includes/database_utils.php';

// Require student role
requireRole('student');

$db = new DatabaseUtils();

// Get course ID from URL
$courseId = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

if (!$courseId) {
    header('Location: student_dashboard.php');
    exit();
}

// Verify student is enrolled in this course
$studentCourses = $db->getStudentCourses($_SESSION['user_id']);
$currentCourse = null;
foreach ($studentCourses as $course) {
    if ($course['id'] == $courseId) {
        $currentCourse = $course;
        break;
    }
}

if (!$currentCourse) {
    header('Location: unauthorized.php');
    exit();
}

// Get grades for this course and student
$pdo = getDB();
$sql = "SELECT g.*, u.first_name, u.last_name 
        FROM grades g 
        JOIN users u ON g.recorded_by = u.id 
        WHERE g.student_id = :student_id AND g.course_id = :course_id 
        ORDER BY g.date_recorded DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':student_id' => $_SESSION['user_id'],
    ':course_id' => $courseId
]);
$grades = $stmt->fetchAll();

// Calculate course statistics
$totalPoints = 0;
$totalGrades = 0;
$gradeDistribution = [];

foreach ($grades as $grade) {
    if ($grade['points']) {
        $totalPoints += $grade['points'];
        $totalGrades++;
    }
    
    $letterGrade = $grade['grade'];
    if (!isset($gradeDistribution[$letterGrade])) {
        $gradeDistribution[$letterGrade] = 0;
    }
    $gradeDistribution[$letterGrade]++;
}

$courseAverage = $totalGrades > 0 ? round($totalPoints / $totalGrades, 2) : 0;
$highestGrade = $totalGrades > 0 ? max(array_column(array_filter($grades, function($g) { return $g['points']; }), 'points')) : 0;
$lowestGrade = $totalGrades > 0 ? min(array_column(array_filter($grades, function($g) { return $g['points']; }), 'points')) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($currentCourse['course_name']); ?> - Grades</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard">
    <nav class="navbar">
        <div class="nav-brand">
            <h1><?php echo APP_NAME; ?></h1>
        </div>
        <div class="nav-user">
            <a href="student_dashboard.php" class="btn btn-secondary btn-sm">Dashboard</a>
            <a href="logout.php" class="btn btn-secondary btn-sm">Logout</a>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h2><?php echo htmlspecialchars($currentCourse['course_name']); ?></h2>
            <p>
                Course Code: <?php echo htmlspecialchars($currentCourse['course_code']); ?> | 
                Teacher: <?php echo htmlspecialchars($currentCourse['first_name'] . ' ' . $currentCourse['last_name']); ?>
            </p>
        </div>

        <?php if ($totalGrades > 0): ?>
        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($grades); ?></div>
                <div class="stat-label">Total Assignments</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $courseAverage; ?>%</div>
                <div class="stat-label">Course Average</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $highestGrade; ?>%</div>
                <div class="stat-label">Highest Score</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $lowestGrade; ?>%</div>
                <div class="stat-label">Lowest Score</div>
            </div>
        </div>
        <?php endif; ?>

        <div class="dashboard-content">
            <!-- Course Information -->
            <div class="content-section">
                <div class="section-header">
                    <h3>Course Information</h3>
                </div>
                
                <div class="course-info-detailed">
                    <div class="info-row">
                        <strong>Course Name:</strong> <?php echo htmlspecialchars($currentCourse['course_name']); ?>
                    </div>
                    <div class="info-row">
                        <strong>Course Code:</strong> <?php echo htmlspecialchars($currentCourse['course_code']); ?>
                    </div>
                    <div class="info-row">
                        <strong>Teacher:</strong> <?php echo htmlspecialchars($currentCourse['first_name'] . ' ' . $currentCourse['last_name']); ?>
                    </div>
                    <div class="info-row">
                        <strong>Enrollment Date:</strong> <?php echo date('F j, Y', strtotime($currentCourse['enrollment_date'])); ?>
                    </div>
                    <?php if ($currentCourse['description']): ?>
                    <div class="info-row">
                        <strong>Description:</strong> <?php echo htmlspecialchars($currentCourse['description']); ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Grades List -->
            <div class="content-section">
                <div class="section-header">
                    <h3>All Grades</h3>
                </div>
                
                <?php if (empty($grades)): ?>
                    <div class="empty-state">
                        <p>No grades recorded for this course yet.</p>
                    </div>
                <?php else: ?>
                    <div class="grades-table-container">
                        <table class="grades-table">
                            <thead>
                                <tr>
                                    <th>Assignment</th>
                                    <th>Grade</th>
                                    <th>Points</th>
                                    <th>Date Recorded</th>
                                    <th>Teacher</th>
                                    <th>Comments</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($grades as $grade): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($grade['assignment_name']); ?></strong>
                                        </td>
                                        <td>
                                            <span class="grade-badge grade-<?php echo strtolower(str_replace(['+', '-'], ['plus', 'minus'], $grade['grade'])); ?>">
                                                <?php echo htmlspecialchars($grade['grade']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($grade['points']): ?>
                                                <strong><?php echo $grade['points']; ?>%</strong>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($grade['date_recorded'])); ?></td>
                                        <td><?php echo htmlspecialchars($grade['first_name'] . ' ' . $grade['last_name']); ?></td>
                                        <td>
                                            <?php if ($grade['comments']): ?>
                                                <div class="comments-full">
                                                    <?php echo nl2br(htmlspecialchars($grade['comments'])); ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted">No comments</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Grade Distribution for this course -->
            <?php if (!empty($gradeDistribution)): ?>
            <div class="content-section">
                <div class="section-header">
                    <h3>Grade Distribution for This Course</h3>
                </div>
                
                <div class="grade-distribution">
                    <?php 
                    $gradeOrder = ['A+', 'A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'C-', 'D+', 'D', 'D-', 'F'];
                    foreach ($gradeOrder as $grade): 
                        if (isset($gradeDistribution[$grade])):
                    ?>
                        <div class="distribution-item">
                            <span class="grade-badge grade-<?php echo strtolower(str_replace(['+', '-'], ['plus', 'minus'], $grade)); ?>">
                                <?php echo $grade; ?>
                            </span>
                            <span class="grade-count"><?php echo $gradeDistribution[$grade]; ?> assignment<?php echo $gradeDistribution[$grade] != 1 ? 's' : ''; ?></span>
                        </div>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

