<?php
/**
 * Database Utility Functions
 * Student Grade Viewer CMS
 */

require_once __DIR__ . '/../config/config.php';

class DatabaseUtils {
    private $pdo;
    
    public function __construct() {
        $this->pdo = getDB();
    }
    
    /**
     * User Management Functions
     */
    
    /**
     * Create a new user
     * @param array $userData
     * @return bool|int User ID on success, false on failure
     */
    public function createUser($userData) {
        try {
            $sql = "INSERT INTO users (username, email, password_hash, role, first_name, last_name) 
                    VALUES (:username, :email, :password_hash, :role, :first_name, :last_name)";
            
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute([
                ':username' => $userData['username'],
                ':email' => $userData['email'],
                ':password_hash' => password_hash($userData['password'], PASSWORD_DEFAULT),
                ':role' => $userData['role'],
                ':first_name' => $userData['first_name'],
                ':last_name' => $userData['last_name']
            ]);
            
            return $result ? $this->pdo->lastInsertId() : false;
        } catch (PDOException $e) {
            error_log("Create user error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Authenticate user login
     * @param string $username
     * @param string $password
     * @return array|false User data on success, false on failure
     */
    public function authenticateUser($username, $password) {
        try {
            $sql = "SELECT id, username, email, password_hash, role, first_name, last_name 
                    FROM users WHERE username = :username OR email = :email";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':username' => $username, ':email' => $username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password_hash'])) {
                unset($user['password_hash']); // Remove password hash from returned data
                return $user;
            }
            
            return false;
        } catch (PDOException $e) {
            error_log("Authentication error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get user by ID
     * @param int $userId
     * @return array|false
     */
    public function getUserById($userId) {
        try {
            $sql = "SELECT id, username, email, role, first_name, last_name, created_at 
                    FROM users WHERE id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $userId]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Get user error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Check if username or email exists
     * @param string $username
     * @param string $email
     * @return bool
     */
    public function userExists($username, $email) {
        try {
            $sql = "SELECT COUNT(*) FROM users WHERE username = :username OR email = :email";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':username' => $username, ':email' => $email]);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("User exists check error: " . $e->getMessage());
            return true; // Return true to prevent registration on error
        }
    }
    
    /**
     * Course Management Functions
     */
    
    /**
     * Get all courses
     * @return array
     */
    public function getAllCourses() {
        try {
            $sql = "SELECT c.*, u.first_name, u.last_name 
                    FROM courses c 
                    LEFT JOIN users u ON c.teacher_id = u.id 
                    ORDER BY c.course_code";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get courses error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get courses by teacher ID
     * @param int $teacherId
     * @return array
     */
    public function getCoursesByTeacher($teacherId) {
        try {
            $sql = "SELECT * FROM courses WHERE teacher_id = :teacher_id ORDER BY course_code";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':teacher_id' => $teacherId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get teacher courses error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get courses for a student
     * @param int $studentId
     * @return array
     */
    public function getStudentCourses($studentId) {
        try {
            $sql = "SELECT c.*, e.enrollment_date, e.status, u.first_name, u.last_name 
                    FROM courses c 
                    JOIN enrollments e ON c.id = e.course_id 
                    LEFT JOIN users u ON c.teacher_id = u.id 
                    WHERE e.student_id = :student_id AND e.status = 'active'
                    ORDER BY c.course_code";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':student_id' => $studentId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get student courses error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get course by course code
     * @param string $courseCode
     * @return array|false
     */
    public function getCourseByCode($courseCode) {
        try {
            $sql = "SELECT * FROM courses WHERE course_code = :course_code";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':course_code' => $courseCode]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Get course by code error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create a new course
     * @param array $courseData
     * @return bool|int Course ID on success, false on failure
     */
    public function createCourse($courseData) {
        try {
            $sql = "INSERT INTO courses (course_code, course_name, description, teacher_id) 
                    VALUES (:course_code, :course_name, :description, :teacher_id)";
            
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute([
                ':course_code' => $courseData['course_code'],
                ':course_name' => $courseData['course_name'],
                ':description' => $courseData['description'],
                ':teacher_id' => $courseData['teacher_id']
            ]);
            
            return $result ? $this->pdo->lastInsertId() : false;
        } catch (PDOException $e) {
            error_log("Create course error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get course by ID
     * @param int $courseId
     * @return array|false
     */
    public function getCourseById($courseId) {
        try {
            $sql = "SELECT * FROM courses WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $courseId]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Get course by ID error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Grade Management Functions
     */
    
    /**
     * Add a new grade
     * @param array $gradeData
     * @return bool|int Grade ID on success, false on failure
     */
    public function addGrade($gradeData) {
        try {
            $sql = "INSERT INTO grades (student_id, course_id, grade, points, comments, assignment_name, date_recorded, recorded_by) 
                    VALUES (:student_id, :course_id, :grade, :points, :comments, :assignment_name, :date_recorded, :recorded_by)";
            
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute([
                ':student_id' => $gradeData['student_id'],
                ':course_id' => $gradeData['course_id'],
                ':grade' => $gradeData['grade'],
                ':points' => $gradeData['points'],
                ':comments' => $gradeData['comments'],
                ':assignment_name' => $gradeData['assignment_name'],
                ':date_recorded' => $gradeData['date_recorded'],
                ':recorded_by' => $gradeData['recorded_by']
            ]);
            
            return $result ? $this->pdo->lastInsertId() : false;
        } catch (PDOException $e) {
            error_log("Add grade error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get grades for a student
     * @param int $studentId
     * @return array
     */
    public function getStudentGrades($studentId) {
        try {
            $sql = "SELECT g.*, c.course_code, c.course_name, u.first_name, u.last_name 
                    FROM grades g 
                    JOIN courses c ON g.course_id = c.id 
                    JOIN users u ON g.recorded_by = u.id 
                    WHERE g.student_id = :student_id 
                    ORDER BY g.date_recorded DESC, c.course_code";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':student_id' => $studentId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get student grades error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get grades for a course (teacher view)
     * @param int $courseId
     * @return array
     */
    public function getCourseGrades($courseId) {
        try {
            $sql = "SELECT g.*, u.first_name, u.last_name, u.username 
                    FROM grades g 
                    JOIN users u ON g.student_id = u.id 
                    WHERE g.course_id = :course_id 
                    ORDER BY u.last_name, u.first_name, g.date_recorded DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':course_id' => $courseId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get course grades error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Update a grade
     * @param int $gradeId
     * @param array $gradeData
     * @return bool
     */
    public function updateGrade($gradeId, $gradeData) {
        try {
            $sql = "UPDATE grades SET grade = :grade, points = :points, comments = :comments, 
                    assignment_name = :assignment_name, date_recorded = :date_recorded 
                    WHERE id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id' => $gradeId,
                ':grade' => $gradeData['grade'],
                ':points' => $gradeData['points'],
                ':comments' => $gradeData['comments'],
                ':assignment_name' => $gradeData['assignment_name'],
                ':date_recorded' => $gradeData['date_recorded']
            ]);
        } catch (PDOException $e) {
            error_log("Update grade error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete a grade
     * @param int $gradeId
     * @return bool
     */
    public function deleteGrade($gradeId) {
        try {
            $sql = "DELETE FROM grades WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':id' => $gradeId]);
        } catch (PDOException $e) {
            error_log("Delete grade error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Search and Filter Functions
     */
    
    /**
     * Search students by name
     * @param string $searchTerm
     * @return array
     */
    public function searchStudents($searchTerm) {
        try {
            $sql = "SELECT id, username, first_name, last_name, email 
                    FROM users 
                    WHERE role = 'student' AND (
                        first_name LIKE :search OR 
                        last_name LIKE :search OR 
                        CONCAT(first_name, ' ', last_name) LIKE :search OR
                        username LIKE :search
                    )
                    ORDER BY last_name, first_name";
            
            $stmt = $this->pdo->prepare($sql);
            $searchPattern = '%' . $searchTerm . '%';
            $stmt->execute([':search' => $searchPattern]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Search students error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get students enrolled in a course
     * @param int $courseId
     * @return array
     */
    public function getEnrolledStudents($courseId) {
        try {
            $sql = "SELECT u.id, u.username, u.first_name, u.last_name, u.email, e.enrollment_date 
                    FROM users u 
                    JOIN enrollments e ON u.id = e.student_id 
                    WHERE e.course_id = :course_id AND e.status = 'active'
                    ORDER BY u.last_name, u.first_name";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':course_id' => $courseId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get enrolled students error: " . $e->getMessage());
            return [];
        }
    }
}
?>

