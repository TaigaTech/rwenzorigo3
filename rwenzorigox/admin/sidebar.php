<?php
if (!$functions->isLoggedIn() || $_SESSION['user_type'] !== 'admin') {
    $functions->redirect('../pages/login.php');
}

$db = new Database();
$conn = $db->connect();

// Get pending courier count
$stmt = $conn->query("SELECT COUNT(*) as count FROM couriers WHERE status = 'pending'");
$pending_couriers = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
?>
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
        <a href="dashboard.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        <a href="users.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>Users</span>
        </a>
        <a href="couriers.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'couriers.php' ? 'active' : ''; ?>">
            <i class="fas fa-motorcycle"></i>
            <span>Couriers</span>
            <?php if ($pending_couriers > 0): ?>
                <span class="notification-badge"><?php echo $pending_couriers; ?></span>
            <?php endif; ?>
        </a>
        <a href="orders.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
            <i class="fas fa-shipping-fast"></i>
            <span>Orders</span>
        </a>
        <a href="pricing.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'pricing.php' ? 'active' : ''; ?>">
            <i class="fas fa-tags"></i>
            <span>Pricing</span>
        </a>
        <a href="payouts.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'payouts.php' ? 'active' : ''; ?>">
            <i class="fas fa-money-check"></i>
            <span>Payouts</span>
        </a>
        <a href="news.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'news.php' ? 'active' : ''; ?>">
            <i class="fas fa-newspaper"></i>
            <span>News</span>
        </a>
        <a href="careers.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'careers.php' ? 'active' : ''; ?>">
            <i class="fas fa-briefcase"></i>
            <span>Careers</span>
        </a>
        <a href="gallery.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'gallery.php' ? 'active' : ''; ?>">
            <i class="fas fa-images"></i>
            <span>Gallery</span>
        </a>
        <a href="analytics.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'analytics.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-bar"></i>
            <span>Analytics</span>
        </a>
        <a href="settings.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
            <i class="fas fa-cog"></i>
            <span>Settings</span>
        </a>
    </nav>
</aside>