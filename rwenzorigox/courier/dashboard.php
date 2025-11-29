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
$stmt = $conn->prepare("SELECT c.* FROM couriers c WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$courier = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$courier || $courier['status'] !== 'approved') {
    $_SESSION['error'] = "Your courier account is pending approval";
    $functions->redirect('documents.php');
}

// Get courier stats
$stmt = $conn->prepare("
    SELECT 
        COUNT(*) as total_orders,
        SUM(CASE WHEN order_status = 'delivered' THEN 1 ELSE 0 END) as delivered_orders,
        SUM(CASE WHEN order_status = 'accepted' THEN 1 ELSE 0 END) as accepted_orders,
        SUM(rider_earnings) as total_earnings
    FROM orders 
    WHERE courier_id = ?
");
$stmt->execute([$user_id]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

// Get available orders
$stmt = $conn->prepare("
    SELECT o.*, u.name as customer_name, pc.name as category_name 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    LEFT JOIN parcel_categories pc ON o.category_id = pc.id 
    WHERE o.order_status = 'pending' 
    AND o.courier_id IS NULL 
    ORDER BY o.created_at DESC 
    LIMIT 5
");
$stmt->execute();
$available_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get my active orders
$stmt = $conn->prepare("
    SELECT o.*, u.name as customer_name, pc.name as category_name 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    LEFT JOIN parcel_categories pc ON o.category_id = pc.id 
    WHERE o.courier_id = ? 
    AND o.order_status IN ('accepted', 'picked_up', 'in_transit')
    ORDER BY o.created_at DESC 
    LIMIT 5
");
$stmt->execute([$user_id]);
$active_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Courier Dashboard - RwenzoriGo";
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
        <!-- Courier Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>Courier Dashboard</h3>
                <div class="courier-status approved">
                    <i class="fas fa-check-circle"></i>
                    <span>Verified</span>
                </div>
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item active">
                    <i class="fas fa-home"></i>
                    <span>Overview</span>
                </a>
                <a href="orders.php" class="nav-item">
                    <i class="fas fa-shipping-fast"></i>
                    <span>Available Orders</span>
                </a>
                <a href="my-orders.php" class="nav-item">
                    <i class="fas fa-list"></i>
                    <span>My Orders</span>
                </a>
                <a href="earnings.php" class="nav-item">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Earnings</span>
                </a>
                <a href="payout-request.php" class="nav-item">
                    <i class="fas fa-wallet"></i>
                    <span>Request Payout</span>
                </a>
                <a href="profile.php" class="nav-item">
                    <i class="fas fa-user"></i>
                    <span>Profile</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="dashboard-main">
            <div class="dashboard-header">
                <h1>Welcome, <?php echo $_SESSION['user_name']; ?>! 🚴‍♂️</h1>
                <p>Ready to make deliveries and earn money</p>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card" data-aos="fade-up">
                    <div class="stat-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_orders'] ?? 0; ?></h3>
                        <p>Total Deliveries</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-icon delivered">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['delivered_orders'] ?? 0; ?></h3>
                        <p>Completed</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-icon in-transit">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['accepted_orders'] ?? 0; ?></h3>
                        <p>Active</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-icon earnings">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-info">
                        <h3>$<?php echo number_format($stats['total_earnings'] ?? 0, 2); ?></h3>
                        <p>Total Earnings</p>
                    </div>
                </div>
            </div>

            <!-- Available Orders & My Orders -->
            <div class="dashboard-grid">
                <!-- Available Orders -->
                <div class="dashboard-card" data-aos="fade-right">
                    <div class="card-header">
                        <h3>Available Orders</h3>
                        <a href="orders.php" class="view-all">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($available_orders)): ?>
                            <p class="no-data">No available orders at the moment</p>
                        <?php else: ?>
                            <div class="orders-list">
                                <?php foreach ($available_orders as $order): ?>
                                    <div class="order-item">
                                        <div class="order-info">
                                            <h4>#<?php echo $order['order_number']; ?></h4>
                                            <p><?php echo $order['category_name']; ?></p>
                                            <p class="customer">From: <?php echo $order['customer_name']; ?></p>
                                            <span class="price">$<?php echo number_format($order['calculated_price'], 2); ?></span>
                                        </div>
                                        <div class="order-actions">
                                            <form action="../api/order-update.php" method="POST" style="display: inline;">
                                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                <input type="hidden" name="action" value="accept">
                                                <button type="submit" class="btn btn-sm btn-primary">Accept</button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- My Active Orders -->
                <div class="dashboard-card" data-aos="fade-left">
                    <div class="card-header">
                        <h3>My Active Orders</h3>
                        <a href="my-orders.php" class="view-all">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($active_orders)): ?>
                            <p class="no-data">No active orders</p>
                        <?php else: ?>
                            <div class="orders-list">
                                <?php foreach ($active_orders as $order): ?>
                                    <div class="order-item">
                                        <div class="order-info">
                                            <h4>#<?php echo $order['order_number']; ?></h4>
                                            <p><?php echo $order['category_name']; ?></p>
                                            <span class="status-badge status-<?php echo $order['order_status']; ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $order['order_status'])); ?>
                                            </span>
                                        </div>
                                        <div class="order-actions">
                                            <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline">View</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions" data-aos="fade-up">
                <h3>Quick Actions</h3>
                <div class="actions-grid">
                    <a href="orders.php" class="action-card">
                        <i class="fas fa-search"></i>
                        <span>Find Orders</span>
                    </a>
                    <a href="my-orders.php" class="action-card">
                        <i class="fas fa-tasks"></i>
                        <span>My Deliveries</span>
                    </a>
                    <a href="earnings.php" class="action-card">
                        <i class="fas fa-chart-line"></i>
                        <span>View Earnings</span>
                    </a>
                    <a href="payout-request.php" class="action-card">
                        <i class="fas fa-wallet"></i>
                        <span>Request Payout</span>
                    </a>
                </div>
            </div>
        </main>
    </div>

    <?php include '../includes/footer.php'; ?>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>
</html>