<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>News & Updates - Computing Veterans</title>
  <?php 
  include __DIR__ . '/../../../includes/head_common.php';
  require_once __DIR__ . '/../../../../app/config/base_path.php';
  ?>
  <link rel="stylesheet" href="<?= baseUrl('assets/public/css/style.css') ?>">
  <link rel="stylesheet" href="<?= baseUrl('assets/public/css/modal_and_msg.css') ?>">
  <link rel="stylesheet" href="<?= baseUrl('assets/public/css/news.css') ?>">
</head>
<body data-auto-loader="true">
  <?php
  $activePage = 'news';
  $showStaffLink = false;
  include __DIR__ . '/../../../includes/navbar.php';
  ?>

  <main class="news-container">
    <div class="container">
      <!-- Page Header -->
      <div class="news-page-header">
        <div class="news-header-content">
          <h1 class="news-page-title">
            News & Updates
          </h1>
          <p class="news-page-subtitle">Stay informed with the latest news, articles, and updates from Computing Veterans</p>
        </div>
      </div>

      <!-- Search and Filter Bar -->
      <!-- <div class="search-filter-bar">
        <div class="search-box">
          <input type="text" id="newsSearchInput" placeholder="Search articles..." class="search-input">
          <button class="search-btn" id="newsSearchBtn">
            <i class="fas fa-search"></i>
          </button> -->
          <!-- Search Suggestions Dropdown -->
          <!-- <div id="searchSuggestions" class="search-suggestions-dropdown" style="display: none;">
            <div id="searchSuggestionsList" class="search-suggestions-list"> -->
              <!-- Suggestions will be loaded here -->
            <!-- </div>
          </div>
        </div>
        <div class="filter-group">
          <label for="date-filter">Filter by Date:</label>
          <select id="date-filter" class="date-filter">
            <option value="all">All Time</option>
            <option value="today">Today</option>
            <option value="week">Past Week</option>
            <option value="month">Past Month</option>
            <option value="year">Past Year</option>
          </select>
        </div>
      </div> -->

      <!-- Content Wrapper with Sidebar -->
      <div class="content-wrapper">
        <!-- Left Sidebar - Categories -->
        <aside class="categories-sidebar">
          <h3 class="sidebar-title">Topics</h3>
          <ul class="category-list" id="categoriesList">
            <li><a href="#" class="category-link active" data-category="all">All News</a></li>
            <!-- Categories will be loaded here -->
          </ul>
        </aside>

        <!-- Main Content Area -->
        <div class="main-content">
          <!-- News Section -->
          <section class="latest-news">
            <div class="section-header news">
              <h2>All News</h2>
            </div>
            <div id="loadingSpinner" class="loading-spinner" style="display: none;">
              <i class="fas fa-spinner fa-spin"></i> Loading articles...
            </div>
            <div id="noResults" class="no-results" style="display: none;">
              <i class="fas fa-newspaper"></i>
              <p>No articles found</p>
              <p class="no-results-subtitle">Check back soon for new updates!</p>
            </div>
            <div class="news-grid" id="articlesGrid">
              <!-- Articles will be loaded here -->
            </div>
            <!-- Load More Button -->
            <div class="load-more-container" id="loadMoreContainer" style="display: none;">
              <button class="btn-load-more" id="loadMoreBtn">
                <span>Load More Articles</span>
                <i class="fa-solid fa-arrow-down"></i>
              </button>
            </div>
          </section>
        </div>
      </div>
    </div>
  </main>

  <?php include __DIR__ . '/../../../includes/footer.php'; ?>

  <!-- Back to Top Button -->
  <button id="back-to-top" aria-label="Back to top">
    <i data-lucide="arrow-up"></i>
  </button>

  <script type="module" src="<?= baseUrl('assets/public/js/news/news_list.js') ?>"></script>
</body>
</html>


