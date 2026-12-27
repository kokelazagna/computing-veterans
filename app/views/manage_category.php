<?php 
require_once __DIR__ . '/../middleware/auth.php';

if (!function_exists('baseUrl')) {
    require_once __DIR__ . '/../config/base_path.php';
}

$activeNav = 'manageCategory';
$headExtras = '<link rel="stylesheet" href="' . baseUrl('assets/public/css/services.css') . '">' . "\n" .
              '<link rel="stylesheet" href="' . baseUrl('assets/public/css/category_management.css') . '">' . "\n" .
              '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">' . "\n" .
              '<script type="module" src="' . baseUrl('assets/public/js/category/category.js') . '?v=' . time() . '"></script>';
ob_start();
?>
<section class="categories-management data-header-sec">
    <!-- Page Title Section -->
    <div class="page-header-section">
        <div class="page-header">
            <div>
                <h3 class="page-title"><i class="fas fa-tags"></i> Category Management</h3>
                <p class="sub-title">Manage product categories</p>
            </div>
            <button type="button" class="btn btn-primary" id="openCategoryModal">
                <i class="fas fa-plus"></i> Add New Category
            </button>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-filter-section">
    </div>

    <!-- Bulk Actions Bar -->
    <div class="bulk-actions-bar" id="bulkActionsBar" style="display: none;">
        <div class="bulk-selection-info">
            <span id="selectedCount">0</span> categor<span id="selectedCountPlural">y</span> selected
        </div>
        <div class="bulk-action-buttons">
            <button class="btn btn-danger btn-sm" onclick="bulkDeleteCategories()">
                <i class="fas fa-trash"></i> Delete Selected
            </button>
            <button class="btn btn-secondary btn-sm" onclick="clearCategorySelection()">
                <i class="fas fa-times"></i> Clear Selection
            </button>
        </div>
    </div>

    <!-- Table Section -->
    <div class="table-section">
        <div class="table-header-cont">

            <div class="search-filter-bar">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="categorySearch" placeholder="Search categories by name or description...">
                </div>
                <div class="results-info-top">
                    <span id="resultsCountTop">Showing 0 categories found</span>
                </div>
            </div>
        </div>
        <div class="table-container">
            <table id="categoriesTable" class="data-table">
                <thead>
                    <tr>
                        <th width="40"><input type="checkbox" id="selectAllCategories"></th>
                        <th>Name</th>
                        <th>Products</th>
                        <th>Created</th>
                        <th width="120">Actions</th>
                    </tr>
                </thead>
                <tbody id="categoriesList">
                    <!-- JS loads here -->
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Category Modal -->
<div class="formPcont modal-form category-modal" id="categoryModalForm"> 
    <div class="formCont">
        <button class="close-btn" id="closeCategoryModal">&times;</button>
        <main>
            <h2 id="modalTitle">Add Category</h2>
            <form id="categoryForm">
                <input type="hidden" name="id" id="category_id" value="">
                <div class="inputArea full-width">
                    <label for="categoryName">Category Name *</label>
                    <input type="text" id="categoryName" name="categoryName" placeholder="Enter category name" required maxlength="100">
                </div>
                <div class="inputArea full-width">
                    <label for="categoryDescription">Description</label>
                    <textarea id="categoryDescription" name="categoryDescription" placeholder="Enter category description (optional)"></textarea>
                </div>
                <div class="actionBtn">
                    <button type="button" id="cancelCategory">Cancel</button>
                    <button type="submit" id="saveCategory">Save Category</button>
                </div>
            </form>
        </main>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        loadCategoriesList();
    });
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../loyouts/base.php';
?>

