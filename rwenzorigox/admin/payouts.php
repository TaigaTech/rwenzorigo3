<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

$auth->requirePermission('admin');

$db = new Database();
$conn = $db->connect();

// Handle payout actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $payout_id = intval($_POST['payout_id']);
    $action = $functions->sanitize($_POST['action']);
    
    switch ($action) {
        case 'process':
            $stmt = $conn->prepare("
                UPDATE earnings 
                SET status = 'paid', payout_processed_date = NOW(), processed_by = ? 
                WHERE id = ? AND status = 'requested'
            ");
            $stmt->execute([$_SESSION['user_id'], $payout_id]);
            
            // Get payout details for notification
            $stmt = $conn->prepare("
                SELECT e.courier_id, e.amount, u.name 
                FROM earnings e 
                JOIN users u ON e.courier_id = u.id 
                WHERE e.id = ?
            ");
            $stmt->execute([$payout_id]);
            $payout = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($payout) {
                $functions->sendNotification(
                    $payout['courier_id'],
                    'Payout Processed',
                    "Your payout request of $" . number_format($payout['amount'], 2) . " has been processed and sent to your account.",
                    'payout'
                );
            }
            break;
            
        case 'reject':
            $reason = $functions->sanitize($_POST['reason'] ?? '');
            $stmt = $conn->prepare("
                UPDATE earnings 
                SET status = 'available' 
                WHERE id = ? AND status = 'requested'
            ");
            $stmt->execute([$payout_id]);
            
            // Return amount to courier's available balance
            $stmt = $conn->prepare("
                UPDATE couriers 
                SET available_balance = available_balance + (
                    SELECT amount FROM earnings WHERE id = ?
                ) 
                WHERE user_id = (
                    SELECT courier_id FROM earnings WHERE id = ?
                )
            ");
            $stmt->execute([$payout_id, $payout_id]);
            
            // Get courier details for notification
            $stmt = $conn->prepare("
                SELECT e.courier_id, e.amount 
                FROM earnings e 
                WHERE e.id = ?
            ");
            $stmt->execute([$payout_id]);
            $payout = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($payout) {
                $functions->sendNotification(
                    $payout['courier_id'],
                    'Payout Request Rejected',
                    "Your payout request of $" . number_format($payout['amount'], 2) . " has been rejected." . ($reason ? " Reason: $reason" : ''),
                    'payout'
                );
            }
            break;
    }
    
    $_SESSION['success'] = "Payout request updated successfully";
    header('Location: payouts.php');
    exit;
}

// Get payout requests
$payouts_stmt = $conn->query("
    SELECT e.*, u.name as courier_name, u.phone as courier_phone,
           c.payout_phone, admin.name as processed_by_name
    FROM earnings e 
    JOIN users u ON e.courier_id = u.id 
    LEFT JOIN couriers c ON e.courier_id = c.user_id 
    LEFT JOIN users admin ON e.processed_by = admin.id 
    WHERE e.status IN ('requested', 'paid')
    ORDER BY 
        CASE e.status 
            WHEN 'requested' THEN 1
            WHEN 'paid' THEN 2
        END,
        e.payout_request_date DESC
");
$payouts = $payouts_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get payout statistics
$stats_stmt = $conn->query("
    SELECT 
        SUM(CASE WHEN status = 'requested' THEN amount ELSE 0 END) as pending_amount,
        SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as paid_amount,
        COUNT(CASE WHEN status = 'requested' THEN 1 END) as pending_count,
        COUNT(CASE WHEN status = 'paid' THEN 1 END) as paid_count
    FROM earnings 
    WHERE status IN ('requested', 'paid')
");
$stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);

$page_title = "Payout Management - RwenzoriGo";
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
        <?php include 'sidebar.php'; ?>

        <main class="admin-main">
            <div class="admin-header">
                <h1>Payout Management</h1>
                <p>Process and manage courier payout requests</p>
            </div>

            <!-- Payout Stats -->
            <div class="stats-grid admin-stats">
                <div class="stat-card" data-aos="fade-up">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['pending_count'] ?? 0; ?></h3>
                        <p>Pending Payouts</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-icon pending">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-info">
                        <h3>$<?php echo number_format($stats['pending_amount'] ?? 0, 2); ?></h3>
                        <p>Pending Amount</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-icon paid">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['paid_count'] ?? 0; ?></h3>
                        <p>Processed Payouts</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-icon total">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-info">
                        <h3>$<?php echo number_format(($stats['paid_amount'] ?? 0) + ($stats['pending_amount'] ?? 0), 2); ?></h3>
                        <p>Total Processed</p>
                    </div>
                </div>
            </div>

            <!-- Payout Requests -->
            <div class="admin-card" data-aos="fade-up">
                <div class="card-header">
                    <h3>Payout Requests</h3>
                    <div class="card-actions">
                        <select id="statusFilter" class="filter-select">
                            <option value="all">All Status</option>
                            <option value="requested">Pending</option>
                            <option value="paid">Processed</option>
                        </select>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Courier</th>
                                    <th>Amount</th>
                                    <th>Payout Phone</th>
                                    <th>Status</th>
                                    <th>Request Date</th>
                                    <th>Processed Date</th>
                                    <th>Processed By</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($payouts as $payout): ?>
                                    <tr data-status="<?php echo $payout['status']; ?>">
                                        <td>
                                            <div class="user-info">
                                                <div class="user-avatar">
                                                    <?php echo strtoupper(substr($payout['courier_name'], 0, 1)); ?>
                                                </div>
                                                <div class="user-details">
                                                    <strong><?php echo $payout['courier_name']; ?></strong>
                                                    <small><?php echo $payout['courier_phone']; ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="amount">$<?php echo number_format($payout['amount'], 2); ?></span>
                                        </td>
                                        <td>
                                            <?php if ($payout['payout_phone']): ?>
                                                <span class="phone"><?php echo $payout['payout_phone']; ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">Not set</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?php echo $payout['status']; ?>">
                                                <?php echo ucfirst($payout['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php echo $payout['payout_request_date'] ? date('M j, Y', strtotime($payout['payout_request_date'])) : '-'; ?>
                                        </td>
                                        <td>
                                            <?php echo $payout['payout_processed_date'] ? date('M j, Y', strtotime($payout['payout_processed_date'])) : '-'; ?>
                                        </td>
                                        <td>
                                            <?php echo $payout['processed_by_name'] ?: '-'; ?>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <?php if ($payout['status'] === 'requested'): ?>
                                                    <button class="btn btn-sm btn-success" onclick="processPayout(<?php echo $payout['id']; ?>)">
                                                        <i class="fas fa-check"></i> Process
                                                    </button>
                                                    <button class="btn btn-sm btn-danger" onclick="rejectPayout(<?php echo $payout['id']; ?>)">
                                                        <i class="fas fa-times"></i> Reject
                                                    </button>
                                                <?php else: ?>
                                                    <span class="text-success">
                                                        <i class="fas fa-check-circle"></i> Processed
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Payout Summary -->
            <div class="admin-card" data-aos="fade-up" data-aos-delay="100">
                <div class="card-header">
                    <h3>Payout Summary</h3>
                </div>
                <div class="card-body">
                    <div class="summary-grid">
                        <div class="summary-item">
                            <h4>This Week</h4>
                            <div class="summary-amount">$<?php 
                                $week_stmt = $conn->query("
                                    SELECT SUM(amount) as total 
                                    FROM earnings 
                                    WHERE status = 'paid' 
                                    AND YEARWEEK(payout_processed_date) = YEARWEEK(NOW())
                                ");
                                $week_total = $week_stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
                                echo number_format($week_total, 2);
                            ?></div>
                        </div>
                        <div class="summary-item">
                            <h4>This Month</h4>
                            <div class="summary-amount">$<?php 
                                $month_stmt = $conn->query("
                                    SELECT SUM(amount) as total 
                                    FROM earnings 
                                    WHERE status = 'paid' 
                                    AND MONTH(payout_processed_date) = MONTH(NOW())
                                    AND YEAR(payout_processed_date) = YEAR(NOW())
                                ");
                                $month_total = $month_stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
                                echo number_format($month_total, 2);
                            ?></div>
                        </div>
                        <div class="summary-item">
                            <h4>All Time</h4>
                            <div class="summary-amount">$<?php 
                                $all_time_stmt = $conn->query("SELECT SUM(amount) as total FROM earnings WHERE status = 'paid'");
                                $all_time_total = $all_time_stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
                                echo number_format($all_time_total, 2);
                            ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Reject Payout Modal -->
    <div class="modal" id="rejectModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Reject Payout Request</h3>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <form id="rejectForm" method="POST">
                    <input type="hidden" name="action" value="reject">
                    <input type="hidden" name="payout_id" id="rejectPayoutId">
                    <div class="form-group">
                        <label>Reason for Rejection (Optional)</label>
                        <textarea name="reason" class="form-control" rows="4" placeholder="Provide reason for rejection..."></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject Payout</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        function processPayout(payoutId) {
            if (confirm('Are you sure you want to process this payout?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'payouts.php';
                
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'process';
                
                const payoutInput = document.createElement('input');
                payoutInput.type = 'hidden';
                payoutInput.name = 'payout_id';
                payoutInput.value = payoutId;
                
                form.appendChild(actionInput);
                form.appendChild(payoutInput);
                document.body.appendChild(form);
                form.submit();
            }
        }

        function rejectPayout(payoutId) {
            document.getElementById('rejectPayoutId').value = payoutId;
            document.getElementById('rejectModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('rejectModal').style.display = 'none';
        }

        // Filter functionality
        document.getElementById('statusFilter').addEventListener('change', function(e) {
            const status = e.target.value;
            const rows = document.querySelectorAll('.admin-table tbody tr');
            
            rows.forEach(row => {
                if (status === 'all' || row.dataset.status === status) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('rejectModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        document.querySelector('.close').onclick = closeModal;
    </script>
</body>
</html>

<style>
.stat-icon.pending {
    background: var(--gradient-accent);
}

.stat-icon.paid {
    background: var(--gradient-secondary);
}

.stat-icon.total {
    background: linear-gradient(135deg, #8b5cf6, #a855f7);
}

.amount {
    font-weight: 600;
    color: var(--success);
    font-size: 1.1rem;
}

.phone {
    background: var(--light);
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 500;
}

.text-muted {
    color: var(--gray);
    font-style: italic;
}

.text-success {
    color: var(--success);
    font-weight: 600;
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
}

.summary-item {
    text-align: center;
    padding: 1.5rem;
    background: var(--light);
    border-radius: var(--radius-lg);
}

.summary-item h4 {
    margin: 0 0 1rem 0;
    color: var(--gray);
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.summary-amount {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--primary);
}

@media (max-width: 768px) {
    .action-buttons {
        flex-direction: column;
    }
    
    .summary-grid {
        grid-template-columns: 1fr;
    }
}
</style>