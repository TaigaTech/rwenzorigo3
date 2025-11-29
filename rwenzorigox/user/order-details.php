<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!$functions->isLoggedIn() || $_SESSION['user_type'] !== 'user') {
    $functions->redirect('../pages/login.php');
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    $functions->redirect('orders.php');
}

$order_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];
$db = new Database();
$conn = $db->connect();

// Get order details
$stmt = $conn->prepare("
    SELECT o.*, pc.name as category_name, u.name as courier_name, u.phone as courier_phone 
    FROM orders o 
    LEFT JOIN parcel_categories pc ON o.category_id = pc.id 
    LEFT JOIN users u ON o.courier_id = u.id 
    WHERE o.id = ? AND o.user_id = ?
");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    $functions->redirect('orders.php');
}

$page_title = "Order #" . $order['order_number'] . " - RwenzoriGo";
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
                <div class="header-actions">
                    <h1>Order #<?php echo $order['order_number']; ?></h1>
                    <a href="orders.php" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i> Back to Orders
                    </a>
                </div>
                <p>Order details and tracking information</p>
            </div>

            <div class="order-details-container">
                <div class="order-details-grid">
                    <!-- Order Information -->
                    <div class="detail-card" data-aos="fade-up">
                        <div class="card-header">
                            <h3>Order Information</h3>
                        </div>
                        <div class="card-body">
                            <div class="detail-item">
                                <label>Order Number:</label>
                                <span>#<?php echo $order['order_number']; ?></span>
                            </div>
                            <div class="detail-item">
                                <label>Service Type:</label>
                                <span><?php echo $order['category_name']; ?></span>
                            </div>
                            <div class="detail-item">
                                <label>Order Status:</label>
                                <span class="status-badge status-<?php echo $order['order_status']; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $order['order_status'])); ?>
                                </span>
                            </div>
                            <div class="detail-item">
                                <label>Payment Method:</label>
                                <span><?php echo strtoupper($order['payment_method']); ?></span>
                            </div>
                            <div class="detail-item">
                                <label>Payment Status:</label>
                                <span class="status-badge status-<?php echo $order['payment_status']; ?>">
                                    <?php echo ucfirst($order['payment_status']); ?>
                                </span>
                            </div>
                            <div class="detail-item">
                                <label>Order Date:</label>
                                <span><?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Information -->
                    <div class="detail-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="card-header">
                            <h3>Pricing Details</h3>
                        </div>
                        <div class="card-body">
                            <div class="price-breakdown">
                                <div class="price-item">
                                    <span>Delivery Charge:</span>
                                    <span>$<?php echo number_format($order['calculated_price'], 2); ?></span>
                                </div>
                                <div class="price-item total">
                                    <span><strong>Total Amount:</strong></span>
                                    <span><strong>$<?php echo number_format($order['calculated_price'], 2); ?></strong></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sender Information -->
                    <div class="detail-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="card-header">
                            <h3>Sender Information</h3>
                        </div>
                        <div class="card-body">
                            <div class="detail-item">
                                <label>Pickup Address:</label>
                                <span><?php echo $order['pickup_address']; ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Recipient Information -->
                    <div class="detail-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="card-header">
                            <h3>Recipient Information</h3>
                        </div>
                        <div class="card-body">
                            <div class="detail-item">
                                <label>Recipient Name:</label>
                                <span><?php echo $order['recipient_name']; ?></span>
                            </div>
                            <div class="detail-item">
                                <label>Recipient Phone:</label>
                                <span><?php echo $order['recipient_phone']; ?></span>
                            </div>
                            <div class="detail-item">
                                <label>Delivery Address:</label>
                                <span><?php echo $order['delivery_address']; ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Courier Information -->
                    <?php if ($order['courier_name']): ?>
                    <div class="detail-card" data-aos="fade-up" data-aos-delay="400">
                        <div class="card-header">
                            <h3>Courier Information</h3>
                        </div>
                        <div class="card-body">
                            <div class="detail-item">
                                <label>Courier Name:</label>
                                <span><?php echo $order['courier_name']; ?></span>
                            </div>
                            <div class="detail-item">
                                <label>Contact:</label>
                                <span><?php echo $order['courier_phone']; ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Order Tracking -->
                    <div class="detail-card" data-aos="fade-up" data-aos-delay="500">
                        <div class="card-header">
                            <h3>Order Tracking</h3>
                        </div>
                        <div class="card-body">
                            <div class="tracking-timeline">
                                <div class="timeline-item <?php echo $order['order_status'] == 'pending' ? 'active' : 'completed'; ?>">
                                    <div class="timeline-marker"></div>
                                    <div class="timeline-content">
                                        <h4>Order Created</h4>
                                        <p>Your order has been created and is awaiting courier assignment</p>
                                        <span><?php echo date('M j, g:i A', strtotime($order['created_at'])); ?></span>
                                    </div>
                                </div>

                                <?php if (in_array($order['order_status'], ['accepted', 'picked_up', 'in_transit', 'delivered'])): ?>
                                <div class="timeline-item <?php echo $order['order_status'] == 'accepted' ? 'active' : 'completed'; ?>">
                                    <div class="timeline-marker"></div>
                                    <div class="timeline-content">
                                        <h4>Order Accepted</h4>
                                        <p>Courier has accepted your order</p>
                                        <span><?php echo date('M j, g:i A', strtotime($order['updated_at'])); ?></span>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <?php if (in_array($order['order_status'], ['picked_up', 'in_transit', 'delivered'])): ?>
                                <div class="timeline-item <?php echo $order['order_status'] == 'picked_up' ? 'active' : 'completed'; ?>">
                                    <div class="timeline-marker"></div>
                                    <div class="timeline-content">
                                        <h4>Package Picked Up</h4>
                                        <p>Courier has picked up your package</p>
                                        <span>--</span>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <?php if (in_array($order['order_status'], ['in_transit', 'delivered'])): ?>
                                <div class="timeline-item <?php echo $order['order_status'] == 'in_transit' ? 'active' : 'completed'; ?>">
                                    <div class="timeline-marker"></div>
                                    <div class="timeline-content">
                                        <h4>In Transit</h4>
                                        <p>Your package is on the way to the recipient</p>
                                        <span>--</span>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <?php if ($order['order_status'] == 'delivered'): ?>
                                <div class="timeline-item completed">
                                    <div class="timeline-marker"></div>
                                    <div class="timeline-content">
                                        <h4>Delivered</h4>
                                        <p>Package has been delivered successfully</p>
                                        <span>--</span>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>

