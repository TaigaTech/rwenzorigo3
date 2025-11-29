<?php
require_once 'config.php';
require_once 'functions.php';

class Auth {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->connect();
    }

    // Check if user is logged in
    public function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    // Get current user data
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }

        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Check user permissions
    public function hasPermission($required_type) {
        if (!$this->isLoggedIn()) {
            return false;
        }

        $user_type = $_SESSION['user_type'];
        
        // Admin has all permissions
        if ($user_type === 'admin') {
            return true;
        }

        // Check specific permissions
        switch ($required_type) {
            case 'user':
                return in_array($user_type, ['user', 'admin']);
            case 'courier':
                return in_array($user_type, ['courier', 'admin']);
            case 'admin':
                return $user_type === 'admin';
            default:
                return false;
        }
    }

    // Redirect if not logged in
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: ../pages/login.php');
            exit;
        }
    }

    // Redirect if not authorized
    public function requirePermission($required_type) {
        $this->requireLogin();
        
        if (!$this->hasPermission($required_type)) {
            header('Location: ../pages/unauthorized.php');
            exit;
        }
    }

    // Validate CSRF token
    public function validateCSRF($token) {
        if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
            return false;
        }
        return true;
    }

    // Generate CSRF token
    public function generateCSRF() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // Rate limiting
    public function checkRateLimit($action, $max_attempts = 5, $time_window = 900) { // 15 minutes
        $key = 'rate_limit_' . $action . '_' . $_SERVER['REMOTE_ADDR'];
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [
                'attempts' => 1,
                'first_attempt' => time()
            ];
            return true;
        }

        $rate_data = $_SESSION[$key];
        
        // Reset if time window has passed
        if (time() - $rate_data['first_attempt'] > $time_window) {
            $_SESSION[$key] = [
                'attempts' => 1,
                'first_attempt' => time()
            ];
            return true;
        }

        // Check if exceeded max attempts
        if ($rate_data['attempts'] >= $max_attempts) {
            return false;
        }

        // Increment attempts
        $_SESSION[$key]['attempts']++;
        return true;
    }
}

$auth = new Auth();
?>