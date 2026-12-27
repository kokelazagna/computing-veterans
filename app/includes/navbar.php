<?php

$activePage = $activePage ?? 'home';
$showStaffLink = $showStaffLink ?? false;

if (!function_exists('baseUrl')) {
    require_once __DIR__ . '/../config/base_path.php';
}


$isHomePage = ($activePage === 'home');

$homeLink     = $isHomePage ? '#home'     : baseUrl();
$servicesLink = $isHomePage ? '#services' : baseUrl('#services');
$aboutLink    = $isHomePage ? '#about'    : baseUrl('#about');
$featuresLink = $isHomePage ? '#features' : baseUrl('#features');
$contactLink  = $isHomePage ? '#contact'  : baseUrl('#contact');
?>

<!-- Navigation -->
<nav class="navbar">
  <div class="container">
    <a href="<?= $homeLink ?>" class="logo">
      <img src="<?= baseUrl('assets/public/images/pub_images/logo1.png') ?>" alt="Computing Veterans Logo" class="logo-image">
      <span class="logo-text">Computing <span style="color: #09757a;">Veterans</span></span>
    </a>

    <div class="nav-links">

      <!-- <a href="<?= $homeLink ?>" class="nav-link home <?= $activePage === 'home' ? 'active' : '' ?>">
        Home
      </a> -->

      <div class="nav-dropdown">
        <a href="javascript:void(0)" class="nav-link dropdown-toggle <?= in_array($activePage, ['services','products']) ? 'active' : '' ?>">
          What We Do
          <i class="fa-solid fa-chevron-down" style="margin-left: 0.5rem; font-size: 0.75rem;"></i>
        </a>
        <div class="dropdown-menu">
          <a href="<?= $servicesLink ?>" class="dropdown-item <?= $activePage === 'services' ? 'active' : '' ?>">
            Services
          </a>
          <a href="<?= baseUrl('view/products') ?>" class="dropdown-item <?= $activePage === 'products' ? 'active' : '' ?>">
            Products
          </a>
        </div>
      </div>

      <div class="nav-dropdown">
        <a href="javascript:void(0)" class="nav-link dropdown-toggle <?= in_array($activePage, ['about','features','csr']) ? 'active' : '' ?>">
          Who We Are
          <i class="fa-solid fa-chevron-down" style="margin-left: 0.5rem; font-size: 0.75rem;"></i>
        </a>
        <div class="dropdown-menu">
          <a href="<?= $aboutLink ?>" class="dropdown-item <?= $activePage === 'about' ? 'active' : '' ?>">
            About
          </a>
          <a href="<?= $featuresLink ?>" class="dropdown-item <?= $activePage === 'features' ? 'active' : '' ?>">
            Why Choose Us
          </a>
          <a href="<?= baseUrl('view/csr') ?>" class="dropdown-item <?= $activePage === 'csr' ? 'active' : '' ?>">
            CSR
          </a>
        </div>
      </div>

      <a href="<?= baseUrl('view/news') ?>" class="nav-link news <?= $activePage === 'news' ? 'active' : '' ?>">
        Media Updates
      </a>

      <a href="<?= $contactLink ?>" class="nav-link contact <?= $activePage === 'contact' ? 'active' : '' ?>">
        Contact Us
      </a>

      <!-- <?php if ($showStaffLink): ?>
        <a href="<?= baseUrl('login') ?>" class="nav-link admin">
          <i class="fa-solid fa-user-shield"></i> Staff
        </a>
      <?php endif; ?> -->

    </div>

    <button class="mobile-menu-btn">
      <i data-lucide="menu"></i>
    </button>
  </div>
</nav>

<script src="https://unpkg.com/lucide@latest"></script>
<script src="<?= baseUrl('assets/public/js/main.js') ?>"></script>
