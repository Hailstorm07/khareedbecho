document.addEventListener('DOMContentLoaded', function() {
    initBootstrap5Components();
    initAnimations();
    initProductCards();
    initStickyHeader();
    initMobileMenu();
    initSmoothScrolling();
    enhanceSearch();
    makeTablesResponsive();
    setupResponsiveImages();
});

function initBootstrap5Components() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    setupFormValidation();
}

function setupFormValidation() {
    const forms = document.querySelectorAll('.needs-validation');

    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
}

function initAnimations() {
    const sections = document.querySelectorAll('section, .fwhite, .bannar');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1
    });
    
    sections.forEach(section => {
        observer.observe(section);
    });
    
    const items = document.querySelectorAll('.product-card, .category-card');
    const itemObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = Array.from(items).indexOf(entry.target) * 0.1;
                entry.target.style.animationDelay = `${delay}s`;
                entry.target.classList.add('slide-up');
                itemObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1
    });
    
    items.forEach(item => {
        itemObserver.observe(item);
    });
}

function initProductCards() {
    const productCards = document.querySelectorAll('.product-card');
    
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
            this.style.boxShadow = 'var(--shadow-lg)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = 'var(--shadow-md)';
        });
        
        const quickViewBtn = card.querySelector('.quick-view-btn');
        if (quickViewBtn) {
            quickViewBtn.addEventListener('click', function(e) {
                e.preventDefault();
                // Quick view functionality would be implemented here
            });
        }
    });
}

function initStickyHeader() {
    const header = document.getElementById('header');
    if (!header) return;
    
    const headerHeight = header.offsetHeight;
    let lastScrollTop = 0;
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > 10) {
            header.style.boxShadow = 'var(--shadow-lg)';
        } else {
            header.style.boxShadow = 'var(--shadow-md)';
        }
        
        if (scrollTop > lastScrollTop && scrollTop > headerHeight) {
            header.style.transform = `translateY(-${headerHeight}px)`;
        } else {
            header.style.transform = 'translateY(0)';
        }
        
        lastScrollTop = scrollTop;
    });
}

function initMobileMenu() {
    const menuToggle = document.querySelector('.navbar-toggler');
    
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            const target = document.querySelector(this.getAttribute('data-bs-target'));
            if (target) {
                target.classList.toggle('show');
            }
            this.classList.toggle('active');
        });
    }
    
    const oldMenuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');
    
    if (oldMenuToggle && navLinks) {
        oldMenuToggle.addEventListener('click', function() {
            navLinks.classList.toggle('active');
            this.classList.toggle('active');
        });
    }
}

function makeTablesResponsive() {
    const tables = document.querySelectorAll('table:not(.table-responsive)');
    tables.forEach(function(table) {
        if (!table.parentElement.classList.contains('table-responsive')) {
            const wrapper = document.createElement('div');
            wrapper.classList.add('table-responsive');
            table.parentNode.insertBefore(wrapper, table);
            wrapper.appendChild(table);
            
            if (!table.classList.contains('table')) {
                table.classList.add('table');
            }
        }
    });
}

function setupResponsiveImages() {
    const images = document.querySelectorAll('img:not(.img-fluid):not(.navbar-brand img):not(.logo img)');
    images.forEach(function(img) {
        if (!img.classList.contains('img-thumbnail') && 
            !img.classList.contains('rounded-circle')) {
            img.classList.add('img-fluid');
        }
    });
}

function initSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                const headerHeight = document.getElementById('header')?.offsetHeight || 0;
                const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - headerHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
}

function enhanceSearch() {
    const searchInput = document.querySelector('.larger-input');
    if (!searchInput) return;
    
    searchInput.addEventListener('focus', function() {
        this.parentElement.classList.add('focused');
    });
    
    searchInput.addEventListener('blur', function() {
        this.parentElement.classList.remove('focused');
    });
    
    searchInput.addEventListener('input', function() {
        // Autocomplete functionality would be implemented here
    });
}

function showToast(message, type = 'info') {
    let toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container';
        document.body.appendChild(toastContainer);
    }
    
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    
    toastContainer.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('show');
    }, 10);
    
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => {
            toastContainer.removeChild(toast);
        }, 300);
    }, 3000);
}

function addToastStyles() {
    if (document.getElementById('toast-styles')) return;
    
    const style = document.createElement('style');
    style.id = 'toast-styles';
    style.textContent = `
        .toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
        }
        
        .toast {
            padding: 12px 20px;
            margin-bottom: 10px;
            border-radius: 4px;
            color: white;
            box-shadow: 0 3px 6px rgba(0,0,0,0.16);
            transform: translateX(100%);
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .toast.show {
            transform: translateX(0);
            opacity: 1;
        }
        
        .toast-success {
            background-color: var(--success, #4caf50);
        }
        
        .toast-error {
            background-color: var(--danger, #f44336);
        }
        
        .toast-info {
            background-color: var(--primary, #2196f3);
        }
        
        .toast-warning {
            background-color: var(--warning, #ff9800);
        }
    `;
    
    document.head.appendChild(style);
}

addToastStyles();

// Example usage of toast notifications
// showToast('Item added to favorites!', 'success');
// showToast('Please login to continue', 'warning');
// showToast('Error loading data', 'error');
// showToast('New message received', 'info');