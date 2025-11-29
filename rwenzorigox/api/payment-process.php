<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once 'pesapal-oauth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$functions->isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $order_id = intval($_POST['order_id']);
    $payment_method = $functions->sanitize($_POST['payment_method']);
    
    $db = new Database();
    $conn = $db->connect();

    // Get order details
    $stmt = $conn->prepare("SELECT o.*, u.name, u.email, u.phone FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ? AND o.user_id = ?");
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        echo json_encode(['success' => false, 'message' => 'Order not found']);
        exit;
    }

    try {
        $conn->beginTransaction();

        switch ($payment_method) {
            case 'pesapal':
                // Initialize Pesapal
                $pesapal = new PesapalOAuth();
                
                // Prepare order data for Pesapal
                $order_data = array(
                    'order_id' => $order['order_number'],
                    'amount' => $order['calculated_price'],
                    'description' => 'RwenzoriGo Delivery Service - Order #' . $order['order_number'],
                    'email' => $order['email'],
                    'phone' => $order['phone'],
                    'first_name' => explode(' ', $order['name'])[0],
                    'last_name' => explode(' ', $order['name'])[1] ?? '',
                    'address' => $order['pickup_address'],
                    'city' => 'Kampala',
                    'state' => 'Central',
                    'postal_code' => '256'
                );

                // Generate Pesapal order URL
                $redirect_url = $pesapal->generateOrderURL($order_data);
                
                if ($redirect_url) {
                    // Update order with payment method
                    $stmt = $conn->prepare("UPDATE orders SET payment_method = ?, payment_status = 'pending' WHERE id = ?");
                    $stmt->execute([$payment_method, $order_id]);

                    $conn->commit();

                    echo json_encode([
                        'success' => true,
                        'message' => 'Redirecting to Pesapal...',
                        'redirect_url' => $redirect_url,
                        'payment_method' => $payment_method
                    ]);
                } else {
                    throw new Exception('Failed to initialize Pesapal payment');
                }
                break;

            case 'cod':
                // Cash on Delivery - mark as pending
                $stmt = $conn->prepare("UPDATE orders SET payment_method = ?, payment_status = 'pending' WHERE id = ?");
                $stmt->execute([$payment_method, $order_id]);

                // Send notification
                $functions->sendNotification(
                    $user_id,
                    'Order Confirmed - Cash on Delivery',
                    "Your order #{$order['order_number']} has been confirmed. Please have cash ready for delivery.",
                    'payment'
                );

                $conn->commit();

                echo json_encode([
                    'success' => true,
                    'message' => 'Order confirmed with Cash on Delivery',
                    'payment_method' => $payment_method
                ]);
                break;

            case 'ussd':
                // USSD payment simulation
                $stmt = $conn->prepare("UPDATE orders SET payment_method = ?, payment_status = 'pending' WHERE id = ?");
                $stmt->execute([$payment_method, $order_id]);

                // Simulate USSD payment instructions
                $ussd_code = "*185*1*1*{$order['calculated_price']}*{$order['order_number']}#";
                
                $conn->commit();

                echo json_encode([
                    'success' => true,
                    'message' => 'USSD payment instructions generated',
                    'payment_method' => $payment_method,
                    'ussd_code' => $ussd_code,
                    'instructions' => 'Dial the USSD code above to complete payment'
                ]);
                break;

            default:
                throw new Exception('Invalid payment method');
        }

    } catch (Exception $e) {
        $conn->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>