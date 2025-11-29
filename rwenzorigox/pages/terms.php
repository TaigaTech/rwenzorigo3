<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$page_title = "Terms of Service - RwenzoriGo";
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
            <h1 data-aos="fade-up">Terms of Service</h1>
            <p data-aos="fade-up" data-aos-delay="100">Rules and guidelines for using our platform</p>
        </div>
    </section>

    <!-- Terms Content -->
    <section class="terms-section">
        <div class="container">
            <div class="terms-content" data-aos="fade-up">
                <div class="last-updated">
                    <p><strong>Last Updated:</strong> <?php echo date('F j, Y'); ?></p>
                </div>

                <div class="terms-article">
                    <div class="acceptance-notice">
                        <h3>Important Notice</h3>
                        <p>By accessing or using the RwenzoriGo platform, you agree to be bound by these Terms of Service and our Privacy Policy. If you disagree with any part of these terms, you may not access our services.</p>
                    </div>

                    <h2>1. Definitions</h2>
                    <ul>
                        <li><strong>"Platform"</strong> refers to the RwenzoriGo website, mobile applications, and related services.</li>
                        <li><strong>"User"</strong> refers to any person who uses our platform to send packages.</li>
                        <li><strong>"Courier"</strong> refers to independent delivery partners who use our platform to provide delivery services.</li>
                        <li><strong>"Order"</strong> refers to a delivery request placed through our platform.</li>
                        <li><strong>"Service"</strong> refers to the delivery services provided through our platform.</li>
                    </ul>

                    <h2>2. Account Registration</h2>
                    <h3>Eligibility</h3>
                    <ul>
                        <li>You must be at least 18 years old to create an account</li>
                        <li>You must provide accurate and complete registration information</li>
                        <li>You are responsible for maintaining the confidentiality of your account credentials</li>
                        <li>You must notify us immediately of any unauthorized use of your account</li>
                    </ul>

                    <h3>Account Types</h3>
                    <ul>
                        <li><strong>User Accounts:</strong> For customers who want to send packages</li>
                        <li><strong>Courier Accounts:</strong> For independent delivery partners (subject to approval)</li>
                        <li><strong>Admin Accounts:</strong> For platform administrators</li>
                    </ul>

                    <h2>3. Service Description</h2>
                    <p>RwenzoriGo provides a platform that connects users with independent couriers for package delivery services. We are not a direct delivery service provider but facilitate connections between users and couriers.</p>

                    <h3>Service Scope</h3>
                    <ul>
                        <li>Same-day and scheduled delivery services</li>
                        <li>Package tracking and status updates</li>
                        <li>Payment processing services</li>
                        <li>Customer support and dispute resolution</li>
                    </ul>

                    <h3>Service Limitations</h3>
                    <ul>
                        <li>We do not handle hazardous materials or illegal items</li>
                        <li>We have size and weight restrictions for packages</li>
                        <li>Service availability may vary by location</li>
                        <li>We reserve the right to refuse service at our discretion</li>
                    </ul>

                    <h2>4. User Responsibilities</h2>
                    <h3>Package Requirements</h3>
                    <ul>
                        <li>Provide accurate package dimensions and weight</li>
                        <li>Ensure packages are properly packaged and sealed</li>
                        <li>Include complete and accurate pickup and delivery addresses</li>
                        <li>Provide recipient contact information</li>
                    </ul>

                    <h3>Prohibited Items</h3>
                    <p>Users may not send the following items through our service:</p>
                    <ul>
                        <li>Illegal substances or paraphernalia</li>
                        <li>Weapons, firearms, or ammunition</li>
                        <li>Hazardous materials or chemicals</li>
                        <li>Perishable goods without proper packaging</li>
                        <li>Live animals</li>
                        <li>Cash or monetary instruments</li>
                        <li>Pornographic material</li>
                        <li>Stolen property</li>
                    </ul>

                    <h2>5. Courier Responsibilities</h2>
                    <h3>Service Standards</h3>
                    <ul>
                        <li>Maintain professional conduct at all times</li>
                        <li>Handle packages with care and follow handling instructions</li>
                        <li>Provide accurate delivery time estimates</li>
                        <li>Update order status promptly</li>
                        <li>Maintain valid insurance and licenses as required</li>
                    </ul>

                    <h3>Independent Contractors</h3>
                    <p>Couriers are independent contractors, not employees of RwenzoriGo. Couriers are responsible for:</p>
                    <ul>
                        <li>Their own taxes and insurance</li>
                        <li>Vehicle maintenance and expenses</li>
                        <li>Compliance with local laws and regulations</li>
                        <li>Their own schedule and availability</li>
                    </ul>

                    <h2>6. Payments and Fees</h2>
                    <h3>Pricing</h3>
                    <ul>
                        <li>Prices are calculated based on package size, weight, distance, and delivery speed</li>
                        <li>All prices are in Ugandan Shillings (UGX) or US Dollars (USD)</li>
                        <li>Prices are subject to change without notice</li>
                        <li>Additional fees may apply for special handling or circumstances</li>
                    </ul>

                    <h3>Payment Methods</h3>
                    <ul>
                        <li>Pesapal (mobile money, credit/debit cards)</li>
                        <li>Cash on Delivery</li>
                        <li>USSD payments</li>
                        <li>Other approved payment methods</li>
                    </ul>

                    <h3>Courier Earnings</h3>
                    <ul>
                        <li>Couriers earn 70% of the delivery fee</li>
                        <li>Earnings are accumulated and available for weekly payout</li>
                        <li>Payouts are processed upon request</li>
                        <li>Minimum payout amount may apply</li>
                    </ul>

                    <h2>7. Cancellation and Refunds</h2>
                    <h3>Cancellation Policy</h3>
                    <ul>
                        <li>Users may cancel orders before courier acceptance without charge</li>
                        <li>Cancellations after courier acceptance may incur fees</li>
                        <li>Cancellations after pickup may result in full charge</li>
                        <li>Couriers may cancel orders with valid reasons</li>
                    </ul>

                    <h3>Refund Policy</h3>
                    <ul>
                        <li>Refunds are processed for undeliverable packages</li>
                        <li>Partial refunds may be issued for delayed deliveries</li>
                        <li>Refund requests must be submitted within 7 days of delivery</li>
                        <li>Refunds are processed to the original payment method</li>
                    </ul>

                    <h2>8. Liability and Insurance</h2>
                    <h3>Package Liability</h3>
                    <ul>
                        <li>Maximum liability for lost or damaged packages is the declared value or actual cost, whichever is lower</li>
                        <li>Users are responsible for proper packaging and declaring valuable items</li>
                        <li>Certain items may have limited liability coverage</li>
                    </ul>

                    <h3>Insurance</h3>
                    <ul>
                        <li>Basic insurance coverage is included for all packages</li>
                        <li>Additional insurance may be purchased for valuable items</li>
                        <li>Insurance claims must be filed within 14 days of incident</li>
                    </ul>

                    <h2>9. Intellectual Property</h2>
                    <p>All content on the RwenzoriGo platform, including logos, trademarks, and software, is the property of RwenzoriGo or its licensors. Users are granted a limited license to use the platform for its intended purposes.</p>

                    <h2>10. Termination</h2>
                    <p>We may terminate or suspend your account at any time for violation of these terms or for any other reason at our discretion. Users may terminate their accounts at any time through the account settings.</p>

                    <h2>11. Dispute Resolution</h2>
                    <h3>Informal Resolution</h3>
                    <p>We encourage users to contact us first to resolve any disputes informally through our customer support system.</p>

                    <h3>Formal Dispute Resolution</h3>
                    <p>Any disputes that cannot be resolved informally shall be resolved through binding arbitration in accordance with Ugandan law.</p>

                    <h2>12. Governing Law</h2>
                    <p>These Terms of Service shall be governed by and construed in accordance with the laws of the Republic of Uganda. Any legal actions shall be brought in the courts of Kampala, Uganda.</p>

                    <h2>13. Changes to Terms</h2>
                    <p>We reserve the right to modify these terms at any time. We will notify users of significant changes through email or platform notifications. Continued use of the platform after changes constitutes acceptance of the modified terms.</p>

                    <h2>14. Contact Information</h2>
                    <div class="contact-info">
                        <p><strong>RwenzoriGo Delivery Services</strong></p>
                        <p><strong>Email:</strong> legal@rwenzorigox.com</p>
                        <p><strong>Phone:</strong> +256 700 000 000</p>
                        <p><strong>Address:</strong> Kampala, Uganda</p>
                    </div>

                    <div class="acceptance-section">
                        <h3>Acceptance of Terms</h3>
                        <p>By creating an account or using our services, you acknowledge that you have read, understood, and agree to be bound by these Terms of Service.</p>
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
.terms-section {
    padding: 80px 0;
}

