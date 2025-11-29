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

    $db = new Database();
    $conn = $db->connect();

    switch ($action) {
        case 'request':
            if ($user_type !== 'courier') {
                echo json_encode(['success' => false, 'message' => 'Only couriers can request payouts']);
                exit;
            }

            $amount = floatval($_POST['amount']);
            $payout_phone = $functions->sanitize($_POST['payout_phone']);

            // Get courier's available balance
            $stmt = $conn->prepare("SELECT available_balance FROM couriers WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $courier = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$courier) {
                echo json_encode(['success' => false, 'message' => 'Courier profile not found']);
                exit;
            }

            if ($amount > $courier['available_balance']) {
                echo json_encode(['success' => false, 'message' => 'Requested amount exceeds available balance']);
                exit;
            }

            if ($amount < 10) {
                echo json_encode(['success' => false, 'message' => 'Minimum payout amount is $10']);
                exit;
            }

            try {
                $conn->beginTransaction();

                // Update payout phone if provided
                if ($payout_phone) {
                    $stmt = $conn->prepare("UPDATE couriers SET payout_phone = ? WHERE user_id = ?");
                    $stmt->execute([$payout_phone, $user_id]);
                }

                // Create payout request
                $stmt = $conn->prepare("
                    INSERT INTO earnings (courier_id, amount, status, payout_request_date) 
                    VALUES (?, ?, 'requested', NOW())
                ");
                $stmt->execute([$user_id, $amount]);

                // Update available balance
                $stmt = $conn->prepare("UPDATE couriers SET available_balance = available_balance - ? WHERE user_id = ?");
                $stmt->execute([$amount, $user_id]);

                // Notify admins
                $admin_stmt = $conn->query("SELECT id FROM users WHERE user_type = 'admin'");
                $admins = $admin_stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($admins as $admin) {
                    $functions->sendNotification(
                        $admin['id'],
                        'New Payout Request',
                        "Courier #$user_id has requested a payout of $$amount",
                        'payout'
                    );
                }

                $conn->commit();

                echo json_encode([
                    'success' => true,
                    'message' => 'Payout request submitted successfully',
                    'new_balance' => $courier['available_balance'] - $amount
                ]);

            } catch (Exception $e) {
                $conn->rollBack();
                echo json_encode(['success' => false, 'message' => 'Failed to submit payout request: ' . $e->getMessage()]);
            }
            break;

        case 'process':
            if ($user_type !== 'admin') {
                echo json_encode(['success' => false, 'message' => 'Only admins can process payouts']);
                exit;
            }

            $payout_id = intval($_POST['payout_id']);

            try {
                $conn->beginTransaction();

                // Get payout details
                $stmt = $conn->prepare("SELECT e.*, u.name FROM earnings e JOIN users u ON e.courier_id = u.id WHERE e.id = ?");
                $stmt->execute([$payout_id]);
                $payout = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$payout) {
                    throw new Exception('Payout request not found');
                }

                // Update payout status
                $stmt = $conn->prepare("UPDATE earnings SET status = 'paid', payout_processed_date = NOW(), processed_by = ? WHERE id = ?");
                $stmt->execute([$user_id, $payout_id]);

                // Notify courier
                $functions->sendNotification(
                    $payout['courier_id'],
                    'Payout Processed',
                    "Your payout request of $" . $payout['amount'] . " has been processed and sent to your account.",
                    'payout'
                );

                $conn->commit();

                echo json_encode([
                    'success' => true,
                    'message' => 'Payout processed successfully'
                ]);

            } catch (Exception $e) {
                $conn->rollBack();
                echo json_encode(['success' => false, 'message' => 'Failed to process payout: ' . $e->getMessage()]);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
}
?>