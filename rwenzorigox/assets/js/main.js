// Main JavaScript for RwenzoriGo
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.getElementById('navMenu');
    
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            hamburger.classList.toggle('active');
        });
    }

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.navbar') && navMenu.classList.contains('active')) {
            navMenu.classList.remove('active');
            hamburger.classList.remove('active');
        }
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let valid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.classList.add('error');
                } else {
                    field.classList.remove('error');
                }
            });

            if (!valid) {
                e.preventDefault();
                showNotification('Please fill in all required fields', 'error');
            }
        });
    });

    // Auto-dismiss alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });

    // WhatsApp button functionality
    const whatsappBtn = document.querySelector('.whatsapp-float');
    if (whatsappBtn) {
        whatsappBtn.addEventListener('click', function() {
            const phone = '256700000000';
            const message = 'Hello RwenzoriGo, I need help with...';
            const url = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
            window.open(url, '_blank');
        });
    }

    // Price calculator for order form
    const priceCalculator = document.getElementById('priceCalculator');
    if (priceCalculator) {
        setupPriceCalculator();
    }

    // Image gallery functionality
    setupImageGallery();

    // Service Worker Registration for PWA
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/rwenzorigox/sw.js')
            .then(registration => {
                console.log('SW registered: ', registration);
            })
            .catch(registrationError => {
                console.log('SW registration failed: ', registrationError);
            });
    }
});

// Price Calculator Function
function setupPriceCalculator() {
    const inputs = ['category', 'weight', 'distance', 'size'];
    
    inputs.forEach(input => {
        const element = document.getElementById(input);
        if (element) {
            element.addEventListener('change', calculatePrice);
            element.addEventListener('input', calculatePrice);
        }
    });
}

function calculatePrice() {
    const category = document.getElementById('category')?.value || '1';
    const weight = parseFloat(document.getElementById('weight')?.value) || 0;
    const distance = parseFloat(document.getElementById('distance')?.value) || 0;
    const size = document.getElementById('size')?.value || 'small';

    // Base prices (would normally come from backend)
    const basePrices = {
        '1': 5.00,  // Documents
        '2': 8.00,  // Small Packages
        '3': 15.00, // Medium Packages
        '4': 25.00, // Large Packages
        '5': 20.00, // Fragile Items
        '6': 12.00  // Food & Perishables
    };

    // Calculate additional charges
    const basePrice = basePrices[category] || 0;
    const weightCharge = weight * 0.5;
    const distanceCharge = distance * 0.3;
    const sizeMultiplier = { small: 1, medium: 1.2, large: 1.5 }[size] || 1;

    const subtotal = basePrice + weightCharge + distanceCharge;
    const total = subtotal * sizeMultiplier;

    // Update display
    updatePriceDisplay({
        basePrice,
        weightCharge,
        distanceCharge,
        sizeMultiplier,
        total
    });
}

function updatePriceDisplay(breakdown) {
    const elements = {
        basePrice: document.getElementById('basePrice'),
        weightCharge: document.getElementById('weightCharge'),
        distanceCharge: document.getElementById('distanceCharge'),
        sizeMultiplier: document.getElementById('sizeMultiplier'),
        totalPrice: document.getElementById('totalPrice')
    };

    if (elements.basePrice) elements.basePrice.textContent = `$${breakdown.basePrice.toFixed(2)}`;
    if (elements.weightCharge) elements.weightCharge.textContent = `$${breakdown.weightCharge.toFixed(2)}`;
    if (elements.distanceCharge) elements.distanceCharge.textContent = `$${breakdown.distanceCharge.toFixed(2)}`;
    if (elements.sizeMultiplier) elements.sizeMultiplier.textContent = `x${breakdown.sizeMultiplier}`;
    if (elements.totalPrice) elements.totalPrice.innerHTML = `<strong>$${breakdown.total.toFixed(2)}</strong>`;
}

// Image Gallery Functionality
function setupImageGallery() {
    const galleryImages = document.querySelectorAll('.gallery-image');
    const modal = document.createElement('div');
    modal.className = 'gallery-modal';
    modal.innerHTML = `
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <img src="" alt="">
            <div class="image-caption"></div>
        </div>
    `;
    document.body.appendChild(modal);

    galleryImages.forEach(img => {
        img.addEventListener('click', function() {
            const modalImg = modal.querySelector('img');
            const caption = modal.querySelector('.image-caption');
            
            modalImg.src = this.src;
            caption.textContent = this.alt;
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
}

// Notification System
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-message">${message}</span>
            <button class="notification-close">&times;</button>
        </div>
    `;

    document.body.appendChild(notification);

    // Animate in
    setTimeout(() => notification.classList.add('show'), 100);

    // Auto remove
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 5000);

    // Close button
    notification.querySelector('.notification-close').addEventListener('click', function() {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    });
}

// Form AJAX Submission Helper
function submitForm(form, callback) {
    const formData = new FormData(form);
    
    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (callback) callback(data);
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred. Please try again.', 'error');
    });
}

// Utility Functions
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

function formatDate(dateString) {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

// Export for use in other modules
window.RwenzoriGo = {
    showNotification,
    formatCurrency,
    formatDate,
    submitForm
};