.acceptance-notice {
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    border-radius: var(--radius);
    padding: 1.5rem;
    margin-bottom: 2rem;
}

.acceptance-notice h3 {
    color: #856404;
    margin-bottom: 0.5rem;
}

.acceptance-notice p {
    color: #856404;
    margin: 0;
}

.terms-article {
    background: white;
    padding: 3rem;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
}

.terms-article h2 {
    color: var(--primary);
    margin: 2.5rem 0 1rem 0;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--gray-light);
}

.terms-article h2:first-child {
    margin-top: 0;
}

.terms-article h3 {
    color: var(--dark);
    margin: 1.5rem 0 1rem 0;
    font-size: 1.25rem;
}

.terms-article p {
    line-height: 1.7;
    margin-bottom: 1.5rem;
    color: var(--gray);
}

.terms-article ul {
    margin-bottom: 1.5rem;
    padding-left: 2rem;
}

.terms-article li {
    margin-bottom: 0.75rem;
    line-height: 1.6;
    color: var(--gray);
}

.terms-article strong {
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

.acceptance-section {
    background: #f0f9ff;
    padding: 1.5rem;
    border-radius: var(--radius);
    border-left: 4px solid var(--primary);
    margin-top: 2rem;
}

.acceptance-section h3 {
    margin-top: 0;
    color: var(--primary);
}

.acceptance-section p {
    margin: 0;
    font-style: italic;
}

@media (max-width: 768px) {
    .terms-article {
        padding: 2rem;
    }
    
    .terms-article h2 {
        font-size: 1.5rem;
    }
    
    .terms-article h3 {
        font-size: 1.1rem;
    }
}
</style>