<?php 
require_once __DIR__ . '/../middleware/auth.php';

if (!function_exists('baseUrl')) {
    require_once __DIR__ . '/../config/base_path.php';
}

$newsId = $_GET['id'] ?? '';
$activeNav = 'addNews';
$newsJsUrl = baseUrl('assets/public/js/news/news_editor.js') . '?v=' . time();
$headExtras = <<<HTML
<script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script type="module" src="$newsJsUrl"></script>
<style> 
.page-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.service-header {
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
    text-decoration: none;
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
    border: 1px solid #e5e5e5;
    border-radius: 12px;
    padding: 30px;

}

.form-group {
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    font-weight: 500;
    color: #333;
    margin-bottom: 8px;
    font-size: 14px;
}

.form-group input[type="text"],
.form-group input[type="email"],
.form-group select {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    font-family: inherit;
    background: white;
    transition: all 0.3s;
    box-sizing: border-box;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

/* CKEditor Container */
.ckeditor-container {
    margin-top: 8px;
}

.ck-editor__editable {
    min-height: 400px;
}

/* Image Upload Area */
.image-upload-group {
    margin-bottom: 25px;
}

.image-upload-area {
    border: 2px dashed #d0d0d0;
    border-radius: 8px;
    padding: 40px;
    text-align: center;
    background: #fafafa;
    transition: all 0.3s;
    cursor: pointer;
    position: relative;
}

.image-upload-area:hover {
    border-color: #667eea;
    background: #f8f9ff;
}

.image-upload-area.has-image {
    padding: 0;
    border: none;
    background: transparent;
}

.image-upload-area .file-input {
    display: none;
}

.upload-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
}

.upload-icon {
    width: 48px;
    height: 48px;
    background: #667eea;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.upload-content h3 {
    margin: 0;
    font-size: 16px;
    color: #333;
}

.upload-content p {
    margin: 0;
    color: #666;
    font-size: 14px;
}

.upload-content small {
    color: #999;
    font-size: 12px;
}

.image-preview {
    display: none;
    width: 100%;
    position: relative;
}

.image-preview.active {
    display: block;
}

.image-preview img {
    width: 100%;
    max-height: 400px;
    object-fit: contain;
    border-radius: 8px;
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
    transition: all 0.3s;
    z-index: 10;
}

.image-preview-remove:hover {
    background: #dc2626;
    transform: scale(1.1);
}

/* Status and Author Row */
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 25px;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}

/* Buttons */
.form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    margin-top: 30px;
    padding-top: 25px;
    border-top: 1px solid #e5e5e5;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-secondary {
    background: #f5f5f5;
    color: #333;
}

.btn-secondary:hover {
    background: #e5e5e5;
}

.btn-primary {
    background: #667eea;
    color: white;
}

.btn-primary:hover {
    background: #5568d3;
}

.btn-primary:disabled {
    background: #ccc;
    cursor: not-allowed;
}
</style>
HTML;
ob_start();
?>

<div class="page-container">
    <div class="service-header">
        <a href="<?= baseUrl('view/manageNews') ?>" class="back-button">
            <i data-lucide="arrow-left"></i> Back to News
        </a>
        <h1 class="page-title">
            <i data-lucide="file-text"></i>
            <?= $newsId ? 'Edit Article' : 'Create New Article' ?>
        </h1>
    </div>

    <div class="form-container">
        <form id="newsForm">
            <input type="hidden" name="news_id" id="news_id" value="<?= htmlspecialchars($newsId) ?>">
            <input type="hidden" name="existing_image" id="existing_image" value="">

            <!-- Title -->
            <div class="form-group">
                <label for="newsTitle">Article Title *</label>
                <input type="text" id="newsTitle" name="title" placeholder="Enter article title" required>
            </div>

            <!-- Author and Status Row -->
            <div class="form-row">
                <div class="form-group">
                    <label for="newsAuthor">Author Name *</label>
                    <input type="text" id="newsAuthor" name="author_name" placeholder="Author name" required>
                </div>
                <div class="form-group">
                    <label for="newsStatus">Status *</label>
                    <select id="newsStatus" name="status" required>
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
            </div>

            <!-- Category -->
            <div class="form-group">
                <label for="newsCategory">Category</label>
                <select id="newsCategory" name="category_id">
                    <option value="">Select a category (optional)</option>
                    <!-- Categories will be loaded dynamically -->
                </select>
            </div>

            <!-- Featured Image -->
            <div class="form-group image-upload-group">
                <label>Featured Image</label>
                <div class="image-upload-area" id="imageUploadArea">
                    <input type="file" id="featuredImage" name="featured_image" accept="image/*" class="file-input">
                    <div class="upload-content" id="uploadContent">
                        <div class="upload-icon">
                            <i data-lucide="upload"></i>
                        </div>
                        <h3>Upload Featured Image</h3>
                        <p>Click to upload or drag and drop</p>
                        <small>Maximum file size: 5MB</small>
                    </div>
                    <div class="image-preview" id="imagePreview"></div>
                </div>
            </div>

            <!-- Content with CKEditor -->
            <div class="form-group">
                <label for="newsContent">Article Content *</label>
                <div class="ckeditor-container">
                    <div id="newsContent"></div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="window.location.href='<?= baseUrl('view/manageNews') ?>'">
                    Cancel
                </button>
                <button type="submit" class="btn btn-primary" id="saveBtn">
                    <i data-lucide="save"></i>
                    Save Article
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    lucide.createIcons();
    
    // Initialize icon refresh function
    window.refreshIcons = function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    };
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../loyouts/base.php';
?>

