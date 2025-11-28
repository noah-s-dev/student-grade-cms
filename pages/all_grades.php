<?php
/**
 * All Grades Overview Page
 * Student Grade Viewer CMS
 */

require_once '../config/config.php';
require_once '../includes/database_utils.php';

// Require teacher role
requireRole('teacher');

$db = new DatabaseUtils();

// Get teacher's courses
$teacherCourses = $db->getCoursesByTeacher($_SESSION['user_id']);

// Initialize filters
$selectedCourse = isset($_GET['course_filter']) ? (int)$_GET['course_filter'] : '';
$selectedGrade = isset($_GET['grade_filter']) ? sanitize($_GET['grade_filter']) : '';
$searchStudent = isset($_GET['student_search']) ? sanitize($_GET['student_search']) : '';
$dateFrom = isset($_GET['date_from']) ? sanitize($_GET['date_from']) : '';
$dateTo = isset($_GET['date_to']) ? sanitize($_GET['date_to']) : '';

// Build query based on filters
$pdo = getDB();
$whereConditions = ['c.teacher_id = :teacher_id'];
$params = [':teacher_id' => $_SESSION['user_id']];

if ($selectedCourse) {
    $whereConditions[] = 'g.course_id = :course_id';
    $params[':course_id'] = $selectedCourse;
}

if ($selectedGrade) {
    $whereConditions[] = 'g.grade = :grade';
    $params[':grade'] = $selectedGrade;
}

if ($searchStudent) {
    $whereConditions[] = '(u.first_name LIKE :student_search OR u.last_name LIKE :student_search OR CONCAT(u.first_name, " ", u.last_name) LIKE :student_search)';
    $params[':student_search'] = '%' . $searchStudent . '%';
}

if ($dateFrom) {
    $whereConditions[] = 'g.date_recorded >= :date_from';
    $params[':date_from'] = $dateFrom;
}

if ($dateTo) {
    $whereConditions[] = 'g.date_recorded <= :date_to';
    $params[':date_to'] = $dateTo;
}

$sql = "SELECT g.*, c.course_code, c.course_name, u.first_name, u.last_name, u.username 
        FROM grades g 
        JOIN courses c ON g.course_id = c.id 
        JOIN users u ON g.student_id = u.id 
        WHERE " . implode(' AND ', $whereConditions) . "
        ORDER BY g.date_recorded DESC, c.course_code, u.last_name";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$grades = $stmt->fetchAll();

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = RECORDS_PER_PAGE;
$totalGrades = count($grades);
$totalPages = ceil($totalGrades / $perPage);
$offset = ($page - 1) * $perPage;
$pagedGrades = array_slice($grades, $offset, $perPage);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Grades - <?php echo APP_NAME; ?></title>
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
            <h2>All Grades</h2>
            <p>View and filter all grades across your courses</p>
        </div>

        <div class="dashboard-content">
            <!-- Filters -->
            <div class="content-section">
                <div class="section-header">
                    <h3>Filters</h3>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="clearFilters()">Clear All Filters</button>
                </div>
                
                <form method="GET" class="filter-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="course_filter">Course</label>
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
                        
                        <div class="form-group">
                            <label for="grade_filter">Grade</label>
                            <select id="grade_filter" name="grade_filter">
                                <option value="">All Grades</option>
                                <?php 
                                $gradeOptions = ['A+', 'A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'C-', 'D+', 'D', 'D-', 'F'];
                                foreach ($gradeOptions as $grade): 
                                ?>
                                    <option value="<?php echo $grade; ?>" 
                                            <?php echo ($selectedGrade === $grade) ? 'selected' : ''; ?>>
                                        <?php echo $grade; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="student_search">Student Name</label>
                            <input type="text" id="student_search" name="student_search" 
                                   value="<?php echo htmlspecialchars($searchStudent); ?>"
                                   placeholder="Search by student name">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="date_from">Date From</label>
                            <input type="date" id="date_from" name="date_from" 
                                   value="<?php echo htmlspecialchars($dateFrom); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="date_to">Date To</label>
                            <input type="date" id="date_to" name="date_to" 
                                   value="<?php echo htmlspecialchars($dateTo); ?>">
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                        <input type="hidden" name="page" value="1">
                    </div>
                </form>
            </div>

            <!-- Results Summary -->
            <div class="content-section">
                <div class="section-header">
                    <h3>Results</h3>
                    <span class="result-count">
                        Showing <?php echo count($pagedGrades); ?> of <?php echo $totalGrades; ?> grades
                        <?php if ($totalPages > 1): ?>
                            (Page <?php echo $page; ?> of <?php echo $totalPages; ?>)
                        <?php endif; ?>
                    </span>
                </div>
                
                <?php if (empty($grades)): ?>
                    <div class="empty-state">
                        <p>No grades found matching your criteria.</p>
                    </div>
                <?php else: ?>
                    <div class="grades-table-container">
                        <table class="grades-table">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Course</th>
                                    <th>Assignment</th>
                                    <th>Grade</th>
                                    <th>Points</th>
                                    <th>Date</th>
                                    <th>Comments</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pagedGrades as $grade): ?>
                                    <tr>
                                        <td>
                                            <div class="student-info">
                                                <strong><?php echo htmlspecialchars($grade['first_name'] . ' ' . $grade['last_name']); ?></strong>
                                                <small>@<?php echo htmlspecialchars($grade['username']); ?></small>
                                            </div>
                                        </td>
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
                                                    <?php echo htmlspecialchars(substr($grade['comments'], 0, 30)) . (strlen($grade['comments']) > 30 ? '...' : ''); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">No comments</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="edit_grade.php?id=<?php echo $grade['id']; ?>" 
                                               class="btn btn-sm btn-secondary">Edit</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php
                        $queryParams = $_GET;
                        unset($queryParams['page']);
                        $baseUrl = '?' . http_build_query($queryParams) . '&page=';
                        ?>
                        
                        <?php if ($page > 1): ?>
                            <a href="<?php echo $baseUrl . ($page - 1); ?>" class="btn btn-secondary btn-sm">Previous</a>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                            <a href="<?php echo $baseUrl . $i; ?>" 
                               class="btn btn-sm <?php echo ($i === $page) ? 'btn-primary' : 'btn-secondary'; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <a href="<?php echo $baseUrl . ($page + 1); ?>" class="btn btn-secondary btn-sm">Next</a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function clearFilters() {
            window.location.href = 'all_grades.php';
        }
    </script>
</body>
</html>

