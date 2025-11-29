// AOS (Animate On Scroll) initialization
document.addEventListener('DOMContentLoaded', function() {
    // Initialize AOS with custom settings
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            mirror: false,
            offset: 100
        });
    }

    // Add scroll animations for elements without AOS
    const animatedElements = document.querySelectorAll('[data-aos]');
    
    // Intersection Observer for custom animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('aos-animate');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    // Observe all elements with data-aos attribute
    animatedElements.forEach(el => {
        observer.observe(el);
    });

    // Custom animation classes
    addCustomAnimations();
});

function addCustomAnimations() {
    // Add custom CSS for animations
    const style = document.createElement('style');
    style.textContent = `
        [data-aos="custom-fade-in"] {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }
        
        [data-aos="custom-fade-in"].aos-animate {
            opacity: 1;
            transform: translateY(0);
        }
        
        [data-aos="custom-slide-left"] {
            opacity: 0;
            transform: translateX(50px);
            transition: all 0.6s ease;
        }
        
        [data-aos="custom-slide-left"].aos-animate {
            opacity: 1;
            transform: translateX(0);
        }
        
        [data-aos="custom-slide-right"] {
            opacity: 0;
            transform: translateX(-50px);
            transition: all 0.6s ease;
        }
        
        [data-aos="custom-slide-right"].aos-animate {
            opacity: 1;
            transform: translateX(0);
        }
        
        [data-aos="custom-zoom-in"] {
            opacity: 0;
            transform: scale(0.9);
            transition: all 0.6s ease;
        }
        
        [data-aos="custom-zoom-in"].aos-animate {
            opacity: 1;
            transform: scale(1);
        }
        
        /* Pulse animation for notifications */
        .pulse {
            animation: pulse 1s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        /* Floating animation */
        .float {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        /* Loading spinner */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #6366f1;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    `;
    document.head.appendChild(style);
}

// Utility function to add loading state to buttons
function setButtonLoading(button, isLoading) {
    if (isLoading) {
        button.disabled = true;
        button.dataset.originalText = button.innerHTML;
        button.innerHTML = '<span class="loading-spinner"></span> Loading...';
    } else {
        button.disabled = false;
        button.innerHTML = button.dataset.originalText;
    }
}

// Smooth scroll to element
function smoothScrollTo(element, offset = 0) {
    const elementPosition = element.getBoundingClientRect().top;
    const offsetPosition = elementPosition + window.pageYOffset - offset;

    window.scrollTo({
        top: offsetPosition,
        behavior: 'smooth'
    });
}

// Debounce function for performance
function debounce(func, wait, immediate) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            timeout = null;
            if (!immediate) func(...args);
        };
        const callNow = immediate && !timeout;
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
        if (callNow) func(...args);
    };
}

// Throttle function for performance
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

// Export utility functions
window.AOSUtils = {
    setButtonLoading,
    smoothScrollTo,
    debounce,
    throttle
};