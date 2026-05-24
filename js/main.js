document.addEventListener('DOMContentLoaded', () => {
    const dots = document.querySelectorAll('.dot-indicator');
    const readMoreBtn = document.getElementById('readMoreBtn');

    dots.forEach(dot => {
        dot.addEventListener('click', function() {
            document.querySelector('.dot-indicator.active').classList.remove('active');
            this.classList.add('active');
            console.log(`Navigating to slide window index: ${this.dataset.slide}`);
        });
    });

    if (readMoreBtn) {
        readMoreBtn.addEventListener('click', () => {
            alert('Redirecting to full catalog details!');
        });
    }
});



document.addEventListener('DOMContentLoaded', () => {
    // --- Previous Slider JS ---
    const dots = document.querySelectorAll('.dot-indicator');

    if (dots.length > 0) {
        dots.forEach(dot => {
            dot.addEventListener('click', function() {
                // Find and remove the active class from the currently active dot
                const currentActive = document.querySelector('.dot-indicator.active');
                if (currentActive) {
                    currentActive.classList.remove('active');
                }
                // Add the active class to the clicked dot
                this.classList.add('active');
                console.log(`Navigating to slide deck window index: ${this.dataset.slide}`);
            });
        });
    }

    // --- New Blog Interaction JS (Optional/Basic) ---
    const readMoreBtn = document.querySelector('.read-more-btn');
    if (readMoreBtn) {
        readMoreBtn.addEventListener('click', (e) => {
            e.preventDefault(); // Prevent jump to top of page
            console.log('Read more button for Toddler blog clicked.');
            // Implement navigation to the actual blog page here
        });
    }
});

document.addEventListener("DOMContentLoaded", function () {
    const sections = document.querySelectorAll(".hero-section, .categories-section, .new-release-section, .blog-section, .main-footer");
    const navLinks = document.querySelectorAll(".navbar-nav .nav-link");

    const observerOptions = {
        root: null,
        rootMargin: "-20% 0px -60% 0px", // Triggers when section occupies prime viewport area
        threshold: 0
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const currentId = entry.target.getAttribute("id");
                
                navLinks.forEach((link) => {
                    // Remove active status from all elements
                    link.classList.remove("active-nav");
                    
                    // Match the href attribute to the current section ID on screen
                    if (link.getAttribute("href") === `#${currentId}`) {
                        link.classList.add("active-nav");
                    }
                });
            }
        });
    }, observerOptions);

    // Track all registered page blocks
    sections.forEach((section) => observer.observe(section));
});

// Theme toggle: read/persist user preference and toggle dark mode class
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('themeToggle');
    const icon = document.getElementById('themeIcon');

    function applyTheme(theme) {
        if (theme === 'dark') {
            document.documentElement.classList.add('dark-mode');
            if (icon) { icon.className = 'fa-solid fa-sun'; }
        } else {
            document.documentElement.classList.remove('dark-mode');
            if (icon) { icon.className = 'fa-solid fa-moon'; }
        }
    }

    // initialize theme from localStorage or system preference
    const saved = localStorage.getItem('bookstore_theme');
    if (saved) {
        applyTheme(saved);
    } else {
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        applyTheme(prefersDark ? 'dark' : 'light');
    }

    if (toggle) {
        toggle.addEventListener('click', function() {
            const isDark = document.documentElement.classList.contains('dark-mode');
            const newTheme = isDark ? 'light' : 'dark';
            applyTheme(newTheme);
            localStorage.setItem('bookstore_theme', newTheme);
        });
    }
});