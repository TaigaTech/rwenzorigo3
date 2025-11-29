<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$functions->isLoggedIn() || $_SESSION['user_type'] !== 'user') {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $user_id = $_SESSION['user_id'];
    
    // Get form data
    $category_id = $functions->sanitize($_POST['category_id']);
    $pickup_address = $functions->sanitize($_POST['pickup_address']);
    $delivery_address = $functions->sanitize($_POST['delivery_address']);
    $recipient_name = $functions->sanitize($_POST['recipient_name']);
    $recipient_phone = $functions->sanitize($_POST['recipient_phone']);
    $parcel_size = $functions->sanitize($_POST['parcel_size']);
    $parcel_weight = floatval($_POST['parcel_weight']);
    $distance = floatval($_POST['distance']);
    $payment_method = $functions->sanitize($_POST['payment_method']);
    $special_instructions = $functions->sanitize($_POST['special_instructions'] ?? '');

    // Calculate price
    $calculated_price = $functions->calculatePrice($category_id, $parcel_weight, $distance);
    $rider_earnings = $calculated_price * 0.3; // 30% for rider

    if ($calculated_price <= 0) {
        $_SESSION['error'] = "Unable to calculate price. Please check your inputs.";
        $functions->redirect('../user/create-order.php');
    }

    $db = new Database();
    $conn = $db->connect();

    try {
        $conn->beginTransaction();

        // Generate order number
        $order_number = $functions->generateOrderNumber();

        // Create order
        $stmt = $conn->prepare("
            INSERT INTO orders (
                order_number, user_id, category_id, pickup_address, delivery_address,
                recipient_name, recipient_phone, parcel_size, parcel_weight, distance,
                calculated_price, payment_method, rider_earnings, special_instructions
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $result = $stmt->execute([
            $order_number, $user_id, $category_id, $pickup_address, $delivery_address,
            $recipient_name, $recipient_phone, $parcel_size, $parcel_weight, $distance,
            $calculated_price, $payment_method, $rider_earnings, $special_instructions
        ]);

        if ($result) {
            $order_id = $conn->lastInsertId();

            // Send notification to user
            $functions->sendNotification(
                $user_id,
                'Order Created Successfully',
                "Your order #$order_number has been created. Total: $$calculated_price",
                'order'
            );

            // Send notification to admins about new order
            $admin_stmt = $conn->query("SELECT id FROM users WHERE user_type = 'admin'");
            $admins = $admin_stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($admins as $admin) {
                $functions->sendNotification(
                    $admin['id'],
                    'New Order Created',
                    "Order #$order_number needs assignment",
                    'order'
                );
            }

            $conn->commit();

            $_SESSION['success'] = "Order created successfully! Order #: $order_number";
            $functions->redirect('../user/orders.php');
        } else {
            throw new Exception("Failed to create order");
        }

    } catch (Exception $e) {
        $conn->rollBack();
        $_SESSION['error'] = "Error creating order: " . $e->getMessage();
        $functions->redirect('../user/create-order.php');
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>