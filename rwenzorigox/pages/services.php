<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$page_title = "Our Services - RwenzoriGo";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="page-hero">
        <div class="container">
            <h1 data-aos="fade-up">Our Services</h1>
            <p data-aos="fade-up" data-aos-delay="100">Comprehensive delivery solutions for all your needs</p>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="services-section">
        <div class="container">
            <div class="services-grid">
                <div class="service-card" data-aos="fade-up">
                    <div class="service-icon">
                        <i class="fas fa-file-contract"></i>
                    </div>
                    <h3>Document Delivery</h3>
                    <p>Secure and fast delivery of important documents, contracts, certificates, and letters.</p>
                    <ul>
                        <li>Same-day delivery available</li>
                        <li>Secure handling</li>
                        <li>Real-time tracking</li>
                    </ul>
                    <div class="service-price">
                        <span>Starting from $5</span>
                    </div>
                </div>

                <div class="service-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <h3>Package Delivery</h3>
                    <p>Reliable delivery of packages, parcels, and small to medium-sized items.</p>
                    <ul>
                        <li>Various size options</li>
                        <li>Insurance available</li>
                        <li>Flexible scheduling</li>
                    </ul>
                    <div class="service-price">
                        <span>Starting from $8</span>
                    </div>
                </div>

                <div class="service-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-icon">
                        <i class="fas fa-gift"></i>
                    </div>
                    <h3>Express Delivery</h3>
                    <p>Urgent deliveries with guaranteed timeframes for time-sensitive items.</p>
                    <ul>
                        <li>2-hour delivery option</li>
                        <li>Priority handling</li>
                        <li>Guaranteed delivery</li>
                    </ul>
                    <div class="service-price">
                        <span>Starting from $15</span>
                    </div>
                </div>

                <div class="service-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>Food & Perishables</h3>
                    <p>Specialized delivery for food items, groceries, and temperature-sensitive goods.</p>
                    <ul>
                        <li>Temperature control</li>
                        <li>Quick delivery</li>
                        <li>Special handling</li>
                    </ul>
                    <div class="service-price">
                        <span>Starting from $12</span>
                    </div>
                </div>

                <div class="service-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="service-icon">
                        <i class="fas fa-fragile"></i>
                    </div>
                    <h3>Fragile Items</h3>
                    <p>Careful handling of fragile items like electronics, glassware, and sensitive equipment.</p>
                    <ul>
                        <li>Extra padding</li>
                        <li>Careful handling</li>
                        <li>Insurance included</li>
                    </ul>
                    <div class="service-price">
                        <span>Starting from $20</span>
                    </div>
                </div>

                <div class="service-card" data-aos="fade-up" data-aos-delay="500">
                    <div class="service-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3>Corporate Services</h3>
                    <p>Dedicated delivery solutions for businesses with bulk and regular delivery needs.</p>
                    <ul>
                        <li>Bulk discounts</li>
                        <li>Dedicated account manager</li>
                        <li>Custom solutions</li>
                    </ul>
                    <div class="service-price">
                        <span>Custom pricing</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing-section">
        <div class="container">
            <h2 data-aos="fade-up">Transparent Pricing</h2>
            <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">No hidden fees, no surprises</p>

            <div class="pricing-grid">
                <div class="pricing-card" data-aos="fade-up">
                    <div class="pricing-header">
                        <h3>Standard</h3>
                        <div class="price">$5 - $15</div>
                        <p>Perfect for regular deliveries</p>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> 24-48 hour delivery</li>
                        <li><i class="fas fa-check"></i> Real-time tracking</li>
                        <li><i class="fas fa-check"></i> Basic insurance</li>
                        <li><i class="fas fa-check"></i> Email notifications</li>
                        <li><i class="fas fa-times"></i> Priority support</li>
                    </ul>
                    <a href="../user/create-order.php" class="btn btn-outline btn-block">Get Started</a>
                </div>

                <div class="pricing-card featured" data-aos="fade-up" data-aos-delay="100">
                    <div class="pricing-header">
                        <div class="popular-badge">Most Popular</div>
                        <h3>Express</h3>
                        <div class="price">$15 - $30</div>
                        <p>For time-sensitive items</p>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Same-day delivery</li>
                        <li><i class="fas fa-check"></i> Real-time tracking</li>
                        <li><i class="fas fa-check"></i> Enhanced insurance</li>
                        <li><i class="fas fa-check"></i> SMS & Email alerts</li>
                        <li><i class="fas fa-check"></i> Priority support</li>
                    </ul>
                    <a href="../user/create-order.php" class="btn btn-primary btn-block">Get Started</a>
                </div>

                <div class="pricing-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="pricing-header">
                        <h3>Enterprise</h3>
                        <div class="price">Custom</div>
                        <p>For business needs</p>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Custom delivery solutions</li>
                        <li><i class="fas fa-check"></i> Dedicated account manager</li>
                        <li><i class="fas fa-check"></i> Bulk discounts</li>
                        <li><i class="fas fa-check"></i> API integration</li>
                        <li><i class="fas fa-check"></i> 24/7 premium support</li>
                    </ul>
                    <a href="../pages/contact.php" class="btn btn-outline btn-block">Contact Sales</a>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="how-it-works">
        <div class="container">
            <h2 data-aos="fade-up">How It Works</h2>
            <div class="steps">
                <div class="step" data-aos="fade-right">
                    <div class="step-number">1</div>
                    <h3>Create Order</h3>
                    <p>Fill in package details and delivery addresses through our easy-to-use platform.</p>
                </div>
                <div class="step" data-aos="fade-right" data-aos-delay="100">
                    <div class="step-number">2</div>
                    <h3>Get Instant Quote</h3>
                    <p>Receive immediate pricing based on package size, weight, and distance.</p>
                </div>
                <div class="step" data-aos="fade-right" data-aos-delay="200">
                    <div class="step-number">3</div>
                    <h3>Choose Payment</h3>
                    <p>Select from multiple payment options including Pesapal, Cash on Delivery, or USSD.</p>
                </div>
                <div class="step" data-aos="fade-right" data-aos-delay="300">
                    <div class="step-number">4</div>
                    <h3>Track Delivery</h3>
                    <p>Monitor your package in real-time from pickup to delivery.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content" data-aos="zoom-in">
                <h2>Ready to Send Your Package?</h2>
                <p>Experience fast, reliable delivery with RwenzoriGo</p>
                <a href="../user/create-order.php" class="btn btn-primary">Create Your First Order</a>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>