<style>
.header-actions {
    display: flex;
    justify-content: between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.header-actions h1 {
    margin-bottom: 0;
    flex: 1;
}

.order-details-container {
    padding: 0;
}

.order-details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 2rem;
}

.detail-card {
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    overflow: hidden;
}

.card-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--gray-light);
    background: var(--light);
}

.card-header h3 {
    margin: 0;
    color: var(--primary);
}

.card-body {
    padding: 1.5rem;
}

.detail-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 1rem 0;
    border-bottom: 1px solid var(--gray-light);
}

.detail-item:last-child {
    border-bottom: none;
}

.detail-item label {
    font-weight: 600;
    color: var(--dark);
    flex: 1;
}

.detail-item span {
    flex: 1;
    text-align: right;
}

.price-breakdown {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.price-item {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
}

.price-item.total {
    border-top: 2px solid var(--primary);
    padding-top: 1rem;
    font-size: 1.1rem;
}

.tracking-timeline {
    position: relative;
    padding-left: 2rem;
}

.tracking-timeline::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 2px;
    background: var(--gray-light);
}

.timeline-item {
    position: relative;
    margin-bottom: 2rem;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.timeline-marker {
    position: absolute;
    left: -2rem;
    top: 0.5rem;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: var(--gray-light);
    border: 2px solid white;
}

.timeline-item.active .timeline-marker {
    background: var(--primary);
}

.timeline-item.completed .timeline-marker {
    background: var(--success);
}

.timeline-content {
    padding-left: 1rem;
}

.timeline-content h4 {
    margin-bottom: 0.5rem;
    color: var(--dark);
}

.timeline-content p {
    color: var(--gray);
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.timeline-content span {
    font-size: 0.8rem;
    color: var(--gray);
}

@media (max-width: 768px) {
    .order-details-grid {
        grid-template-columns: 1fr;
    }
    
    .header-actions {
        flex-direction: column;
        gap: 1rem;
        align-items: flex-start;
    }
    
    .detail-item {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .detail-item span {
        text-align: left;
    }
}
</style>