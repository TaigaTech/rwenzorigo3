// Admin Panel JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Admin sidebar toggle
    const adminSidebarToggle = document.getElementById('adminSidebarToggle');
    const adminSidebar = document.querySelector('.admin-sidebar');
    
    if (adminSidebarToggle && adminSidebar) {
        adminSidebarToggle.addEventListener('click', function() {
            adminSidebar.classList.toggle('active');
        });
    }

    // Data tables initialization
    initializeDataTables();
    
    // Chart initializations
    initializeAdminCharts();
    
    // Bulk actions
    setupBulkActions();
    
    // Real-time updates
    setupRealTimeUpdates();
    
    // Export functionality
    setupExportButtons();
});

// Data Tables
function initializeDataTables() {
    const tables = document.querySelectorAll('.admin-table');
    
    tables.forEach(table => {
        // Add sorting functionality
        const headers = table.querySelectorAll('th[data-sort]');
        
        headers.forEach(header => {
            header.style.cursor = 'pointer';
            header.addEventListener('click', function() {
                const sortBy = this.dataset.sort;
                const currentOrder = this.dataset.order || 'asc';
                const newOrder = currentOrder === 'asc' ? 'desc' : 'asc';
                
                // Update all headers
                headers.forEach(h => h.classList.remove('sort-asc', 'sort-desc'));
                this.classList.add(`sort-${newOrder}`);
                this.dataset.order = newOrder;
                
                // Sort table (simplified - in real app, would call API)
                sortTable(table, sortBy, newOrder);
            });
        });
    });
}

function sortTable(table, sortBy, order) {
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    rows.sort((a, b) => {
        const aValue = a.querySelector(`[data-${sortBy}]`).dataset[sortBy];
        const bValue = b.querySelector(`[data-${sortBy}]`).dataset[sortBy];
        
        if (order === 'asc') {
            return aValue.localeCompare(bValue);
        } else {
            return bValue.localeCompare(aValue);
        }
    });
    
    // Clear and re-append sorted rows
    rows.forEach(row => tbody.appendChild(row));
}

// Admin Charts
function initializeAdminCharts() {
    // Revenue Chart
    const revenueChart = document.getElementById('revenueChart');
    if (revenueChart) {
        const ctx = revenueChart.getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Revenue',
                    data: [12000, 19000, 15000, 25000, 22000, 30000],
                    backgroundColor: 'rgba(99, 102, 241, 0.8)',
                    borderColor: 'rgba(99, 102, 241, 1)',
                    borderWidth: 1
                }]
            },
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
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }

    // Order Status Chart
    const orderStatusChart = document.getElementById('orderStatusChart');
    if (orderStatusChart) {
        const ctx = orderStatusChart.getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Delivered', 'In Transit', 'Pending', 'Cancelled'],
                datasets: [{
                    data: [45, 15, 25, 5],
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
}

// Bulk Actions
function setupBulkActions() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.item-checkbox');
    const bulkActions = document.getElementById('bulkActions');
    
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            toggleBulkActions();
        });
    }
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', toggleBulkActions);
    });
    
    function toggleBulkActions() {
        const checkedCount = document.querySelectorAll('.item-checkbox:checked').length;
        if (checkedCount > 0) {
            bulkActions.style.display = 'block';
        } else {
            bulkActions.style.display = 'none';
        }
    }
    
    // Bulk action form submission
    const bulkActionForm = document.getElementById('bulkActionForm');
    if (bulkActionForm) {
        bulkActionForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const selectedItems = Array.from(document.querySelectorAll('.item-checkbox:checked'))
                .map(checkbox => checkbox.value);
                
            const action = this.querySelector('[name="bulk_action"]').value;
            
            if (selectedItems.length === 0) {
                RwenzoriGo.showNotification('Please select items to perform action', 'error');
                return;
            }
            
            if (confirm(`Are you sure you want to ${action} ${selectedItems.length} item(s)?`)) {
                const formData = new FormData();
                formData.append('action', action);
                formData.append('items', JSON.stringify(selectedItems));
                
                fetch('../api/admin-bulk-actions.php', {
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
                });
            }
        });
    }
}

