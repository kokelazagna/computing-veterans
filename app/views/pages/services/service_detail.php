<?php
// Get connection from global scope (set by route.php)
global $conn;
if (!isset($conn)) {
    // Fallback: load connection if not available
    require_once __DIR__ . '/../../../../app/config/connection.php';
}
require_once __DIR__ . '/../../../../app/models/service_model.php';

// Support slug-based URLs like view/service/{slug}
$url = trim($_GET['url'] ?? '');
$urlParts = array_filter(explode('/', $url), function($part) {
    return !empty($part) && strtolower($part) !== 'cv';
});
$urlParts = array_values($urlParts);

// Expected after filtering: ['view', 'service', '{slug}']
$slug = $urlParts[2] ?? ($_GET['slug'] ?? null);

if (empty($slug)) {
    header('Location: /');
    exit;
}

$serviceResult = getServiceBySlugFull($slug, $conn);
if (!$serviceResult['success'] || empty($serviceResult['data'])) {
    header('Location: /');
    exit;
}

$service = $serviceResult['data'][0];
$benefits = $service['benefits'] ?? [];
$included = $service['included'] ?? [];
$process = $service['process'] ?? [];

// Get gradient color for icon (same logic as services.js)
$gradientColors = [
    ['#667eea', '#764ba2'], ['#f093fb', '#f5576c'], ['#4facfe', '#00f2fe'],
    ['#43e97b', '#38f9d7'], ['#fa709a', '#fee140'], ['#30cfd0', '#330867'],
    ['#a8edea', '#fed6e3'], ['#ff9a9e', '#fecfef'], ['#ffecd2', '#fcb69f'],
    ['#ff6e7f', '#bfe9ff'], ['#c471ed', '#f64f59'], ['#12c2e9', '#c471ed'],
    ['#667eea', '#f093fb'], ['#4facfe', '#43e97b'], ['#fa709a', '#ff9a9e'],
    ['#30cfd0', '#4facfe'], ['#ffecd2', '#fee140'], ['#c471ed', '#667eea'],
];
$serviceIdForColor = (int)($service['service_id'] ?? 0);
$iconGradient = 'linear-gradient(135deg, ' . implode(', ', $gradientColors[$serviceIdForColor % count($gradientColors)]) . ')';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($service['title']) ?> - Computing Veterans</title>
  <?php 
  include __DIR__ . '/../../../includes/head_common.php';
  require_once __DIR__ . '/../../../../app/config/base_path.php';
  ?>
  <link rel="stylesheet" href="<?= baseUrl('assets/public/css/style.css') ?>">
  <link rel="stylesheet" href="<?= baseUrl('assets/public/css/animation.css') ?>">
  <link rel="stylesheet" href="<?= baseUrl('assets/public/css/services.css') ?>">
