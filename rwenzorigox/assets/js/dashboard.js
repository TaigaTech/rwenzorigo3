// Dashboard specific JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Dashboard sidebar toggle for mobile
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    }

    // Order status updates
    setupOrderStatusUpdates();
    
    // Earnings chart
    setupEarningsChart();
    
    // Notification system
    setupNotificationSystem();
    
    // File upload preview
    setupFileUploadPreview();
});

// Order Status Management
function setupOrderStatusUpdates() {
    const statusButtons = document.querySelectorAll('[data-order-action]');
    
    statusButtons.forEach(button => {
        button.addEventListener('click', function() {
            const orderId = this.dataset.orderId;
            const action = this.dataset.orderAction;
            const confirmMessage = this.dataset.confirm;
            
            if (confirmMessage && !confirm(confirmMessage)) {
                return;
            }
            
            updateOrderStatus(orderId, action);
        });
    });
}

function updateOrderStatus(orderId, action) {
    const formData = new FormData();
    formData.append('order_id', orderId);
    formData.append('action', action);
    
    // Add file if exists
    const fileInput = document.querySelector(`[data-order-file="${orderId}"]`);
    if (fileInput && fileInput.files[0]) {
        formData.append('proof_image', fileInput.files[0]);
    }
    
    fetch('../api/order-update.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            RwenzoriGo.showNotification(data.message, 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            RwenzoriGo.showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        RwenzoriGo.showNotification('Failed to update order status', 'error');
    });
}

// Earnings Chart
function setupEarningsChart() {
    const earningsChart = document.getElementById('earningsChart');
    
    if (earningsChart) {
        // This would typically fetch data from an API
        const ctx = earningsChart.getContext('2d');
        const chartData = {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Daily Earnings',
                data: [45, 78, 56, 89, 67, 94, 120],
                backgroundColor: 'rgba(99, 102, 241, 0.2)',
                borderColor: 'rgba(99, 102, 241, 1)',
                borderWidth: 2,
                tension: 0.4
            }]
        };
        
        new Chart(ctx, {
            type: 'line',
            data: chartData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
}

// Notification System
function setupNotificationSystem() {
    const markAllRead = document.getElementById('markAllRead');
    const notificationItems = document.querySelectorAll('.notification-item');
    
    if (markAllRead) {
        markAllRead.addEventListener('click', function() {
            fetch('../api/notification-send.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'mark_all_read'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    notificationItems.forEach(item => {
                        item.classList.remove('unread');
                    });
                    RwenzoriGo.showNotification('All notifications marked as read', 'success');
                }
            });
        });
    }
    
    // Real-time notifications (simulated)
    setInterval(checkNewNotifications, 30000); // Check every 30 seconds
}

function checkNewNotifications() {
    fetch('../api/notification-send.php?action=get_unread_count')
    .then(response => response.json())
    .then(data => {
        if (data.count > 0) {
            updateNotificationBadge(data.count);
        }
    });
}

function updateNotificationBadge(count) {
    const badge = document.querySelector('.notification-badge');
    if (badge) {
        badge.textContent = count;
        badge.style.display = 'flex';
        
        // Add pulse animation
        badge.classList.add('pulse');
        setTimeout(() => badge.classList.remove('pulse'), 1000);
    }
}

// File Upload Preview
function setupFileUploadPreview() {
    const fileInputs = document.querySelectorAll('input[type="file"][data-preview]');
    
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const previewId = this.dataset.preview;
            const preview = document.getElementById(previewId);
            const file = this.files[0];
            
            if (file && preview) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    if (preview.tagName === 'IMG') {
                        preview.src = e.target.result;
                    } else {
                        preview.innerHTML = `
                            <div class="file-preview">
                                <i class="fas fa-file"></i>
                                <span>${file.name}</span>
                                <small>${(file.size / 1024 / 1024).toFixed(2)} MB</small>
                            </div>
                        `;
                    }
                    preview.style.display = 'block';
                };
                
                if (file.type.startsWith('image/')) {
                    reader.readAsDataURL(file);
                } else {
                    preview.innerHTML = `
                        <div class="file-preview">
                            <i class="fas fa-file"></i>
                            <span>${file.name}</span>
                            <small>${(file.size / 1024 / 1024).toFixed(2)} MB</small>
                        </div>
                    `;
                    preview.style.display = 'block';
                }
            }
        });
    });
}

// Payout Request System
function setupPayoutRequest() {
    const payoutForm = document.getElementById('payoutRequestForm');
    
    if (payoutForm) {
        payoutForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const availableBalance = parseFloat(this.dataset.availableBalance);
            const requestAmount = parseFloat(this.querySelector('[name="amount"]').value);
            
            if (requestAmount > availableBalance) {
                RwenzoriGo.showNotification('Request amount exceeds available balance', 'error');
                return;
            }
            
            if (requestAmount < 10) {
                RwenzoriGo.showNotification('Minimum payout amount is $10', 'error');
                return;
            }
            
            RwenzoriGo.submitForm(this, function(data) {
                if (data.success) {
                    RwenzoriGo.showNotification('Payout request submitted successfully', 'success');
                    setTimeout(() => {
                        window.location.href = 'earnings.php';
                    }, 2000);
                }
            });
        });
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    setupPayoutRequest();
});