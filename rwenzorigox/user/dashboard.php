<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!$functions->isLoggedIn() || $_SESSION['user_type'] !== 'user') {
    $functions->redirect('../pages/login.php');
}

$user_id = $_SESSION['user_id'];
$db = new Database();
$conn = $db->connect();

// Get user stats
$stmt = $conn->prepare("
    SELECT 
        COUNT(*) as total_orders,
        SUM(CASE WHEN order_status = 'delivered' THEN 1 ELSE 0 END) as delivered_orders,
        SUM(CASE WHEN order_status = 'in_transit' THEN 1 ELSE 0 END) as in_transit_orders
    FROM orders 
    WHERE user_id = ?
");
$stmt->execute([$user_id]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

// Get recent orders
$stmt = $conn->prepare("
    SELECT o.*, pc.name as category_name 
    FROM orders o 
    LEFT JOIN parcel_categories pc ON o.category_id = pc.id 
    WHERE o.user_id = ? 
    ORDER BY o.created_at DESC 
    LIMIT 5
");
$stmt->execute([$user_id]);
$recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get notifications
$notifications = $functions->getUserNotifications($user_id, 5);

$page_title = "User Dashboard - RwenzoriGo";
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
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>User Dashboard</h3>
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item active">
                    <i class="fas fa-home"></i>
                    <span>Overview</span>
                </a>
                <a href="profile.php" class="nav-item">
                    <i class="fas fa-user"></i>
                    <span>Profile</span>
                </a>
                <a href="create-order.php" class="nav-item">
                    <i class="fas fa-plus-circle"></i>
                    <span>New Order</span>
                </a>
                <a href="orders.php" class="nav-item">
                    <i class="fas fa-shipping-fast"></i>
                    <span>My Orders</span>
                </a>
                <a href="notifications.php" class="nav-item">
                    <i class="fas fa-bell"></i>
                    <span>Notifications</span>
                    <?php if (count($notifications) > 0): ?>
                        <span class="notification-badge"><?php echo count($notifications); ?></span>
                    <?php endif; ?>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="dashboard-main">
            <div class="dashboard-header">
                <h1>Welcome back, <?php echo $_SESSION['user_name']; ?>!</h1>
                <p>Here's your delivery overview</p>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card" data-aos="fade-up">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_orders'] ?? 0; ?></h3>
                        <p>Total Orders</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-icon delivered">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['delivered_orders'] ?? 0; ?></h3>
                        <p>Delivered</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-icon in-transit">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['in_transit_orders'] ?? 0; ?></h3>
                        <p>In Transit</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-info">
                        <h3>4.8</h3>
                        <p>Average Rating</p>
                    </div>
                </div>
            </div>

            <!-- Recent Orders & Notifications -->
            <div class="dashboard-grid">
                <!-- Recent Orders -->
                <div class="dashboard-card" data-aos="fade-right">
                    <div class="card-header">
                        <h3>Recent Orders</h3>
                        <a href="orders.php" class="view-all">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recent_orders)): ?>
                            <p class="no-data">No orders yet. <a href="create-order.php">Create your first order!</a></p>
                        <?php else: ?>
                            <div class="orders-list">
                                <?php foreach ($recent_orders as $order): ?>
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

                <!-- Notifications -->
                <div class="dashboard-card" data-aos="fade-left">
                    <div class="card-header">
                        <h3>Notifications</h3>
                        <a href="notifications.php" class="view-all">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($notifications)): ?>
                            <p class="no-data">No new notifications</p>
                        <?php else: ?>
                            <div class="notifications-list">
                                <?php foreach ($notifications as $notification): ?>
                                    <div class="notification-item <?php echo !$notification['is_read'] ? 'unread' : ''; ?>">
                                        <div class="notification-icon">
                                            <i class="fas fa-bell"></i>
                                        </div>
                                        <div class="notification-content">
                                            <h4><?php echo $notification['title']; ?></h4>
                                            <p><?php echo $notification['message']; ?></p>
                                            <small><?php echo date('M j, g:i A', strtotime($notification['created_at'])); ?></small>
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
                    <a href="create-order.php" class="action-card">
                        <i class="fas fa-plus-circle"></i>
                        <span>New Delivery</span>
                    </a>
                    <a href="orders.php" class="action-card">
                        <i class="fas fa-list"></i>
                        <span>View Orders</span>
                    </a>
                    <a href="profile.php" class="action-card">
                        <i class="fas fa-user-edit"></i>
                        <span>Update Profile</span>
                    </a>
                    <a href="../pages/contact.php" class="action-card">
                        <i class="fas fa-headset"></i>
                        <span>Get Support</span>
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