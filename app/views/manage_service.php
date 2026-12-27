<?php 
require_once __DIR__ . '/../middleware/auth.php';

if (!function_exists('baseUrl')) {
    require_once __DIR__ . '/../config/base_path.php';
}

$activeNav = 'manageService';
$headExtras = '<link rel="stylesheet" href="' . baseUrl('assets/public/css/services.css') . '">' . "\n" .
              '<link rel="stylesheet" href="' . baseUrl('assets/public/css/service_management.css') . '">' . "\n" .
              '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">' . "\n" .
              '<script type="module" src="' . baseUrl('assets/public/js/service/service.js') . '?v=' . time() . '"></script>';
ob_start();
?>
<section class="services-management data-header-sec">
    <!-- Page Title Section -->
    <div class="page-header-section">
        <div class="page-header">
            <div>
                <h3 class="page-title"><i class="fas fa-cogs"></i> Service Management</h3>
                <p class="sub-title">Manage services, benefits, included items, and processes</p>
            </div>
            <a href="<?= baseUrl('view/addService') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Service
            </a>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-filter-section">
    </div>

    <!-- Bulk Actions Bar -->
    <div class="bulk-actions-bar" id="bulkActionsBar" style="display: none;">
        <div class="bulk-selection-info">
            <span id="selectedCount">0</span> service(s) selected
        </div>
        <div class="bulk-action-buttons">
            <button class="btn btn-danger btn-sm" onclick="bulkDeleteServices()">
                <i class="fas fa-trash"></i> Delete Selected
            </button>
            <button class="btn btn-secondary btn-sm" onclick="clearServiceSelection()">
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
                    <input type="text" id="serviceSearch" placeholder="Search services by name or description...">
                </div>
                <div class="filter-group">
                    <select id="serviceStatusFilter" class="filter-select">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="results-info-top">
                    <span id="resultsCountTop">Showing 0 services found</span>
                </div>
            </div>
        </div>
        <div class="table-container">
            <table id="servicesTable" class="data-table">
                <thead>
                    <tr>
                        <th width="40">
                            <input type="checkbox" id="selectAllServices">
                        </th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Benefits</th>
                        <th>Included</th>
                        <th>Process Steps</th>
                        <th>Created</th>
                        <th width="120">Actions</th>
                    </tr>
                </thead>
                <tbody id="servicesList">
                    <!-- JS loads here -->
                </tbody>
            </table>
        </div>
    </div>
</section>

<script>
    // Auto-load on DOM ready
    document.addEventListener('DOMContentLoaded', () => {
        loadServicesList();
    });
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../loyouts/base.php';
?>