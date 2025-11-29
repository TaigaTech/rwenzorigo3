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
    $user_type = $_SESSION['user_type'];
    $action = $_POST['action'] ?? '';
    $order_id = intval($_POST['order_id']);

    $db = new Database();
    $conn = $db->connect();

    // Verify order exists and user has permission
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        $_SESSION['error'] = "Order not found";
        $functions->redirect('../' . $user_type . '/dashboard.php');
    }

    switch ($action) {
        case 'accept':
            if ($user_type !== 'courier') {
                $_SESSION['error'] = "Only couriers can accept orders";
                break;
            }

            // Update order with courier
            $stmt = $conn->prepare("UPDATE orders SET courier_id = ?, order_status = 'accepted' WHERE id = ? AND order_status = 'pending'");
            $result = $stmt->execute([$user_id, $order_id]);

            if ($result) {
                // Notify user
                $functions->sendNotification(
                    $order['user_id'],
                    'Order Accepted',
                    "Your order #{$order['order_number']} has been accepted by a courier",
                    'order'
                );

                $_SESSION['success'] = "Order accepted successfully!";
            } else {
                $_SESSION['error'] = "Failed to accept order";
            }
            break;

        case 'pickup':
            if ($user_type !== 'courier') {
                $_SESSION['error'] = "Only couriers can confirm pickup";
                break;
            }

            // Handle image upload
            $pickup_image = null;
            if (isset($_FILES['pickup_image']) && $_FILES['pickup_image']['error'] === 0) {
                $pickup_image = $functions->uploadFile($_FILES['pickup_image'], 'parcels');
            }

            $stmt = $conn->prepare("UPDATE orders SET order_status = 'picked_up', pickup_image = ? WHERE id = ? AND courier_id = ?");
            $result = $stmt->execute([$pickup_image, $order_id, $user_id]);

            if ($result) {
                $functions->sendNotification(
                    $order['user_id'],
                    'Package Picked Up',
                    "Your package for order #{$order['order_number']} has been picked up",
                    'order'
                );

                $_SESSION['success'] = "Pickup confirmed successfully!";
            } else {
                $_SESSION['error'] = "Failed to confirm pickup";
            }
            break;

        case 'deliver':
            if ($user_type !== 'courier') {
                $_SESSION['error'] = "Only couriers can confirm delivery";
                break;
            }

            // Handle delivery proof upload
            $delivery_proof = null;
            if (isset($_FILES['delivery_proof']) && $_FILES['delivery_proof']['error'] === 0) {
                $delivery_proof = $functions->uploadFile($_FILES['delivery_proof'], 'parcels');
            }

            $stmt = $conn->prepare("UPDATE orders SET order_status = 'delivered', delivery_proof = ? WHERE id = ? AND courier_id = ?");
            $result = $stmt->execute([$delivery_proof, $order_id, $user_id]);

            if ($result) {
                // Create earning record for courier
                $earning_stmt = $conn->prepare("INSERT INTO earnings (courier_id, order_id, amount, status) VALUES (?, ?, ?, 'available')");
                $earning_stmt->execute([$user_id, $order_id, $order['rider_earnings']]);

                // Update courier's available balance
                $balance_stmt = $conn->prepare("UPDATE couriers SET available_balance = available_balance + ? WHERE user_id = ?");
                $balance_stmt->execute([$order['rider_earnings'], $user_id]);

                $functions->sendNotification(
                    $order['user_id'],
                    'Package Delivered',
                    "Your package for order #{$order['order_number']} has been delivered successfully!",
                    'order'
                );

                $_SESSION['success'] = "Delivery confirmed successfully!";
            } else {
                $_SESSION['error'] = "Failed to confirm delivery";
            }
            break;

        default:
            $_SESSION['error'] = "Invalid action";
            break;
    }

    $functions->redirect('../' . $user_type . '/orders.php');
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>