<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!$functions->isLoggedIn() || $_SESSION['user_type'] !== 'user') {
    $functions->redirect('../pages/login.php');
}

$user_id = $_SESSION['user_id'];
$notifications = $functions->getUserNotifications($user_id, 50);

$page_title = "Notifications - RwenzoriGo";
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
                <div class="header-actions">
                    <h1>Notifications</h1>
                    <?php if (!empty($notifications)): ?>
                        <button class="btn btn-outline" id="markAllRead">
                            <i class="fas fa-check-double"></i> Mark All as Read
                        </button>
                    <?php endif; ?>
                </div>
                <p>Stay updated with your order activities</p>
            </div>

            <div class="notifications-container">
                <?php if (empty($notifications)): ?>
                    <div class="no-notifications" data-aos="fade-up">
                        <i class="fas fa-bell-slash"></i>
                        <h3>No Notifications</h3>
                        <p>You don't have any notifications yet.</p>
                    </div>
                <?php else: ?>
                    <div class="notifications-list">
                        <?php foreach ($notifications as $notification): ?>
                            <div class="notification-item <?php echo !$notification['is_read'] ? 'unread' : ''; ?>" data-aos="fade-up">
                                <div class="notification-icon">
                                    <?php switch($notification['type']):
                                        case 'order': ?>
                                            <i class="fas fa-shipping-fast"></i>
                                            <?php break;
                                        case 'payment': ?>
                                            <i class="fas fa-credit-card"></i>
                                            <?php break;
                                        case 'payout': ?>
                                            <i class="fas fa-money-bill-wave"></i>
                                            <?php break;
                                        default: ?>
                                            <i class="fas fa-bell"></i>
                                    <?php endswitch; ?>
                                </div>
                                <div class="notification-content">
                                    <h4><?php echo $notification['title']; ?></h4>
                                    <p><?php echo $notification['message']; ?></p>
                                    <small><?php echo date('M j, Y g:i A', strtotime($notification['created_at'])); ?></small>
                                </div>
                                <div class="notification-actions">
                                    <?php if (!$notification['is_read']): ?>
                                        <button class="btn btn-sm btn-outline mark-read" data-id="<?php echo $notification['id']; ?>">
                                            Mark Read
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mark all as read
            document.getElementById('markAllRead')?.addEventListener('click', function() {
                fetch('../api/notification-send.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'mark_all_read'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.querySelectorAll('.notification-item').forEach(item => {
                            item.classList.remove('unread');
                            item.querySelector('.mark-read')?.remove();
                        });
                        alert('All notifications marked as read');
                    }
                });
            });

            // Mark individual as read
            document.querySelectorAll('.mark-read').forEach(btn => {
                btn.addEventListener('click', function() {
                    const notificationId = this.dataset.id;
                    
                    fetch('../api/notification-send.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            action: 'mark_read',
                            notification_id: notificationId
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const item = this.closest('.notification-item');
                            item.classList.remove('unread');
                            this.remove();
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>

<style>
.notifications-container {
    padding: 0;
}

.notifications-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.notification-item {
    display: flex;
    gap: 1rem;
    padding: 1.5rem;
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    border-left: 4px solid transparent;
    transition: all 0.3s ease;
}

.notification-item.unread {
    border-left-color: var(--primary);
    background: #f0f9ff;
}

.notification-item:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.notification-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--gradient-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.notification-content {
    flex: 1;
}

.notification-content h4 {
    margin-bottom: 0.5rem;
    color: var(--dark);
}

.notification-content p {
    color: var(--gray);
    margin-bottom: 0.5rem;
    line-height: 1.5;
}

.notification-content small {
    color: var(--gray);
    font-size: 0.8rem;
}

.notification-actions {
    display: flex;
    align-items: flex-start;
}

.no-notifications {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
}

.no-notifications i {
    font-size: 4rem;
    color: var(--gray-light);
    margin-bottom: 1rem;
}

.no-notifications h3 {
    margin-bottom: 1rem;
    color: var(--gray);
}

@media (max-width: 768px) {
    .notification-item {
        flex-direction: column;
        gap: 1rem;
    }
    
    .notification-actions {
        align-self: flex-end;
    }
}
</style>