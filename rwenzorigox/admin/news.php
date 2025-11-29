<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

$auth->requirePermission('admin');

$db = new Database();
$conn = $db->connect();

// Handle news actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_news'])) {
        $title = $functions->sanitize($_POST['title']);
        $content = $_POST['content'];
        $status = $functions->sanitize($_POST['status']);
        
        // Handle image upload
        $image_name = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $image_name = $functions->uploadFile($_FILES['image'], 'news');
        }
        
        $stmt = $conn->prepare("INSERT INTO news (title, content, image, author_id, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $content, $image_name, $_SESSION['user_id'], $status]);
        $_SESSION['success'] = "News article published successfully";
    }
    
    if (isset($_POST['update_news'])) {
        $news_id = intval($_POST['news_id']);
        $title = $functions->sanitize($_POST['title']);
        $content = $_POST['content'];
        $status = $functions->sanitize($_POST['status']);
        
        // Handle image upload
        $image_name = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $image_name = $functions->uploadFile($_FILES['image'], 'news');
            // Remove old image if new one is uploaded
            $old_stmt = $conn->prepare("SELECT image FROM news WHERE id = ?");
            $old_stmt->execute([$news_id]);
            $old_news = $old_stmt->fetch(PDO::FETCH_ASSOC);
            if ($old_news['image'] && file_exists('../assets/uploads/news/' . $old_news['image'])) {
                unlink('../assets/uploads/news/' . $old_news['image']);
            }
        }
        
        if ($image_name) {
            $stmt = $conn->prepare("UPDATE news SET title = ?, content = ?, image = ?, status = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$title, $content, $image_name, $status, $news_id]);
        } else {
            $stmt = $conn->prepare("UPDATE news SET title = ?, content = ?, status = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$title, $content, $status, $news_id]);
        }
        
        $_SESSION['success'] = "News article updated successfully";
    }
    
    if (isset($_POST['delete_news'])) {
        $news_id = intval($_POST['news_id']);
        
        // Get image path before deletion
        $stmt = $conn->prepare("SELECT image FROM news WHERE id = ?");
        $stmt->execute([$news_id]);
        $news = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Delete image file
        if ($news['image'] && file_exists('../assets/uploads/news/' . $news['image'])) {
            unlink('../assets/uploads/news/' . $news['image']);
        }
        
        $stmt = $conn->prepare("DELETE FROM news WHERE id = ?");
        $stmt->execute([$news_id]);
        $_SESSION['success'] = "News article deleted successfully";
    }
    
    header('Location: news.php');
    exit;
}

