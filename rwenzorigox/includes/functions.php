<?php
require_once 'database.php';

class Functions {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->connect();
    }

    // Sanitize input data
    public function sanitize($data) {
        return htmlspecialchars(strip_tags(trim($data)));
    }

    // Generate order number
    public function generateOrderNumber() {
        return 'RG' . date('Ymd') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
    }

    // Calculate delivery price
    public function calculatePrice($category_id, $weight, $distance) {
        $sql = "SELECT price FROM pricing_config 
                WHERE category_id = :category_id 
                AND :weight BETWEEN SUBSTRING_INDEX(weight_range, '-', 1) AND SUBSTRING_INDEX(weight_range, '-', -1)
                AND :distance BETWEEN SUBSTRING_INDEX(distance_range, '-', 1) AND SUBSTRING_INDEX(distance_range, '-', -1)
                LIMIT 1";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['category_id' => $category_id, 'weight' => $weight, 'distance' => $distance]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['price'] : 0;
    }

    // Upload file
    public function uploadFile($file, $type) {
        $uploadDir = UPLOAD_PATH . $type . '/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . basename($file['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $fileName;
        }
        return false;
    }

    // Send notification
    public function sendNotification($user_id, $title, $message, $type = 'system') {
        $sql = "INSERT INTO notifications (user_id, title, message, type) 
                VALUES (:user_id, :title, :message, :type)";
        
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'user_id' => $user_id,
            'title' => $title,
            'message' => $message,
            'type' => $type
        ]);
    }

    // Get user notifications
    public function getUserNotifications($user_id, $limit = 10) {
        $sql = "SELECT * FROM notifications 
                WHERE user_id = :user_id 
                ORDER BY created_at DESC 
                LIMIT :limit";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Check if user is logged in
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Redirect function
    public function redirect($url) {
        header("Location: $url");
        exit();
    }
}

$functions = new Functions();
?>