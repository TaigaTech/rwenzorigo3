<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

$auth->requirePermission('admin');

$db = new Database();
$conn = $db->connect();

// Handle courier actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $courier_id = intval($_POST['courier_id']);
    $action = $functions->sanitize($_POST['action']);
    
    switch ($action) {
        case 'approve':
            $stmt = $conn->prepare("UPDATE couriers SET status = 'approved', approval_date = NOW() WHERE id = ?");
            $stmt->execute([$courier_id]);
            
            // Get user ID to update status
            $stmt = $conn->prepare("SELECT user_id FROM couriers WHERE id = ?");
            $stmt->execute([$courier_id]);
            $courier = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($courier) {
                $stmt = $conn->prepare("UPDATE users SET status = 'active' WHERE id = ?");
                $stmt->execute([$courier['user_id']]);
                
                // Send notification
                $functions->sendNotification(
                    $courier['user_id'],
                    'Courier Application Approved',
                    'Your courier application has been approved. You can now start accepting delivery orders.',
                    'system'
                );
            }
            break;
            
        case 'reject':
            $reason = $functions->sanitize($_POST['reason'] ?? '');
            $stmt = $conn->prepare("UPDATE couriers SET status = 'rejected' WHERE id = ?");
            $stmt->execute([$courier_id]);
            
            // Get user ID for notification
            $stmt = $conn->prepare("SELECT user_id FROM couriers WHERE id = ?");
            $stmt->execute([$courier_id]);
            $courier = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($courier) {
                $functions->sendNotification(
                    $courier['user_id'],
                    'Courier Application Rejected',
                    'Your courier application has been rejected.' . ($reason ? " Reason: $reason" : ''),
                    'system'
                );
            }
            break;
    }
    
    $_SESSION['success'] = "Courier application updated successfully";
    header('Location: couriers.php');
    exit;
}

