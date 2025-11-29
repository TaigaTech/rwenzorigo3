<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$db = new Database();
$conn = $db->connect();

// Get gallery images
$stmt = $conn->query("SELECT * FROM gallery WHERE status = 'active' ORDER BY uploaded_at DESC");
$gallery_images = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Gallery - RwenzoriGo";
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
            <h1 data-aos="fade-up">Our Gallery</h1>
            <p data-aos="fade-up" data-aos-delay="100">See RwenzoriGo in action</p>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery-section">
        <div class="container">
            <div class="gallery-filters" data-aos="fade-up">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="deliveries">Deliveries</button>
                <button class="filter-btn" data-filter="team">Our Team</button>
                <button class="filter-btn" data-filter="events">Events</button>
                <button class="filter-btn" data-filter="vehicles">Vehicles</button>
            </div>

            <div class="gallery-grid">
                <?php if (empty($gallery_images)): ?>
                    <div class="no-images" data-aos="fade-up">
                        <i class="fas fa-images"></i>
                        <h3>No Gallery Images Yet</h3>
                        <p>Check back later for updates</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($gallery_images as $image): ?>
                        <div class="gallery-item" data-aos="zoom-in" data-category="<?php echo $image['category'] ?? 'all'; ?>">
                            <img src="../assets/uploads/gallery/<?php echo $image['image_path']; ?>" 
                                 alt="<?php echo $image['title']; ?>" 
                                 class="gallery-image">
                            <div class="gallery-overlay">
                                <h4><?php echo $image['title']; ?></h4>
                                <p><?php echo $image['category'] ?? 'General'; ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content" data-aos="zoom-in">
                <h2>Join Our Growing Community</h2>
                <p>Become part of the RwenzoriGo family today</p>
                <div class="cta-buttons">
                    <a href="../user/create-order.php" class="btn btn-primary">Send a Package</a>
                    <a href="../courier/register.php" class="btn btn-outline">Become a Courier</a>
                </div>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init();
        
        // Gallery filtering
        document.addEventListener('DOMContentLoaded', function() {
            const filterBtns = document.querySelectorAll('.filter-btn');
            const galleryItems = document.querySelectorAll('.gallery-item');
            
            filterBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterBtns.forEach(b => b.classList.remove('active'));
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    const filter = this.dataset.filter;
                    
                    galleryItems.forEach(item => {
                        if (filter === 'all' || item.dataset.category === filter) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });
            
            // Image modal functionality
            const galleryImages = document.querySelectorAll('.gallery-image');
            const modal = document.createElement('div');
            modal.className = 'gallery-modal';
            modal.innerHTML = `
                <div class="modal-content">
                    <span class="close-modal">&times;</span>
                    <img src="" alt="">
                    <div class="image-info">
                        <h3></h3>
                        <p></p>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
            
            galleryImages.forEach(img => {
                img.addEventListener('click', function() {
                    const modalImg = modal.querySelector('img');
                    const title = modal.querySelector('h3');
                    const category = modal.querySelector('p');
                    
                    modalImg.src = this.src;
                    title.textContent = this.parentElement.querySelector('h4').textContent;
                    category.textContent = this.parentElement.querySelector('p').textContent;
                    modal.style.display = 'flex';
                });
            });
            
            modal.querySelector('.close-modal').addEventListener('click', function() {
                modal.style.display = 'none';
            });
            
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>

<style>
.gallery-section {
    padding: 80px 0;
}

.gallery-filters {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-bottom: 3rem;
    flex-wrap: wrap;
}

.filter-btn {
    padding: 0.75rem 1.5rem;
    border: 2px solid var(--primary);
    background: transparent;
    color: var(--primary);
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 500;
}

.filter-btn:hover,
.filter-btn.active {
    background: var(--primary);
    color: white;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
}

.gallery-item {
    position: relative;
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow);
    cursor: pointer;
    transition: transform 0.3s ease;
}

.gallery-item:hover {
    transform: translateY(-5px);
}

.gallery-image {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-item:hover .gallery-image {
    transform: scale(1.05);
}

.gallery-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
    color: white;
    padding: 2rem 1rem 1rem;
    transform: translateY(100%);
    transition: transform 0.3s ease;
}

.gallery-item:hover .gallery-overlay {
    transform: translateY(0);
}

.gallery-overlay h4 {
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.gallery-overlay p {
    font-size: 0.9rem;
    opacity: 0.9;
}

.no-images {
    text-align: center;
    padding: 4rem 2rem;
    grid-column: 1 / -1;
}

.no-images i {
    font-size: 4rem;
    color: var(--gray-light);
    margin-bottom: 1rem;
}

.no-images h3 {
    margin-bottom: 1rem;
    color: var(--gray);
}

/* Gallery Modal */
.gallery-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.9);
    z-index: 1000;
    align-items: center;
    justify-content: center;
    padding: 2rem;
}

.modal-content {
    position: relative;
    max-width: 800px;
    max-height: 90vh;
    background: white;
    border-radius: var(--radius-lg);
    overflow: hidden;
}

.modal-content img {
    width: 100%;
    height: auto;
    max-height: 60vh;
    object-fit: contain;
}

.close-modal {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: rgba(0,0,0,0.7);
    color: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 1.5rem;
    z-index: 10;
}

.image-info {
    padding: 1.5rem;
}

.image-info h3 {
    margin-bottom: 0.5rem;
}

.image-info p {
    color: var(--gray);
}

@media (max-width: 768px) {
    .gallery-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    }
    
    .gallery-filters {
        gap: 0.5rem;
    }
    
    .filter-btn {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }
}
</style>