<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

$auth->requirePermission('admin');

$db = new Database();
$conn = $db->connect();

// Handle career actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_job'])) {
        $title = $functions->sanitize($_POST['title']);
        $description = $_POST['description'];
        $requirements = $_POST['requirements'];
        $location = $functions->sanitize($_POST['location']);
        $job_type = $functions->sanitize($_POST['job_type']);
        $status = $functions->sanitize($_POST['status']);
        
        $stmt = $conn->prepare("INSERT INTO careers (title, description, requirements, location, job_type, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $requirements, $location, $job_type, $status]);
        $_SESSION['success'] = "Job posting created successfully";
    }
    
    if (isset($_POST['update_job'])) {
        $job_id = intval($_POST['job_id']);
        $title = $functions->sanitize($_POST['title']);
        $description = $_POST['description'];
        $requirements = $_POST['requirements'];
        $location = $functions->sanitize($_POST['location']);
        $job_type = $functions->sanitize($_POST['job_type']);
        $status = $functions->sanitize($_POST['status']);
        
        $stmt = $conn->prepare("UPDATE careers SET title = ?, description = ?, requirements = ?, location = ?, job_type = ?, status = ? WHERE id = ?");
        $stmt->execute([$title, $description, $requirements, $location, $job_type, $status, $job_id]);
        $_SESSION['success'] = "Job posting updated successfully";
    }
    
    if (isset($_POST['delete_job'])) {
        $job_id = intval($_POST['job_id']);
        $stmt = $conn->prepare("DELETE FROM careers WHERE id = ?");
        $stmt->execute([$job_id]);
        $_SESSION['success'] = "Job posting deleted successfully";
    }
    
    header('Location: careers.php');
    exit;
}

