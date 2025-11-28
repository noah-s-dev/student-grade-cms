<?php
/**
 * Student Dashboard
 * Student Grade Viewer CMS
 */

require_once '../config/config.php';
require_once '../includes/database_utils.php';

// Require student role
requireRole('student');

$db = new DatabaseUtils();

// Get student's courses and grades
$courses = $db->getStudentCourses($_SESSION['user_id']);
$grades = $db->getStudentGrades($_SESSION['user_id']);

// Group grades by course
$gradesByCourse = [];
foreach ($grades as $grade) {
    $gradesByCourse[$grade['course_id']][] = $grade;
}

// Calculate GPA and statistics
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

$averageGrade = $totalGrades > 0 ? round($totalPoints / $totalGrades, 2) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - <?php echo APP_NAME; ?></title>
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
            <h2>Student Dashboard</h2>
            <p>View your courses and grades</p>
        </div>

        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($courses); ?></div>
                <div class="stat-label">Enrolled Courses</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($grades); ?></div>
                <div class="stat-label">Total Grades</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $averageGrade; ?>%</div>
                <div class="stat-label">Average Score</div>
            </div>
        </div>

        <div class="dashboard-content">
            <!-- Courses Overview -->
            <div class="content-section">
                <div class="section-header">
                    <h3>My Courses</h3>
                </div>
                
                <?php if (empty($courses)): ?>
                    <div class="empty-state">
                        <p>You are not enrolled in any courses yet.</p>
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
                                <div class="course-teacher">
                                    <strong>Teacher:</strong> 
                                    <?php echo htmlspecialchars($course['first_name'] . ' ' . $course['last_name']); ?>
                                </div>
                                <div class="course-stats">
                                    <?php 
                                    $courseGrades = isset($gradesByCourse[$course['id']]) ? $gradesByCourse[$course['id']] : [];
                                    $courseAverage = 0;
                                    $courseTotal = 0;
                                    foreach ($courseGrades as $grade) {
                                        if ($grade['points']) {
                                            $courseAverage += $grade['points'];
                                            $courseTotal++;
                                        }
                                    }
                                    $courseAverage = $courseTotal > 0 ? round($courseAverage / $courseTotal, 1) : 0;
                                    ?>
                                    <span class="grade-count"><?php echo count($courseGrades); ?> grades</span>
                                    <?php if ($courseAverage > 0): ?>
                                        <span class="course-average">Average: <?php echo $courseAverage; ?>%</span>
                                    <?php endif; ?>
                                </div>
                                <div class="course-actions">
                                    <a href="view_course_grades.php?course_id=<?php echo $course['id']; ?>" 
                                       class="btn btn-primary btn-sm">View Grades</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Recent Grades -->
            <?php if (!empty($grades)): ?>
            <div class="content-section">
                <div class="section-header">
                    <h3>Recent Grades</h3>
                    <a href="all_student_grades.php" class="btn btn-secondary btn-sm">View All Grades</a>
                </div>
                
                <div class="grades-table-container">
                    <table class="grades-table">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Assignment</th>
                                <th>Grade</th>
                                <th>Points</th>
                                <th>Date</th>
                                <th>Comments</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            // Show only the 10 most recent grades
                            $recentGrades = array_slice($grades, 0, 10);
                            foreach ($recentGrades as $grade): 
                            ?>
                                <tr>
                                    <td>
                                        <div class="course-info">
                                            <strong><?php echo htmlspecialchars($grade['course_code']); ?></strong>
                                            <small><?php echo htmlspecialchars($grade['course_name']); ?></small>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($grade['assignment_name']); ?></td>
                                    <td>
                                        <span class="grade-badge grade-<?php echo strtolower(str_replace(['+', '-'], ['plus', 'minus'], $grade['grade'])); ?>">
                                            <?php echo htmlspecialchars($grade['grade']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $grade['points'] ? $grade['points'] . '%' : '-'; ?></td>
                                    <td><?php echo date('M j, Y', strtotime($grade['date_recorded'])); ?></td>
                                    <td>
                                        <?php if ($grade['comments']): ?>
                                            <span class="comments-preview" title="<?php echo htmlspecialchars($grade['comments']); ?>">
                                                <?php echo htmlspecialchars(substr($grade['comments'], 0, 50)) . (strlen($grade['comments']) > 50 ? '...' : ''); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">No comments</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Grade Distribution -->
            <?php if (!empty($gradeDistribution)): ?>
            <div class="content-section">
                <div class="section-header">
                    <h3>Grade Distribution</h3>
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
                            <span class="grade-count"><?php echo $gradeDistribution[$grade]; ?></span>
                        </div>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </div>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
        
        <!-- Copyright Footer -->
        <div class="copyright-footer">
            <div class="text-center my-2">
                <div>
                    <span>© 2025 . </span>
                    <span class="text-muted">Developed by </span>
                    <a href="https://rivertheme.com" class="fw-bold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