</head>
<body data-auto-loader="true">
  <?php
  $activePage = 'services';
  $showStaffLink = false;
  include __DIR__ . '/../../../includes/navbar.php';
  ?>
  <main class="container main">
    <section class="hero hero-sec">
        <!-- <div class="back-home-button">
         <a href="<?= baseUrl() ?>"> <i class="fas fa-arrow-left"></i> Back to Home</a>
        </div> -->
      <div class="hero-content-container">
        <div class="hero-content">
            <h1 class="hero-title"><?= htmlspecialchars($service['title']) ?></h1>
            <p class="hero-description">
            <?= htmlspecialchars($service['description']) ?>
            </p>
            <div class="hero-buttons">
            <button class="btn btn-primary"><a href="<?= baseUrl('#contact')?>">Get Started</a></button>
            <button class="btn btn-secondary"><a href="<?= baseUrl('#contact')?>">Schedule Consultation</a></button>
            </div>
        </div>
        <div class="hero-image">
            <?php if (!empty($service['image'])): ?>
                <img src="<?= baseUrl('assets/public/images/service_imgs/' . htmlspecialchars($service['image'])) ?>" alt="<?= htmlspecialchars($service['title']) ?>" />
            <?php else: ?>
                <img src="https://images.pexels.com/photos/3861969/pexels-photo-3861969.jpeg?auto=compress&cs=tinysrgb&w=600&h=400" alt="<?= htmlspecialchars($service['title']) ?>" />
            <?php endif; ?>
        </div>
      </div>
    </section>

    <?php if (!empty($benefits)): ?>
    <section class="services benefits">
      <div class="container">
        <div class="section-header services">
          <h3>Key Benefits</h3>
          <p>Discover the advantages of choosing <?= htmlspecialchars($service['title']) ?> for your business</p>
        </div>
        <div class="benefits-grid">
          <?php foreach ($benefits as $benefit): ?>
          <div class="benefit-card">
            <div class="benefit-icon">
              <?php if (!empty($benefit['icon'])): ?>
                <i class="<?= htmlspecialchars($benefit['icon']) ?>"></i>
              <?php else: ?>
                <i class="fas fa-check"></i>
              <?php endif; ?>
            </div>
            <h3><?= htmlspecialchars($benefit['title']) ?></h3>
            <?php if (!empty($benefit['description'])): ?>
              <p><?= htmlspecialchars($benefit['description']) ?></p>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($included)): ?>
    <section class="about">
      <div class="container">
        <div class="section-header about">
          <h3>What's Included</h3>
          <p>Everything you need to get started with <?= htmlspecialchars($service['title']) ?></p>
        </div>
        <div class="whats-included-content">
          <div class="included-grid">
            <div class="included-list">
              <?php 
              $midPoint = ceil(count($included) / 2);
              foreach (array_slice($included, 0, $midPoint) as $item): 
              ?>
              <div class="included-item">
                <i class="fa-solid fa-circle-check"></i>
                <span><?= htmlspecialchars($item['title']) ?></span>
              </div>
              <?php endforeach; ?>
            </div>
            <?php if (count($included) > $midPoint): ?>
            <div class="included-list">
              <?php foreach (array_slice($included, $midPoint) as $item): ?>
              <div class="included-item">
                <i class="fa-solid fa-circle-check"></i>
                <span><?= htmlspecialchars($item['title']) ?></span>
              </div>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <section class="process">
      <h2 class="section-title">Our Process</h2>
      <div class="process-grid">
        <div class="process-card">
          <div class="process-number">1</div>
          <h3>Assessment</h3>
          <p>Evaluate your current infrastructure and define cloud objectives</p>
        </div>
        <div class="process-card">
          <div class="process-number">2</div>
          <h3>Planning</h3>
          <p>Design custom cloud architecture and migration strategy</p>
        </div>
        <div class="process-card">
          <div class="process-number">3</div>
          <h3>Migration</h3>
          <p>Execute seamless transition with zero downtime</p>
        </div>
        <div class="process-card">
          <div class="process-number">4</div>
          <h3>Optimization</h3>
          <p>Continuous monitoring and cost optimization</p>
        </div>
      </div>
    </section>

    <section class="cta">
      <h2>Ready to Get Started?</h2>
      <p>Let our experts help you implement <?= htmlspecialchars($service['title']) ?> solutions that drives real results for your business.</p>
      <button class="btn btn-cta"><a href="<?= baseUrl('#contact')?>">Contact Us Today</a></button>
    </section>
  </main>

  <?php include __DIR__ . '/../../../includes/footer.php'; ?>

  <!-- Back to Top Button -->
  <button id="back-to-top" aria-label="Back to top">
    <i data-lucide="arrow-up"></i>
  </button>
  <script src="<?= baseUrl('assets/public/js/scroll-animations.js') ?>"></script>
  <script>
    // Re-initialize Lucide icons for back-to-top button (main.js already loaded in navbar)
    if (window.lucide) {
      lucide.createIcons();
    }
  </script>
</body>
</html>