// Real-time Updates
function setupRealTimeUpdates() {
    // Update dashboard stats every 30 seconds
    setInterval(updateDashboardStats, 30000);
    
    // Check for new pending couriers
    setInterval(checkPendingCouriers, 60000);
}

function updateDashboardStats() {
    fetch('../api/admin-stats.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateStatCards(data.stats);
        }
    });
}

function updateStatCards(stats) {
    const statElements = {
        total_users: document.querySelector('[data-stat="total_users"]'),
        total_orders: document.querySelector('[data-stat="total_orders"]'),
        total_revenue: document.querySelector('[data-stat="total_revenue"]'),
        pending_couriers: document.querySelector('[data-stat="pending_couriers"]')
    };
    
    Object.keys(statElements).forEach(stat => {
        if (statElements[stat]) {
            const currentValue = parseInt(statElements[stat].textContent);
            const newValue = stats[stat];
            
            if (currentValue !== newValue) {
                animateValue(statElements[stat], currentValue, newValue, 1000);
            }
        }
    });
}

function animateValue(element, start, end, duration) {
    let startTimestamp = null;
    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        const value = Math.floor(progress * (end - start) + start);
        element.textContent = value.toLocaleString();
        if (progress < 1) {
            window.requestAnimationFrame(step);
        }
    };
    window.requestAnimationFrame(step);
}

function checkPendingCouriers() {
    fetch('../api/admin-stats.php?stat=pending_couriers')
    .then(response => response.json())
    .then(data => {
        if (data.count > 0) {
            const badge = document.querySelector('[data-stat-badge="pending_couriers"]');
            if (badge) {
                badge.textContent = data.count;
                badge.classList.add('pulse');
                setTimeout(() => badge.classList.remove('pulse'), 1000);
            }
        }
    });
}

// Export Functionality
function setupExportButtons() {
    const exportButtons = document.querySelectorAll('[data-export]');
    
    exportButtons.forEach(button => {
        button.addEventListener('click', function() {
            const format = this.dataset.export;
            const type = this.dataset.type;
            
            exportData(type, format);
        });
    });
}

function exportData(type, format) {
    const params = new URLSearchParams({
        type: type,
        format: format,
        export: 'true'
    });
    
    window.open(`../api/export-data.php?${params}`, '_blank');
}

// User Management
function suspendUser(userId) {
    if (confirm('Are you sure you want to suspend this user?')) {
        fetch('../api/user-management.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'suspend',
                user_id: userId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                RwenzoriGo.showNotification('User suspended successfully', 'success');
                setTimeout(() => location.reload(), 1500);
            }
        });
    }
}

function activateUser(userId) {
    fetch('../api/user-management.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'activate',
            user_id: userId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            RwenzoriGo.showNotification('User activated successfully', 'success');
            setTimeout(() => location.reload(), 1500);
        }
    });
}

// Courier Approval
function approveCourier(courierId) {
    if (confirm('Approve this courier application?')) {
        fetch('../api/courier-approve.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'approve',
                courier_id: courierId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                RwenzoriGo.showNotification('Courier approved successfully', 'success');
                setTimeout(() => location.reload(), 1500);
            }
        });
    }
}

function rejectCourier(courierId) {
    const reason = prompt('Please provide reason for rejection:');
    if (reason !== null) {
        fetch('../api/courier-approve.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'reject',
                courier_id: courierId,
                reason: reason
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                RwenzoriGo.showNotification('Courier application rejected', 'success');
                setTimeout(() => location.reload(), 1500);
            }
        });
    }
}

// Payout Processing
function processPayout(payoutId) {
    if (confirm('Mark this payout as processed?')) {
        fetch('../api/payout-request.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'process',
                payout_id: payoutId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                RwenzoriGo.showNotification('Payout processed successfully', 'success');
                setTimeout(() => location.reload(), 1500);
            }
        });
    }
}