<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: news.php');
    exit;
}

$news_id = intval($_GET['id']);
$db = new Database();
$conn = $db->connect();

// Get specific news post
$stmt = $conn->prepare("
    SELECT n.*, u.name as author_name 
    FROM news n 
    LEFT JOIN users u ON n.author_id = u.id 
    WHERE n.id = ? AND n.status = 'published'
");
$stmt->execute([$news_id]);
$news_post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$news_post) {
    header('Location: news.php');
    exit;
}

// Get related news
$stmt = $conn->prepare("
    SELECT n.*, u.name as author_name 
    FROM news n 
    LEFT JOIN users u ON n.author_id = u.id 
    WHERE n.id != ? AND n.status = 'published' 
    ORDER BY n.created_at DESC 
    LIMIT 3
");
$stmt->execute([$news_id]);
$related_news = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = $news_post['title'] . " - RwenzoriGo";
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
            <div class="breadcrumb" data-aos="fade-up">
                <a href="../index.php">Home</a> / 
                <a href="news.php">News</a> / 
                <span><?php echo $news_post['title']; ?></span>
            </div>
            <h1 data-aos="fade-up" data-aos-delay="100"><?php echo $news_post['title']; ?></h1>
            <div class="news-meta-large" data-aos="fade-up" data-aos-delay="200">
                <span><i class="fas fa-calendar"></i> <?php echo date('F j, Y', strtotime($news_post['created_at'])); ?></span>
                <span><i class="fas fa-user"></i> By <?php echo $news_post['author_name']; ?></span>
            </div>
        </div>
    </section>

    <!-- News Content -->
    <section class="news-content-section">
        <div class="container">
            <div class="news-content-wrapper">
                <article class="news-article" data-aos="fade-up">
                    <?php if ($news_post['image']): ?>
                        <div class="news-featured-image">
                            <img src="../assets/uploads/news/<?php echo $news_post['image']; ?>" alt="<?php echo $news_post['title']; ?>">
                        </div>
                    <?php endif; ?>
                    
                    <div class="article-content">
                        <?php echo $news_post['content']; ?>
                    </div>
                    
                    <div class="article-share">
                        <h4>Share this article:</h4>
                        <div class="share-buttons">
                            <a href="#" class="share-btn facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="share-btn twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="share-btn linkedin">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="share-btn whatsapp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </article>
                
                <!-- Sidebar -->
                <aside class="news-sidebar" data-aos="fade-left">
                    <!-- Related News -->
                    <?php if (!empty($related_news)): ?>
                        <div class="sidebar-widget">
                            <h3>Related News</h3>
                            <div class="related-news">
                                <?php foreach ($related_news as $related): ?>
                                    <div class="related-item">
                                        <?php if ($related['image']): ?>
                                            <div class="related-image">
                                                <img src="../assets/uploads/news/<?php echo $related['image']; ?>" alt="<?php echo $related['title']; ?>">
                                            </div>
                                        <?php endif; ?>
                                        <div class="related-content">
                                            <h4>
                                                <a href="single-news.php?id=<?php echo $related['id']; ?>">
                                                    <?php echo $related['title']; ?>
                                                </a>
                                            </h4>
                                            <span class="related-date">
                                                <?php echo date('M j, Y', strtotime($related['created_at'])); ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Newsletter Widget -->
                    <div class="sidebar-widget">
                        <h3>Newsletter</h3>
                        <p>Stay updated with our latest news</p>
                        <form class="sidebar-newsletter">
                            <input type="email" placeholder="Your email" required>
                            <button type="submit" class="btn btn-primary btn-block">Subscribe</button>
                        </form>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content" data-aos="zoom-in">
                <h2>Ready to Experience RwenzoriGo?</h2>
                <p>Join thousands of satisfied customers</p>
                <a href="../user/create-order.php" class="btn btn-primary">Get Started</a>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init();
        
        // Share buttons functionality
        document.querySelectorAll('.share-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const url = window.location.href;
                const title = '<?php echo $news_post['title']; ?>';
                
                let shareUrl;
                switch(this.classList.contains('facebook')) {
                    case this.classList.contains('facebook'):
                        shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`;
                        break;
                    case this.classList.contains('twitter'):
                        shareUrl = `https://twitter.com/intent/tweet?text=${encodeURIComponent(title)}&url=${encodeURIComponent(url)}`;
                        break;
                    case this.classList.contains('linkedin'):
                        shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(url)}`;
                        break;
                    case this.classList.contains('whatsapp'):
                        shareUrl = `https://wa.me/?text=${encodeURIComponent(title + ' ' + url)}`;
                        break;
                }
                
                window.open(shareUrl, '_blank', 'width=600,height=400');
            });
        });
        
        // Newsletter form
        document.querySelector('.sidebar-newsletter')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('input[type="email"]').value;
            alert('Thank you for subscribing with: ' + email);
            this.reset();
        });
    </script>
