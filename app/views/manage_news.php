<?php 
require_once __DIR__ . '/../middleware/auth.php';

if (!function_exists('baseUrl')) {
    require_once __DIR__ . '/../config/base_path.php';
}

$activeNav = 'manageNews';
$headExtras = '<link rel="stylesheet" href="' . baseUrl('assets/public/css/service_management.css') . '">' . "\n" .
              '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">' . "\n" .
              '<script type="module" src="' . baseUrl('assets/public/js/news/news.js') . '?v=' . time() . '"></script>';
ob_start();
?>
<section class="services-management data-header-sec">
    <!-- Page Title Section -->
    <div class="page-header-section">
        <div class="page-header">
            <div>
                <h3 class="page-title"><i class="fas fa-newspaper"></i> News Management</h3>
                <p class="sub-title">Manage news articles and content</p>
            </div>
            <a href="<?= baseUrl('view/addNews') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Article
            </a>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-filter-section">
        <div class="search-filter-bar">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="newsSearch" placeholder="Search articles by title or author...">
            </div>
            <div class="filter-group">
                <select id="newsStatusFilter" class="filter-select">
                    <option value="">All Status</option>
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="archived">Archived</option>
                </select>
            </div>
        </div>
        <div class="results-info-top">
            <span id="resultsCountTop">Showing 0 articles found</span>
        </div>
    </div>

    <!-- Bulk Actions Bar -->
    <div class="bulk-actions-bar" id="bulkActionsBar" style="display: none;">
        <div class="bulk-selection-info">
            <span id="selectedCount">0</span> article(s) selected
        </div>
        <div class="bulk-action-buttons">
            <button class="btn btn-danger btn-sm" onclick="bulkDeleteNews()">
                <i class="fas fa-trash"></i> Delete Selected
            </button>
            <button class="btn btn-secondary btn-sm" onclick="clearNewsSelection()">
                <i class="fas fa-times"></i> Clear Selection
            </button>
        </div>
    </div>

    <!-- Table Section -->
    <div class="table-section">
        <div class="table-container">
            <table id="newsTable" class="data-table">
                <thead>
                    <tr>
                        <th width="40"><input type="checkbox" id="selectAllNews"></th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th>Views</th>
                        <th>Published</th>
                        <th>Created</th>
                        <th width="120">Actions</th>
                    </tr>
                </thead>
                <tbody id="newsList">
                    <!-- JS loads here -->
                </tbody>
            </table>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        loadNewsList();
    });
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../loyouts/base.php';
?>

