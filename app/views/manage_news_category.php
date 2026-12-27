<?php 
require_once __DIR__ . '/../middleware/auth.php';

if (!function_exists('baseUrl')) {
    require_once __DIR__ . '/../config/base_path.php';
}

$activeNav = 'manageNewsCategory';
$headExtras = '<link rel="stylesheet" href="' . baseUrl('assets/public/css/services.css') . '">' . "\n" .
              '<link rel="stylesheet" href="' . baseUrl('assets/public/css/category_management.css') . '">' . "\n" .
              '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">' . "\n" .
              '<script type="module" src="' . baseUrl('assets/public/js/news/news_category.js') . '?v=' . time() . '"></script>';
ob_start();
?>
<section class="categories-management data-header-sec">
    <!-- Page Title Section -->
    <div class="page-header-section">
        <div class="page-header">
            <div>
                <h3 class="page-title"><i class="fas fa-tags"></i> News Category Management</h3>
                <p class="sub-title">Manage news article categories</p>
            </div>
            <button type="button" class="btn btn-primary" id="openNewsCategoryModal">
                <i class="fas fa-plus"></i> Add New Category
            </button>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-filter-section">
    </div>

    <!-- Table Section -->
    <div class="table-section">
        <div class="table-header-cont">

            <div class="search-filter-bar">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="newsCategorySearch" placeholder="Search categories by name or description...">
                </div>
                <div class="results-info-top">
                    <span id="resultsCountTop">Showing 0 categories found</span>
                </div>
            </div>
        </div>
        <div class="table-container">
            <table id="newsCategoriesTable" class="data-table">
                <thead>
                    <tr>
                        <th width="40"><input type="checkbox" id="selectAllNewsCategories"></th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Articles</th>
                        <th>Created</th>
                        <th width="120">Actions</th>
                    </tr>
                </thead>
                <tbody id="newsCategoriesList">
                    <!-- JS loads here -->
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Category Modal -->
<div class="formPcont modal-form category-modal" id="newsCategoryModalForm"> 
    <div class="formCont">
        <button class="close-btn" id="closeNewsCategoryModal">&times;</button>
        <main>
            <h2 id="modalTitle">Add News Category</h2>
            <form id="newsCategoryForm">
                <input type="hidden" name="id" id="news_category_id" value="">
                <div class="inputArea full-width">
                    <label for="newsCategoryName">Category Name *</label>
                    <input type="text" id="newsCategoryName" name="name" placeholder="Enter category name" required maxlength="100">
                </div>
                <div class="inputArea full-width">
                    <label for="newsCategoryDescription">Description</label>
                    <textarea id="newsCategoryDescription" name="description" placeholder="Enter category description (optional)"></textarea>
                </div>
                <div class="actionBtn">
                    <button type="button" id="cancelNewsCategory">Cancel</button>
                    <button type="submit" id="saveNewsCategory">Save Category</button>
                </div>
            </form>
        </main>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        loadNewsCategoriesList();
    });
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../loyouts/base.php';
?>

