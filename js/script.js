// Enhanced JavaScript for VJ Infratech

document.addEventListener('DOMContentLoaded', function() {
    // Initialize enhanced carousels
    const heroCarousel = new bootstrap.Carousel(document.getElementById('heroCarousel'), {
        interval: 6000,
        wrap: true,
        touch: true
    });
    
    const testimonialCarousel = new bootstrap.Carousel(document.getElementById('testimonialCarousel'), {
        interval: 8000,
        wrap: true
    });
    
    const brandCarousel = new bootstrap.Carousel(document.getElementById('brandCarousel'), {
        interval: 3000,
        wrap: true
    });
    
    // Enhanced navbar scroll effect
    const navbar = document.querySelector('.navbar');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
            navbar.classList.add('navbar-scrolled', 'shadow');
        } else {
            navbar.classList.remove('navbar-scrolled', 'shadow');
        }
    });
    
    // Counter animation for stats
    const statNumbers = document.querySelectorAll('.stat-number');
    const statsSection = document.querySelector('.hero-stats');
    
    const animateCounters = () => {
        statNumbers.forEach(stat => {
            const target = parseInt(stat.getAttribute('data-target'));
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;
            
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    stat.textContent = target + '+';
                    clearInterval(timer);
                } else {
                    stat.textContent = Math.floor(current) + '+';
                }
            }, 16);
        });
    };
    
    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
                
                // Start counter animation when stats section is visible
                if (entry.target.classList.contains('hero-stats')) {
                    animateCounters();
                }
            }
        });
    }, observerOptions);
    
    // Observe elements for animation
    document.querySelectorAll('.service-card, .project-card, .testimonial-card').forEach(el => {
        observer.observe(el);
    });
    
    if (statsSection) {
        observer.observe(statsSection);
    }
    
    // Enhanced smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                window.scrollTo({
                    top: target.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Parallax effect for hero section
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const hero = document.querySelector('.hero-section');
        if (hero) {
            hero.style.transform = `translateY(${scrolled * 0.5}px)`;
        }
    });
    
    // Enhanced hover effects for service cards
    const serviceCards = document.querySelectorAll('.service-card');
    serviceCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.zIndex = '10';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.zIndex = '1';
        });
    });
    
    // Loading states for buttons
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (this.classList.contains('btn-loading')) {
                e.preventDefault();
                const originalText = this.innerHTML;
                this.innerHTML = '<span class="loading-spinner"></span> Loading...';
                this.disabled = true;
                
                // Reset after 2 seconds for demo
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.disabled = false;
                }, 2000);
            }
        });
    });
    
    // Dynamic year in footer
    const yearElement = document.querySelector('#current-year');
    if (yearElement) {
        yearElement.textContent = new Date().getFullYear();
    }
    
    // Enhanced image lazy loading
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }
    
    console.log('VJ Infratech Enhanced Website Loaded Successfully!');
});

// Enhanced service cards interactions
const serviceCards = document.querySelectorAll('.service-card');

serviceCards.forEach((card, index) => {
    card.addEventListener('mouseenter', function() {
        // Add specific hover class based on service type
        this.classList.add(`service-hover-${index + 1}`);
        
        // Animate the service icon
        const icon = this.querySelector('.service-icon i');
        icon.style.animation = 'bounce 0.6s ease';
    });
    
    card.addEventListener('mouseleave', function() {
        // Remove hover classes
        for (let i = 1; i <= 3; i++) {
            this.classList.remove(`service-hover-${i}`);
        }
    });
});

// Service stats counter animation
const serviceStats = document.querySelector('.services-stats');
const serviceStatNumbers = document.querySelectorAll('.services-stats .stat-number');

const observeServiceStats = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            serviceStatNumbers.forEach(stat => {
                const target = parseInt(stat.textContent.replace('+', '').replace('%', ''));
                const isPercentage = stat.textContent.includes('%');
                let current = 0;
                const duration = 2000;
                const step = target / (duration / 16);
                
                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        stat.textContent = isPercentage ? target + '%' : target + '+';
                        clearInterval(timer);
                    } else {
                        stat.textContent = isPercentage ? 
                            Math.floor(current) + '%' : 
                            Math.floor(current) + '+';
                    }
                }, 16);
            });
            observeServiceStats.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

if (serviceStats) {
    observeServiceStats.observe(serviceStats);
}

// Navigation Active State Management
function setActiveNavItem() {
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    
    navLinks.forEach(link => {
        const linkPage = link.getAttribute('href');
        
        // Remove active class from all links
        link.classList.remove('active');
        
        // Add active class to current page link
        if (linkPage === currentPage) {
            link.classList.add('active');
        }
        
        // Handle home page special case
        if (currentPage === '' || currentPage === 'index.php' && linkPage === 'index.php') {
            link.classList.add('active');
        }
    });
}

// Initialize navigation when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    setActiveNavItem();
    
    // Update active state when navigating (for SPA-like behavior)
    document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
        link.addEventListener('click', function() {
            // Remove active class from all links
            document.querySelectorAll('.navbar-nav .nav-link').forEach(l => {
                l.classList.remove('active');
            });
            
            // Add active class to clicked link
            this.classList.add('active');
        });
    });
});