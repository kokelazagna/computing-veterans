<?php
// Get connection from global scope (set by route.php)
global $conn;
if (!isset($conn)) {
    require_once __DIR__ . '/../../../../app/config/connection.php';
}
require_once __DIR__ . '/../../../../app/services/category_service.php';

// Get all categories for sidebar
$categoriesResult = getAllCategoriesService($conn);
$allCategories = $categoriesResult['success'] ? ($categoriesResult['data'] ?? []) : [];
// Filter to only show categories with products
$categories = array_filter($allCategories, function($category) {
    return isset($category['products_count']) && $category['products_count'] > 0;
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Product Catalog - Computing Veterans</title>
  <?php 
  include __DIR__ . '/../../../includes/head_common.php';
  require_once __DIR__ . '/../../../../app/config/base_path.php';
  ?>
  <link rel="stylesheet" href="<?= baseUrl('assets/public/css/style.css') ?>">
  <link rel="stylesheet" href="<?= baseUrl('assets/public/css/modal_and_msg.css') ?>">
  <link rel="stylesheet" href="<?= baseUrl('assets/public/css/base.css') ?>">
  <link rel="stylesheet" href="<?= baseUrl('assets/public/css/products.css') ?>">
</head>
<body data-auto-loader="true">
  <?php
  $activePage = 'products';
  $showStaffLink = false;
  include __DIR__ . '/../../../includes/navbar.php';
  ?>

  <main class="product-catalog-container">
    <div class="catalog-layout">
      <!-- Left Sidebar -->
      <aside class="category-sidebar">
        <div class="sidebar-header">
          <h3>Browse by Category</h3>
          <p>Filter products by category to find what you're looking for.</p>
        </div>
        <div class="category-search">
          <input type="text" id="categorySearch" placeholder="Search categories...">
        </div>
        <ul class="category-list" id="categoryList">
          <li class="category-item active" data-category-id="">
            <span class="category-name">All Categories</span>
            <span class="category-count" id="allCount">0</span>
          </li>
          <?php foreach ($categories as $category): ?>
          <li class="category-item" data-category-id="<?= htmlspecialchars($category['id']) ?>">
            <span class="category-name"><?= htmlspecialchars($category['name']) ?></span>
            <span class="category-count"><?= htmlspecialchars($category['products_count'] ?? 0) ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
      </aside>

      <!-- Main Content -->
      <div class="catalog-main">
        <div class="catalog-header">
          <div>
            <h1>Product Catalog</h1>
            <p>Discover and explore our extensive collection of products.</p>
          </div>
        </div>

        <div class="search-filter-bar">
          <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="productSearch" placeholder="Search products by name, brand...">
          </div>
          <div class="filter-group">
            <select id="brandFilter" class="filter-select">
              <option value="">All Brands</option>
            </select>
            <select id="categoryFilter" class="filter-select">
              <option value="">All Categories</option>
              <?php foreach ($categories as $category): ?>
              <?php if (isset($category['products_count']) && $category['products_count'] > 0): ?>
              <option value="<?= htmlspecialchars($category['id']) ?>"><?= htmlspecialchars($category['name']) ?></option>
              <?php endif; ?>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="results-info">
          <span id="resultsCount">Showing 0 products found</span>
        </div>

        <div class="product-tabs">
          <button class="tab-btn active" data-filter="all">All Products</button>
          <button class="tab-btn" data-filter="new">New Arrivals</button>
          <button class="tab-btn" data-filter="stock">In Stock</button>
        </div>

        <div class="products-grid" id="productsGrid">
          <!-- Products will be loaded here -->
        </div>

        <div id="loadingSpinner" class="loading-spinner" style="display: none;">
          <i class="fas fa-spinner fa-spin"></i> Loading products...
        </div>

        <div id="noResults" class="no-results" style="display: none;">
          <i class="fas fa-box-open"></i>
          <p>No products found</p>
        </div>
      </div>
    </div>
  </main>

  <?php include __DIR__ . '/../../../includes/footer.php'; ?>

  <!-- Back to Top Button -->
  <button id="back-to-top" aria-label="Back to top">
    <i data-lucide="arrow-up"></i>
  </button>
  

  <script type="module" src="<?= baseUrl('assets/public/js/product/product_catalog.js') ?>"></script>
</body>
</html>

