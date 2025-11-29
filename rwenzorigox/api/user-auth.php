<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'register') {
        // Handle registration
        $name = $functions->sanitize($_POST['name']);
        $email = $functions->sanitize($_POST['email']);
        $phone = $functions->sanitize($_POST['phone']);
        $address = $functions->sanitize($_POST['address']);
        $user_type = $functions->sanitize($_POST['user_type']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validation
        if ($password !== $confirm_password) {
            $_SESSION['error'] = "Passwords do not match";
            $functions->redirect('../pages/register.php');
        }
        
        if (strlen($password) < 6) {
            $_SESSION['error'] = "Password must be at least 6 characters";
            $functions->redirect('../pages/register.php');
        }
        
        // Check if email exists
        $db = new Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $_SESSION['error'] = "Email already registered";
            $functions->redirect('../pages/register.php');
        }
        
        // Create user
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $status = $user_type === 'courier' ? 'pending' : 'active';
        
        $stmt = $conn->prepare("INSERT INTO users (name, email, phone, address, password, user_type, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $result = $stmt->execute([$name, $email, $phone, $address, $hashed_password, $user_type, $status]);
        
        if ($result) {
            $_SESSION['success'] = "Registration successful! " . ($user_type === 'courier' ? 'Your account is pending approval.' : 'You can now login.');
            $functions->redirect('../pages/login.php');
        } else {
            $_SESSION['error'] = "Registration failed. Please try again.";
            $functions->redirect('../pages/register.php');
        }
    }
    
    if ($action === 'login') {
        // Handle login
        $email = $functions->sanitize($_POST['email']);
        $password = $_POST['password'];
        
        $db = new Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_type'] = $user['user_type'];
            
            // Redirect based on user type
            $redirect_url = '../' . $user['user_type'] . '/dashboard.php';
            $functions->redirect($redirect_url);
        } else {
            $_SESSION['error'] = "Invalid email or password";
            $functions->redirect('../pages/login.php');
        }
    }
}

// Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    $functions->redirect('../index.php');
}
?>