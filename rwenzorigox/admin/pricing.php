<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

$auth->requirePermission('admin');

$db = new Database();
$conn = $db->connect();

// Handle pricing updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_category'])) {
        $category_id = intval($_POST['category_id']);
        $base_price = floatval($_POST['base_price']);
        $description = $functions->sanitize($_POST['description']);
        
        $stmt = $conn->prepare("UPDATE parcel_categories SET base_price = ?, description = ? WHERE id = ?");
        $stmt->execute([$base_price, $description, $category_id]);
        $_SESSION['success'] = "Category pricing updated successfully";
    }
    
    if (isset($_POST['add_pricing_rule'])) {
        $category_id = intval($_POST['category_id']);
        $size_range = $functions->sanitize($_POST['size_range']);
        $weight_range = $functions->sanitize($_POST['weight_range']);
        $distance_range = $functions->sanitize($_POST['distance_range']);
        $price = floatval($_POST['price']);
        
        $stmt = $conn->prepare("INSERT INTO pricing_config (category_id, size_range, weight_range, distance_range, price, created_by) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$category_id, $size_range, $weight_range, $distance_range, $price, $_SESSION['user_id']]);
        $_SESSION['success'] = "Pricing rule added successfully";
    }
    
    if (isset($_POST['delete_rule'])) {
        $rule_id = intval($_POST['rule_id']);
        $stmt = $conn->prepare("DELETE FROM pricing_config WHERE id = ?");
        $stmt->execute([$rule_id]);
        $_SESSION['success'] = "Pricing rule deleted successfully";
    }
    
    header('Location: pricing.php');
    exit;
}

