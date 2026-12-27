// Prevent duplicate initialization
if (window.mainJsInitialized) {
  // Already initialized, just re-init Lucide icons if needed
  if (window.lucide) {
    lucide.createIcons();
  }
} else {
  window.mainJsInitialized = true;

  // Wait for DOM and Lucide to be ready
  const initMain = () => {
    // Initialize Lucide icons
    if (window.lucide) {
      lucide.createIcons();
    }

    // Mobile menu toggle
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const navLinks = document.querySelector('.nav-links');

    if (mobileMenuBtn && navLinks) {
      // Remove existing listeners to prevent duplicates
      const newBtn = mobileMenuBtn.cloneNode(true);
      mobileMenuBtn.parentNode.replaceChild(newBtn, mobileMenuBtn);
      
      newBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        navLinks.classList.toggle('active');
        newBtn.innerHTML = navLinks.classList.contains('active') 
          ? '<i data-lucide="x"></i>' 
          : '<i data-lucide="menu"></i>';
        if (window.lucide) {
          lucide.createIcons();
        }
      });

      // Smooth scrolling for anchor links
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
          e.preventDefault();
          
          const targetId = this.getAttribute('href');
          if (targetId === '#') return;
          
          const targetElement = document.querySelector(targetId);
          if (targetElement) {
            // Close mobile menu if open
            if (navLinks && navLinks.classList.contains('active')) {
              navLinks.classList.remove('active');
              newBtn.innerHTML = '<i data-lucide="menu"></i>';
              if (window.lucide) {
                lucide.createIcons();
              }
            }
            
            window.scrollTo({
              top: targetElement.offsetTop,
              behavior: 'smooth'
            });
          }
        });
      });
    }

    // Back to top button
    const backToTopBtn = document.getElementById('back-to-top');
    if (backToTopBtn) {
      window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
          backToTopBtn.classList.add('visible');
        } else {
          backToTopBtn.classList.remove('visible');
        }
      });

      backToTopBtn.addEventListener('click', () => {
        window.scrollTo({
          top: 0,
          behavior: 'smooth'
        });
      });
    }

    // Animate statistics
    const animateStats = () => {
      const statNumbers = document.querySelectorAll('.stat-number');
      
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const target = entry.target;
            const count = parseInt(target.getAttribute('data-count'));
            const duration = 2000; // 2 seconds
            const step = count / (duration / 16); // 60fps
            let current = 0;
            
            const updateCount = () => {
              current += step;
              if (current < count) {
                target.textContent = Math.ceil(current);
                requestAnimationFrame(updateCount);
              } else {
                target.textContent = count;
              }
            };
            
            updateCount();
            observer.unobserve(target);
          }
        });
      }, { threshold: 0.5 });

      statNumbers.forEach(stat => {
        observer.observe(stat);
      });
    };

    // Initialize animations
    const animateOnScroll = () => {
      const elements = document.querySelectorAll('.animate-on-scroll');
      
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('animate-fade-in');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.1 });

      elements.forEach(element => {
        observer.observe(element);
      });
    };

    // Call animation functions
    animateStats();
    animateOnScroll();
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMain);
  } else {
    // DOM already loaded
    initMain();
  }
}
