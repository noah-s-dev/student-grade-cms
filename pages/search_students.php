<?php
/**
 * Search Students Page
 * Student Grade Viewer CMS
 */

require_once '../config/config.php';
require_once '../includes/database_utils.php';

// Require teacher role
requireRole('teacher');

$db = new DatabaseUtils();
$searchResults = [];
$searchTerm = '';
$selectedCourse = '';

// Get teacher's courses for filter
$teacherCourses = $db->getCoursesByTeacher($_SESSION['user_id']);

// Handle search
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['search'])) {
    $searchTerm = sanitize($_GET['search']);
    $selectedCourse = isset($_GET['course_filter']) ? (int)$_GET['course_filter'] : '';
    
    if (!empty($searchTerm)) {
        $searchResults = $db->searchStudents($searchTerm);
        
        // If course filter is applied, filter results to only students in that course
        if ($selectedCourse) {
            $enrolledStudents = $db->getEnrolledStudents($selectedCourse);
            $enrolledIds = array_column($enrolledStudents, 'id');
            $searchResults = array_filter($searchResults, function($student) use ($enrolledIds) {
                return in_array($student['id'], $enrolledIds);
            });
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Students - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard">
    <nav class="navbar">
        <div class="nav-brand">
            <h1><?php echo APP_NAME; ?></h1>
        </div>
        <div class="nav-user">
            <a href="teacher_dashboard.php" class="btn btn-secondary btn-sm">Dashboard</a>
            <a href="logout.php" class="btn btn-secondary btn-sm">Logout</a>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h2>Search Students</h2>
            <p>Find students and view their information</p>
        </div>

        <div class="dashboard-content">
            <!-- Search Form -->
            <div class="content-section">
                <div class="section-header">
                    <h3>Search Criteria</h3>
                </div>
                
                <form method="GET" class="search-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="search">Search by Name or Username</label>
                            <input type="text" id="search" name="search" 
                                   value="<?php echo htmlspecialchars($searchTerm); ?>"
                                   placeholder="Enter student name or username">
                        </div>
                        
                        <div class="form-group">
                            <label for="course_filter">Filter by Course (Optional)</label>
                            <select id="course_filter" name="course_filter">
                                <option value="">All Courses</option>
                                <?php foreach ($teacherCourses as $course): ?>
                                    <option value="<?php echo $course['id']; ?>" 
                                            <?php echo ($selectedCourse == $course['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <a href="search_students.php" class="btn btn-secondary">Clear</a>
                    </div>
                </form>
            </div>

            <!-- Search Results -->
            <?php if (!empty($searchTerm)): ?>
            <div class="content-section">
                <div class="section-header">
                    <h3>Search Results</h3>
                    <span class="result-count"><?php echo count($searchResults); ?> student(s) found</span>
                </div>
                
                <?php if (empty($searchResults)): ?>
                    <div class="empty-state">
                        <p>No students found matching your search criteria.</p>
                    </div>
                <?php else: ?>
                    <div class="students-grid">
                        <?php foreach ($searchResults as $student): ?>
                            <div class="student-card">
                                <div class="student-header">
                                    <h4><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></h4>
                                    <span class="student-username">@<?php echo htmlspecialchars($student['username']); ?></span>
                                </div>
                                <div class="student-info">
                                    <div class="info-row">
                                        <strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?>
                                    </div>
                                </div>
                                <div class="student-actions">
                                    <a href="student_grades_overview.php?student_id=<?php echo $student['id']; ?>" 
                                       class="btn btn-primary btn-sm">View Grades</a>
                                    <a href="add_grade_for_student.php?student_id=<?php echo $student['id']; ?>" 
                                       class="btn btn-secondary btn-sm">Add Grade</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Quick Actions -->
            <div class="content-section">
                <div class="section-header">
                    <h3>Quick Actions</h3>
                </div>
                
                <div class="quick-actions">
                    <a href="all_grades.php" class="action-card">
                        <h4>View All Grades</h4>
                        <p>See all grades across all your courses</p>
                    </a>
                    
                    <a href="grade_reports.php" class="action-card">
                        <h4>Grade Reports</h4>
                        <p>Generate detailed grade reports</p>
                    </a>
                    
                    <a href="teacher_dashboard.php" class="action-card">
                        <h4>Back to Dashboard</h4>
                        <p>Return to your main dashboard</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