// Get categories and pricing rules
$categories = $conn->query("SELECT * FROM parcel_categories WHERE status = 'active'")->fetchAll(PDO::FETCH_ASSOC);
$pricing_rules = $conn->query("
    SELECT pc.*, cat.name as category_name 
    FROM pricing_config pc 
    JOIN parcel_categories cat ON pc.category_id = cat.id 
    ORDER BY cat.name, pc.id
")->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Pricing Management - RwenzoriGo";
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
                <h1>Pricing Management</h1>
                <p>Configure delivery pricing and categories</p>
            </div>

            <!-- Category Pricing -->
            <div class="admin-card" data-aos="fade-up">
                <div class="card-header">
                    <h3>Service Categories & Base Pricing</h3>
                </div>
                <div class="card-body">
                    <div class="categories-grid">
                        <?php foreach ($categories as $category): ?>
                            <div class="category-card">
                                <form method="POST" class="pricing-form">
                                    <input type="hidden" name="update_category">
                                    <input type="hidden" name="category_id" value="<?php echo $category['id']; ?>">
                                    
                                    <div class="category-header">
                                        <h4><?php echo $category['name']; ?></h4>
                                        <span class="base-price">$<?php echo number_format($category['base_price'], 2); ?></span>
                                    </div>
                                    
                                    <div class="category-description">
                                        <textarea name="description" class="form-control" rows="3" placeholder="Category description..."><?php echo $category['description']; ?></textarea>
                                    </div>
                                    
                                    <div class="price-input-group">
                                        <label>Base Price ($):</label>
                                        <input type="number" name="base_price" class="form-control" step="0.01" min="0" value="<?php echo $category['base_price']; ?>" required>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary btn-sm">Update Pricing</button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Pricing Rules -->
            <div class="admin-card" data-aos="fade-up" data-aos-delay="100">
                <div class="card-header">
                    <h3>Advanced Pricing Rules</h3>
                    <button class="btn btn-primary" onclick="openAddRuleModal()">
                        <i class="fas fa-plus"></i> Add Pricing Rule
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Size Range</th>
                                    <th>Weight Range</th>
                                    <th>Distance Range</th>
                                    <th>Price</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pricing_rules as $rule): ?>
                                    <tr>
                                        <td><?php echo $rule['category_name']; ?></td>
                                        <td><?php echo $rule['size_range'] ?: 'Any'; ?></td>
                                        <td><?php echo $rule['weight_range'] ?: 'Any'; ?></td>
                                        <td><?php echo $rule['distance_range'] ?: 'Any'; ?></td>
                                        <td>
                                            <span class="price">$<?php echo number_format($rule['price'], 2); ?></span>
                                        </td>
                                        <td>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="delete_rule">
                                                <input type="hidden" name="rule_id" value="<?php echo $rule['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this pricing rule?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Price Calculator Preview -->
            <div class="admin-card" data-aos="fade-up" data-aos-delay="200">
                <div class="card-header">
                    <h3>Price Calculator Preview</h3>
                </div>
                <div class="card-body">
                    <div class="calculator-preview">
                        <div class="calculator-form">
                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Category</label>
                                    <select id="previewCategory" class="form-control">
                                        <?php foreach ($categories as $category): ?>
                                            <option value="<?php echo $category['id']; ?>"><?php echo $category['name']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Weight (kg)</label>
                                    <input type="number" id="previewWeight" class="form-control" value="1" step="0.1" min="0.1">
                                </div>
                                <div class="form-group">
                                    <label>Distance (km)</label>
                                    <input type="number" id="previewDistance" class="form-control" value="5" step="0.1" min="1">
                                </div>
                                <div class="form-group">
                                    <label>Size</label>
                                    <select id="previewSize" class="form-control">
                                        <option value="small">Small</option>
                                        <option value="medium">Medium</option>
                                        <option value="large">Large</option>
                                    </select>
                                </div>
                            </div>
                            <button onclick="calculatePreviewPrice()" class="btn btn-outline">Calculate Price</button>
                            
                            <div class="price-result" id="priceResult">
                                <h4>Calculated Price: <span id="calculatedPrice">$0.00</span></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Rule Modal -->
    <div class="modal" id="addRuleModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add Pricing Rule</h3>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <form id="addRuleForm" method="POST">
                    <input type="hidden" name="add_pricing_rule">
                    
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" class="form-control" required>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>"><?php echo $category['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Size Range</label>
                            <select name="size_range" class="form-control">
                                <option value="">Any Size</option>
                                <option value="small">Small</option>
                                <option value="medium">Medium</option>
                                <option value="large">Large</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Weight Range (kg)</label>
                            <input type="text" name="weight_range" class="form-control" placeholder="e.g., 1-5 or 5+">
                        </div>
                        
                        <div class="form-group">
                            <label>Distance Range (km)</label>
                            <input type="text" name="distance_range" class="form-control" placeholder="e.g., 0-5 or 10-20">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Price ($)</label>
                        <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Pricing Rule</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        function openAddRuleModal() {
            document.getElementById('addRuleModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('addRuleModal').style.display = 'none';
        }

        function calculatePreviewPrice() {
            const categoryId = document.getElementById('previewCategory').value;
            const weight = parseFloat(document.getElementById('previewWeight').value) || 0;
            const distance = parseFloat(document.getElementById('previewDistance').value) || 0;
            const size = document.getElementById('previewSize').value;

            // Simple calculation logic (same as in main system)
            const basePrices = {
                '1': 5.00, '2': 8.00, '3': 15.00, '4': 25.00, '5': 20.00, '6': 12.00
            };
            
            const basePrice = basePrices[categoryId] || 0;
            const weightCharge = weight * 0.5;
            const distanceCharge = distance * 0.3;
            const sizeMultiplier = { small: 1, medium: 1.2, large: 1.5 }[size] || 1;

            const subtotal = basePrice + weightCharge + distanceCharge;
            const total = subtotal * sizeMultiplier;

            document.getElementById('calculatedPrice').textContent = '$' + total.toFixed(2);
            document.getElementById('priceResult').style.display = 'block';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('addRuleModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        document.querySelector('.close').onclick = closeModal;

        // Initialize price calculation
        calculatePreviewPrice();
    </script>
</body>
</html>

<style>
.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.category-card {
    background: var(--light);
    padding: 1.5rem;
    border-radius: var(--radius-lg);
    border: 1px solid var(--gray-light);
}

.category-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.category-header h4 {
    margin: 0;
    color: var(--primary);
}

.base-price {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--success);
}

.category-description {
    margin-bottom: 1rem;
}

.price-input-group {
    margin-bottom: 1rem;
}

.price-input-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: var(--dark);
}

.calculator-preview {
    max-width: 600px;
    margin: 0 auto;
}

.calculator-form {
    background: var(--light);
    padding: 2rem;
    border-radius: var(--radius-lg);
}

.price-result {
    margin-top: 1.5rem;
    padding: 1rem;
    background: white;
    border-radius: var(--radius);
    border-left: 4px solid var(--primary);
    display: none;
}

.price-result h4 {
    margin: 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

#calculatedPrice {
    color: var(--success);
    font-size: 1.5rem;
}

.price {
    font-weight: 600;
    color: var(--success);
}

@media (max-width: 768px) {
    .categories-grid {
        grid-template-columns: 1fr;
    }
    
    .category-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .calculator-form {
        padding: 1rem;
    }
}
</style>