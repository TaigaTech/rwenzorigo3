<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!$functions->isLoggedIn() || $_SESSION['user_type'] !== 'courier') {
    $functions->redirect('../pages/login.php');
}

$user_id = $_SESSION['user_id'];
$db = new Database();
$conn = $db->connect();

// Check if courier is approved
$stmt = $conn->prepare("SELECT status FROM couriers WHERE user_id = ?");
$stmt->execute([$user_id]);
$courier = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$courier || $courier['status'] !== 'approved') {
    $_SESSION['error'] = "Your courier account is pending approval";
    $functions->redirect('documents.php');
}

// Get my orders
$stmt = $conn->prepare("
    SELECT o.*, u.name as customer_name, u.phone as customer_phone, pc.name as category_name 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    LEFT JOIN parcel_categories pc ON o.category_id = pc.id 
    WHERE o.courier_id = ? 
    ORDER BY 
        CASE 
            WHEN o.order_status = 'accepted' THEN 1
            WHEN o.order_status = 'picked_up' THEN 2
            WHEN o.order_status = 'in_transit' THEN 3
            WHEN o.order_status = 'delivered' THEN 4
            ELSE 5
        END,
        o.created_at DESC
");
$stmt->execute([$user_id]);
$my_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "My Orders - RwenzoriGo";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="dashboard-layout">
        <?php include 'sidebar.php'; ?>

        <main class="dashboard-main">
            <div class="dashboard-header">
                <h1>My Orders</h1>
                <p>Manage your accepted delivery orders</p>
            </div>

            <div class="orders-container">
                <?php if (empty($my_orders)): ?>
                    <div class="no-orders" data-aos="fade-up">
                        <i class="fas fa-box-open"></i>
                        <h3>No Orders Yet</h3>
                        <p>You haven't accepted any orders yet. Start by accepting available orders.</p>
                        <a href="orders.php" class="btn btn-primary">View Available Orders</a>
                    </div>
                <?php else: ?>
                    <div class="orders-list">
                        <?php foreach ($my_orders as $order): ?>
                            <div class="order-item" data-aos="fade-up">
                                <div class="order-info">
                                    <div class="order-header">
                                        <h3>#<?php echo $order['order_number']; ?></h3>
                                        <span class="order-price">$<?php echo number_format($order['calculated_price'], 2); ?></span>
                                    </div>
                                    
                                    <div class="order-details">
                                        <div class="detail">
                                            <label>Customer:</label>
                                            <span><?php echo $order['customer_name']; ?></span>
                                        </div>
                                        <div class="detail">
                                            <label>Service:</label>
                                            <span><?php echo $order['category_name']; ?></span>
                                        </div>
                                        <div class="detail">
                                            <label>Pickup:</label>
                                            <span class="truncate"><?php echo $order['pickup_address']; ?></span>
                                        </div>
                                        <div class="detail">
                                            <label>Delivery:</label>
                                            <span class="truncate"><?php echo $order['delivery_address']; ?></span>
                                        </div>
                                    </div>

                                    <div class="order-status">
                                        <span class="status-badge status-<?php echo $order['order_status']; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $order['order_status'])); ?>
                                        </span>
                                        <span class="earnings">Earnings: $<?php echo number_format($order['rider_earnings'], 2); ?></span>
                                    </div>
                                </div>

                                <div class="order-actions">
                                    <?php if ($order['order_status'] === 'accepted'): ?>
                                        <form action="../api/order-update.php" method="POST" enctype="multipart/form-data" class="action-form">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <input type="hidden" name="action" value="pickup">
                                            <div class="file-upload">
                                                <label>Upload Pickup Photo:</label>
                                                <input type="file" name="pickup_image" accept="image/*" required>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-sm">
                                                <i class="fas fa-camera"></i> Confirm Pickup
                                            </button>
                                        </form>
                                    <?php elseif ($order['order_status'] === 'picked_up'): ?>
                                        <form action="../api/order-update.php" method="POST" class="action-form">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <input type="hidden" name="action" value="deliver">
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="fas fa-check"></i> Confirm Delivery
                                            </button>
                                        </form>
                                    <?php elseif ($order['order_status'] === 'in_transit'): ?>
                                        <span class="text-muted">En route to destination</span>
                                    <?php elseif ($order['order_status'] === 'delivered'): ?>
                                        <span class="text-success">
                                            <i class="fas fa-check-circle"></i> Delivered
                                        </span>
                                    <?php endif; ?>

                                    <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-outline btn-sm">
                                        <i class="fas fa-eye"></i> Details
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>

<style>
.orders-list {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.order-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 1.5rem;
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    gap: 2rem;
}

.order-info {
    flex: 1;
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.order-header h3 {
    margin: 0;
    color: var(--primary);
}

.order-price {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--success);
}

.order-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.detail {
    display: flex;
    flex-direction: column;
}

.detail label {
    font-weight: 600;
    color: var(--dark);
    font-size: 0.9rem;
    margin-bottom: 0.25rem;
}

.detail span {
    color: var(--gray);
}

.detail .truncate {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 200px;
}

.order-status {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.earnings {
    color: var(--success);
    font-weight: 600;
}

.order-actions {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    min-width: 200px;
}

.action-form {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.file-upload {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.file-upload label {
    font-size: 0.8rem;
    color: var(--gray);
    font-weight: 600;
}

.file-upload input {
    font-size: 0.8rem;
}

.text-muted {
    color: var(--gray);
    font-style: italic;
}

.text-success {
    color: var(--success);
    font-weight: 600;
}

@media (max-width: 768px) {
    .order-item {
        flex-direction: column;
        gap: 1rem;
    }
    
    .order-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .order-details {
        grid-template-columns: 1fr;
    }
    
    .order-status {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .order-actions {
        width: 100%;
        min-width: auto;
    }
}
</style>