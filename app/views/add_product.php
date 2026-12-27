<?php 
require_once __DIR__ . '/../middleware/auth.php';

if (!function_exists('baseUrl')) {
    require_once __DIR__ . '/../config/base_path.php';
}

$productId = $_GET['id'] ?? '';
$activeNav = 'addProduct';
$productJsUrl = baseUrl('assets/public/js/product/product.js') . '?v=' . time();
$headExtras = <<<HTML
<script src="https://unpkg.com/lucide@latest"></script>
<script type="module" src="$productJsUrl"></script>
<style> 
.page-container {
    max-width: 1400px;
    margin: 0 auto;
}

.product-header {
    margin-bottom: 20px;
    background-color: #667eea;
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
    /* padding: 30px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1); */
}

.form-subtitle {
    color: #666;
    font-size: 14px;
    margin-bottom: 25px;
}

.section-card {
    background: #fafafa;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    padding: 24px;
    margin-bottom: 20px;
}

.section-title {
    font-size: 16px;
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
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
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

.grid-3 {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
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
    border-color: #667eea;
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

.fields-container {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 15px;
}

.field-item {
    display: flex;
    gap: 10px;
    align-items: start;
}

.field-item input,
.field-item textarea {
    flex: 1;
    padding: 10px 14px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

.field-inputs {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.btn-remove {
    background: transparent;
    color: #ef4444;
    border: none;
    width: 32px;
    height: 32px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.add-field-controls {
    display: flex;
    align-items: center;
    gap: 10px;
    justify-content: flex-end;
}

.add-field-controls input[type="number"] {
    width: 70px;
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    text-align: center;
}

.btn-add {
    background: #667eea;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    cursor: pointer;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e5e5e5;
}

.btn-save {
    background: #667eea;
    color: white;
    border: none;
    padding: 12px 28px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
}

@media (max-width: 768px) {
    .grid-2, .grid-3 {
        grid-template-columns: 1fr;
    }
}
</style>
HTML;

ob_start();
?>
<section class="product-form-sec">
    <div class="page-container">
        <div class="product-header">
            <button type="button" class="back-button" onclick="window.history.back()">
                <i data-lucide="arrow-left"></i>
                Back to Products
            </button>
            <h1 class="page-title">
                <i data-lucide="package"></i>
                <?= $productId ? 'Edit Product' : 'Add New Product'; ?>
            </h1>
        </div>

        <div class="form-container">
            <p class="form-subtitle">Fill in the product details and customize specifications and features</p>

            <form id="productForm" enctype="multipart/form-data">
                <input type="hidden" name="id" id="product_id" value="<?= htmlspecialchars($productId); ?>">
                <input type="hidden" name="existing_image" id="existing_image" value="">

                <!-- Basic Info -->
                <div class="section-card">
                    <h2 class="section-title">
                        <i data-lucide="info"></i>
                        Basic Information
                    </h2>
                    
                    <div class="form-group">
                        <label for="productName">Product Name *</label>
                        <input type="text" id="productName" name="productName" placeholder="Enter product name" required>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label for="productSlug">Slug</label>
                            <input type="text" id="productSlug" name="productSlug" placeholder="auto-generated">
                            <small style="color: #999; font-size: 12px;">Leave empty to auto-generate from name</small>
                        </div>

                        <div class="form-group">
                            <label for="productCategory">Category</label>
                            <select id="productCategory" name="productCategory">
                                <option value="">Select Category</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label for="productBrand">Brand</label>
                            <input type="text" id="productBrand" name="productBrand" placeholder="Enter brand name">
                        </div>

                        <div class="form-group">
                            <label for="productPrice">Price *</label>
                            <input type="number" id="productPrice" name="productPrice" step="0.01" min="0" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="productStock">Stock Quantity</label>
                        <input type="number" id="productStock" name="productStock" min="0" value="1">
                    </div>

                    <div class="form-group">
                        <label for="productDescription">Description</label>
                        <textarea id="productDescription" name="productDescription" rows="4" placeholder="Describe the product..."></textarea>
                    </div>
                </div>

                <!-- Image -->
                <div class="section-card">
                    <h2 class="section-title">
                        <i data-lucide="image"></i>
                        Product Image
                    </h2>
                    <div class="form-group">
                        <div class="image-upload-area" id="imageUploadArea">
                            <input type="file" id="productImage" name="productImage" accept="image/*" class="file-input">
                            <div class="upload-content" id="uploadContent">
                                <h3>Upload Product Image</h3>
                                <p>Click to upload or drag and drop</p>
                                <button type="button" class="btn-add" onclick="document.getElementById('productImage').click()">Choose File</button>
                            </div>
                            <div class="image-preview" id="imagePreview"></div>
                        </div>
                    </div>
                </div>

                <!-- Specifications -->
                <div class="section-card">
                    <h2 class="section-title">
                        <i data-lucide="list"></i>
                        Specifications
                    </h2>
                    <div id="specsContainer" class="fields-container"></div>
                    <div class="add-field-controls">
                        <input type="number" id="specsCount" min="1" max="20" value="1">
                        <button type="button" class="btn-add" onclick="addMultipleFields('specs')">
                            <i data-lucide="plus"></i> Add
                        </button>
                    </div>
                </div>

                <!-- Features -->
                <div class="section-card">
                    <h2 class="section-title">
                        <i data-lucide="star"></i>
                        Features
                    </h2>
                    <div id="featuresContainer" class="fields-container"></div>
                    <div class="add-field-controls">
                        <input type="number" id="featuresCount" min="1" max="20" value="1">
                        <button type="button" class="btn-add" onclick="addMultipleFields('features')">
                            <i data-lucide="plus"></i> Add
                        </button>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i data-lucide="save"></i>
                        Save Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../loyouts/base.php';
?>

