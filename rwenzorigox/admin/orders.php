<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

$auth->requirePermission('admin');

$db = new Database();
$conn = $db->connect();

// Handle order actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $order_id = intval($_POST['order_id']);
    $action = $functions->sanitize($_POST['action']);
    
    switch ($action) {
        case 'assign_courier':
            $courier_id = intval($_POST['courier_id']);
            $stmt = $conn->prepare("UPDATE orders SET courier_id = ?, order_status = 'accepted' WHERE id = ?");
            $stmt->execute([$courier_id, $order_id]);
            
            // Get order details for notification
            $stmt = $conn->prepare("SELECT user_id, order_number FROM orders WHERE id = ?");
            $stmt->execute([$order_id]);
            $order = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($order) {
                $functions->sendNotification(
                    $order['user_id'],
                    'Courier Assigned',
                    "A courier has been assigned to your order #{$order['order_number']}",
                    'order'
                );
            }
            break;
            
        case 'update_status':
            $new_status = $functions->sanitize($_POST['status']);
            $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
            $stmt->execute([$new_status, $order_id]);
            break;
            
        case 'cancel':
            $stmt = $conn->prepare("UPDATE orders SET order_status = 'cancelled' WHERE id = ?");
            $stmt->execute([$order_id]);
            break;
    }
    
    $_SESSION['success'] = "Order updated successfully";
    header('Location: orders.php');
    exit;
}

