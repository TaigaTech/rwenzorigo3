<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$db = new Database();
$conn = $db->connect();

// Get news posts
$stmt = $conn->query("
    SELECT n.*, u.name as author_name 
    FROM news n 
    LEFT JOIN users u ON n.author_id = u.id 
    WHERE n.status = 'published' 
    ORDER BY n.created_at DESC
");
$news_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "News & Updates - RwenzoriGo";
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
            <h1 data-aos="fade-up">News & Updates</h1>
            <p data-aos="fade-up" data-aos-delay="100">Stay informed with the latest from RwenzoriGo</p>
        </div>
    </section>

    <!-- News Section -->
    <section class="news-section">
        <div class="container">
            <?php if (empty($news_posts)): ?>
                <div class="no-news" data-aos="fade-up">
                    <i class="fas fa-newspaper"></i>
                    <h3>No News Yet</h3>
                    <p>Check back later for updates</p>
                </div>
            <?php else: ?>
                <div class="news-grid">
                    <?php foreach ($news_posts as $post): ?>
                        <article class="news-card" data-aos="fade-up">
                            <?php if ($post['image']): ?>
                                <div class="news-image">
                                    <img src="../assets/uploads/news/<?php echo $post['image']; ?>" alt="<?php echo $post['title']; ?>">
                                </div>
                            <?php endif; ?>
                            <div class="news-content">
                                <div class="news-meta">
                                    <span class="news-date">
                                        <i class="fas fa-calendar"></i>
                                        <?php echo date('M j, Y', strtotime($post['created_at'])); ?>
                                    </span>
                                    <span class="news-author">
                                        <i class="fas fa-user"></i>
                                        <?php echo $post['author_name']; ?>
                                    </span>
                                </div>
                                <h3 class="news-title"><?php echo $post['title']; ?></h3>
                                <p class="news-excerpt">
                                    <?php 
                                    $excerpt = strip_tags($post['content']);
                                    echo strlen($excerpt) > 150 ? substr($excerpt, 0, 150) . '...' : $excerpt;
                                    ?>
                                </p>
                                <a href="single-news.php?id=<?php echo $post['id']; ?>" class="read-more">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter-section">
        <div class="container">
            <div class="newsletter-content" data-aos="zoom-in">
                <h2>Stay Updated</h2>
                <p>Subscribe to our newsletter for the latest news and updates</p>
                <form class="newsletter-form">
                    <div class="form-group">
                        <input type="email" placeholder="Enter your email" required>
                        <button type="submit" class="btn btn-primary">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init();
        
        // Newsletter form submission
        document.querySelector('.newsletter-form')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('input[type="email"]').value;
            
            // Simulate subscription
            alert('Thank you for subscribing with: ' + email);
            this.reset();
        });
    </script>
</body>
</html>

<style>
.news-section {
    padding: 80px 0;
}

.news-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 2rem;
}

.news-card {
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    overflow: hidden;
    transition: transform 0.3s ease;
}

.news-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.news-image {
    height: 200px;
    overflow: hidden;
}

.news-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.news-card:hover .news-image img {
    transform: scale(1.05);
}

.news-content {
    padding: 1.5rem;
}

.news-meta {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
    font-size: 0.9rem;
    color: var(--gray);
}

.news-meta span {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.news-title {
    margin-bottom: 1rem;
    font-size: 1.25rem;
    line-height: 1.4;
}

.news-excerpt {
    color: var(--gray);
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.read-more {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
    transition: gap 0.3s ease;
}

.read-more:hover {
    gap: 0.75rem;
}

.no-news {
    text-align: center;
    padding: 4rem 2rem;
}

.no-news i {
    font-size: 4rem;
    color: var(--gray-light);
    margin-bottom: 1rem;
}

.no-news h3 {
    margin-bottom: 1rem;
    color: var(--gray);
}

.newsletter-section {
    padding: 80px 0;
    background: var(--light);
}

.newsletter-content {
    text-align: center;
    max-width: 600px;
    margin: 0 auto;
}

.newsletter-content h2 {
    margin-bottom: 1rem;
}

.newsletter-content p {
    margin-bottom: 2rem;
    color: var(--gray);
}

.newsletter-form .form-group {
    display: flex;
    gap: 1rem;
    max-width: 400px;
    margin: 0 auto;
}

.newsletter-form input {
    flex: 1;
    padding: 12px 16px;
    border: 2px solid var(--gray-light);
    border-radius: var(--radius);
    font-size: 1rem;
}

@media (max-width: 768px) {
    .news-grid {
        grid-template-columns: 1fr;
    }
    
    .newsletter-form .form-group {
        flex-direction: column;
    }
}
</style>