// Get all couriers with user data
$stmt = $conn->query("
    SELECT c.*, u.name, u.email, u.phone, u.created_at as user_joined,
           (SELECT COUNT(*) FROM orders WHERE courier_id = u.id) as completed_orders,
           (SELECT SUM(rider_earnings) FROM orders WHERE courier_id = u.id AND order_status = 'delivered') as total_earnings
    FROM couriers c 
    JOIN users u ON c.user_id = u.id 
    ORDER BY 
        CASE c.status 
            WHEN 'pending' THEN 1
            WHEN 'approved' THEN 2
            WHEN 'rejected' THEN 3
        END,
        c.id DESC
");
$couriers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Courier Management - RwenzoriGo";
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
                <h1>Courier Management</h1>
                <p>Manage courier applications and profiles</p>
            </div>

            <!-- Courier Stats -->
            <div class="stats-grid admin-stats">
                <div class="stat-card" data-aos="fade-up">
                    <div class="stat-icon">
                        <i class="fas fa-motorcycle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count($couriers); ?></h3>
                        <p>Total Couriers</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-icon pending">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count(array_filter($couriers, function($c) { return $c['status'] === 'pending'; })); ?></h3>
                        <p>Pending Applications</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-icon approved">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count(array_filter($couriers, function($c) { return $c['status'] === 'approved'; })); ?></h3>
                        <p>Active Couriers</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-icon earnings">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-info">
                        <h3>$<?php echo number_format(array_sum(array_column($couriers, 'total_earnings')), 2); ?></h3>
                        <p>Total Earnings</p>
                    </div>
                </div>
            </div>

            <!-- Couriers Table -->
            <div class="admin-card" data-aos="fade-up">
                <div class="card-header">
                    <h3>All Couriers</h3>
                    <div class="card-actions">
                        <select id="statusFilter" class="filter-select">
                            <option value="all">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                        <input type="text" placeholder="Search couriers..." class="search-input">
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Courier</th>
                                    <th>Vehicle</th>
                                    <th>Status</th>
                                    <th>Orders</th>
                                    <th>Earnings</th>
                                    <th>Joined</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($couriers as $courier): ?>
                                    <tr data-status="<?php echo $courier['status']; ?>">
                                        <td>
                                            <div class="user-info">
                                                <div class="user-avatar">
                                                    <?php echo strtoupper(substr($courier['name'], 0, 1)); ?>
                                                </div>
                                                <div class="user-details">
                                                    <strong><?php echo $courier['name']; ?></strong>
                                                    <small><?php echo $courier['email']; ?></small>
                                                    <small><?php echo $courier['phone']; ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="vehicle-type"><?php echo $courier['vehicle_type'] ?? 'Not specified'; ?></span>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?php echo $courier['status']; ?>">
                                                <?php echo ucfirst($courier['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="order-count"><?php echo $courier['completed_orders']; ?> orders</span>
                                        </td>
                                        <td>
                                            <span class="earnings">$<?php echo number_format($courier['total_earnings'] ?? 0, 2); ?></span>
                                        </td>
                                        <td>
                                            <?php echo date('M j, Y', strtotime($courier['user_joined'])); ?>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn btn-sm btn-outline" onclick="viewCourier(<?php echo $courier['id']; ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                
                                                <?php if ($courier['status'] === 'pending'): ?>
                                                    <button class="btn btn-sm btn-success" onclick="approveCourier(<?php echo $courier['id']; ?>)">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-danger" onclick="rejectCourier(<?php echo $courier['id']; ?>)">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                <?php elseif ($courier['status'] === 'approved'): ?>
                                                    <button class="btn btn-sm btn-warning" onclick="suspendCourier(<?php echo $courier['id']; ?>)">
                                                        <i class="fas fa-pause"></i>
                                                    </button>
                                                <?php else: ?>
                                                    <button class="btn btn-sm btn-success" onclick="approveCourier(<?php echo $courier['id']; ?>)">
                                                        <i class="fas fa-redo"></i>
                                                    </button>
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
        </main>
    </div>

    <!-- Rejection Modal -->
    <div class="modal" id="rejectModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Reject Courier Application</h3>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <form id="rejectForm" method="POST">
                    <input type="hidden" name="action" value="reject">
                    <input type="hidden" name="courier_id" id="rejectCourierId">
                    <div class="form-group">
                        <label>Reason for Rejection (Optional)</label>
                        <textarea name="reason" class="form-control" rows="4" placeholder="Provide reason for rejection..."></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject Application</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        let currentCourierId = null;

        function viewCourier(courierId) {
            window.open('courier-details.php?id=' + courierId, '_blank');
        }

        function approveCourier(courierId) {
            if (confirm('Are you sure you want to approve this courier application?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'couriers.php';
                
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'approve';
                
                const courierInput = document.createElement('input');
                courierInput.type = 'hidden';
                courierInput.name = 'courier_id';
                courierInput.value = courierId;
                
                form.appendChild(actionInput);
                form.appendChild(courierInput);
                document.body.appendChild(form);
                form.submit();
            }
        }

        function rejectCourier(courierId) {
            currentCourierId = courierId;
            document.getElementById('rejectCourierId').value = courierId;
            document.getElementById('rejectModal').style.display = 'block';
        }

        function suspendCourier(courierId) {
            if (confirm('Are you sure you want to suspend this courier?')) {
                // Implementation for suspending courier
                alert('Courier suspension functionality would be implemented here.');
            }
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

        // Search functionality
        document.querySelector('.search-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('.admin-table tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (row.style.display !== 'none') {
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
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

.stat-icon.approved {
    background: var(--gradient-secondary);
}

.stat-icon.earnings {
    background: linear-gradient(135deg, #8b5cf6, #a855f7);
}

.vehicle-type {
    background: var(--light);
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 500;
}

.earnings {
    color: var(--success);
    font-weight: 600;
}

.filter-select {
    padding: 0.5rem 1rem;
    border: 1px solid var(--gray-light);
    border-radius: var(--radius);
    font-size: 0.9rem;
    background: white;
}

.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
}

.modal-content {
    background: white;
    margin: 10% auto;
    padding: 0;
    border-radius: var(--radius-lg);
    width: 90%;
    max-width: 500px;
    box-shadow: var(--shadow-lg);
}

.modal-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--gray-light);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
    color: var(--primary);
}

.close {
    font-size: 1.5rem;
    cursor: pointer;
    color: var(--gray);
}

.close:hover {
    color: var(--dark);
}

.modal-body {
    padding: 1.5rem;
}

.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    margin-top: 1.5rem;
}

@media (max-width: 768px) {
    .card-actions {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .filter-select, .search-input {
        width: 100%;
    }
    
    .action-buttons {
        flex-direction: column;
    }
}
</style>