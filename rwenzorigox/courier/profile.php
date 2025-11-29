<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

$auth->requirePermission('courier');

$user_id = $_SESSION['user_id'];
$db = new Database();
$conn = $db->connect();

// Get courier data
$stmt = $conn->prepare("
    SELECT u.*, c.* 
    FROM users u 
    JOIN couriers c ON u.id = c.user_id 
    WHERE u.id = ?
");
$stmt->execute([$user_id]);
$courier = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $name = $functions->sanitize($_POST['name']);
        $phone = $functions->sanitize($_POST['phone']);
        $address = $functions->sanitize($_POST['address']);
        $vehicle_type = $functions->sanitize($_POST['vehicle_type']);
        $payout_phone = $functions->sanitize($_POST['payout_phone']);
        
        // Update user table
        $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
        $stmt->execute([$name, $phone, $address, $user_id]);
        
        // Update courier table
        $stmt = $conn->prepare("UPDATE couriers SET vehicle_type = ?, payout_phone = ? WHERE user_id = ?");
        $stmt->execute([$vehicle_type, $payout_phone, $user_id]);
        
        $_SESSION['success'] = "Profile updated successfully!";
        $_SESSION['user_name'] = $name;
        
        // Refresh courier data
        $stmt = $conn->prepare("SELECT u.*, c.* FROM users u JOIN couriers c ON u.id = c.user_id WHERE u.id = ?");
        $stmt->execute([$user_id]);
        $courier = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    if (isset($_POST['upload_document'])) {
        $document_type = $functions->sanitize($_POST['document_type']);
        
        if (isset($_FILES['document']) && $_FILES['document']['error'] === 0) {
            $document_name = $functions->uploadFile($_FILES['document'], 'documents');
            
            if ($document_name) {
                // Update courier document based on type
                switch ($document_type) {
                    case 'national_id':
                        $stmt = $conn->prepare("UPDATE couriers SET national_id = ?, id_document = ? WHERE user_id = ?");
                        break;
                    case 'license':
                        $stmt = $conn->prepare("UPDATE couriers SET license_number = ?, license_document = ? WHERE user_id = ?");
                        break;
                    case 'vehicle':
                        $stmt = $conn->prepare("UPDATE couriers SET vehicle_photos = ? WHERE user_id = ?");
                        break;
                }
                
                $stmt->execute([$document_name, $document_name, $user_id]);
                $_SESSION['success'] = "Document uploaded successfully!";
            } else {
                $_SESSION['error'] = "Failed to upload document.";
            }
        }
    }
}

