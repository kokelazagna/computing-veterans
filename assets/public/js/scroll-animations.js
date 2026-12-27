// Scroll-triggered animations using Intersection Observer
// Make observer accessible globally for service cards loaded dynamically
let animationObserver = null;

function initAnimationObserver() {
  if (animationObserver) return animationObserver;
  
  // Create Intersection Observer
  const observerOptions = {
    root: null,
    rootMargin: '0px',
    threshold: 0.15 // Trigger when 15% of element is visible
  };

  animationObserver = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('animate-in');
        // Stop observing once animated
        animationObserver.unobserve(entry.target);
      }
    });
  }, observerOptions);

  return animationObserver;
}

// Function to observe service cards (can be called after cards are dynamically loaded)
function observeServiceCards() {
  const observer = initAnimationObserver();
  const serviceCards = document.querySelectorAll('.service-card:not(.animate-in)');
  
  // Observe each service card individually
  serviceCards.forEach(card => {
    observer.observe(card);
  });
}

document.addEventListener('DOMContentLoaded', function() {
  const observer = initAnimationObserver();

  // Services Section Animations
  const servicesHeader = document.querySelector('.section-header.services h3');
  const servicesText = document.querySelector('.section-header.services p');
  
  if (servicesHeader) {
    observer.observe(servicesHeader);
  }
  if (servicesText) {
    observer.observe(servicesText);
  }
  
  // Try to observe service cards if they exist (they might be loaded dynamically)
  observeServiceCards();

  // Why Choose Us Section Animations
  const whyUsHeader = document.querySelector('.section-header.why-us h3');
  const whyUsTexts = document.querySelectorAll('.section-header.why-us p');
  
  if (whyUsHeader) {
    observer.observe(whyUsHeader);
  }
  whyUsTexts.forEach(text => {
    observer.observe(text);
  });

  // About Section Animations
  const aboutHeader = document.querySelector('.section-header.about h3');
  const aboutText = document.querySelector('.section-header.about p');
  const aboutTextBlock = document.querySelector('.about-text-block');
  const aboutImageBlock = document.querySelector('.about-image-block');
  const aboutFeaturesImage = document.querySelector('.about-features-image');
  const aboutFeatureItems = document.querySelectorAll('.about-feature-item');
  const aboutValueItems = document.querySelectorAll('.about-value-item');

  if (aboutHeader) {
    observer.observe(aboutHeader);
  }
  if (aboutText) {
    observer.observe(aboutText);
  }
  if (aboutTextBlock) {
    observer.observe(aboutTextBlock);
  }
  if (aboutImageBlock) {
    observer.observe(aboutImageBlock);
  }
  if (aboutFeaturesImage) {
    observer.observe(aboutFeaturesImage);
  }
  // Observe each feature item individually
  aboutFeatureItems.forEach(item => {
    observer.observe(item);
  });
  // Observe each value item individually
  aboutValueItems.forEach(item => {
    observer.observe(item);
  });
});

// Export function for use in other scripts
if (typeof window !== 'undefined') {
  window.observeServiceCards = observeServiceCards;
}

