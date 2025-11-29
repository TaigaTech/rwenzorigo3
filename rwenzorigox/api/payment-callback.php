<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once 'pesapal-oauth.php';

// Handle Pesapal callback
if (isset($_GET['OrderTrackingId']) && isset($_GET['OrderMerchantReference'])) {
    $order_tracking_id = $_GET['OrderTrackingId'];
    $order_reference = $_GET['OrderMerchantReference'];
    
    $db = new Database();
    $conn = $db->connect();
    
    // Find order by reference
    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_number = ?");
    $stmt->execute([$order_reference]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($order) {
        // Check payment status with Pesapal
        $pesapal = new PesapalOAuth();
        $payment_status = $pesapal->checkPaymentStatus($order_tracking_id);
        
        if ($payment_status && isset($payment_status['status'])) {
            $status = $payment_status['status'];
            
            // Update order payment status
            $new_payment_status = '';
            switch ($status) {
                case 'COMPLETED':
                    $new_payment_status = 'paid';
                    break;
                case 'PENDING':
                    $new_payment_status = 'pending';
                    break;
                case 'FAILED':
                    $new_payment_status = 'failed';
                    break;
                default:
                    $new_payment_status = 'pending';
            }
            
            $stmt = $conn->prepare("UPDATE orders SET payment_status = ?, pesapal_tracking_id = ? WHERE id = ?");
            $stmt->execute([$new_payment_status, $order_tracking_id, $order['id']]);
            
            // Send notification to user
            $functions->sendNotification(
                $order['user_id'],
                'Payment ' . ucfirst($new_payment_status),
                "Your payment for order #{$order['order_number']} has been {$new_payment_status}",
                'payment'
            );
            
            // Redirect to order page with status message
            header('Location: ../user/order-details.php?id=' . $order['id'] . '&payment=' . $new_payment_status);
            exit;
        }
    }
}

// Default redirect if something goes wrong
header('Location: ../user/orders.php');
exit;
?>