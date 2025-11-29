<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!$functions->isLoggedIn() || $_SESSION['user_type'] !== 'user') {
    $functions->redirect('../pages/login.php');
}

$user_id = $_SESSION['user_id'];
$db = new Database();
$conn = $db->connect();

// Get user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $functions->sanitize($_POST['name']);
    $phone = $functions->sanitize($_POST['phone']);
    $address = $functions->sanitize($_POST['address']);
    
    $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
    if ($stmt->execute([$name, $phone, $address, $user_id])) {
        $_SESSION['success'] = "Profile updated successfully!";
        $_SESSION['user_name'] = $name;
        $user = array_merge($user, ['name' => $name, 'phone' => $phone, 'address' => $address]);
    } else {
        $_SESSION['error'] = "Failed to update profile. Please try again.";
    }
}

$page_title = "My Profile - RwenzoriGo";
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
                <h1>My Profile</h1>
                <p>Manage your account information and preferences</p>
            </div>

            <div class="profile-container">
                <div class="profile-grid">
                    <!-- Profile Information -->
                    <div class="profile-card" data-aos="fade-up">
                        <div class="card-header">
                            <h3>Profile Information</h3>
                        </div>
                        <div class="card-body">
                            <form method="POST" class="profile-form">
                                <?php if (isset($_SESSION['success'])): ?>
                                    <div class="alert alert-success">
                                        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (isset($_SESSION['error'])): ?>
                                    <div class="alert alert-error">
                                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                                    </div>
                                <?php endif; ?>

                                <div class="form-group">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="name" class="form-control" value="<?php echo $user['name']; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" class="form-control" value="<?php echo $user['email']; ?>" readonly>
                                    <small>Email cannot be changed</small>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control" value="<?php echo $user['phone']; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Address</label>
                                    <textarea name="address" class="form-control" rows="3" required><?php echo $user['address']; ?></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary">Update Profile</button>
                            </form>
                        </div>
                    </div>

                    <!-- Account Statistics -->
                    <div class="profile-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="card-header">
                            <h3>Account Statistics</h3>
                        </div>
                        <div class="card-body">
                            <?php
                            // Get user stats
                            $stmt = $conn->prepare("
                                SELECT 
                                    COUNT(*) as total_orders,
                                    SUM(CASE WHEN order_status = 'delivered' THEN 1 ELSE 0 END) as delivered_orders
                                FROM orders 
                                WHERE user_id = ?
                            ");
                            $stmt->execute([$user_id]);
                            $stats = $stmt->fetch(PDO::FETCH_ASSOC);
                            ?>

                            <div class="stats-list">
                                <div class="stat-item">
                                    <div class="stat-icon">
                                        <i class="fas fa-box"></i>
                                    </div>
                                    <div class="stat-info">
                                        <h4><?php echo $stats['total_orders'] ?? 0; ?></h4>
                                        <p>Total Orders</p>
                                    </div>
                                </div>

                                <div class="stat-item">
                                    <div class="stat-icon delivered">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="stat-info">
                                        <h4><?php echo $stats['delivered_orders'] ?? 0; ?></h4>
                                        <p>Delivered Orders</p>
                                    </div>
                                </div>

                                <div class="stat-item">
                                    <div class="stat-icon">
                                        <i class="fas fa-calendar"></i>
                                    </div>
                                    <div class="stat-info">
                                        <h4><?php echo date('M j, Y', strtotime($user['created_at'])); ?></h4>
                                        <p>Member Since</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Security Settings -->
                    <div class="profile-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="card-header">
                            <h3>Security Settings</h3>
                        </div>
                        <div class="card-body">
                            <div class="security-actions">
                                <button class="btn btn-outline btn-block" onclick="changePassword()">
                                    <i class="fas fa-key"></i>
                                    Change Password
                                </button>
                                <button class="btn btn-outline btn-block">
                                    <i class="fas fa-bell"></i>
                                    Notification Preferences
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        function changePassword() {
            const newPassword = prompt('Enter new password:');
            if (newPassword && newPassword.length >= 6) {
                alert('Password change functionality would be implemented here.');
            } else if (newPassword) {
                alert('Password must be at least 6 characters long.');
            }
        }
    </script>
</body>
</html>

<style>
.profile-container {
    padding: 0;
}

.profile-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
}

.profile-card {
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    overflow: hidden;
}

.stats-list {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    border: 1px solid var(--gray-light);
    border-radius: var(--radius);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--gradient-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
}

.stat-icon.delivered {
    background: var(--gradient-secondary);
}

.stat-info h4 {
    margin-bottom: 0.25rem;
    font-size: 1.5rem;
    color: var(--dark);
}

.stat-info p {
    color: var(--gray);
    margin: 0;
}

.security-actions {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

@media (max-width: 1024px) {
    .profile-grid {
        grid-template-columns: 1fr;
    }
}
</style>