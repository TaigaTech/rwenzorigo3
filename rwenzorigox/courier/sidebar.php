<?php
if (!$functions->isLoggedIn() || $_SESSION['user_type'] !== 'courier') {
    $functions->redirect('../pages/login.php');
}

$user_id = $_SESSION['user_id'];
$db = new Database();
$conn = $db->connect();

// Check courier status
$stmt = $conn->prepare("SELECT status FROM couriers WHERE user_id = ?");
$stmt->execute([$user_id]);
$courier = $stmt->fetch(PDO::FETCH_ASSOC);

$status_class = $courier ? $courier['status'] : 'pending';
$status_text = $courier ? ucfirst($courier['status']) : 'Pending';
?>
<!-- Courier Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <h3>Courier Dashboard</h3>
        <div class="courier-status <?php echo $status_class; ?>">
            <i class="fas fa-<?php echo $status_class == 'approved' ? 'check-circle' : 'clock'; ?>"></i>
            <span><?php echo $status_text; ?></span>
        </div>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-home"></i>
            <span>Overview</span>
        </a>
        <a href="orders.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
            <i class="fas fa-shipping-fast"></i>
            <span>Available Orders</span>
        </a>
        <a href="my-orders.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'my-orders.php' ? 'active' : ''; ?>">
            <i class="fas fa-list"></i>
            <span>My Orders</span>
        </a>
        <a href="earnings.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'earnings.php' ? 'active' : ''; ?>">
            <i class="fas fa-money-bill-wave"></i>
            <span>Earnings</span>
        </a>
        <a href="payout-request.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'payout-request.php' ? 'active' : ''; ?>">
            <i class="fas fa-wallet"></i>
            <span>Request Payout</span>
        </a>
        <a href="profile.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
            <i class="fas fa-user"></i>
            <span>Profile</span>
        </a>
        <?php if (!$courier || $courier['status'] == 'pending'): ?>
            <a href="documents.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'documents.php' ? 'active' : ''; ?>">
                <i class="fas fa-file-upload"></i>
                <span>Upload Documents</span>
            </a>
        <?php endif; ?>
    </nav>
</aside>