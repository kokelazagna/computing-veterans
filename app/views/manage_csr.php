<?php 
require_once __DIR__ . '/../middleware/auth.php';

if (!function_exists('baseUrl')) {
    require_once __DIR__ . '/../config/base_path.php';
}

$activeNav = 'manageCsr';
$headExtras = '<link rel="stylesheet" href="' . baseUrl('assets/public/css/services.css') . '">' . "\n" .
              '<link rel="stylesheet" href="' . baseUrl('assets/public/css/service_management.css') . '">' . "\n" .
              '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">' . "\n" .
              '<script type="module" src="' . baseUrl('assets/public/js/csr/csr.js') . '?v=' . time() . '"></script>' . "\n" .
              '<link rel="stylesheet" href="' . baseUrl('assets/public/css/csr_management.css') . '">';
ob_start();
?>
<section class="csr-management data-header-sec">
    <!-- Page Title Section -->
    <div class="page-header-section">
        <div class="page-header">
            <div>
                <h3 class="page-title"><i class="fas fa-handshake"></i> CSR Management</h3>
                <p class="sub-title">Manage CSR programs and impacts</p>
            </div>
            <a href="<?= baseUrl('view/addCsr') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New
            </a>
        </div>
    </div>

    <!-- Tabs Section -->
    <div class="csr-tabs">
        <button class="tab-button active" data-tab="programs" onclick="switchTab('programs')">
            <i class="fas fa-list"></i> Programs
        </button>
        <button class="tab-button" data-tab="impacts" onclick="switchTab('impacts')">
            <i class="fas fa-chart-line"></i> Impacts
        </button>
    </div>

    <!-- Programs Tab -->
    <div id="programsTab" class="tab-content active">
        <div class="table-section">
            <div class="table-header-cont">
                <div class="search-filter-bar">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="programSearch" placeholder="Search programs by title...">
                    </div>
                    <div class="results-info-top">
                        <span id="programsCountTop">Showing 0 programs found</span>
                    </div>
                </div>
            </div>
            <div class="table-container">
                <table id="programsTable" class="data-table">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Sort Order</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="programsList">
                        <tr>
                            <td colspan="7" class="loading-state">
                                <i class="fas fa-spinner fa-spin"></i> Loading programs...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Impacts Tab -->
    <div id="impactsTab" class="tab-content">
        <div class="table-section">
            <div class="table-header-cont">
                <div class="search-filter-bar">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="impactSearch" placeholder="Search impacts by title...">
                    </div>
                    <div class="results-info-top">
                        <span id="impactsCountTop">Showing 0 impacts found</span>
                    </div>
                </div>
            </div>
            <div class="table-container">
                <table id="impactsTable" class="data-table">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Sort Order</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="impactsList">
                        <tr>
                            <td colspan="7" class="loading-state">
                                <i class="fas fa-spinner fa-spin"></i> Loading impacts...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../loyouts/base.php';
?>

