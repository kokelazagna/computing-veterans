<?php 
require_once __DIR__ . '/../middleware/auth.php';

$categoryId = $_GET['id'] ?? '';
$activeNav = 'addCategory';
$headExtras = <<<HTML
<script src="https://unpkg.com/lucide@latest"></script>
<script type="module" src="/assets/public/js/category/category.js?v=<?= time(); ?>"></script>
<style> 
.page-container {
    max-width: 700px;
    margin: 0 auto;
    padding: 20px;
}

.category-header {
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
    padding: 30px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
}

.form-subtitle {
    color: #666;
    font-size: 14px;
    margin-bottom: 25px;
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
.form-group textarea {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    font-family: inherit;
    background: white;
    transition: all 0.3s;
    box-sizing: border-box;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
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
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
}

.btn-save:hover {
    background: #5568d3;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}
</style>
HTML;

ob_start();
?>
<section class="category-form-sec">
    <div class="page-container">
        <div class="category-header">
            <button type="button" class="back-button" onclick="window.history.back()">
                <i data-lucide="arrow-left"></i>
                Back to Categories
            </button>
            <h1 class="page-title">
                <i data-lucide="tag"></i>
                <?= $categoryId ? 'Edit Category' : 'Add New Category'; ?>
            </h1>
        </div>

        <div class="form-container">
            <p class="form-subtitle">Fill in the category details</p>

            <form id="categoryForm">
                <input type="hidden" name="id" id="category_id" value="<?= htmlspecialchars($categoryId); ?>">

                <div class="form-group">
                    <label for="categoryName">Category Name *</label>
                    <input type="text" id="categoryName" name="categoryName" placeholder="Enter category name" required maxlength="100">
                </div>

                <div class="form-group">
                    <label for="categoryDescription">Description</label>
                    <textarea id="categoryDescription" name="categoryDescription" rows="4" placeholder="Enter category description (optional)"></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i data-lucide="save"></i>
                        Save Category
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

