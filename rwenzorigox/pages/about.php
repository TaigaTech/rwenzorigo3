<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$page_title = "About Us - RwenzoriGo";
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
            <h1 data-aos="fade-up">About RwenzoriGo</h1>
            <p data-aos="fade-up" data-aos-delay="100">Your trusted delivery partner in Uganda</p>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="about-section">
        <div class="container">
            <div class="about-grid">
                <div class="about-content" data-aos="fade-right">
                    <h2>Our Mission</h2>
                    <p>To provide fast, reliable, and affordable delivery services that connect businesses and individuals across Uganda. We strive to make parcel delivery seamless and accessible to everyone.</p>
                    
                    <h2>Our Vision</h2>
                    <p>To become Uganda's leading delivery service platform, known for innovation, reliability, and exceptional customer service.</p>
                    
                    <div class="stats-grid">
                        <div class="stat">
                            <h3>10,000+</h3>
                            <p>Deliveries Completed</p>
                        </div>
                        <div class="stat">
                            <h3>500+</h3>
                            <p>Active Couriers</p>
                        </div>
                        <div class="stat">
                            <h3>50+</h3>
                            <p>Cities Covered</p>
                        </div>
                    </div>
                </div>
                
                <div class="about-image" data-aos="fade-left">
                    <img src="../assets/images/illustrations/about-illustration.svg" alt="About RwenzoriGo">
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <h2 data-aos="fade-up">Our Values</h2>
            <div class="values-grid">
                <div class="value-card" data-aos="zoom-in">
                    <i class="fas fa-bolt"></i>
                    <h3>Speed</h3>
                    <p>We prioritize fast and efficient delivery to ensure your packages reach their destination on time.</p>
                </div>
                <div class="value-card" data-aos="zoom-in" data-aos-delay="100">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Reliability</h3>
                    <p>Your trust is our priority. We ensure safe and secure handling of all your deliveries.</p>
                </div>
                <div class="value-card" data-aos="zoom-in" data-aos-delay="200">
                    <i class="fas fa-users"></i>
                    <h3>Customer First</h3>
                    <p>We put our customers at the center of everything we do, providing exceptional service.</p>
                </div>
                <div class="value-card" data-aos="zoom-in" data-aos-delay="300">
                    <i class="fas fa-lightbulb"></i>
                    <h3>Innovation</h3>
                    <p>We continuously improve our services through technology and innovative solutions.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <h2 data-aos="fade-up">Meet Our Team</h2>
            <div class="team-grid">
                <div class="team-member" data-aos="fade-up">
                    <div class="member-photo">
                        <img src="../assets/images/team/ceo.jpg" alt="CEO">
                    </div>
                    <h3>David Kato</h3>
                    <p class="position">Chief Executive Officer</p>
                    <p class="bio">With over 10 years in logistics and technology, David leads our vision for revolutionizing delivery services in Uganda.</p>
                </div>
                
                <div class="team-member" data-aos="fade-up" data-aos-delay="100">
                    <div class="member-photo">
                        <img src="../assets/images/team/cto.jpg" alt="CTO">
                    </div>
                    <h3>Sarah Nalwoga</h3>
                    <p class="position">Chief Technology Officer</p>
                    <p class="bio">Sarah drives our technological innovation, ensuring our platform remains cutting-edge and user-friendly.</p>
                </div>
                
                <div class="team-member" data-aos="fade-up" data-aos-delay="200">
                    <div class="member-photo">
                        <img src="../assets/images/team/coo.jpg" alt="COO">
                    </div>
                    <h3>Michael Ssemakula</h3>
                    <p class="position">Chief Operations Officer</p>
                    <p class="bio">Michael oversees our daily operations, ensuring smooth and efficient delivery services across the country.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content" data-aos="zoom-in">
                <h2>Ready to Get Started?</h2>
                <p>Join thousands of satisfied customers who trust RwenzoriGo for their delivery needs</p>
                <div class="cta-buttons">
                    <a href="../user/create-order.php" class="btn btn-primary">Send a Package</a>
                    <a href="../pages/contact.php" class="btn btn-outline">Contact Us</a>
                </div>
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
.page-hero {
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: white;
    padding: 120px 0 80px;
    text-align: center;
}

.page-hero h1 {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.about-section {
    padding: 80px 0;
}

.about-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
}

.about-content h2 {
    color: var(--primary);
    margin-bottom: 1rem;
}

.about-content p {
    margin-bottom: 2rem;
    font-size: 1.1rem;
    line-height: 1.7;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
    margin-top: 3rem;
}

.stat {
    text-align: center;
}

.stat h3 {
    font-size: 2.5rem;
    color: var(--primary);
    margin-bottom: 0.5rem;
}

.about-image img {
    width: 100%;
    max-width: 500px;
    height: auto;
}

.values-section {
    padding: 80px 0;
    background: var(--light);
}

.values-section h2 {
    text-align: center;
    margin-bottom: 3rem;
}

.values-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.value-card {
    background: white;
    padding: 2rem;
    border-radius: var(--radius-lg);
    text-align: center;
    box-shadow: var(--shadow);
    transition: transform 0.3s ease;
}

.value-card:hover {
    transform: translateY(-5px);
}

.value-card i {
    font-size: 3rem;
    margin-bottom: 1rem;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.team-section {
    padding: 80px 0;
}

.team-section h2 {
    text-align: center;
    margin-bottom: 3rem;
}

.team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.team-member {
    background: white;
    padding: 2rem;
    border-radius: var(--radius-lg);
    text-align: center;
    box-shadow: var(--shadow);
}

.member-photo {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    margin: 0 auto 1.5rem;
    overflow: hidden;
    border: 4px solid var(--primary);
}

.member-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.team-member h3 {
    margin-bottom: 0.5rem;
}

.position {
    color: var(--primary);
    font-weight: 600;
    margin-bottom: 1rem;
}

.bio {
    color: var(--gray);
    line-height: 1.6;
}

@media (max-width: 768px) {
    .about-grid {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .page-hero h1 {
        font-size: 2.5rem;
    }
}
</style>