<?php
/**
 * Edit Grade Page
 * Student Grade Viewer CMS
 */

require_once '../config/config.php';
require_once '../includes/database_utils.php';

// Require teacher role
requireRole('teacher');

$db = new DatabaseUtils();
$error = '';
$success = '';

// Get grade ID from URL
$gradeId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$gradeId) {
    header('Location: teacher_dashboard.php');
    exit();
}

// Get grade details
$sql = "SELECT g.*, c.course_name, c.course_code, c.teacher_id, u.first_name, u.last_name 
        FROM grades g 
        JOIN courses c ON g.course_id = c.id 
        JOIN users u ON g.student_id = u.id 
        WHERE g.id = :grade_id";

$pdo = getDB();
$stmt = $pdo->prepare($sql);
$stmt->execute([':grade_id' => $gradeId]);
$grade = $stmt->fetch();

if (!$grade) {
    header('Location: teacher_dashboard.php');
    exit();
}

// Verify teacher owns this course
if ($grade['teacher_id'] != $_SESSION['user_id']) {
    header('Location: unauthorized.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_grade'])) {
        $gradeData = [
            'grade' => sanitize($_POST['grade']),
            'points' => !empty($_POST['points']) ? (float)$_POST['points'] : null,
            'comments' => sanitize($_POST['comments']),
            'assignment_name' => sanitize($_POST['assignment_name']),
            'date_recorded' => sanitize($_POST['date_recorded'])
        ];
        
        if (empty($gradeData['assignment_name']) || empty($gradeData['grade']) || empty($gradeData['date_recorded'])) {
            $error = 'Please fill in all required fields.';
        } else {
            if ($db->updateGrade($gradeId, $gradeData)) {
                $success = 'Grade updated successfully!';
                // Refresh grade data
                $stmt->execute([':grade_id' => $gradeId]);
                $grade = $stmt->fetch();
            } else {
                $error = 'Failed to update grade. Please try again.';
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
    <title>Edit Grade - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard">
    <nav class="navbar">
        <div class="nav-brand">
            <h1><?php echo APP_NAME; ?></h1>
        </div>
        <div class="nav-user">
            <a href="manage_grades.php?course_id=<?php echo $grade['course_id']; ?>" class="btn btn-secondary btn-sm">Back to Course</a>
            <a href="teacher_dashboard.php" class="btn btn-secondary btn-sm">Dashboard</a>
            <a href="logout.php" class="btn btn-secondary btn-sm">Logout</a>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h2>Edit Grade</h2>
            <p>
                Student: <?php echo htmlspecialchars($grade['first_name'] . ' ' . $grade['last_name']); ?> | 
                Course: <?php echo htmlspecialchars($grade['course_name']); ?>
            </p>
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
            <div class="content-section">
                <form method="POST" class="grade-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="assignment_name">Assignment Name</label>
                            <input type="text" id="assignment_name" name="assignment_name" required
                                   value="<?php echo htmlspecialchars($grade['assignment_name']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="date_recorded">Date</label>
                            <input type="date" id="date_recorded" name="date_recorded" required
                                   value="<?php echo $grade['date_recorded']; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="grade">Letter Grade</label>
                            <select id="grade" name="grade" required>
                                <option value="">Select grade</option>
                                <?php 
                                $grades = ['A+', 'A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'C-', 'D+', 'D', 'D-', 'F'];
                                foreach ($grades as $gradeOption): 
                                ?>
                                    <option value="<?php echo $gradeOption; ?>" 
                                            <?php echo ($grade['grade'] === $gradeOption) ? 'selected' : ''; ?>>
                                        <?php echo $gradeOption; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="points">Numeric Score (Optional)</label>
                            <input type="number" id="points" name="points" min="0" max="100" step="0.1"
                                   value="<?php echo $grade['points']; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="comments">Comments/Feedback</label>
                        <textarea id="comments" name="comments" rows="4"><?php echo htmlspecialchars($grade['comments']); ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" name="update_grade" class="btn btn-primary">Update Grade</button>
                        <a href="manage_grades.php?course_id=<?php echo $grade['course_id']; ?>" 
                           class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>

            <!-- Grade History -->
            <div class="content-section">
                <div class="section-header">
                    <h3>Grade Information</h3>
                </div>
                
                <div class="grade-info">
                    <div class="info-row">
                        <strong>Student:</strong> <?php echo htmlspecialchars($grade['first_name'] . ' ' . $grade['last_name']); ?>
                    </div>
                    <div class="info-row">
                        <strong>Course:</strong> <?php echo htmlspecialchars($grade['course_name'] . ' (' . $grade['course_code'] . ')'); ?>
                    </div>
                    <div class="info-row">
                        <strong>Originally Recorded:</strong> <?php echo date('F j, Y g:i A', strtotime($grade['created_at'])); ?>
                    </div>
                    <div class="info-row">
                        <strong>Last Updated:</strong> <?php echo date('F j, Y g:i A', strtotime($grade['updated_at'])); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

