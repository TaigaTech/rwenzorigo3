<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = "RwenzoriGo - Fast & Reliable Delivery Services";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="manifest" href="manifest.json">
</head>
<body>
    <!-- Header -->
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content" data-aos="fade-up">
                <h1>Fast, Reliable Delivery Across Uganda</h1>
                <p>Send parcels, packages, and goods anywhere in the country with our trusted delivery network. Quick, secure, and affordable.</p>
                <div class="hero-buttons">
                    <a href="user/create-order.php" class="btn btn-primary">Send a Package</a>
                    <a href="courier/register.php" class="btn btn-secondary">Become a Courier</a>
                </div>
            </div>
            <div class="hero-image" data-aos="fade-left">
                <img src="assets/images/hero-delivery.svg" alt="Delivery Service">
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2 data-aos="fade-up">Why Choose RwenzoriGo?</h2>
            <div class="features-grid">
                <div class="feature-card" data-aos="zoom-in">
                    <i class="fas fa-bolt"></i>
                    <h3>Fast Delivery</h3>
                    <p>Same-day and next-day delivery options available</p>
                </div>
                <div class="feature-card" data-aos="zoom-in" data-aos-delay="100">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Secure & Safe</h3>
                    <p>Your packages are insured and tracked in real-time</p>
                </div>
                <div class="feature-card" data-aos="zoom-in" data-aos-delay="200">
                    <i class="fas fa-money-bill-wave"></i>
                    <h3>Affordable Pricing</h3>
                    <p>Competitive prices with no hidden charges</p>
                </div>
                <div class="feature-card" data-aos="zoom-in" data-aos-delay="300">
                    <i class="fas fa-headset"></i>
                    <h3>24/7 Support</h3>
                    <p>Round-the-clock customer service support</p>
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
                    <p>Fill in package details and delivery addresses</p>
                </div>
                <div class="step" data-aos="fade-right" data-aos-delay="100">
                    <div class="step-number">2</div>
                    <h3>Get Price Quote</h3>
                    <p>Instant price calculation based on size and distance</p>
                </div>
                <div class="step" data-aos="fade-right" data-aos-delay="200">
                    <div class="step-number">3</div>
                    <h3>Make Payment</h3>
                    <p>Pay via Pesapal, Cash on Delivery, or USSD</p>
                </div>
                <div class="step" data-aos="fade-right" data-aos-delay="300">
                    <div class="step-number">4</div>
                    <h3>Track Delivery</h3>
                    <p>Real-time tracking and status updates</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content" data-aos="zoom-in">
                <h2>Ready to Send Your Package?</h2>
                <p>Join thousands of satisfied customers who trust RwenzoriGo for their delivery needs</p>
                <a href="user/create-order.php" class="btn btn-primary">Get Started Now</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>
</html>