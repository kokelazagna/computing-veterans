<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Corporate Social Responsibility at Computing Veterans: Our commitment to sustainability, social equity, and community impact." />
  <title>Corporate Social Responsibility - Computing Veterans</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/lucide@latest/" rel="stylesheet">
  <?php 
  require_once __DIR__ . '/../../config/base_path.php';
  include __DIR__ . '/../../includes/head_common.php'; 
  ?>
  <link rel="stylesheet" href="<?= baseUrl('assets/public/css/style.css') ?>">
  <link rel="stylesheet" href="<?= baseUrl('assets/public/css/csr.css') ?>">
</head>
<body data-auto-loader="true">
  <?php
  $activePage = 'csr';
  $showStaffLink = true;
  include __DIR__ . '/../../includes/navbar.php';
  ?>
  <main class="container main csr-main">
    <!-- Introduction Section -->
    <section class="csr-intro">
      <div class="intro-content">
        <h1>Corporate Social Responsibility</h1>
        <p class="intro-text">
          At Computing Veterans, we recognize that our responsibility extends far beyond delivering exceptional technology solutions. Our commitment to Corporate Social Responsibility reflects our fundamental belief that business success and societal progress are inextricably linked. We integrate ethical practices, environmental stewardship, and social equity into every aspect of our operations, ensuring that our growth contributes positively to the communities we serve and the planet we share.
        </p>
        <p class="intro-subtext">
          Our CSR strategy is aligned with the United Nations Sustainable Development Goals and science-based climate targets, demonstrating our commitment to measurable, accountable action that creates lasting value for stakeholders while advancing global sustainability objectives.
        </p>
      </div>
    </section>

    <!-- Our Programs Section -->
    <section class="csr-programs">
      <div class="section-header">
        <h2>Our Programs</h2>
        <p class="section-description">
          We are committed to creating positive change through strategic initiatives that address critical social, environmental, and economic challenges. Our programs are designed to make a meaningful difference in the communities we serve.
        </p>
      </div>
      <div class="cards-grid" id="programsGrid">
        <div class="loading-state">
          <i class="fas fa-spinner fa-spin"></i> Loading programs...
        </div>
      </div>
    </section>

    <!-- Our Impact Section -->
    <section class="csr-impact">
      <div class="section-header">
        <h2>Our Impact</h2>
        <p class="section-description">
          Through our CSR initiatives, we have created measurable positive change across multiple dimensions. These impact stories represent our ongoing commitment to making a difference.
        </p>
      </div>
      <div class="cards-grid" id="impactsGrid">
        <div class="loading-state">
          <i class="fas fa-spinner fa-spin"></i> Loading impacts...
        </div>
      </div>
    </section>
  </main>

  <!-- Modal for Full Description -->
  <div id="csrModal" class="csr-modal" style="display: none;">
    <div class="modal-overlay" onclick="closeCsrModal()"></div>
    <div class="modal-content">
      <button class="modal-close" onclick="closeCsrModal()">&times;</button>
      <div class="modal-body" id="modalBody">
        <!-- Content will be loaded here -->
      </div>
    </div>
  </div>

  <?php include __DIR__ . '/../../includes/footer.php'; ?>
  
  <!-- Back to Top Button -->
  <button id="back-to-top" aria-label="Back to top">
    <i data-lucide="arrow-up"></i>
  </button>
  <script type="module" src="<?= baseUrl('assets/public/js/csr/csr_display.js') ?>"></script>
</body>
</html>

