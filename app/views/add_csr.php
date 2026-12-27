<?php 
require_once __DIR__ . '/../middleware/auth.php';

if (!function_exists('baseUrl')) {
    require_once __DIR__ . '/../config/base_path.php';
}

$activeNav = 'addCsr';
$itemId = $_GET['id'] ?? '';
$itemType = $_GET['type'] ?? ''; // 'program' or 'impact'
$csrJsUrl = baseUrl('assets/public/js/csr/csr.js') . '?v=' . time();
$headExtras = <<<HTML
<script src="https://unpkg.com/lucide@latest"></script>
<script type="module" src="$csrJsUrl"></script>
<style> 
.page-container {
    max-width: 1400px;
    margin: 0 auto;
}

.csr-header {
    margin-bottom: 20px;
    background-color: #4f46e5;
    padding: 20px;
    border-radius: 12px;
}

.back-button {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 15px;
    transition: background 0.3s;
}

.back-button:hover {
    background: rgba(255, 255, 255, 0.3);
}

.page-title {
    color: white;
    font-size: 24px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.form-container {
    background: white;
    border-radius: 12px;
}

.section-card {
    background: #fafafa;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    padding: 24px;
    margin-bottom: 20px;
}

.section-title {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-size: 14px;
    font-weight: 500;
    color: #333;
    margin-bottom: 8px;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    font-family: inherit;
    background: white;
    transition: all 0.3s;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    outline: none;
    border-color: #4f46e5;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}

.grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.image-upload-area {
    border: 2px dashed #d0d0d0;
    border-radius: 8px;
    padding: 30px;
    text-align: center;
    background: #f9f9f9;
    transition: all 0.3s;
    cursor: pointer;
    position: relative;
    min-height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.image-upload-area:hover {
    border-color: #4f46e5;
    background: #f8f9ff;
}

.file-input {
    display: none;
}

.upload-content h3 {
    font-size: 16px;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
}

.upload-content p {
    font-size: 13px;
    color: #666;
}

.image-preview {
    display: none;
    width: 100%;
    height: 100%;
    position: absolute;
    top: 0;
    left: 0;
    border-radius: 8px;
    overflow: hidden;
}

.image-preview.active {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 10px;
}

.image-preview img {
    max-width: 100%;
    max-height: 100%;
    border-radius: 6px;
    object-fit: contain;
}

.image-preview-remove {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #ef4444;
    color: white;
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10;
}

.item-container {
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 15px;
    background: white;
}

.item-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.item-header h4 {
    font-size: 16px;
    font-weight: 600;
    color: #333;
    margin: 0;
}

.btn-remove-item {
    background: #ef4444;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
}

.btn-remove-item:hover {
    background: #dc2626;
}

.btn-add-item {
    background: #4f46e5;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-add-item:hover {
    background: #4338ca;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e5e5e5;
}

.btn-save {
    background: #4f46e5;
    color: white;
    border: none;
    padding: 12px 28px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
}

.btn-save:hover {
    background: #4338ca;
}

@media (max-width: 768px) {
    .grid-2 {
        grid-template-columns: 1fr;
    }
}
</style>
HTML;

ob_start();
?>
<section class="csr-form-sec">
    <div class="page-container">
        <div class="csr-header">
            <button type="button" class="back-button" onclick="window.location.href='<?= baseUrl('view/manageCsr') ?>'">
                <i data-lucide="arrow-left"></i>
                Back to CSR Management
            </button>
            <h1 class="page-title">
                <i data-lucide="<?= $itemId ? 'edit' : 'plus-circle' ?>"></i>
                <?= $itemId ? ($itemType === 'program' ? 'Edit Program' : 'Edit Impact') : 'Add CSR Content' ?>
            </h1>
        </div>

        <div class="form-container">
            <p style="color: #666; font-size: 14px; margin-bottom: 25px;">
                <?= $itemId ? 'Edit the ' . ($itemType === 'program' ? 'program' : 'impact') . ' details below.' : 'Add multiple programs and impacts. Fill in the details and click save to add them all at once.' ?>
            </p>

            <form id="csrForm" enctype="multipart/form-data">
                <input type="hidden" id="editItemId" value="<?= htmlspecialchars($itemId) ?>">
                <input type="hidden" id="editItemType" value="<?= htmlspecialchars($itemType) ?>">
                
                <?php if (!$itemId || $itemType === 'program'): ?>
                <!-- Programs Section -->
                <div class="section-card" id="programsSection">
                    <h2 class="section-title">
                        <i data-lucide="list"></i>
                        Programs
                    </h2>
                    <div id="programsContainer"></div>
                    <?php if (!$itemId): ?>
                    <button type="button" class="btn-add-item" onclick="addProgram()">
                        <i data-lucide="plus"></i> Add Program
                    </button>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <?php if (!$itemId || $itemType === 'impact'): ?>
                <!-- Impacts Section -->
                <div class="section-card" id="impactsSection">
                    <h2 class="section-title">
                        <i data-lucide="chart-line"></i>
                        Impacts
                    </h2>
                    <div id="impactsContainer"></div>
                    <?php if (!$itemId): ?>
                    <button type="button" class="btn-add-item" onclick="addImpact()">
                        <i data-lucide="plus"></i> Add Impact
                    </button>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i data-lucide="save"></i>
                        Save All
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    // Initialize icons - the module script handles form initialization
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../loyouts/base.php';
?>

