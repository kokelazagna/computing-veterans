<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Article - Computing Veterans</title>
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
      <!-- <div class="news-page-header">
        <div class="news-header-content">
          <h1 class="news-page-title">
            <i class="fas fa-newspaper"></i>
            News & Updates
          </h1>
          <p class="news-page-subtitle">Stay informed with the latest news, articles, and updates from Computing Veterans</p>
        </div>
      </div> -->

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

      <!-- Content Wrapper with Three Columns -->
      <div class="content-wrapper article-detail-wrapper">
        <!-- Left Sidebar - Categories -->
        <aside class="categories-sidebar">
          <h3 class="sidebar-title">Topics</h3>
          <ul class="category-list" id="categoriesList">
            <li><a href="/view/news" class="category-link" data-category="all">All News</a></li>
            <!-- Categories will be loaded here -->
          </ul>
        </aside>

        <!-- Main Content Area - Article Detail -->
        <div class="main-content article-detail-content">
          <div id="articleLoadingSpinner" class="loading-spinner" style="display: none;">
            <i class="fas fa-spinner fa-spin"></i> Loading article...
          </div>
          <div id="articleError" class="error-message" style="display: none;">
            <i class="fas fa-exclamation-circle"></i>
            <p>Article not found</p>
          </div>
          <article id="articleDetailBody" style="display: none;">
            <!-- Article detail will be loaded here -->
          </article>
        </div>

        <!-- Right Sidebar - Related Articles -->
        <aside class="related-articles-sidebar">
          <h3 class="sidebar-title">Other Articles</h3>
          <div id="relatedArticlesLoading" class="loading-spinner" style="display: none;">
            <i class="fas fa-spinner fa-spin"></i> Loading...
          </div>
          <div id="relatedArticlesList" class="related-articles-list">
            <!-- Related articles will be loaded here -->
          </div>
          <div id="noRelatedArticles" class="no-results" style="display: none;">
            <p>No related articles found</p>
          </div>
        </aside>
      </div>
    </div>
  </main>

  <?php include __DIR__ . '/../../../includes/footer.php'; ?>

  <!-- Back to Top Button -->
  <button id="back-to-top" aria-label="Back to top">
    <i data-lucide="arrow-up"></i>
  </button>

  <script type="module" src="<?= baseUrl('assets/public/js/news/article_detail.js') ?>"></script>
</body>
</html>

