<!-- Footer -->
<footer class="footer">
  <div class="container">
    <div class="footer-content">
      <div class="footer-about">
        <?php
        if (!function_exists('baseUrl')) {
            require_once __DIR__ . '/../config/base_path.php';
        }
        $homeLink = baseUrl('');
        ?>
        <a href="<?= $homeLink ?>" class="logo">
          <img src="<?= baseUrl('assets/public/images/pub_images/logo1.png') ?>" alt="Computing Veterans Logo" class="logo-image">
          <span class="logo-text" style="color: #fff">Computing <span style="color: #09757a;">Veterans</span></span>
        </a>
        <p>Your trusted partner for innovative IT solutions and digital transformation.</p>
        <div class="social-links">
          <a href="https://www.facebook.com/share/1C8DcRXLCM/" aria-label="Facebook"><i data-lucide="facebook"></i></a>
          <a href="https://x.com/computeveterans" aria-label="Twitter"><i data-lucide="twitter"></i></a>
          <a href="https://www.linkedin.com/company/computingveterans/" aria-label="LinkedIn"><i data-lucide="linkedin"></i></a>
          <a href="https://www.instagram.com/computingveterans/" aria-label="insta"><i data-lucide="instagram"></i></a>
          <a href="https://www.youtube.com/@ComputingVeterans" aria-label="insta"><i data-lucide="youtube"></i></a>
          <a href="https://www.tiktok.com/@computing_veterans" aria-label="tiktok">
            <img src="https://cdn.simpleicons.org/tiktok/ffffff" alt="TikTok" width="20" height="20">
          </a>
        </div>
      </div>
      <div class="footer-links">
        <div class="footer-services">
          <h3>Services</h3>
          <ul>
            <?php
            if (!function_exists('getBasePath')) {
                require_once __DIR__ . '/../config/base_path.php';
            }
            $base = getBasePath();
            $servicesHash = $base ? $base . '/#services' : '/#services';
            ?>
            <li><a href="<?= $servicesHash ?>">Cloud Computing</a></li>
            <li><a href="<?= $servicesHash ?>">Internt Connectivity</a></li>
            <li><a href="<?= $servicesHash ?>">ICT Gadgets sales and repairs</a></li>
            <li><a href="<?= $servicesHash ?>">Online Visibility</a></li>
            <li><a href="<?= $servicesHash ?>">Office Security Systems</a></li>
            <li><a href="<?= $servicesHash ?>">IT advisory and Training</a></li>
          </ul>
        </div>
      </div>
      <div class="footer-links">
        <div class="footer-quick-links">
          <h3>Quick Links</h3>
          <ul>
            <?php
            if (!function_exists('baseUrl')) {
                require_once __DIR__ . '/../config/base_path.php';
            }
            ?>
            <li><a href="<?= baseUrl('') ?>">Home</a></li>
            <li><a href="<?= baseUrl('#services') ?>">Services</a></li>
            <li><a href="<?= baseUrl('view/products') ?>">Products</a></li>
            <li><a href="<?= baseUrl('view/news') ?>">News</a></li>
            <li><a href="<?= baseUrl('#about') ?>">About</a></li>
            <li><a href="<?= baseUrl('#features') ?>">Why Choose Us</a></li>
            <li><a href="<?= baseUrl('#contact') ?>">Contact</a></li>
          </ul>
        </div>
      </div>
      <!-- <div class="footer-newsletter">
        <h3>Newsletter</h3>
        <p>Subscribe to our newsletter for the latest updates and news.</p>
        <form class="newsletter-form">
          <input type="email" placeholder="Your email address" required>
          <button type="submit">
            <i data-lucide="send"></i>
          </button>
        </form>
      </div> -->
    </div>
    <div class="footer-bottom">
      <p>&copy; 2025 Computing Veterans. All rights reserved.</p>
    </div>
  </div>
</footer>
<script src="https://unpkg.com/lucide@latest"></script>
<script>
  // Initialize Lucide icons when DOM is ready or if already loaded
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
      if (window.lucide) {
        lucide.createIcons();
      }
    });
  } else {
    // DOM is already loaded
    if (window.lucide) {
      lucide.createIcons();
    }
  }
</script>
