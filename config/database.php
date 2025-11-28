<?php
/**
 * Database Configuration
 * Student Grade Viewer CMS
 */

// Database configuration constants
define('DB_HOST', 'localhost');
define('DB_NAME', 'student_grade_cms');
define('DB_USER', 'root'); // Change this for production
define('DB_PASS', ''); // Change this for production
define('DB_CHARSET', 'utf8mb4');

/**
 * Database Connection Class
 */
class Database {
    private $host = DB_HOST;
    private $db_name = DB_NAME;
    private $username = DB_USER;
    private $password = DB_PASS;
    private $charset = DB_CHARSET;
    private $pdo;
    
    /**
     * Get database connection
     * @return PDO
     */
    public function getConnection() {
        $this->pdo = null;
        
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
        } catch(PDOException $e) {
            echo "Connection Error: " . $e->getMessage();
            die();
        }
        
        return $this->pdo;
    }
    
    /**
     * Test database connection
     * @return bool
     */
    public function testConnection() {
        try {
            $pdo = $this->getConnection();
            return $pdo !== null;
        } catch(Exception $e) {
            return false;
        }
    }
}

/**
 * Get database instance
 * @return PDO
 */
function getDB() {
    $database = new Database();
    return $database->getConnection();
}
?>

