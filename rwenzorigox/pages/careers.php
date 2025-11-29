<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$db = new Database();
$conn = $db->connect();

// Get active job postings
$stmt = $conn->query("SELECT * FROM careers WHERE status = 'open' ORDER BY created_at DESC");
$careers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Careers - RwenzoriGo";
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
            <h1 data-aos="fade-up">Join Our Team</h1>
            <p data-aos="fade-up" data-aos-delay="100">Build your career with RwenzoriGo</p>
        </div>
    </section>

    <!-- Careers Intro -->
    <section class="careers-intro">
        <div class="container">
            <div class="intro-content" data-aos="fade-up">
                <h2>Why Work With Us?</h2>
                <p>At RwenzoriGo, we're not just building a delivery service - we're creating opportunities and connecting communities. Join us in revolutionizing logistics in Uganda.</p>
                
                <div class="benefits-grid">
                    <div class="benefit-item" data-aos="zoom-in">
                        <i class="fas fa-gem"></i>
                        <h4>Competitive Salary</h4>
                        <p>We offer attractive compensation packages with regular reviews</p>
                    </div>
                    
                    <div class="benefit-item" data-aos="zoom-in" data-aos-delay="100">
                        <i class="fas fa-heart"></i>
                        <h4>Health Insurance</h4>
                        <p>Comprehensive health coverage for you and your family</p>
                    </div>
                    
                    <div class="benefit-item" data-aos="zoom-in" data-aos-delay="200">
                        <i class="fas fa-graduation-cap"></i>
                        <h4>Learning & Development</h4>
                        <p>Continuous training and professional growth opportunities</p>
                    </div>
                    
                    <div class="benefit-item" data-aos="zoom-in" data-aos-delay="300">
                        <i class="fas fa-balance-scale"></i>
                        <h4>Work-Life Balance</h4>
                        <p>Flexible working hours and remote work options</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Job Openings -->
    <section class="jobs-section">
        <div class="container">
            <h2 data-aos="fade-up">Current Openings</h2>
            
            <?php if (empty($careers)): ?>
                <div class="no-jobs" data-aos="fade-up">
                    <i class="fas fa-briefcase"></i>
                    <h3>No Current Openings</h3>
                    <p>We don't have any open positions at the moment. Please check back later!</p>
                    <p>You can still send us your resume for future opportunities.</p>
                    <a href="#general-application" class="btn btn-primary">Submit General Application</a>
                </div>
            <?php else: ?>
                <div class="jobs-grid">
                    <?php foreach ($careers as $job): ?>
                        <div class="job-card" data-aos="fade-up">
                            <div class="job-header">
                                <h3><?php echo $job['title']; ?></h3>
                                <div class="job-meta">
                                    <span class="job-location">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <?php echo $job['location'] ?? 'Kampala'; ?>
                                    </span>
                                    <span class="job-type">
                                        <i class="fas fa-clock"></i>
                                        <?php echo $job['job_type'] ?? 'Full-time'; ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="job-description">
                                <p><?php echo strlen($job['description']) > 150 ? substr($job['description'], 0, 150) . '...' : $job['description']; ?></p>
                            </div>
                            
                            <div class="job-actions">
                                <button class="btn btn-outline view-job" data-job-id="<?php echo $job['id']; ?>">
                                    View Details
                                </button>
                                <button class="btn btn-primary apply-job" data-job-id="<?php echo $job['id']; ?>">
                                    Apply Now
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- General Application Form -->
    <section class="application-section" id="general-application">
        <div class="container">
            <div class="application-form-container" data-aos="fade-up">
                <h2>General Application</h2>
                <p>Don't see a position that matches your skills? Send us your resume and we'll keep you in mind for future opportunities.</p>
                
                <form class="application-form" id="generalApplicationForm" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Position Interested In</label>
                            <input type="text" name="position" class="form-control" placeholder="e.g., Software Developer, Marketing Manager">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Cover Letter</label>
                        <textarea name="cover_letter" class="form-control" rows="4" placeholder="Tell us why you'd like to join RwenzoriGo..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Upload Resume *</label>
                        <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx" required>
                        <small>Accepted formats: PDF, DOC, DOCX (Max: 5MB)</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i>
                        Submit Application
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Job Modal -->
    <div class="job-modal" id="jobModal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <div class="modal-body" id="jobModalBody">
                <!-- Job details will be loaded here -->
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init();
        
        // Job modal functionality
        const jobModal = document.getElementById('jobModal');
        const jobModalBody = document.getElementById('jobModalBody');
        
        document.querySelectorAll('.view-job').forEach(btn => {
            btn.addEventListener('click', function() {
                const jobId = this.dataset.jobId;
                loadJobDetails(jobId);
            });
        });
        
        document.querySelectorAll('.apply-job').forEach(btn => {
            btn.addEventListener('click', function() {
                const jobId = this.dataset.jobId;
                // For now, scroll to application form
                document.getElementById('general-application').scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
        
        function loadJobDetails(jobId) {
            // Simulate loading job details
            // In a real application, this would fetch from an API
            const jobDetails = `
                <h2>Software Developer</h2>
                <div class="job-meta-large">
                    <span><i class="fas fa-map-marker-alt"></i> Kampala, Uganda</span>
                    <span><i class="fas fa-clock"></i> Full-time</span>
                    <span><i class="fas fa-calendar"></i> Posted: ${new Date().toLocaleDateString()}</span>
                </div>
                
                <div class="job-description-detailed">
                    <h3>Job Description</h3>
                    <p>We are looking for a skilled Software Developer to join our growing technology team. You will be responsible for developing and maintaining our delivery platform and related systems.</p>
                    
                    <h4>Responsibilities:</h4>
                    <ul>
                        <li>Develop and maintain web applications using modern technologies</li>
                        <li>Collaborate with cross-functional teams to define and design features</li>
                        <li>Write clean, maintainable, and efficient code</li>
                        <li>Participate in code reviews and team meetings</li>
                        <li>Troubleshoot and debug applications</li>
                    </ul>
                    
                    <h4>Requirements:</h4>
                    <ul>
                        <li>Bachelor's degree in Computer Science or related field</li>
                        <li>2+ years of experience in software development</li>
                        <li>Proficiency in PHP, JavaScript, and MySQL</li>
                        <li>Experience with modern frameworks (Laravel, React, etc.)</li>
                        <li>Strong problem-solving skills</li>
                    </ul>
                    
                    <h4>What We Offer:</h4>
                    <ul>
                        <li>Competitive salary package</li>
                        <li>Health insurance coverage</li>
                        <li>Flexible working hours</li>
                        <li>Professional development opportunities</li>
                        <li>Dynamic and inclusive work environment</li>
                    </ul>
                </div>
                
                <div class="modal-actions">
                    <button class="btn btn-primary" onclick="applyForJob(${jobId})">Apply for this Position</button>
                </div>
            `;
            
            jobModalBody.innerHTML = jobDetails;
            jobModal.style.display = 'block';
        }
        
        // Close modal
        document.querySelector('.close-modal').addEventListener('click', function() {
            jobModal.style.display = 'none';
        });
        
        jobModal.addEventListener('click', function(e) {
            if (e.target === jobModal) {
                jobModal.style.display = 'none';
            }
        });
        
        function applyForJob(jobId) {
            jobModal.style.display = 'none';
            document.getElementById('general-application').scrollIntoView({
                behavior: 'smooth'
            });
        }
        
        // General application form
        document.getElementById('generalApplicationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
            submitBtn.disabled = true;
            
            // Simulate form submission
            setTimeout(() => {
                alert('Thank you for your application! We will review your information and contact you if there\'s a match.');
                this.reset();
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 2000);
        });
    </script>
</body>
</html>

<style>
.careers-intro {
    padding: 80px 0;
    background: var(--light);
}

.intro-content {
    max-width: 800px;
    margin: 0 auto;
    text-align: center;
}

.intro-content h2 {
    margin-bottom: 1rem;
    color: var(--primary);
}

.intro-content > p {
    font-size: 1.1rem;
    color: var(--gray);
    margin-bottom: 3rem;
    line-height: 1.7;
}

.benefits-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.benefit-item {
    background: white;
    padding: 2rem;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    text-align: center;
}

.benefit-item i {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.benefit-item h4 {
    margin-bottom: 1rem;
    color: var(--dark);
}

.benefit-item p {
    color: var(--gray);
    line-height: 1.6;
}

.jobs-section {
    padding: 80px 0;
}

.jobs-section h2 {
    text-align: center;
    margin-bottom: 3rem;
}

.jobs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 2rem;
}

.job-card {
    background: white;
    padding: 2rem;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    border: 1px solid var(--gray-light);
    transition: transform 0.3s ease;
}

.job-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.job-header h3 {
    margin-bottom: 1rem;
    color: var(--primary);
}

.job-meta {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
}

.job-meta span {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
    color: var(--gray);
}

.job-description p {
    color: var(--gray);
    line-height: 1.6;
    margin-bottom: 2rem;
}

.job-actions {
    display: flex;
    gap: 1rem;
}

.no-jobs {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
}

.no-jobs i {
    font-size: 4rem;
    color: var(--gray-light);
    margin-bottom: 1rem;
}

.no-jobs h3 {
    margin-bottom: 1rem;
    color: var(--gray);
}

.no-jobs p {
    margin-bottom: 2rem;
    color: var(--gray);
}

.application-section {
    padding: 80px 0;
    background: var(--light);
}

.application-form-container {
    max-width: 800px;
    margin: 0 auto;
    background: white;
    padding: 3rem;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
}

.application-form-container h2 {
    margin-bottom: 1rem;
    color: var(--primary);
}

.application-form-container > p {
    margin-bottom: 2rem;
    color: var(--gray);
    line-height: 1.6;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

/* Job Modal */
.job-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.8);
    z-index: 1000;
    overflow-y: auto;
}

.modal-content {
    position: relative;
    background: white;
    margin: 2rem auto;
    max-width: 800px;
    border-radius: var(--radius-lg);
    overflow: hidden;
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

.modal-body {
    padding: 3rem;
    max-height: 80vh;
    overflow-y: auto;
}

.job-meta-large {
    display: flex;
    gap: 2rem;
    margin: 1.5rem 0;
    flex-wrap: wrap;
}

.job-meta-large span {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--gray);
}

.job-description-detailed h3 {
    margin: 2rem 0 1rem;
    color: var(--primary);
}

.job-description-detailed h4 {
    margin: 1.5rem 0 1rem;
    color: var(--dark);
}

.job-description-detailed ul {
    margin-bottom: 1.5rem;
    padding-left: 2rem;
}

.job-description-detailed li {
    margin-bottom: 0.5rem;
    line-height: 1.6;
}

.modal-actions {
    margin-top: 2rem;
    text-align: center;
}

@media (max-width: 768px) {
    .jobs-grid {
        grid-template-columns: 1fr;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .application-form-container {
        padding: 2rem;
    }
    
    .modal-body {
        padding: 2rem;
    }
    
    .job-meta-large {
        flex-direction: column;
        gap: 1rem;
    }
}
</style>