// Get all job postings
$jobs = $conn->query("SELECT * FROM careers ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// Get job applications
$applications = $conn->query("
    SELECT ja.*, c.title as job_title 
    FROM job_applications ja 
    JOIN careers c ON ja.career_id = c.id 
    ORDER BY ja.applied_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Careers Management - RwenzoriGo";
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
                <h1>Careers Management</h1>
                <p>Manage job postings and applications</p>
            </div>

            <!-- Career Stats -->
            <div class="stats-grid admin-stats">
                <div class="stat-card" data-aos="fade-up">
                    <div class="stat-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count($jobs); ?></h3>
                        <p>Total Jobs</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-icon open">
                        <i class="fas fa-door-open"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count(array_filter($jobs, function($j) { return $j['status'] === 'open'; })); ?></h3>
                        <p>Open Positions</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-icon applications">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count($applications); ?></h3>
                        <p>Applications</p>
                    </div>
                </div>

                <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-icon pending">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count(array_filter($applications, function($a) { return $a['status'] === 'pending'; })); ?></h3>
                        <p>Pending Reviews</p>
                    </div>
                </div>
            </div>

            <!-- Add Job Form -->
            <div class="admin-card" data-aos="fade-up">
                <div class="card-header">
                    <h3>Create New Job Posting</h3>
                </div>
                <div class="card-body">
                    <form method="POST" id="jobForm">
                        <input type="hidden" name="add_job">
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Job Title</label>
                                <input type="text" name="title" class="form-control" placeholder="e.g., Software Developer" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Location</label>
                                <input type="text" name="location" class="form-control" placeholder="e.g., Kampala, Uganda" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Job Type</label>
                                <select name="job_type" class="form-control" required>
                                    <option value="Full-time">Full-time</option>
                                    <option value="Part-time">Part-time</option>
                                    <option value="Contract">Contract</option>
                                    <option value="Remote">Remote</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control" required>
                                    <option value="open">Open</option>
                                    <option value="closed">Closed</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Job Description</label>
                            <textarea name="description" id="jobDescription" rows="6" class="form-control" placeholder="Describe the role, responsibilities, and what you're looking for..." required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Requirements</label>
                            <textarea name="requirements" id="jobRequirements" rows="4" class="form-control" placeholder="List the required qualifications, skills, and experience..." required></textarea>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Publish Job
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Job Postings Table -->
            <div class="admin-card" data-aos="fade-up" data-aos-delay="100">
                <div class="card-header">
                    <h3>Job Postings</h3>
                    <div class="card-actions">
                        <select id="statusFilter" class="filter-select">
                            <option value="all">All Status</option>
                            <option value="open">Open</option>
                            <option value="closed">Closed</option>
                        </select>
                        <input type="text" placeholder="Search jobs..." class="search-input">
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Job Title</th>
                                    <th>Location</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Applications</th>
                                    <th>Posted</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($jobs as $job): ?>
                                    <tr data-status="<?php echo $job['status']; ?>">
                                        <td>
                                            <strong><?php echo $job['title']; ?></strong>
                                            <small><?php echo strlen($job['description']) > 100 ? substr(strip_tags($job['description']), 0, 100) . '...' : strip_tags($job['description']); ?></small>
                                        </td>
                                        <td><?php echo $job['location']; ?></td>
                                        <td>
                                            <span class="job-type"><?php echo $job['job_type']; ?></span>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?php echo $job['status']; ?>">
                                                <?php echo ucfirst($job['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php 
                                            $app_count = count(array_filter($applications, function($a) use ($job) { 
                                                return $a['career_id'] == $job['id']; 
                                            }));
                                            ?>
                                            <span class="application-count"><?php echo $app_count; ?> applications</span>
                                        </td>
                                        <td>
                                            <?php echo date('M j, Y', strtotime($job['created_at'])); ?>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn btn-sm btn-outline" onclick="viewJob(<?php echo $job['id']; ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-primary" onclick="editJob(<?php echo $job['id']; ?>)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="delete_job">
                                                    <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this job posting?')">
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

            <!-- Job Applications -->
            <div class="admin-card" data-aos="fade-up" data-aos-delay="200">
                <div class="card-header">
                    <h3>Job Applications</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($applications)): ?>
                        <div class="no-data">
                            <i class="fas fa-file-alt"></i>
                            <h4>No Applications Yet</h4>
                            <p>Job applications will appear here when candidates apply.</p>
                        </div>
                    <?php else: ?>
                        <div class="applications-list">
                            <?php foreach ($applications as $application): ?>
                                <div class="application-item" data-status="<?php echo $application['status']; ?>">
                                    <div class="application-header">
                                        <div class="applicant-info">
                                            <h4><?php echo $application['applicant_name']; ?></h4>
                                            <p><?php echo $application['applicant_email']; ?> • <?php echo $application['applicant_phone']; ?></p>
                                            <small>Applied for: <?php echo $application['job_title']; ?></small>
                                        </div>
                                        <div class="application-meta">
                                            <span class="status-badge status-<?php echo $application['status']; ?>">
                                                <?php echo ucfirst($application['status']); ?>
                                            </span>
                                            <span class="application-date">
                                                <?php echo date('M j, Y', strtotime($application['applied_at'])); ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="application-content">
                                        <div class="cover-letter">
                                            <strong>Cover Letter:</strong>
                                            <p><?php echo $application['cover_letter'] ?: 'No cover letter provided'; ?></p>
                                        </div>
                                        
                                        <div class="application-actions">
                                            <?php if ($application['resume_path']): ?>
                                                <a href="../assets/uploads/careers/<?php echo $application['resume_path']; ?>" target="_blank" class="btn btn-sm btn-outline">
                                                    <i class="fas fa-download"></i> Download Resume
                                                </a>
                                            <?php endif; ?>
                                            
                                            <div class="status-actions">
                                                <select class="status-select" data-application-id="<?php echo $application['id']; ?>">
                                                    <option value="pending" <?php echo $application['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="reviewed" <?php echo $application['status'] === 'reviewed' ? 'selected' : ''; ?>>Reviewed</option>
                                                    <option value="accepted" <?php echo $application['status'] === 'accepted' ? 'selected' : ''; ?>>Accepted</option>
                                                    <option value="rejected" <?php echo $application['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                                </select>
                                            </div>
                                            
                                            <button class="btn btn-sm btn-primary" onclick="contactApplicant('<?php echo $application['applicant_email']; ?>', '<?php echo $application['applicant_phone']; ?>')">
                                                <i class="fas fa-envelope"></i> Contact
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <!-- Edit Job Modal -->
    <div class="modal" id="editJobModal">
        <div class="modal-content large">
            <div class="modal-header">
                <h3>Edit Job Posting</h3>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" id="editJobForm">
                    <input type="hidden" name="update_job">
                    <input type="hidden" name="job_id" id="editJobId">
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Job Title</label>
                            <input type="text" name="title" id="editTitle" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Location</label>
                            <input type="text" name="location" id="editLocation" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Job Type</label>
                            <select name="job_type" id="editJobType" class="form-control" required>
                                <option value="Full-time">Full-time</option>
                                <option value="Part-time">Part-time</option>
                                <option value="Contract">Contract</option>
                                <option value="Remote">Remote</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" id="editStatus" class="form-control" required>
                                <option value="open">Open</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Job Description</label>
                        <textarea name="description" id="editDescription" rows="6" class="form-control" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Requirements</label>
                        <textarea name="requirements" id="editRequirements" rows="4" class="form-control" required></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Job</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        // Initialize TinyMCE
        tinymce.init({
            selector: '#jobDescription, #jobRequirements, #editDescription, #editRequirements',
            plugins: 'advlist autolink lists link charmap preview anchor',
            toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent',
            height: 200,
            menubar: false,
            statusbar: false
        });

        function viewJob(jobId) {
            window.open('../pages/careers.php#job-' + jobId, '_blank');
        }

        function editJob(jobId) {
            // In real implementation, fetch job data via AJAX
            // For demo, we'll set placeholder values
            document.getElementById('editJobId').value = jobId;
            document.getElementById('editTitle').value = 'Software Developer ' + jobId;
            document.getElementById('editLocation').value = 'Kampala, Uganda';
            document.getElementById('editJobType').value = 'Full-time';
            document.getElementById('editStatus').value = 'open';
            document.getElementById('editDescription').value = 'Job description for position ' + jobId;
            document.getElementById('editRequirements').value = 'Requirements for position ' + jobId;
            
            document.getElementById('editJobModal').style.display = 'block';
        }

        function contactApplicant(email, phone) {
            const message = `Contact applicant:\nEmail: ${email}\nPhone: ${phone}\n\nYou can:\n1. Send email to: ${email}\n2. Call: ${phone}\n3. Send WhatsApp message`;
            alert(message);
        }

        function closeModal() {
            document.getElementById('editJobModal').style.display = 'none';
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

        // Application status change
        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', function() {
                const applicationId = this.dataset.applicationId;
                const newStatus = this.value;
                
                // In real implementation, make AJAX call to update status
                console.log(`Updating application ${applicationId} to ${newStatus}`);
                
                // Update the status badge
                const applicationItem = this.closest('.application-item');
                const statusBadge = applicationItem.querySelector('.status-badge');
                
                statusBadge.className = `status-badge status-${newStatus}`;
                statusBadge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
            });
        });

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('editJobModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        document.querySelector('.close').onclick = closeModal;
    </script>
</body>
</html>

<style>
.stat-icon.open {
    background: var(--gradient-secondary);
}

.stat-icon.applications {
    background: linear-gradient(135deg, #8b5cf6, #a855f7);
}

.job-type {
    background: var(--light);
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 500;
}

.application-count {
    background: var(--light);
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 500;
}

.applications-list {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.application-item {
    background: var(--light);
    padding: 1.5rem;
    border-radius: var(--radius-lg);
    border: 1px solid var(--gray-light);
}

.application-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.applicant-info h4 {
    margin: 0 0 0.5rem 0;
    color: var(--dark);
}

.applicant-info p {
    margin: 0 0 0.5rem 0;
    color: var(--gray);
}

.applicant-info small {
    color: var(--gray);
    font-size: 0.8rem;
}

.application-meta {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 0.5rem;
}

.application-date {
    font-size: 0.8rem;
    color: var(--gray);
}

.application-content {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.cover-letter p {
    margin: 0.5rem 0 0 0;
    line-height: 1.5;
    color: var(--gray);
}

.application-actions {
    display: flex;
    gap: 1rem;
    align-items: center;
    flex-wrap: wrap;
}

.status-actions select {
    padding: 0.5rem;
    border: 1px solid var(--gray-light);
    border-radius: var(--radius);
    background: white;
}

.no-data {
    text-align: center;
    padding: 3rem 2rem;
    color: var(--gray);
}

.no-data i {
    font-size: 3rem;
    margin-bottom: 1rem;
    color: var(--gray-light);
}

.no-data h4 {
    margin-bottom: 0.5rem;
    color: var(--gray);
}

@media (max-width: 768px) {
    .application-header {
        flex-direction: column;
        gap: 1rem;
    }
    
    .application-meta {
        align-items: flex-start;
    }
    
    .application-actions {
        flex-direction: column;
        align-items: stretch;
    }
}
</style>