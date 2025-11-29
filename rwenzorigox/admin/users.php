<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!$functions->isLoggedIn() || $_SESSION['user_type'] !== 'admin') {
    $functions->redirect('../pages/login.php');
}

$db = new Database();
$conn = $db->connect();

// Get all users
$stmt = $conn->query("
    SELECT u.*, 
           (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as order_count
    FROM users u 
    WHERE u.user_type = 'user'
    ORDER BY u.created_at DESC
");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "User Management - RwenzoriGo";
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
                <h1>User Management</h1>
                <p>Manage customer accounts and activities</p>
            </div>

            <!-- Users Stats -->
            <div class="stats-grid admin-stats">
                <div class="stat-card" data-aos="fade-up">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count($users); ?></h3>
                        <p>Total Users</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-icon active">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count(array_filter($users, function($u) { return $u['status'] === 'active'; })); ?></h3>
                        <p>Active Users</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-icon orders">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo array_sum(array_column($users, 'order_count')); ?></h3>
                        <p>Total Orders</p>
                    </div>
                </div>
            </div>

            <!-- Users Table -->
            <div class="admin-card" data-aos="fade-up">
                <div class="card-header">
                    <h3>All Users</h3>
                    <div class="card-actions">
                        <input type="text" placeholder="Search users..." class="search-input">
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Contact</th>
                                    <th>Orders</th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td>
                                            <div class="user-info">
                                                <div class="user-avatar">
                                                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                                                </div>
                                                <div class="user-details">
                                                    <strong><?php echo $user['name']; ?></strong>
                                                    <small><?php echo $user['email']; ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="contact-info">
                                                <div><?php echo $user['phone']; ?></div>
                                                <small class="text-muted"><?php echo $user['address']; ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="order-count"><?php echo $user['order_count']; ?> orders</span>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?php echo $user['status']; ?>">
                                                <?php echo ucfirst($user['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn btn-sm btn-outline" onclick="viewUser(<?php echo $user['id']; ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <?php if ($user['status'] === 'active'): ?>
                                                    <button class="btn btn-sm btn-warning" onclick="suspendUser(<?php echo $user['id']; ?>)">
                                                        <i class="fas fa-pause"></i>
                                                    </button>
                                                <?php else: ?>
                                                    <button class="btn btn-sm btn-success" onclick="activateUser(<?php echo $user['id']; ?>)">
                                                        <i class="fas fa-play"></i>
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

    <?php include '../includes/footer.php'; ?>

    <script>
        function viewUser(userId) {
            alert('View user details for ID: ' + userId);
            // In real implementation, this would open a modal or redirect to user details page
        }

        function suspendUser(userId) {
            if (confirm('Are you sure you want to suspend this user?')) {
                // AJAX call to suspend user
                fetch('../api/user-management.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'suspend',
                        user_id: userId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('User suspended successfully');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }

        function activateUser(userId) {
            // AJAX call to activate user
            fetch('../api/user-management.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'activate',
                    user_id: userId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('User activated successfully');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            });
        }

        // Search functionality
        document.querySelector('.search-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('.admin-table tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    </script>
</body>
</html>

<style>
.user-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--gradient-primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.9rem;
}

.user-details strong {
    display: block;
    margin-bottom: 0.25rem;
}

.user-details small {
    color: var(--gray);
    font-size: 0.8rem;
}

.contact-info div {
    margin-bottom: 0.25rem;
}

.text-muted {
    color: var(--gray);
    font-size: 0.8rem;
}

.order-count {
    background: var(--light);
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 500;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.btn-warning {
    background: var(--warning);
    color: white;
    border: none;
}

.btn-warning:hover {
    background: #eab308;
}

.search-input {
    padding: 0.5rem 1rem;
    border: 1px solid var(--gray-light);
    border-radius: var(--radius);
    font-size: 0.9rem;
    min-width: 250px;
}

.card-actions {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.stat-icon.active {
    background: var(--gradient-secondary);
}

@media (max-width: 768px) {
    .user-info {
        flex-direction: column;
        text-align: center;
        gap: 0.5rem;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .search-input {
        min-width: 200px;
    }
}
</style>