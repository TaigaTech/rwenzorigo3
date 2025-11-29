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

// Get available orders
$stmt = $conn->prepare("
    SELECT o.*, u.name as customer_name, u.phone as customer_phone, pc.name as category_name 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    LEFT JOIN parcel_categories pc ON o.category_id = pc.id 
    WHERE o.order_status = 'pending' 
    AND o.courier_id IS NULL 
    ORDER BY o.created_at DESC
");
$stmt->execute();
$available_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Available Orders - RwenzoriGo";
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
                <h1>Available Orders</h1>
                <p>Accept delivery orders in your area</p>
            </div>

            <div class="orders-container">
                <?php if (empty($available_orders)): ?>
                    <div class="no-orders" data-aos="fade-up">
                        <i class="fas fa-box-open"></i>
                        <h3>No Available Orders</h3>
                        <p>There are no available orders in your area at the moment. Please check back later.</p>
                    </div>
                <?php else: ?>
                    <div class="orders-grid">
                        <?php foreach ($available_orders as $order): ?>
                            <div class="order-card" data-aos="fade-up">
                                <div class="order-header">
                                    <h3>#<?php echo $order['order_number']; ?></h3>
                                    <span class="order-price">$<?php echo number_format($order['calculated_price'], 2); ?></span>
                                </div>
                                
                                <div class="order-details">
                                    <div class="detail-row">
                                        <label>Service:</label>
                                        <span><?php echo $order['category_name']; ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <label>Customer:</label>
                                        <span><?php echo $order['customer_name']; ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <label>Pickup:</label>
                                        <span class="truncate"><?php echo $order['pickup_address']; ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <label>Delivery:</label>
                                        <span class="truncate"><?php echo $order['delivery_address']; ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <label>Distance:</label>
                                        <span><?php echo $order['distance']; ?> km</span>
                                    </div>
                                    <div class="detail-row">
                                        <label>Your Earnings:</label>
                                        <span class="earnings">$<?php echo number_format($order['rider_earnings'], 2); ?></span>
                                    </div>
                                </div>

                                <div class="order-actions">
                                    <form action="../api/order-update.php" method="POST" class="accept-form">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <input type="hidden" name="action" value="accept">
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fas fa-check"></i> Accept Order
                                        </button>
                                    </form>
                                    <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-outline btn-block">
                                        <i class="fas fa-eye"></i> View Details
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
.orders-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 2rem;
}

.order-card {
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    padding: 1.5rem;
    transition: transform 0.3s ease;
}

.order-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--gray-light);
}

.order-header h3 {
    margin: 0;
    color: var(--primary);
}

.order-price {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--success);
}

.order-details {
    margin-bottom: 1.5rem;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--gray-light);
}

.detail-row:last-child {
    border-bottom: none;
}

.detail-row label {
    font-weight: 600;
    color: var(--dark);
    flex: 1;
}

.detail-row span {
    flex: 1;
    text-align: right;
}

.detail-row .truncate {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 150px;
}

.detail-row .earnings {
    color: var(--success);
    font-weight: 600;
}

.order-actions {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.accept-form {
    margin: 0;
}

@media (max-width: 768px) {
    .orders-grid {
        grid-template-columns: 1fr;
    }
    
    .order-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .detail-row {
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .detail-row span {
        text-align: left;
    }
}
</style>