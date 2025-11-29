<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$page_title = "Privacy Policy - RwenzoriGo";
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
            <h1 data-aos="fade-up">Privacy Policy</h1>
            <p data-aos="fade-up" data-aos-delay="100">How we protect and use your information</p>
        </div>
    </section>

    <!-- Privacy Content -->
    <section class="privacy-section">
        <div class="container">
            <div class="privacy-content" data-aos="fade-up">
                <div class="last-updated">
                    <p><strong>Last Updated:</strong> <?php echo date('F j, Y'); ?></p>
                </div>

                <div class="privacy-article">
                    <h2>1. Information We Collect</h2>
                    <p>At RwenzoriGo, we collect information to provide better services to all our users. The types of information we collect include:</p>
                    
                    <h3>Personal Information</h3>
                    <ul>
                        <li><strong>Account Information:</strong> When you create an account, we collect your name, email address, phone number, and physical address.</li>
                        <li><strong>Profile Information:</strong> For couriers, we collect additional information including vehicle details, license information, and identification documents.</li>
                        <li><strong>Payment Information:</strong> We collect payment method details, but we do not store sensitive payment information like credit card numbers. Payments are processed through secure third-party providers.</li>
                    </ul>

                    <h3>Delivery Information</h3>
                    <ul>
                        <li><strong>Order Details:</strong> Information about your delivery orders including pickup and delivery addresses, package details, and recipient information.</li>
                        <li><strong>Location Data:</strong> We collect location information to facilitate deliveries and provide real-time tracking.</li>
                        <li><strong>Communication Data:</strong> Records of your communications with our customer service team and couriers.</li>
                    </ul>

                    <h2>2. How We Use Your Information</h2>
                    <p>We use the information we collect for the following purposes:</p>
                    
                    <h3>Service Delivery</h3>
                    <ul>
                        <li>To process and fulfill your delivery requests</li>
                        <li>To connect you with available couriers</li>
                        <li>To provide real-time order tracking</li>
                        <li>To process payments and payouts</li>
                    </ul>

                    <h3>Communication</h3>
                    <ul>
                        <li>To send order confirmations and status updates</li>
                        <li>To provide customer support</li>
                        <li>To send important service announcements</li>
                        <li>To send promotional communications (with your consent)</li>
                    </ul>

                    <h3>Improvement and Analytics</h3>
                    <ul>
                        <li>To improve our services and develop new features</li>
                        <li>To analyze usage patterns and optimize our platform</li>
                        <li>To ensure the security and integrity of our services</li>
                    </ul>

                    <h2>3. Information Sharing</h2>
                    <p>We do not sell your personal information to third parties. We may share your information in the following circumstances:</p>
                    
                    <h3>With Service Providers</h3>
                    <ul>
                        <li><strong>Couriers:</strong> We share necessary delivery information with assigned couriers to complete your deliveries.</li>
                        <li><strong>Payment Processors:</strong> We share payment information with secure payment providers like Pesapal.</li>
                        <li><strong>Cloud Services:</strong> We use trusted cloud providers to store and process data securely.</li>
                    </ul>

                    <h3>Legal Requirements</h3>
                    <ul>
                        <li>To comply with legal obligations and regulations</li>
                        <li>To respond to lawful requests from authorities</li>
                        <li>To protect our rights, privacy, safety, or property</li>
                    </ul>

                    <h2>4. Data Security</h2>
                    <p>We implement appropriate security measures to protect your personal information:</p>
                    
                    <ul>
                        <li><strong>Encryption:</strong> We use SSL encryption to protect data in transit</li>
                        <li><strong>Access Controls:</strong> Strict access controls limit who can access your data</li>
                        <li><strong>Secure Storage:</strong> Data is stored on secure servers with regular backups</li>
                        <li><strong>Regular Audits:</strong> We conduct regular security assessments and audits</li>
                    </ul>

                    <h2>5. Your Rights and Choices</h2>
                    <p>You have the following rights regarding your personal information:</p>
                    
                    <h3>Access and Correction</h3>
                    <ul>
                        <li>You can access and update your personal information through your account settings</li>
                        <li>You can request a copy of the personal information we hold about you</li>
                    </ul>

                    <h3>Data Deletion</h3>
                    <ul>
                        <li>You can request deletion of your personal information, subject to legal retention requirements</li>
                        <li>You can delete your account through the account settings page</li>
                    </ul>

                    <h3>Communication Preferences</h3>
                    <ul>
                        <li>You can opt-out of promotional communications at any time</li>
                        <li>You can manage notification preferences in your account settings</li>
                    </ul>

                    <h2>6. Data Retention</h2>
                    <p>We retain your personal information for as long as necessary to fulfill the purposes outlined in this policy, unless a longer retention period is required or permitted by law.</p>
                    
                    <ul>
                        <li><strong>Account Information:</strong> Retained while your account is active and for 3 years after deletion for legal and business purposes</li>
                        <li><strong>Transaction Data:</strong> Retained for 7 years for tax and accounting purposes</li>
                        <li><strong>Communication Records:</strong> Retained for 3 years for customer service and quality assurance</li>
                    </ul>

                    <h2>7. Cookies and Tracking</h2>
                    <p>We use cookies and similar tracking technologies to:</p>
                    
                    <ul>
                        <li>Remember your preferences and settings</li>
                        <li>Analyze how our services are used</li>
                        <li>Provide personalized content and advertisements</li>
                        <li>Improve the security of our services</li>
                    </ul>

                    <p>You can control cookies through your browser settings, but disabling cookies may affect your ability to use certain features of our services.</p>

                    <h2>8. International Data Transfers</h2>
                    <p>Your information may be transferred to and processed in countries other than your own. We ensure appropriate safeguards are in place to protect your information in accordance with this privacy policy.</p>

                    <h2>9. Children's Privacy</h2>
                    <p>Our services are not intended for children under 18 years of age. We do not knowingly collect personal information from children under 18. If you believe we have collected information from a child under 18, please contact us immediately.</p>

                    <h2>10. Changes to This Policy</h2>
                    <p>We may update this privacy policy from time to time. We will notify you of any changes by posting the new policy on this page and updating the "Last Updated" date. We encourage you to review this policy periodically.</p>

                    <h2>11. Contact Us</h2>
                    <p>If you have any questions about this privacy policy or our data practices, please contact us:</p>
                    
                    <div class="contact-info">
                        <p><strong>Email:</strong> privacy@rwenzorigox.com</p>
                        <p><strong>Phone:</strong> +256 700 000 000</p>
                        <p><strong>Address:</strong> Kampala, Uganda</p>
                    </div>

                    <div class="policy-note">
                        <p>By using our services, you acknowledge that you have read and understood this privacy policy.</p>
                    </div>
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
.privacy-section {
    padding: 80px 0;
}

