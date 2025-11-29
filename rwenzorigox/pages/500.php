<?php
$page_title = "Server Error - RwenzoriGo";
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

    <section class="error-section">
        <div class="container">
            <div class="error-content" data-aos="zoom-in">
                <div class="error-icon">
                    <i class="fas fa-server"></i>
                </div>
                <h1>500</h1>
                <h2>Internal Server Error</h2>
                <p>Something went wrong on our end. Please try again later or contact support if the problem persists.</p>
                <div class="error-actions">
                    <a href="../index.php" class="btn btn-primary">
                        <i class="fas fa-home"></i>
                        Back to Home
                    </a>
                    <a href="contact.php" class="btn btn-outline">
                        <i class="fas fa-headset"></i>
                        Contact Support
                    </a>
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