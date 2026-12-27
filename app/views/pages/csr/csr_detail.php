<?php
// Get connection from global scope (set by route.php)
global $conn;
if (!isset($conn)) {
    require_once __DIR__ . '/../../../../app/config/connection.php';
}
require_once __DIR__ . '/../../../../app/services/csr_service.php';
require_once __DIR__ . '/../../../../app/config/base_path.php';

// Parse URL to get type and ID
$url = trim($_GET['url'] ?? '');

// Filter out empty parts and 'cv' base path (same as route.php)
$urlParts = array_filter(explode('/', $url), function($part) {
    return !empty($part) && strtolower($part) !== 'cv';
});
$urlParts = array_values($urlParts); // Re-index

// URL structure after filtering: ['view', 'csr', 'program', '1'] or ['view', 'csr', 'impact', '1']
$type = $urlParts[2] ?? ''; // 'program' or 'impact' (3rd element, index 2)
$itemId = $urlParts[3] ?? ''; // ID (4th element, index 3)

if (!in_array($type, ['program', 'impact']) || !is_numeric($itemId)) {
    header('Location: ' . baseUrl('view/csr'));
    exit;
}

// Fetch the item
if ($type === 'program') {
    $itemResult = getCsrProgramByIdService($itemId, $conn);
} else {
    $itemResult = getCsrImpactByIdService($itemId, $conn);
}

if (!$itemResult['success'] || empty($itemResult['data'])) {
    header('Location: ' . baseUrl('view/csr'));
    exit;
}

$item = $itemResult['data'][0] ?? null;
if (!$item) {
    header('Location: ' . baseUrl('view/csr'));
    exit;
}

$pageTitle = $item['title'] . ' - Corporate Social Responsibility';
$description = $item['description'] ?? '';
$fullDescription = $item['full_description'] ?? $description;
$imageUrl = !empty($item['image']) ? baseUrl('assets/public/images/csr_imgs/' . $item['image']) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?= htmlspecialchars($description) ?>" />
  <title><?= htmlspecialchars($pageTitle) ?> - Computing Veterans</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <?php 
  include __DIR__ . '/../../../includes/head_common.php';
  ?>
  <link rel="stylesheet" href="<?= baseUrl('assets/public/css/style.css') ?>">
  <link rel="stylesheet" href="<?= baseUrl('assets/public/css/csr.css') ?>">
</head>
<body data-auto-loader="true">
  <?php
  $activePage = 'csr';
  $showStaffLink = true;
  include __DIR__ . '/../../../includes/navbar.php';
  ?>
  <main class="container main csr-main">
    <div class="csr-detail-page">
      <!-- Back Button -->
      <div class="back-home-button">
        <a href="<?= baseUrl('view/csr') ?>"><i class="fas fa-arrow-left"></i> Back to CSR</a>
      </div>

      <!-- Detail Content -->
      <article class="csr-detail-content">      
       <header class="csr-detail-header">
          <h1><?= htmlspecialchars($item['title']) ?></h1>
        </header>
        <?php if ($imageUrl): ?>
        <div class="csr-detail-image">
          <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($item['title']) ?>" />
        </div>
        <?php endif; ?>

        <!-- <header class="csr-detail-header">
          <h1><?= htmlspecialchars($item['title']) ?></h1>
        </header> -->

        <div class="csr-detail-body">
          <div class="csr-detail-description">
            <?php
            // Convert newlines to <br> and escape HTML
            $formattedDescription = nl2br(htmlspecialchars($fullDescription));
            echo $formattedDescription;
            ?>
          </div>
        </div>
      </article>
    </div>
  </main>

  <?php include __DIR__ . '/../../../includes/footer.php'; ?>
  
  <!-- Back to Top Button -->
  <button id="back-to-top" aria-label="Back to top">
    <i data-lucide="arrow-up"></i>
  </button>

</body>
</html>