</html>

<style>
.services-section {
    padding: 80px 0;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
}

.service-card {
    background: white;
    padding: 2rem;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    transition: transform 0.3s ease;
    border: 1px solid var(--gray-light);
}

.service-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.service-icon {
    width: 80px;
    height: 80px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.5rem;
}

.service-icon i {
    font-size: 2rem;
    color: white;
}

.service-card h3 {
    margin-bottom: 1rem;
    color: var(--dark);
}

.service-card p {
    color: var(--gray);
    margin-bottom: 1.5rem;
    line-height: 1.6;
}

.service-card ul {
    list-style: none;
    margin-bottom: 2rem;
}

.service-card ul li {
    padding: 0.5rem 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.service-card ul li i {
    color: var(--success);
}

.service-price {
    border-top: 1px solid var(--gray-light);
    padding-top: 1rem;
    text-align: center;
}

.service-price span {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--primary);
}

.pricing-section {
    padding: 80px 0;
    background: var(--light);
}

.section-subtitle {
    text-align: center;
    font-size: 1.2rem;
    color: var(--gray);
    margin-bottom: 3rem;
}

.pricing-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.pricing-card {
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    padding: 2rem;
    text-align: center;
    position: relative;
    transition: transform 0.3s ease;
}

.pricing-card:hover {
    transform: translateY(-5px);
}

.pricing-card.featured {
    border: 2px solid var(--primary);
    transform: scale(1.05);
}

.pricing-card.featured:hover {
    transform: scale(1.05) translateY(-5px);
}

.popular-badge {
    position: absolute;
    top: -10px;
    left: 50%;
    transform: translateX(-50%);
    background: var(--gradient-primary);
    color: white;
    padding: 0.5rem 1.5rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.pricing-header {
    margin-bottom: 2rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid var(--gray-light);
}

.pricing-header h3 {
    margin-bottom: 1rem;
    color: var(--dark);
}

.price {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 0.5rem;
}

.pricing-features {
    list-style: none;
    margin-bottom: 2rem;
}

.pricing-features li {
    padding: 0.75rem 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.pricing-features li i.fa-check {
    color: var(--success);
}

.pricing-features li i.fa-times {
    color: var(--gray);
}

.btn-block {
    width: 100%;
    justify-content: center;
}

@media (max-width: 768px) {
    .services-grid {
        grid-template-columns: 1fr;
    }
    
    .pricing-grid {
        grid-template-columns: 1fr;
    }
    
    .pricing-card.featured {
        transform: none;
    }
    
    .pricing-card.featured:hover {
        transform: translateY(-5px);
    }
}
</style>