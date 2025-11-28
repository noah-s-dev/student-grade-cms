<?php
/**
 * Manage Grades Page
 * Student Grade Viewer CMS
 */

require_once '../config/config.php';
require_once '../includes/database_utils.php';

// Require teacher role
requireRole('teacher');

$db = new DatabaseUtils();
$error = '';
$success = '';

// Get course ID from URL
$courseId = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

if (!$courseId) {
    header('Location: teacher_dashboard.php');
    exit();
}

// Verify teacher owns this course
$courses = $db->getCoursesByTeacher($_SESSION['user_id']);
$currentCourse = null;
foreach ($courses as $course) {
    if ($course['id'] == $courseId) {
        $currentCourse = $course;
        break;
    }
}

if (!$currentCourse) {
    header('Location: unauthorized.php');
    exit();
}

// Get enrolled students and grades
$students = $db->getEnrolledStudents($courseId);
$grades = $db->getCourseGrades($courseId);

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_grade'])) {
        $gradeData = [
            'student_id' => (int)$_POST['student_id'],
            'course_id' => $courseId,
            'grade' => sanitize($_POST['grade']),
            'points' => !empty($_POST['points']) ? (float)$_POST['points'] : null,
            'comments' => sanitize($_POST['comments']),
            'assignment_name' => sanitize($_POST['assignment_name']),
            'date_recorded' => sanitize($_POST['date_recorded']),
            'recorded_by' => $_SESSION['user_id']
        ];
        
        if (empty($gradeData['assignment_name']) || empty($gradeData['grade']) || empty($gradeData['date_recorded'])) {
            $error = 'Please fill in all required fields.';
        } else {
            $gradeId = $db->addGrade($gradeData);
            if ($gradeId) {
                $success = 'Grade added successfully!';
                // Refresh grades
                $grades = $db->getCourseGrades($courseId);
            } else {
                $error = 'Failed to add grade. Please try again.';
            }
        }
    } elseif (isset($_POST['delete_grade'])) {
        $gradeId = (int)$_POST['grade_id'];
        if ($db->deleteGrade($gradeId)) {
            $success = 'Grade deleted successfully!';
            // Refresh grades
            $grades = $db->getCourseGrades($courseId);
        } else {
            $error = 'Failed to delete grade.';
        }
    }
}

// Group grades by student
$gradesByStudent = [];
foreach ($grades as $grade) {
    $gradesByStudent[$grade['student_id']][] = $grade;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Grades - <?php echo htmlspecialchars($currentCourse['course_name']); ?></title>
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
            <h2><?php echo htmlspecialchars($currentCourse['course_name']); ?></h2>
            <p>Course Code: <?php echo htmlspecialchars($currentCourse['course_code']); ?></p>
        </div>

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

        <div class="dashboard-content">
            <!-- Add Grade Form -->
            <div class="content-section">
                <div class="section-header">
                    <h3>Add New Grade</h3>
                </div>
                
                <form method="POST" class="grade-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="student_id">Student</label>
                            <select id="student_id" name="student_id" required>
                                <option value="">Select a student</option>
                                <?php foreach ($students as $student): ?>
                                    <option value="<?php echo $student['id']; ?>">
                                        <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="assignment_name">Assignment Name</label>
                            <input type="text" id="assignment_name" name="assignment_name" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="grade">Letter Grade</label>
                            <select id="grade" name="grade" required>
                                <option value="">Select grade</option>
                                <option value="A+">A+</option>
                                <option value="A">A</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B">B</option>
                                <option value="B-">B-</option>
                                <option value="C+">C+</option>
                                <option value="C">C</option>
                                <option value="C-">C-</option>
                                <option value="D+">D+</option>
                                <option value="D">D</option>
                                <option value="D-">D-</option>
                                <option value="F">F</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="points">Numeric Score (Optional)</label>
                            <input type="number" id="points" name="points" min="0" max="100" step="0.1">
                        </div>
                        
                        <div class="form-group">
                            <label for="date_recorded">Date</label>
                            <input type="date" id="date_recorded" name="date_recorded" 
                                   value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="comments">Comments/Feedback</label>
                        <textarea id="comments" name="comments" rows="3"></textarea>
                    </div>
                    
                    <button type="submit" name="add_grade" class="btn btn-primary">Add Grade</button>
                </form>
            </div>

            <!-- Grades List -->
            <div class="content-section">
                <div class="section-header">
                    <h3>Current Grades</h3>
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
                                    <th>Student</th>
                                    <th>Assignment</th>
                                    <th>Grade</th>
                                    <th>Points</th>
                                    <th>Date</th>
                                    <th>Comments</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($grades as $grade): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($grade['first_name'] . ' ' . $grade['last_name']); ?></td>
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
                                        <td>
                                            <a href="edit_grade.php?id=<?php echo $grade['id']; ?>" 
                                               class="btn btn-sm btn-secondary">Edit</a>
                                            <form method="POST" style="display: inline;" 
                                                  onsubmit="return confirm('Are you sure you want to delete this grade?');">
                                                <input type="hidden" name="grade_id" value="<?php echo $grade['id']; ?>">
                                                <button type="submit" name="delete_grade" 
                                                        class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>

