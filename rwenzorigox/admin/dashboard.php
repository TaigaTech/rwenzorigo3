<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!$functions->isLoggedIn() || $_SESSION['user_type'] !== 'admin') {
    $functions->redirect('../pages/login.php');
}

$user_id = $_SESSION['user_id'];
$db = new Database();
$conn = $db->connect();

// Get admin stats
$stmt = $conn->query("
    SELECT 
        (SELECT COUNT(*) FROM users WHERE user_type = 'user') as total_users,
        (SELECT COUNT(*) FROM users WHERE user_type = 'courier') as total_couriers,
        (SELECT COUNT(*) FROM orders) as total_orders,
        (SELECT COUNT(*) FROM orders WHERE order_status = 'pending') as pending_orders,
        (SELECT COUNT(*) FROM orders WHERE order_status = 'delivered') as delivered_orders,
        (SELECT COUNT(*) FROM couriers WHERE status = 'pending') as pending_couriers,
        (SELECT SUM(calculated_price) FROM orders WHERE payment_status = 'paid') as total_revenue
");
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

// Get recent orders
$stmt = $conn->query("
    SELECT o.*, u.name as customer_name, c.name as courier_name 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    LEFT JOIN users c ON o.courier_id = c.id 
    ORDER BY o.created_at DESC 
    LIMIT 5
");
$recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get pending courier applications
$stmt = $conn->query("
    SELECT u.*, c.* 
    FROM users u 
    JOIN couriers c ON u.id = c.user_id 
    WHERE c.status = 'pending' 
    ORDER BY u.created_at DESC 
    LIMIT 5
");
$pending_couriers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Admin Dashboard - RwenzoriGo";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="admin-layout">
        <!-- Admin Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <h3>Admin Panel</h3>
                <div class="admin-role">
                    <i class="fas fa-crown"></i>
                    <span>Super Admin</span>
                </div>
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="users.php" class="nav-item">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
                <a href="couriers.php" class="nav-item">
                    <i class="fas fa-motorcycle"></i>
                    <span>Couriers</span>
                    <?php if ($stats['pending_couriers'] > 0): ?>
                        <span class="notification-badge"><?php echo $stats['pending_couriers']; ?></span>
                    <?php endif; ?>
                </a>
                <a href="orders.php" class="nav-item">
                    <i class="fas fa-shipping-fast"></i>
                    <span>Orders</span>
                </a>
                <a href="pricing.php" class="nav-item">
                    <i class="fas fa-tags"></i>
                    <span>Pricing</span>
                </a>
                <a href="payouts.php" class="nav-item">
                    <i class="fas fa-money-check"></i>
                    <span>Payouts</span>
                </a>
                <a href="news.php" class="nav-item">
                    <i class="fas fa-newspaper"></i>
                    <span>News</span>
                </a>
                <a href="careers.php" class="nav-item">
                    <i class="fas fa-briefcase"></i>
                    <span>Careers</span>
                </a>
                <a href="gallery.php" class="nav-item">
                    <i class="fas fa-images"></i>
                    <span>Gallery</span>
                </a>
                <a href="analytics.php" class="nav-item">
                    <i class="fas fa-chart-bar"></i>
                    <span>Analytics</span>
                </a>
                <a href="settings.php" class="nav-item">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1>Admin Dashboard</h1>
                <p>Welcome back, <?php echo $_SESSION['user_name']; ?></p>
            </div>

            <!-- Stats Overview -->
            <div class="stats-grid admin-stats">
                <div class="stat-card" data-aos="fade-up">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_users']; ?></h3>
                        <p>Total Users</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-icon couriers">
                        <i class="fas fa-motorcycle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_couriers']; ?></h3>
                        <p>Total Couriers</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-icon orders">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_orders']; ?></h3>
                        <p>Total Orders</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-icon revenue">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-info">
                        <h3>$<?php echo number_format($stats['total_revenue'] ?? 0, 2); ?></h3>
                        <p>Total Revenue</p>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="quick-stats-grid">
                <div class="quick-stat pending-orders">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h3><?php echo $stats['pending_orders']; ?></h3>
                        <p>Pending Orders</p>
                    </div>
                </div>
                <div class="quick-stat delivered-orders">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <h3><?php echo $stats['delivered_orders']; ?></h3>
                        <p>Delivered Orders</p>
                    </div>
                </div>
                <div class="quick-stat pending-couriers">
                    <i class="fas fa-user-clock"></i>
                    <div>
                        <h3><?php echo $stats['pending_couriers']; ?></h3>
                        <p>Pending Couriers</p>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="admin-grid">
                <!-- Recent Orders -->
                <div class="admin-card" data-aos="fade-right">
                    <div class="card-header">
                        <h3>Recent Orders</h3>
                        <a href="orders.php" class="view-all">View All</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        <th>Status</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_orders as $order): ?>
                                        <tr>
                                            <td>#<?php echo $order['order_number']; ?></td>
                                            <td><?php echo $order['customer_name']; ?></td>
                                            <td>
                                                <span class="status-badge status-<?php echo $order['order_status']; ?>">
                                                    <?php echo ucfirst(str_replace('_', ' ', $order['order_status'])); ?>
                                                </span>
                                            </td>
                                            <td>$<?php echo number_format($order['calculated_price'], 2); ?></td>
                                            <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Pending Courier Applications -->
                <div class="admin-card" data-aos="fade-left">
                    <div class="card-header">
                        <h3>Pending Courier Applications</h3>
                        <a href="couriers.php" class="view-all">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($pending_couriers)): ?>
                            <p class="no-data">No pending applications</p>
                        <?php else: ?>
                            <div class="applications-list">
                                <?php foreach ($pending_couriers as $courier): ?>
                                    <div class="application-item">
                                        <div class="application-info">
                                            <h4><?php echo $courier['name']; ?></h4>
                                            <p><?php echo $courier['vehicle_type']; ?></p>
                                            <small>Applied: <?php echo date('M j, Y', strtotime($courier['created_at'])); ?></small>
                                        </div>
                                        <div class="application-actions">
                                            <form action="../api/courier-approve.php" method="POST" style="display: inline;">
                                                <input type="hidden" name="courier_id" value="<?php echo $courier['id']; ?>">
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                            </form>
                                            <form action="../api/courier-approve.php" method="POST" style="display: inline;">
                                                <input type="hidden" name="courier_id" value="<?php echo $courier['id']; ?>">
                                                <input type="hidden" name="action" value="reject">
                                                <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions admin-actions">
                <h3>Quick Actions</h3>
                <div class="actions-grid">
                    <a href="orders.php" class="action-card">
                        <i class="fas fa-shipping-fast"></i>
                        <span>Manage Orders</span>
                    </a>
                    <a href="couriers.php" class="action-card">
                        <i class="fas fa-user-check"></i>
                        <span>Approve Couriers</span>
                    </a>
                    <a href="pricing.php" class="action-card">
                        <i class="fas fa-calculator"></i>
                        <span>Update Pricing</span>
                    </a>
                    <a href="analytics.php" class="action-card">
                        <i class="fas fa-chart-line"></i>
                        <span>View Analytics</span>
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