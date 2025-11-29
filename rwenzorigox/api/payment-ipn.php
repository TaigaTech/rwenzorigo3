<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Pesapal Instant Payment Notification (IPN)
if ($_POST) {
    $pesapal_notification_type = $_POST['pesapal_notification_type'];
    $pesapal_merchant_reference = $_POST['pesapal_merchant_reference'];
    $pesapal_transaction_tracking_id = $_POST['pesapal_transaction_tracking_id'];
    
    $db = new Database();
    $conn = $db->connect();
    
    // Verify the IPN request (in production, verify with Pesapal)
    
    // Update order status based on IPN
    if ($pesapal_notification_type == 'CHANGE' && $pesapal_transaction_tracking_id != '') {
        require_once 'pesapal-oauth.php';
        $pesapal = new PesapalOAuth();
        $payment_status = $pesapal->checkPaymentStatus($pesapal_transaction_tracking_id);
        
        if ($payment_status && isset($payment_status['status'])) {
            $status = $payment_status['status'];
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
            
            // Update order
            $stmt = $conn->prepare("UPDATE orders SET payment_status = ? WHERE order_number = ?");
            $stmt->execute([$new_payment_status, $pesapal_merchant_reference]);
            
            // Get order details for notification
            $stmt = $conn->prepare("SELECT user_id FROM orders WHERE order_number = ?");
            $stmt->execute([$pesapal_merchant_reference]);
            $order = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($order) {
                $functions->sendNotification(
                    $order['user_id'],
                    'Payment Updated',
                    "Payment status for your order has been updated to: " . ucfirst($new_payment_status),
                    'payment'
                );
            }
        }
    }
    
    // Send response to Pesapal
    header('Content-Type: text/plain');
    echo 'OK';
    exit;
}
?>