.last-updated {
    background: var(--light);
    padding: 1rem 1.5rem;
    border-radius: var(--radius);
    margin-bottom: 2rem;
    border-left: 4px solid var(--primary);
}

.privacy-article {
    background: white;
    padding: 3rem;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
}

.privacy-article h2 {
    color: var(--primary);
    margin: 2.5rem 0 1rem 0;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--gray-light);
}

.privacy-article h2:first-child {
    margin-top: 0;
}

.privacy-article h3 {
    color: var(--dark);
    margin: 1.5rem 0 1rem 0;
    font-size: 1.25rem;
}

.privacy-article p {
    line-height: 1.7;
    margin-bottom: 1.5rem;
    color: var(--gray);
}

.privacy-article ul {
    margin-bottom: 1.5rem;
    padding-left: 2rem;
}

.privacy-article li {
    margin-bottom: 0.75rem;
    line-height: 1.6;
    color: var(--gray);
}

.privacy-article strong {
    color: var(--dark);
}

.contact-info {
    background: var(--light);
    padding: 1.5rem;
    border-radius: var(--radius);
    margin: 1.5rem 0;
}

.contact-info p {
    margin: 0.5rem 0;
}

.policy-note {
    background: #f0f9ff;
    padding: 1.5rem;
    border-radius: var(--radius);
    border-left: 4px solid var(--primary);
    margin-top: 2rem;
}

.policy-note p {
    margin: 0;
    font-style: italic;
    color: var(--primary);
}

@media (max-width: 768px) {
    .privacy-article {
        padding: 2rem;
    }
    
    .privacy-article h2 {
        font-size: 1.5rem;
    }
    
    .privacy-article h3 {
        font-size: 1.1rem;
    }
}
</style>