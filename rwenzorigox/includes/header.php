<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<header class="header">
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="index.php" class="logo">
                    <img src="assets/images/logo.png" alt="RwenzoriGo">
                    <span>RwenzoriGo</span>
                </a>
            </div>
            
            <div class="nav-menu" id="navMenu">
                <ul class="nav-links">
                    <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="pages/about.php" class="<?php echo $current_page == 'about.php' ? 'active' : ''; ?>">About</a></li>
                    <li><a href="pages/services.php" class="<?php echo $current_page == 'services.php' ? 'active' : ''; ?>">Services</a></li>
                    <li><a href="pages/gallery.php" class="<?php echo $current_page == 'gallery.php' ? 'active' : ''; ?>">Gallery</a></li>
                    <li><a href="pages/news.php" class="<?php echo $current_page == 'news.php' ? 'active' : ''; ?>">News</a></li>
                    <li><a href="pages/careers.php" class="<?php echo $current_page == 'careers.php' ? 'active' : ''; ?>">Careers</a></li>
                    <li><a href="pages/contact.php" class="<?php echo $current_page == 'contact.php' ? 'active' : ''; ?>">Contact</a></li>
                </ul>
                
                <div class="nav-actions">
                    <?php if ($functions->isLoggedIn()): ?>
                        <?php 
                        $user_type = $_SESSION['user_type'];
                        $dashboard_url = $user_type . '/dashboard.php';
                        ?>
                        <a href="<?php echo $dashboard_url; ?>" class="btn btn-outline">Dashboard</a>
                        <a href="api/logout.php" class="btn btn-primary">Logout</a>
                    <?php else: ?>
                        <a href="pages/login.php" class="btn btn-outline">Login</a>
                        <a href="pages/register.php" class="btn btn-primary">Sign Up</a>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>
</header>