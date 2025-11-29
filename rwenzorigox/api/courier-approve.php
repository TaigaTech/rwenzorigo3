<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$functions->isLoggedIn() || $_SESSION['user_type'] !== 'admin') {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $admin_id = $_SESSION['user_id'];
    $courier_id = intval($_POST['courier_id']);
    $action = $functions->sanitize($_POST['action']);
    $reason = $functions->sanitize($_POST['reason'] ?? '');

    $db = new Database();
    $conn = $db->connect();

    try {
        $conn->beginTransaction();

        // Get courier details
        $stmt = $conn->prepare("SELECT c.*, u.email, u.name FROM couriers c JOIN users u ON c.user_id = u.id WHERE c.id = ?");
        $stmt->execute([$courier_id]);
        $courier = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$courier) {
            throw new Exception('Courier not found');
        }

        $new_status = '';
        $notification_title = '';
        $notification_message = '';

        switch ($action) {
            case 'approve':
                $new_status = 'approved';
                $notification_title = 'Courier Application Approved';
                $notification_message = 'Your courier application has been approved. You can now start accepting delivery orders.';
                
                $stmt = $conn->prepare("UPDATE couriers SET status = ?, approval_date = NOW() WHERE id = ?");
                $stmt->execute([$new_status, $courier_id]);
                
                // Also update user status to active
                $stmt = $conn->prepare("UPDATE users SET status = 'active' WHERE id = ?");
                $stmt->execute([$courier['user_id']]);
                break;

            case 'reject':
                $new_status = 'rejected';
                $notification_title = 'Courier Application Rejected';
                $notification_message = 'Your courier application has been rejected.' . ($reason ? " Reason: $reason" : '');
                
                $stmt = $conn->prepare("UPDATE couriers SET status = ? WHERE id = ?");
                $stmt->execute([$new_status, $courier_id]);
                break;

            default:
                throw new Exception('Invalid action');
        }

        // Send notification to courier
        $functions->sendNotification(
            $courier['user_id'],
            $notification_title,
            $notification_message,
            'system'
        );

        $conn->commit();

        echo json_encode([
            'success' => true,
            'message' => "Courier application $action successfully",
            'status' => $new_status
        ]);

    } catch (Exception $e) {
        $conn->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>