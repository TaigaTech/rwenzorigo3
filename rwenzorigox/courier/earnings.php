<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!$functions->isLoggedIn() || $_SESSION['user_type'] !== 'courier') {
    $functions->redirect('../pages/login.php');
}

$user_id = $_SESSION['user_id'];
$db = new Database();
$conn = $db->connect();

// Get courier earnings data
$stmt = $conn->prepare("
    SELECT 
        c.available_balance,
        c.total_earnings,
        COUNT(e.id) as total_deliveries,
        SUM(CASE WHEN e.status = 'available' THEN e.amount ELSE 0 END) as available_earnings,
        SUM(CASE WHEN e.status = 'requested' THEN e.amount ELSE 0 END) as requested_earnings,
        SUM(CASE WHEN e.status = 'paid' THEN e.amount ELSE 0 END) as paid_earnings
    FROM couriers c 
    LEFT JOIN earnings e ON c.user_id = e.courier_id 
    WHERE c.user_id = ?
    GROUP BY c.user_id
");
$stmt->execute([$user_id]);
$earnings_data = $stmt->fetch(PDO::FETCH_ASSOC);

// Get recent earnings
$stmt = $conn->prepare("
    SELECT e.*, o.order_number 
    FROM earnings e 
    LEFT JOIN orders o ON e.order_id = o.id 
    WHERE e.courier_id = ? 
    ORDER BY e.id DESC 
    LIMIT 10
");
$stmt->execute([$user_id]);
$recent_earnings = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "My Earnings - RwenzoriGo";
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
                <h1>My Earnings</h1>
                <p>Track your delivery earnings and payouts</p>
            </div>

            <!-- Earnings Overview -->
            <div class="earnings-overview">
                <div class="earnings-stats">
                    <div class="earnings-stat" data-aos="fade-up">
                        <div class="stat-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div class="stat-info">
                            <h3>$<?php echo number_format($earnings_data['available_balance'] ?? 0, 2); ?></h3>
                            <p>Available Balance</p>
                        </div>
                    </div>

                    <div class="earnings-stat" data-aos="fade-up" data-aos-delay="100">
                        <div class="stat-icon total">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-info">
                            <h3>$<?php echo number_format($earnings_data['total_earnings'] ?? 0, 2); ?></h3>
                            <p>Total Earnings</p>
                        </div>
                    </div>

                    <div class="earnings-stat" data-aos="fade-up" data-aos-delay="200">
                        <div class="stat-icon deliveries">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $earnings_data['total_deliveries'] ?? 0; ?></h3>
                            <p>Total Deliveries</p>
                        </div>
                    </div>

                    <div class="earnings-stat" data-aos="fade-up" data-aos-delay="300">
                        <div class="stat-icon paid">
                            <i class="fas fa-money-check"></i>
                        </div>
                        <div class="stat-info">
                            <h3>$<?php echo number_format($earnings_data['paid_earnings'] ?? 0, 2); ?></h3>
                            <p>Total Paid Out</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payout Action -->
            <div class="payout-action" data-aos="fade-up">
                <div class="payout-card">
                    <div class="payout-info">
                        <h3>Ready to Cash Out?</h3>
                        <p>You have $<?php echo number_format($earnings_data['available_balance'] ?? 0, 2); ?> available for payout</p>
                    </div>
                    <div class="payout-button">
                        <a href="payout-request.php" class="btn btn-primary">
                            <i class="fas fa-wallet"></i> Request Payout
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Earnings -->
            <div class="recent-earnings">
                <div class="section-header">
                    <h2>Recent Earnings</h2>
                </div>

                <?php if (empty($recent_earnings)): ?>
                    <div class="no-earnings" data-aos="fade-up">
                        <i class="fas fa-money-bill-wave"></i>
                        <h3>No Earnings Yet</h3>
                        <p>Your earnings will appear here after completing deliveries.</p>
                    </div>
                <?php else: ?>
                    <div class="earnings-table" data-aos="fade-up">
                        <div class="table-responsive">
                            <table class="earnings-table">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Type</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_earnings as $earning): ?>
                                        <tr>
                                            <td>#<?php echo $earning['order_number']; ?></td>
                                            <td class="amount">$<?php echo number_format($earning['amount'], 2); ?></td>
                                            <td>
                                                <span class="status-badge status-<?php echo $earning['status']; ?>">
                                                    <?php echo ucfirst($earning['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M j, Y', strtotime($earning['payout_request_date'] ?? $earning['payout_processed_date'] ?? '-')); ?></td>
                                            <td>Delivery</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Earnings Chart Placeholder -->
            <div class="earnings-chart" data-aos="fade-up">
                <div class="chart-card">
                    <div class="card-header">
                        <h3>Earnings Overview</h3>
                    </div>
                    <div class="card-body">
                        <div class="chart-placeholder">
                            <i class="fas fa-chart-bar"></i>
                            <p>Earnings chart would be displayed here</p>
                            <small>Showing weekly earnings trend</small>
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
.earnings-overview {
    margin-bottom: 2rem;
}

.earnings-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.earnings-stat {
    background: white;
    padding: 1.5rem;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    display: flex;
    align-items: center;
    gap: 1rem;
}

.earnings-stat .stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.earnings-stat .stat-icon:not(.total):not(.deliveries):not(.paid) {
    background: var(--gradient-primary);
}

.earnings-stat .stat-icon.total {
    background: var(--gradient-secondary);
}

.earnings-stat .stat-icon.deliveries {
    background: var(--gradient-accent);
}

.earnings-stat .stat-icon.paid {
    background: linear-gradient(135deg, #8b5cf6, #a855f7);
}

.earnings-stat h3 {
    margin-bottom: 0.25rem;
    font-size: 1.75rem;
}

.earnings-stat p {
    color: var(--gray);
    margin: 0;
}

.payout-action {
    margin-bottom: 2rem;
}

.payout-card {
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: white;
    padding: 2rem;
    border-radius: var(--radius-lg);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.payout-info h3 {
    margin-bottom: 0.5rem;
}

.payout-info p {
    margin: 0;
    opacity: 0.9;
}

.payout-button .btn {
    background: white;
    color: var(--primary);
}

.payout-button .btn:hover {
    background: var(--light);
}

.recent-earnings {
    margin-bottom: 2rem;
}

.section-header {
    margin-bottom: 1.5rem;
}

.section-header h2 {
    color: var(--primary);
}

.earnings-table {
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    overflow: hidden;
}

.table-responsive {
    overflow-x: auto;
}

.earnings-table table {
    width: 100%;
    border-collapse: collapse;
}

.earnings-table th,
.earnings-table td {
    padding: 1rem;
    text-align: left;
    border-bottom: 1px solid var(--gray-light);
}

.earnings-table th {
    background: var(--light);
    font-weight: 600;
    color: var(--dark);
}

.earnings-table .amount {
    font-weight: 600;
    color: var(--success);
}

.no-earnings {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
}

.no-earnings i {
    font-size: 4rem;
    color: var(--gray-light);
    margin-bottom: 1rem;
}

.no-earnings h3 {
    margin-bottom: 1rem;
    color: var(--gray);
}

.earnings-chart {
    margin-bottom: 2rem;
}

.chart-card {
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    overflow: hidden;
}

.chart-placeholder {
    padding: 4rem 2rem;
    text-align: center;
    color: var(--gray);
}

.chart-placeholder i {
    font-size: 3rem;
    margin-bottom: 1rem;
    color: var(--gray-light);
}

@media (max-width: 768px) {
    .earnings-stats {
        grid-template-columns: 1fr;
    }
    
    .payout-card {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .earnings-table {
        font-size: 0.9rem;
    }
}
</style>