$page_title = "My Profile - RwenzoriGo Courier";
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
                <p>Manage your courier profile and documents</p>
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
                                <input type="hidden" name="update_profile">
                                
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
                                    <input type="text" name="name" class="form-control" value="<?php echo $courier['name']; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" class="form-control" value="<?php echo $courier['email']; ?>" readonly>
                                    <small>Email cannot be changed</small>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control" value="<?php echo $courier['phone']; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Address</label>
                                    <textarea name="address" class="form-control" rows="3" required><?php echo $courier['address']; ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Vehicle Type</label>
                                    <select name="vehicle_type" class="form-control" required>
                                        <option value="Motorcycle" <?php echo $courier['vehicle_type'] == 'Motorcycle' ? 'selected' : ''; ?>>Motorcycle</option>
                                        <option value="Bicycle" <?php echo $courier['vehicle_type'] == 'Bicycle' ? 'selected' : ''; ?>>Bicycle</option>
                                        <option value="Car" <?php echo $courier['vehicle_type'] == 'Car' ? 'selected' : ''; ?>>Car</option>
                                        <option value="Van" <?php echo $courier['vehicle_type'] == 'Van' ? 'selected' : ''; ?>>Van</option>
                                        <option value="Truck" <?php echo $courier['vehicle_type'] == 'Truck' ? 'selected' : ''; ?>>Truck</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Payout Phone Number</label>
                                    <input type="tel" name="payout_phone" class="form-control" value="<?php echo $courier['payout_phone']; ?>" placeholder="Phone number for receiving payments">
                                    <small>This is where your earnings will be sent</small>
                                </div>

                                <button type="submit" class="btn btn-primary">Update Profile</button>
                            </form>
                        </div>
                    </div>

                    <!-- Account Status & Stats -->
                    <div class="profile-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="card-header">
                            <h3>Account Status</h3>
                            <span class="status-badge status-<?php echo $courier['status']; ?>">
                                <?php echo ucfirst($courier['status']); ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <?php
                            // Get courier stats
                            $stmt = $conn->prepare("
                                SELECT 
                                    COUNT(*) as total_orders,
                                    SUM(CASE WHEN order_status = 'delivered' THEN 1 ELSE 0 END) as delivered_orders,
                                    SUM(rider_earnings) as total_earnings,
                                    SUM(CASE WHEN order_status = 'delivered' THEN rider_earnings ELSE 0 END) as delivered_earnings
                                FROM orders 
                                WHERE courier_id = ?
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
                                    <div class="stat-icon earnings">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </div>
                                    <div class="stat-info">
                                        <h4>$<?php echo number_format($stats['total_earnings'] ?? 0, 2); ?></h4>
                                        <p>Total Earnings</p>
                                    </div>
                                </div>

                                <div class="stat-item">
                                    <div class="stat-icon available">
                                        <i class="fas fa-wallet"></i>
                                    </div>
                                    <div class="stat-info">
                                        <h4>$<?php echo number_format($courier['available_balance'] ?? 0, 2); ?></h4>
                                        <p>Available Balance</p>
                                    </div>
                                </div>
                            </div>

                            <?php if ($courier['status'] === 'approved'): ?>
                                <div class="approval-info">
                                    <h4>✅ Account Approved</h4>
                                    <p>Your courier account has been approved on <?php echo date('F j, Y', strtotime($courier['approval_date'])); ?></p>
                                    <p>You can now accept and deliver orders.</p>
                                </div>
                            <?php elseif ($courier['status'] === 'pending'): ?>
                                <div class="approval-info pending">
                                    <h4>⏳ Pending Approval</h4>
                                    <p>Your account is under review. Please make sure all your documents are uploaded.</p>
                                    <p>We'll notify you once your account is approved.</p>
                                </div>
                            <?php else: ?>
                                <div class="approval-info rejected">
                                    <h4>❌ Account Rejected</h4>
                                    <p>Your courier application has been rejected. Please contact support for more information.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Document Upload -->
                    <?php if ($courier['status'] !== 'approved'): ?>
                    <div class="profile-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="card-header">
                            <h3>Required Documents</h3>
                        </div>
                        <div class="card-body">
                            <p class="document-info">Please upload the following documents to complete your application:</p>
                            
                            <div class="document-upload">
                                <form method="POST" enctype="multipart/form-data" class="upload-form">
                                    <input type="hidden" name="upload_document">
                                    <input type="hidden" name="document_type" value="national_id">
                                    
                                    <div class="upload-item">
                                        <div class="upload-info">
                                            <h4>National ID</h4>
                                            <p>Upload a clear photo of your national ID card</p>
                                            <?php if ($courier['national_id']): ?>
                                                <span class="upload-status uploaded">✅ Uploaded</span>
                                            <?php else: ?>
                                                <span class="upload-status pending">⏳ Pending</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="upload-action">
                                            <input type="file" name="document" accept="image/*,.pdf" required>
                                            <button type="submit" class="btn btn-sm btn-primary">Upload</button>
                                        </div>
                                    </div>
                                </form>

                                <form method="POST" enctype="multipart/form-data" class="upload-form">
                                    <input type="hidden" name="upload_document">
                                    <input type="hidden" name="document_type" value="license">
                                    
                                    <div class="upload-item">
                                        <div class="upload-info">
                                            <h4>Driver's License</h4>
                                            <p>Upload your valid driver's license</p>
                                            <?php if ($courier['license_number']): ?>
                                                <span class="upload-status uploaded">✅ Uploaded</span>
                                            <?php else: ?>
                                                <span class="upload-status pending">⏳ Pending</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="upload-action">
                                            <input type="file" name="document" accept="image/*,.pdf" required>
                                            <button type="submit" class="btn btn-sm btn-primary">Upload</button>
                                        </div>
                                    </div>
                                </form>

                                <form method="POST" enctype="multipart/form-data" class="upload-form">
                                    <input type="hidden" name="upload_document">
                                    <input type="hidden" name="document_type" value="vehicle">
                                    
                                    <div class="upload-item">
                                        <div class="upload-info">
                                            <h4>Vehicle Photos</h4>
                                            <p>Upload photos of your vehicle from different angles</p>
                                            <?php if ($courier['vehicle_photos']): ?>
                                                <span class="upload-status uploaded">✅ Uploaded</span>
                                            <?php else: ?>
                                                <span class="upload-status pending">⏳ Pending</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="upload-action">
                                            <input type="file" name="document" accept="image/*" required>
                                            <button type="submit" class="btn btn-sm btn-primary">Upload</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <?php include '../includes/footer.php'; ?>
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

.stats-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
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

.stat-icon.earnings {
    background: linear-gradient(135deg, #8b5cf6, #a855f7);
}

.stat-icon.available {
    background: var(--gradient-accent);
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

.approval-info {
    padding: 1rem;
    border-radius: var(--radius);
    margin-top: 1.5rem;
}

.approval-info h4 {
    margin-bottom: 0.5rem;
    color: var(--success);
}

.approval-info.pending h4 {
    color: var(--warning);
}

.approval-info.rejected h4 {
    color: var(--danger);
}

.approval-info p {
    margin: 0.25rem 0;
    color: var(--gray);
}

.document-info {
    margin-bottom: 1.5rem;
    color: var(--gray);
}

.upload-form {
    margin-bottom: 1.5rem;
}

.upload-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    border: 1px solid var(--gray-light);
    border-radius: var(--radius);
    margin-bottom: 1rem;
}

.upload-info h4 {
    margin-bottom: 0.5rem;
    color: var(--dark);
}

.upload-info p {
    margin: 0;
    color: var(--gray);
    font-size: 0.9rem;
}

.upload-status {
    font-size: 0.8rem;
    font-weight: 600;
    margin-top: 0.5rem;
    display: inline-block;
}

.upload-status.uploaded {
    color: var(--success);
}

.upload-status.pending {
    color: var(--warning);
}

.upload-action {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    min-width: 150px;
}

@media (max-width: 1024px) {
    .profile-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .upload-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .upload-action {
        width: 100%;
    }
}
</style>