<?php
if (!$functions->isLoggedIn() || $_SESSION['user_type'] !== 'user') {
    $functions->redirect('../pages/login.php');
}

$user_id = $_SESSION['user_id'];
$notifications = $functions->getUserNotifications($user_id, 5);
$unread_count = count(array_filter($notifications, function($n) { return !$n['is_read']; }));
?>
<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <h3>User Dashboard</h3>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-home"></i>
            <span>Overview</span>
        </a>
        <a href="profile.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
            <i class="fas fa-user"></i>
            <span>Profile</span>
        </a>
        <a href="create-order.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'create-order.php' ? 'active' : ''; ?>">
            <i class="fas fa-plus-circle"></i>
            <span>New Order</span>
        </a>
        <a href="orders.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
            <i class="fas fa-shipping-fast"></i>
            <span>My Orders</span>
        </a>
        <a href="notifications.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'notifications.php' ? 'active' : ''; ?>">
            <i class="fas fa-bell"></i>
            <span>Notifications</span>
            <?php if ($unread_count > 0): ?>
                <span class="notification-badge"><?php echo $unread_count; ?></span>
            <?php endif; ?>
        </a>
    </nav>
</aside>