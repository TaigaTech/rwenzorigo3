<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

$auth->requirePermission('user');

$user_id = $_SESSION['user_id'];
$db = new Database();
$conn = $db->connect();

// Get parcel categories
$stmt = $conn->query("SELECT * FROM parcel_categories WHERE status = 'active'");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Create New Order - RwenzoriGo";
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
                <h1>Create New Delivery Order</h1>
                <p>Fill in the details below to schedule a delivery</p>
            </div>

            <div class="order-form-container" data-aos="fade-up">
                <form id="createOrderForm" action="../api/order-create.php" method="POST">
                    <!-- Sender Information -->
                    <div class="form-section">
                        <h3><i class="fas fa-user"></i> Sender Information</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Your Name</label>
                                <input type="text" class="form-control" value="<?php echo $_SESSION['user_name']; ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Your Phone</label>
                                <input type="tel" class="form-control" name="sender_phone" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Pickup Address</label>
                            <textarea class="form-control" name="pickup_address" rows="3" required placeholder="Enter complete pickup address including landmarks"></textarea>
                        </div>
                    </div>

                    <!-- Recipient Information -->
                    <div class="form-section">
                        <h3><i class="fas fa-user-friends"></i> Recipient Information</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Recipient Name</label>
                                <input type="text" class="form-control" name="recipient_name" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Recipient Phone</label>
                                <input type="tel" class="form-control" name="recipient_phone" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Delivery Address</label>
                            <textarea class="form-control" name="delivery_address" rows="3" required placeholder="Enter complete delivery address including landmarks"></textarea>
                        </div>
                    </div>

                    <!-- Parcel Details -->
                    <div class="form-section">
                        <h3><i class="fas fa-box"></i> Parcel Details</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Parcel Category</label>
                                <select class="form-control" name="category_id" id="categorySelect" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>" data-baseprice="<?php echo $category['base_price']; ?>">
                                            <?php echo $category['name']; ?> - $<?php echo $category['base_price']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Parcel Weight (kg)</label>
                                <input type="number" class="form-control" name="parcel_weight" id="weightInput" step="0.1" min="0.1" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Distance (km)</label>
                                <input type="number" class="form-control" name="distance" id="distanceInput" step="0.1" min="1" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Parcel Size</label>
                                <select class="form-control" name="parcel_size" required>
                                    <option value="">Select Size</option>
                                    <option value="small">Small (up to 30cm)</option>
                                    <option value="medium">Medium (30-60cm)</option>
                                    <option value="large">Large (60cm+)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Special Instructions</label>
                            <textarea class="form-control" name="special_instructions" rows="2" placeholder="Any special handling instructions?"></textarea>
                        </div>
                    </div>

                    <!-- Price Calculation -->
                    <div class="form-section price-section">
                        <h3><i class="fas fa-calculator"></i> Price Calculation</h3>
                        <div class="price-display">
                            <div class="price-breakdown">
                                <div class="price-item">
                                    <span>Base Price:</span>
                                    <span id="basePrice">$0.00</span>
                                </div>
                                <div class="price-item">
                                    <span>Weight Charge:</span>
                                    <span id="weightCharge">$0.00</span>
                                </div>
                                <div class="price-item">
                                    <span>Distance Charge:</span>
                                    <span id="distanceCharge">$0.00</span>
                                </div>
                                <div class="price-item">
                                    <span>Size Multiplier:</span>
                                    <span id="sizeMultiplier">x1.0</span>
                                </div>
                                <div class="price-item total">
                                    <span><strong>Total Price:</strong></span>
                                    <span id="totalPrice"><strong>$0.00</strong></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="form-section">
                        <h3><i class="fas fa-credit-card"></i> Payment Method</h3>
                        <div class="payment-options">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="cod" checked>
                                <div class="payment-card">
                                    <i class="fas fa-money-bill-wave"></i>
                                    <span>Cash on Delivery</span>
                                    <small>Pay when package is delivered</small>
                                </div>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="pesapal">
                                <div class="payment-card">
                                    <i class="fas fa-mobile-alt"></i>
                                    <span>Pesapal</span>
                                    <small>Mobile Money & Cards</small>
                                </div>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="ussd">
                                <div class="payment-card">
                                    <i class="fas fa-qrcode"></i>
                                    <span>USSD Payment</span>
                                    <small>Dial *185# to pay</small>
                                </div>
                            </label>
                        </div>
                        
                        <!-- USSD Instructions (Hidden by default) -->
                        <div id="ussdInstructions" class="ussd-instructions" style="display: none;">
                            <h4>USSD Payment Instructions:</h4>
                            <div class="ussd-code">
                                <code id="ussdCode">*185*1*1*0*0#</code>
                                <button type="button" class="btn btn-sm btn-outline" onclick="copyUSSDCode()">Copy</button>
                            </div>
                            <ol>
                                <li>Dial the USSD code above</li>
                                <li>Follow the prompts to complete payment</li>
                                <li>You will receive a confirmation message</li>
                                <li>Return here and click "Create Order"</li>
                            </ol>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" onclick="calculatePrice()">Calculate Price</button>
                        <button type="submit" class="btn btn-primary" id="submitButton">Create Order</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        function calculatePrice() {
            const categorySelect = document.getElementById('categorySelect');
            const weightInput = document.getElementById('weightInput');
            const distanceInput = document.getElementById('distanceInput');
            const sizeSelect = document.querySelector('select[name="parcel_size"]');
            
            const basePrice = parseFloat(categorySelect.options[categorySelect.selectedIndex]?.getAttribute('data-baseprice')) || 0;
            const weight = parseFloat(weightInput.value) || 0;
            const distance = parseFloat(distanceInput.value) || 0;
            const size = sizeSelect.value;
            
            // Calculate additional charges
            const weightCharge = weight * 0.5;
            const distanceCharge = distance * 0.3;
            const sizeMultiplier = { small: 1, medium: 1.2, large: 1.5 }[size] || 1;

            const subtotal = basePrice + weightCharge + distanceCharge;
            const total = subtotal * sizeMultiplier;

            // Update display
            document.getElementById('basePrice').textContent = `$${basePrice.toFixed(2)}`;
            document.getElementById('weightCharge').textContent = `$${weightCharge.toFixed(2)}`;
            document.getElementById('distanceCharge').textContent = `$${distanceCharge.toFixed(2)}`;
            document.getElementById('sizeMultiplier').textContent = `x${sizeMultiplier}`;
            document.getElementById('totalPrice').innerHTML = `<strong>$${total.toFixed(2)}</strong>`;
            
            // Update USSD code
            updateUSSDCode(total);
        }

        function updateUSSDCode(amount) {
            const ussdCode = `*185*1*1*${amount}*${Date.now()}#`;
            document.getElementById('ussdCode').textContent = ussdCode;
        }

        function copyUSSDCode() {
            const ussdCode = document.getElementById('ussdCode').textContent;
            navigator.clipboard.writeText(ussdCode).then(() => {
                alert('USSD code copied to clipboard!');
            });
        }

        // Auto-calculate when inputs change
        document.getElementById('categorySelect').addEventListener('change', calculatePrice);
        document.getElementById('weightInput').addEventListener('input', calculatePrice);
        document.getElementById('distanceInput').addEventListener('input', calculatePrice);
        document.querySelector('select[name="parcel_size"]').addEventListener('change', calculatePrice);

        // Show/hide USSD instructions
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const ussdInstructions = document.getElementById('ussdInstructions');
                if (this.value === 'ussd') {
                    ussdInstructions.style.display = 'block';
                } else {
                    ussdInstructions.style.display = 'none';
                }
            });
        });

        // Form submission with payment processing
        document.getElementById('createOrderForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitButton = document.getElementById('submitButton');
            const originalText = submitButton.innerHTML;
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
            
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            submitButton.disabled = true;

            try {
                const formData = new FormData(this);
                
                // First create the order
                const createResponse = await fetch('../api/order-create.php', {
                    method: 'POST',
                    body: formData
                });
                
                const createResult = await createResponse.json();
                
                if (createResult.success) {
                    if (paymentMethod === 'pesapal') {
                        // Redirect to Pesapal
                        window.location.href = createResult.redirect_url;
                    } else if (paymentMethod === 'ussd') {
                        // Show USSD instructions and wait for payment
                        alert('Order created! Please complete USSD payment and your order will be confirmed.');
                        window.location.href = 'orders.php';
                    } else {
                        // COD - order created successfully
                        alert('Order created successfully with Cash on Delivery!');
                        window.location.href = 'orders.php';
                    }
                } else {
                    throw new Error(createResult.message);
                }
            } catch (error) {
                alert('Error: ' + error.message);
                submitButton.innerHTML = originalText;
                submitButton.disabled = false;
            }
        });

        // Initial calculation
        calculatePrice();
    </script>
</body>
</html>

<style>
.ussd-instructions {
    background: var(--light);
    padding: 1.5rem;
    border-radius: var(--radius);
    margin-top: 1rem;
    border-left: 4px solid var(--primary);
}

.ussd-instructions h4 {
    margin-bottom: 1rem;
    color: var(--primary);
}

.ussd-code {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
    padding: 1rem;
    background: white;
    border-radius: var(--radius);
    border: 1px solid var(--gray-light);
}

.ussd-code code {
    flex: 1;
    font-family: 'Courier New', monospace;
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--primary);
}

.ussd-instructions ol {
    margin: 0;
    padding-left: 1.5rem;
}

.ussd-instructions li {
    margin-bottom: 0.5rem;
    line-height: 1.5;
}

.payment-card small {
    display: block;
    margin-top: 0.5rem;
    font-size: 0.8rem;
    color: var(--gray);
    font-weight: normal;
}

@media (max-width: 768px) {
    .ussd-code {
        flex-direction: column;
        align-items: stretch;
        gap: 0.5rem;
    }
}
</style>