// Get all orders with related data
$stmt = $conn->query("
    SELECT o.*, 
           u.name as customer_name, 
           u.phone as customer_phone,
           c.name as courier_name,
           pc.name as category_name
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    LEFT JOIN users c ON o.courier_id = c.id 
    LEFT JOIN parcel_categories pc ON o.category_id = pc.id 
    ORDER BY o.created_at DESC
");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get available couriers for assignment
$couriers_stmt = $conn->query("
    SELECT u.id, u.name 
    FROM users u 
    JOIN couriers c ON u.id = c.user_id 
    WHERE c.status = 'approved' 
    AND u.status = 'active'
");
$available_couriers = $couriers_stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Order Management - RwenzoriGo";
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
                <h1>Order Management</h1>
                <p>Manage and track all delivery orders</p>
            </div>

            <!-- Order Stats -->
            <div class="stats-grid admin-stats">
                <div class="stat-card" data-aos="fade-up">
                    <div class="stat-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count($orders); ?></h3>
                        <p>Total Orders</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-icon pending">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count(array_filter($orders, function($o) { return $o['order_status'] === 'pending'; })); ?></h3>
                        <p>Pending Orders</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-icon delivered">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count(array_filter($orders, function($o) { return $o['order_status'] === 'delivered'; })); ?></h3>
                        <p>Delivered</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-icon revenue">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-info">
                        <h3>$<?php echo number_format(array_sum(array_column($orders, 'calculated_price')), 2); ?></h3>
                        <p>Total Revenue</p>
                    </div>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="admin-card" data-aos="fade-up">
                <div class="card-header">
                    <h3>All Orders</h3>
                    <div class="card-actions">
                        <select id="statusFilter" class="filter-select">
                            <option value="all">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="accepted">Accepted</option>
                            <option value="picked_up">Picked Up</option>
                            <option value="in_transit">In Transit</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <input type="text" placeholder="Search orders..." class="search-input">
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Service</th>
                                    <th>Amount</th>
                                    <th>Courier</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr data-status="<?php echo $order['order_status']; ?>">
                                        <td>
                                            <strong>#<?php echo $order['order_number']; ?></strong>
                                        </td>
                                        <td>
                                            <div class="customer-info">
                                                <strong><?php echo $order['customer_name']; ?></strong>
                                                <small><?php echo $order['customer_phone']; ?></small>
                                            </div>
                                        </td>
                                        <td><?php echo $order['category_name']; ?></td>
                                        <td>
                                            <span class="amount">$<?php echo number_format($order['calculated_price'], 2); ?></span>
                                        </td>
                                        <td>
                                            <?php if ($order['courier_name']): ?>
                                                <span class="courier-name"><?php echo $order['courier_name']; ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">Not assigned</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?php echo $order['order_status']; ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $order['order_status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="payment-status status-<?php echo $order['payment_status']; ?>">
                                                <?php echo strtoupper($order['payment_method']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php echo date('M j, Y', strtotime($order['created_at'])); ?>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn btn-sm btn-outline" onclick="viewOrder(<?php echo $order['id']; ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                
                                                <?php if ($order['order_status'] === 'pending' && !$order['courier_name']): ?>
                                                    <button class="btn btn-sm btn-primary" onclick="assignCourier(<?php echo $order['id']; ?>)">
                                                        <i class="fas fa-user-plus"></i>
                                                    </button>
                                                <?php endif; ?>
                                                
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-outline dropdown-toggle">
                                                        <i class="fas fa-cog"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <?php if ($order['order_status'] !== 'cancelled' && $order['order_status'] !== 'delivered'): ?>
                                                            <a href="#" onclick="updateStatus(<?php echo $order['id']; ?>, 'accepted')">Mark as Accepted</a>
                                                            <a href="#" onclick="updateStatus(<?php echo $order['id']; ?>, 'picked_up')">Mark as Picked Up</a>
                                                            <a href="#" onclick="updateStatus(<?php echo $order['id']; ?>, 'in_transit')">Mark as In Transit</a>
                                                            <a href="#" onclick="updateStatus(<?php echo $order['id']; ?>, 'delivered')">Mark as Delivered</a>
                                                            <div class="dropdown-divider"></div>
                                                        <?php endif; ?>
                                                        <a href="#" onclick="cancelOrder(<?php echo $order['id']; ?>)" class="text-danger">Cancel Order</a>
                                                    </div>
                                                </div>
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

    <!-- Assign Courier Modal -->
    <div class="modal" id="assignModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Assign Courier</h3>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <form id="assignForm" method="POST">
                    <input type="hidden" name="action" value="assign_courier">
                    <input type="hidden" name="order_id" id="assignOrderId">
                    <div class="form-group">
                        <label>Select Courier</label>
                        <select name="courier_id" class="form-control" required>
                            <option value="">Choose a courier...</option>
                            <?php foreach ($available_couriers as $courier): ?>
                                <option value="<?php echo $courier['id']; ?>"><?php echo $courier['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Assign Courier</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        function viewOrder(orderId) {
            window.open('../user/order-details.php?id=' + orderId, '_blank');
        }

        function assignCourier(orderId) {
            document.getElementById('assignOrderId').value = orderId;
            document.getElementById('assignModal').style.display = 'block';
        }

        function updateStatus(orderId, status) {
            if (confirm('Are you sure you want to update the order status?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'orders.php';
                
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'update_status';
                
                const orderInput = document.createElement('input');
                orderInput.type = 'hidden';
                orderInput.name = 'order_id';
                orderInput.value = orderId;
                
                const statusInput = document.createElement('input');
                statusInput.type = 'hidden';
                statusInput.name = 'status';
                statusInput.value = status;
                
                form.appendChild(actionInput);
                form.appendChild(orderInput);
                form.appendChild(statusInput);
                document.body.appendChild(form);
                form.submit();
            }
        }

        function cancelOrder(orderId) {
            if (confirm('Are you sure you want to cancel this order?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'orders.php';
                
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'cancel';
                
                const orderInput = document.createElement('input');
                orderInput.type = 'hidden';
                orderInput.name = 'order_id';
                orderInput.value = orderId;
                
                form.appendChild(actionInput);
                form.appendChild(orderInput);
                document.body.appendChild(form);
                form.submit();
            }
        }

        function closeModal() {
            document.getElementById('assignModal').style.display = 'none';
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
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
        }

        document.querySelectorAll('.close').forEach(closeBtn => {
            closeBtn.onclick = function() {
                this.closest('.modal').style.display = 'none';
            }
        });

        // Dropdown functionality
        document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.stopPropagation();
                const menu = this.nextElementSibling;
                menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
            });
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function() {
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.style.display = 'none';
            });
        });
    </script>
</body>
</html>

<style>
.stat-icon.delivered {
    background: var(--gradient-secondary);
}

.stat-icon.revenue {
    background: linear-gradient(135deg, #8b5cf6, #a855f7);
}

.customer-info {
    display: flex;
    flex-direction: column;
}

.customer-info small {
    color: var(--gray);
    font-size: 0.8rem;
}

.amount {
    font-weight: 600;
    color: var(--success);
}

.courier-name {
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

.payment-status {
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 500;
    text-transform: uppercase;
}

.payment-status.status-paid {
    background: #f0fdf4;
    color: #166534;
    border: 1px solid #bbf7d0;
}

.payment-status.status-pending {
    background: #fffbeb;
    color: #92400e;
    border: 1px solid #fed7aa;
}

.dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-menu {
    display: none;
    position: absolute;
    right: 0;
    top: 100%;
    background: white;
    min-width: 150px;
    box-shadow: var(--shadow-lg);
    border-radius: var(--radius);
    z-index: 100;
    padding: 0.5rem 0;
}

.dropdown-menu a {
    display: block;
    padding: 0.5rem 1rem;
    color: var(--dark);
    text-decoration: none;
    font-size: 0.9rem;
    border: none;
    background: none;
    width: 100%;
    text-align: left;
}

.dropdown-menu a:hover {
    background: var(--light);
}

.dropdown-divider {
    height: 1px;
    background: var(--gray-light);
    margin: 0.5rem 0;
}

.text-danger {
    color: var(--danger);
}

@media (max-width: 1024px) {
    .admin-table {
        font-size: 0.8rem;
    }
    
    .action-buttons {
        flex-direction: column;
    }
}
</style>