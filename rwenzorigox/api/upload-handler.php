<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$functions->isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $upload_type = $_POST['upload_type'] ?? '';
    $allowed_types = ['profile', 'vehicle', 'document', 'parcel'];

    if (!in_array($upload_type, $allowed_types)) {
        echo json_encode(['success' => false, 'message' => 'Invalid upload type']);
        exit;
    }

    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error']);
        exit;
    }

    $file = $_FILES['file'];
    
    // Validate file type
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($file_extension, $allowed_extensions)) {
        echo json_encode(['success' => false, 'message' => 'Invalid file type. Allowed: ' . implode(', ', $allowed_extensions)]);
        exit;
    }

    // Validate file size (5MB max)
    if ($file['size'] > 5 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'File size too large. Maximum: 5MB']);
        exit;
    }

    try {
        $filename = $functions->uploadFile($file, $upload_type . 's');
        
        if ($filename) {
            // Update database based on upload type
            $db = new Database();
            $conn = $db->connect();

            switch ($upload_type) {
                case 'profile':
                    $stmt = $conn->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
                    $stmt->execute([$filename, $user_id]);
                    break;

                case 'vehicle':
                    // This would typically update courier vehicle photos
                    break;

                case 'document':
                    // This would typically update courier documents
                    break;

                case 'parcel':
                    // This would be handled in order updates
                    break;
            }

            echo json_encode([
                'success' => true,
                'message' => 'File uploaded successfully',
                'filename' => $filename,
                'file_url' => '../assets/uploads/' . $upload_type . 's/' . $filename
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to upload file']);
        }

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Upload error: ' . $e->getMessage()]);
    }
}
?>