// Get all news articles
$news = $conn->query("
    SELECT n.*, u.name as author_name 
    FROM news n 
    LEFT JOIN users u ON n.author_id = u.id 
    ORDER BY n.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

$page_title = "News Management - RwenzoriGo";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <script src="https://cdn.tiny.cloud/1/your-tinymce-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>

        <main class="admin-main">
            <div class="admin-header">
                <h1>News Management</h1>
                <p>Create and manage news articles</p>
            </div>

            <!-- News Stats -->
            <div class="stats-grid admin-stats">
                <div class="stat-card" data-aos="fade-up">
                    <div class="stat-icon">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count($news); ?></h3>
                        <p>Total Articles</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-icon published">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count(array_filter($news, function($n) { return $n['status'] === 'published'; })); ?></h3>
                        <p>Published</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-icon draft">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count(array_filter($news, function($n) { return $n['status'] === 'draft'; })); ?></h3>
                        <p>Drafts</p>
                    </div>
                </div>
            </div>

            <!-- Add News Form -->
            <div class="admin-card" data-aos="fade-up">
                <div class="card-header">
                    <h3>Create New Article</h3>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" id="newsForm">
                        <input type="hidden" name="add_news">
                        
                        <div class="form-group">
                            <label>Article Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Enter article title..." required>
                        </div>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Featured Image</label>
                                <input type="file" name="image" accept="image/*" class="form-control">
                                <small>Recommended size: 1200x600px</small>
                            </div>
                            
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control" required>
                                    <option value="draft">Draft</option>
                                    <option value="published">Published</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Article Content</label>
                            <textarea name="content" id="newsContent" rows="10" class="form-control" placeholder="Write your article content..."></textarea>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Publish Article
                            </button>
                            <button type="button" class="btn btn-outline" onclick="saveDraft()">
                                <i class="fas fa-save"></i> Save Draft
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- News Articles Table -->
            <div class="admin-card" data-aos="fade-up" data-aos-delay="100">
                <div class="card-header">
                    <h3>All Articles</h3>
                    <div class="card-actions">
                        <select id="statusFilter" class="filter-select">
                            <option value="all">All Status</option>
                            <option value="published">Published</option>
                            <option value="draft">Drafts</option>
                        </select>
                        <input type="text" placeholder="Search articles..." class="search-input">
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Article</th>
                                    <th>Author</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Views</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($news as $article): ?>
                                    <tr data-status="<?php echo $article['status']; ?>">
                                        <td>
                                            <div class="article-info">
                                                <?php if ($article['image']): ?>
                                                    <div class="article-image">
                                                        <img src="../assets/uploads/news/<?php echo $article['image']; ?>" alt="<?php echo $article['title']; ?>">
                                                    </div>
                                                <?php endif; ?>
                                                <div class="article-details">
                                                    <strong><?php echo $article['title']; ?></strong>
                                                    <small><?php echo strlen($article['content']) > 100 ? substr(strip_tags($article['content']), 0, 100) . '...' : strip_tags($article['content']); ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo $article['author_name']; ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $article['status']; ?>">
                                                <?php echo ucfirst($article['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php echo date('M j, Y', strtotime($article['created_at'])); ?>
                                        </td>
                                        <td>
                                            <span class="views">0 views</span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="../pages/single-news.php?id=<?php echo $article['id']; ?>" target="_blank" class="btn btn-sm btn-outline">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button class="btn btn-sm btn-primary" onclick="editArticle(<?php echo $article['id']; ?>)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="delete_news">
                                                    <input type="hidden" name="news_id" value="<?php echo $article['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this article?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Edit Article Modal -->
    <div class="modal" id="editModal">
        <div class="modal-content large">
            <div class="modal-header">
                <h3>Edit Article</h3>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" enctype="multipart/form-data" id="editForm">
                    <input type="hidden" name="update_news">
                    <input type="hidden" name="news_id" id="editNewsId">
                    
                    <div class="form-group">
                        <label>Article Title</label>
                        <input type="text" name="title" id="editTitle" class="form-control" required>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Featured Image</label>
                            <input type="file" name="image" accept="image/*" class="form-control">
                            <div id="currentImage" class="current-image"></div>
                        </div>
                        
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" id="editStatus" class="form-control" required>
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Article Content</label>
                        <textarea name="content" id="editContent" rows="10" class="form-control"></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Article</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        // Initialize TinyMCE
        tinymce.init({
            selector: '#newsContent, #editContent',
            plugins: 'advlist autolink lists link image charmap preview anchor',
            toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image',
            height: 300,
            menubar: false,
            statusbar: false
        });

        function saveDraft() {
            document.querySelector('select[name="status"]').value = 'draft';
            document.getElementById('newsForm').submit();
        }

        function editArticle(newsId) {
            // Fetch article data (in real implementation, this would be an AJAX call)
            // For demo purposes, we'll use placeholder data
            document.getElementById('editNewsId').value = newsId;
            document.getElementById('editTitle').value = 'Article Title ' + newsId;
            document.getElementById('editContent').value = 'Article content for ' + newsId;
            document.getElementById('editStatus').value = 'published';
            
            // Show current image if exists
            const currentImage = document.getElementById('currentImage');
            currentImage.innerHTML = '<p>Current image will be shown here</p>';
            
            document.getElementById('editModal').style.display = 'block';
            
            // Re-initialize TinyMCE for edit modal
            tinymce.init({
                selector: '#editContent',
                plugins: 'advlist autolink lists link image charmap preview anchor',
                toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image',
                height: 300,
                menubar: false,
                statusbar: false
            });
        }

        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Filter functionality
        document.getElementById('statusFilter').addEventListener('change', function(e) {
            const status = e.target.value;
            const rows = document.querySelectorAll('.admin-table tbody tr');
            
            rows.forEach(row => {
                if (status === 'all' || row.dataset.status === status) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Search functionality
        document.querySelector('.search-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('.admin-table tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (row.style.display !== 'none') {
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                }
            });
        });

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        document.querySelector('.close').onclick = closeModal;
    </script>
</body>
</html>

<style>
.stat-icon.published {
    background: var(--gradient-secondary);
}

.stat-icon.draft {
    background: var(--gradient-accent);
}

.article-info {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.article-image {
    width: 60px;
    height: 60px;
    border-radius: var(--radius);
    overflow: hidden;
    flex-shrink: 0;
}

.article-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.article-details {
    flex: 1;
}

.article-details strong {
    display: block;
    margin-bottom: 0.5rem;
    line-height: 1.3;
}

.article-details small {
    color: var(--gray);
    line-height: 1.4;
}

.views {
    background: var(--light);
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 500;
}

.modal-content.large {
    max-width: 800px;
}

.current-image {
    margin-top: 0.5rem;
    padding: 1rem;
    background: var(--light);
    border-radius: var(--radius);
    text-align: center;
}

.current-image img {
    max-width: 200px;
    height: auto;
    border-radius: var(--radius);
}

@media (max-width: 768px) {
    .article-info {
        flex-direction: column;
        text-align: center;
    }
    
    .article-image {
        align-self: center;
    }
    
    .action-buttons {
        flex-direction: column;
    }
}
</style>