// Dynamically load services from backend and render icon, title, description

// Helper function to escape HTML for safe insertion (prevents XSS)
function escapeHtml(text) {
  if (!text) return '';
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

async function fetchServices() {
  if (window.showPageLoader) {
    window.showPageLoader('Loading services...');
  }
  try {
    // Use baseUrl if available, otherwise use the url as-is
    const url = '/service/list';
    const fullUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl(url) : url;
    
    const response = await fetch(fullUrl, {
      headers: { 'Content-Type': 'application/json' }
    });
    
    // Check if response is JSON
    const contentType = response.headers.get('content-type');
    if (!contentType || !contentType.includes('application/json')) {
      console.error('Services API returned non-JSON response');
      if (window.hidePageLoader) {
        window.hidePageLoader();
      }
      return [];
    }
    
    const res = await response.json();
    
    if (res?.success && Array.isArray(res.data)) {
      if (window.hidePageLoader) {
        window.hidePageLoader();
      }
      return res.data;
    }
    if (window.hidePageLoader) {
      window.hidePageLoader();
    }
    return [];
  } catch (e) {
    console.error('Error fetching services:', e);
    if (window.hidePageLoader) {
      window.hidePageLoader();
    }
    return [];
  }
}

function renderServices(services) {
  const container = document.getElementById('services-container');
  if (!container) {
    return;
  }
  
  // fallback if empty
  if (!services || !services.length) {
    container.innerHTML = '<p style="text-align: center; padding: 2rem; color: #6b7280;">No services available at the moment.</p>';
    return;
  }

  // Predefined gradient colors - cycles through for unlimited services
  // Each service gets a consistent color based on its position
  const gradientColors = [
    ['#667eea', '#764ba2'], // Purple
    ['#f093fb', '#f5576c'], // Pink
    ['#4facfe', '#00f2fe'], // Blue
    ['#43e97b', '#38f9d7'], // Green
    ['#fa709a', '#fee140'], // Pink-Yellow
    ['#30cfd0', '#330867'], // Cyan-Purple
    ['#a8edea', '#fed6e3'], // Light Blue-Pink
    ['#ff9a9e', '#fecfef'], // Light Pink
    ['#ffecd2', '#fcb69f'], // Orange
    ['#ff6e7f', '#bfe9ff'], // Red-Blue
    ['#c471ed', '#f64f59'], // Purple-Red
    ['#12c2e9', '#c471ed'], // Blue-Purple
    ['#667eea', '#f093fb'], // Purple-Pink
    ['#4facfe', '#43e97b'], // Blue-Green
    ['#fa709a', '#ff9a9e'], // Pink variations
    ['#30cfd0', '#4facfe'], // Cyan-Blue
    ['#ffecd2', '#fee140'], // Orange-Yellow
    ['#c471ed', '#667eea'], // Purple variations
  ];
  
  // Get gradient for service based on index (cycles through colors)
  function getGradientForService(index) {
    const colors = gradientColors[index % gradientColors.length];
    return `linear-gradient(135deg, ${colors.join(', ')})`;
  }

  // Option: Use same color for all icons (uncomment to use)
  // const sameGradient = getGradientForService(0);
  
  container.innerHTML = services
    .map(
      (s, index) => {
        const iconClass = s.icon || 'fa-solid fa-cog';
        // Option: Same color for all (uncomment line below and comment the next line)
        // const gradient = sameGradient;
        // Cycles through colors - unlimited services, consistent colors
        const gradient = getGradientForService(index);
        
        return `
      <div class="service-card">
        <div class="card-content">
          <div class="service-icon">
            <i class="${escapeHtml(iconClass)}"></i>
          </div>
          <h3>${escapeHtml(s.title || '')}</h3>
          <p>${escapeHtml(s.description || '')}</p>
          <div class="services-view-btn">
            <button>
              <a href="${window.baseUrl ? window.baseUrl('view/service/' + encodeURIComponent(s.slug || '')) : '/view/service/' + encodeURIComponent(s.slug || '')}">
                View More
              </a>
            </button>
            <i class="fa-solid fa-arrow-right"></i>
          </div>
        </div>
      </div>`;
      }
    )
    .join('');
  
  // Trigger animation observer for the newly rendered service cards
  // Use setTimeout to ensure DOM is updated
  setTimeout(() => {
    if (typeof window.observeServiceCards === 'function') {
      window.observeServiceCards();
    } else {
      // Fallback: create observer if function doesn't exist yet
      const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('animate-in');
            observer.unobserve(entry.target);
          }
        });
      }, { root: null, rootMargin: '0px', threshold: 0.15 });
      
      const serviceCards = document.querySelectorAll('.service-card');
      serviceCards.forEach(card => {
        observer.observe(card);
      });
    }
  }, 100);
}

document.addEventListener('DOMContentLoaded', async () => {
  const services = await fetchServices();
  renderServices(services);
});