</body>
</html>

<style>
.breadcrumb {
    margin-bottom: 1rem;
    font-size: 0.9rem;
    color: rgba(255,255,255,0.8);
}

.breadcrumb a {
    color: rgba(255,255,255,0.8);
    text-decoration: none;
}

.breadcrumb a:hover {
    color: white;
}

.news-meta-large {
    display: flex;
    gap: 2rem;
    margin-top: 1rem;
}

.news-meta-large span {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1.1rem;
}

.news-content-section {
    padding: 80px 0;
}

.news-content-wrapper {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 4rem;
    align-items: start;
}

.news-article {
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    overflow: hidden;
}

.news-featured-image {
    height: 400px;
    overflow: hidden;
}

.news-featured-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.article-content {
    padding: 3rem;
    line-height: 1.8;
    font-size: 1.1rem;
}

.article-content h1,
.article-content h2,
.article-content h3,
.article-content h4 {
    margin: 2rem 0 1rem;
    color: var(--dark);
}

.article-content p {
    margin-bottom: 1.5rem;
}

.article-content ul,
.article-content ol {
    margin-bottom: 1.5rem;
    padding-left: 2rem;
}

.article-content li {
    margin-bottom: 0.5rem;
}

.article-share {
    padding: 2rem 3rem;
    border-top: 1px solid var(--gray-light);
    background: var(--light);
}

.article-share h4 {
    margin-bottom: 1rem;
}

.share-buttons {
    display: flex;
    gap: 1rem;
}

.share-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: transform 0.3s ease;
}

.share-btn:hover {
    transform: translateY(-2px);
}

.share-btn.facebook { background: #3b5998; }
.share-btn.twitter { background: #1da1f2; }
.share-btn.linkedin { background: #0077b5; }
.share-btn.whatsapp { background: #25d366; }

.news-sidebar {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.sidebar-widget {
    background: white;
    padding: 2rem;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
}

.sidebar-widget h3 {
    margin-bottom: 1rem;
    color: var(--primary);
}

.related-news {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.related-item {
    display: flex;
    gap: 1rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid var(--gray-light);
}

.related-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.related-image {
    width: 80px;
    height: 80px;
    border-radius: var(--radius);
    overflow: hidden;
    flex-shrink: 0;
}

.related-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.related-content h4 {
    margin-bottom: 0.5rem;
    font-size: 1rem;
}

.related-content h4 a {
    color: var(--dark);
    text-decoration: none;
}

.related-content h4 a:hover {
    color: var(--primary);
}

.related-date {
    font-size: 0.9rem;
    color: var(--gray);
}

.sidebar-newsletter input {
    width: 100%;
    padding: 12px;
    border: 2px solid var(--gray-light);
    border-radius: var(--radius);
    margin-bottom: 1rem;
    font-size: 1rem;
}

@media (max-width: 1024px) {
    .news-content-wrapper {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .news-sidebar {
        order: -1;
    }
}

@media (max-width: 768px) {
    .article-content {
        padding: 2rem;
    }
    
    .article-share {
        padding: 1.5rem 2rem;
    }
    
    .news-featured-image {
        height: 250px;
    }
    
    .news-meta-large {
        flex-direction: column;
        gap: 1rem;
    }
}
</style>