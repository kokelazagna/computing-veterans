<?php 
require_once __DIR__ . '/../middleware/auth.php';

if (!function_exists('baseUrl')) {
    require_once __DIR__ . '/../config/base_path.php';
}

$serviceId = $_GET['id'] ?? '';
$activeNav = 'addService';
$serviceJsUrl = baseUrl('assets/public/js/service/service.js') . '?v=' . time();
$headExtras = <<<HTML
<script src="https://unpkg.com/lucide@latest"></script>
<script type="module" src="$serviceJsUrl"></script>
<style> 
.page-container {
    max-width: 1400px;
    margin: 0 auto;
 
    /* border: 1px solid red; */
}

/* 
 Styles */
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
}

.back-button:hover {
    background: rgba(255, 255, 255, 0.3);
}

.back-button i {
    width: 16px;
    height: 16px;
}

.page-title {
    color: #fff;
    font-size: 24px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.page-title i {
    width: 28px;
    height: 28px;
}

/* Form Container */
.form-container {
    background: white;
    border-radius: 12px;
    /* box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1); */
}

.form-subtitle {
    color: #666;
    font-size: 14px;
    margin-bottom: 25px;
}

/* Section Card */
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

.section-title i {
    width: 20px;
    height: 20px;
    color: #667eea;
}

/* Hero Grid Layout */
.hero-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.image-upload-group {
    grid-column: 3;
    grid-row: 1 / 3;
}

/* Form Groups */
.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    font-size: 13px;
    font-weight: 500;
    color: #555;
    margin-bottom: 8px;
}

.form-group input[type="text"],
.form-group textarea {
    padding: 10px 14px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    font-family: inherit;
    transition: all 0.3s;
    background: white;
}

.form-group input[type="text"]:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}

/* Image Upload Area */
.image-upload-area {
    position: relative;
    border: 2px dashed #d0d0d0;
    border-radius: 8px;
    background: white;
    height: 100%;
    min-height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
    cursor: pointer;
}

.image-upload-area:hover {
    border-color: #667eea;
    background: #f8f9ff;
}

.image-upload-area.has-image {
    border-style: solid;
    border-color: #e5e5e5;
}

.file-input {
    position: absolute;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
    z-index: 2;
}

.upload-content {
    text-align: center;
    padding: 20px;
}

.upload-icon {
    width: 60px;
    height: 60px;
    background: #667eea;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
}

.upload-icon i {
    width: 28px;
    height: 28px;
    color: white;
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
    margin-bottom: 4px;
}

.upload-content small {
    font-size: 11px;
    color: #999;
    display: block;
    margin-bottom: 15px;
}

.choose-file-btn {
    background: white;
    border: 1px solid #ddd;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 13px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.3s;
    color: #555;
    position: relative;
    z-index: 3;
}

.choose-file-btn:hover {
    border-color: #667eea;
    color: #667eea;
}

.choose-file-btn i {
    width: 14px;
    height: 14px;
}

.image-preview {
    display: none;
    width: 100%;
    height: 100%;
    position: relative;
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
    transition: all 0.3s;
    z-index: 10;
}

.image-preview-remove:hover {
    background: #dc2626;
    transform: scale(1.1);
}

.image-preview-remove i {
    width: 16px;
    height: 16px;
}

/* Dynamic Fields */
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
    font-family: inherit;
    background: white;
    transition: all 0.3s;
}

.field-item input:focus,
.field-item textarea:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.field-item textarea {
    resize: vertical;
    min-height: 60px;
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
    border-radius: 6px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
    flex-shrink: 0;
}

.btn-remove:hover {
    background: #fee;
    transform: scale(1.1);
}

.btn-remove i {
    width: 18px;
    height: 18px;
}

/* Add Field Controls */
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
    font-size: 14px;
    text-align: center;
    background: white;
}

.add-field-controls input[type="number"]:focus {
    outline: none;
    border-color: #667eea;
}

.btn-add {
    background: #667eea;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.3s;
}

.btn-add:hover {
    background: #5568d3;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.btn-add i {
    width: 16px;
    height: 16px;
}

/* Form Actions */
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
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.btn-save:hover {
    background: #5568d3;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

.btn-save i {
    width: 18px;
    height: 18px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .page-container {
        padding: 15px;
    }

    .form-container {
        padding: 20px;
    }

    .hero-grid {
        grid-template-columns: 1fr;
    }

    .image-upload-group {
        grid-column: 1;
        grid-row: auto;
    }

    .section-card {
        padding: 18px;
    }

    .field-item {
        flex-direction: column;
    }

    .btn-remove {
        align-self: flex-end;
    }

    .add-field-controls {
        justify-content: stretch;
    }

    .add-field-controls input[type="number"] {
        flex: 1;
    }

    .btn-add {
        flex: 2;
        justify-content: center;
    }
}

/* Number Input - Remove Spinners */
input[type="number"]::-webkit-inner-spin-button,
input[type="number"]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

input[type="number"] {
    -moz-appearance: textfield;
}

/* Smooth Animations */
.field-item {
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideOut {
    from {
        opacity: 1;
        transform: translateX(0);
    }
    to {
        opacity: 0;
        transform: translateX(20px);
    }
}
</style>
HTML;

ob_start();
?>
<section class="service-form-sec">
    <div class="page-container">
        <!-- Header -->
        <div class="service-header">
            <button type="button" class="back-button" onclick="window.history.back()">
                <i data-lucide="arrow-left"></i>
                Back to Services
            </button>
            <h1 class="page-title">
                <i data-lucide="plus-circle"></i>
                <?= $serviceId ? 'Edit Service' : 'Add New Service'; ?>
            </h1>
        </div>

        <div class="form-container">
            <p class="form-subtitle">Fill in the service details and customize dynamic sections below</p>

            <form id="serviceForm" enctype="multipart/form-data">
                <input type="hidden" name="service_id" id="service_id" value="<?= htmlspecialchars($serviceId); ?>">
                <input type="hidden" name="existing_image" id="existing_image" value="">

                <!-- Service Hero Section -->
                <div class="section-card">
                    <h2 class="section-title">
                        <i data-lucide="star"></i>
                        Service Hero
                    </h2>
                    
                    <div class="hero-grid">
                        <div class="form-group">
                            <label for="serviceIcon">Icon Class</label>
                            <input type="text" id="serviceIcon" name="serviceIcon" placeholder="e.g., fas fa-star" required>
                        </div>

                        <div class="form-group">
                            <label for="serviceTitle">Service Title</label>
                            <input type="text" id="serviceTitle" name="serviceTitle" placeholder="Enter service title" required>
                        </div>

                        <div class="form-group">
                            <label for="serviceSlug">Service Slug (optional)</label>
                            <input type="text" id="serviceSlug" name="serviceSlug" placeholder="e.g., cloud-computing">
                        </div>

                        <div class="form-group image-upload-group">
                            <label>Service Image</label>
                            <div class="image-upload-area" id="imageUploadArea">
                                <input type="file" id="serviceImage" name="serviceImage" accept="image/*" class="file-input">
                                <div class="upload-content" id="uploadContent">
                                    <div class="upload-icon">
                                        <i data-lucide="upload"></i>
                                    </div>
                                    <h3>Upload Service Image</h3>
                                    <p>Click to upload or drag and drop</p>
                                    <small>Maximum file size: 5MB</small>
                                    <button type="button" class="choose-file-btn" onclick="document.getElementById('serviceImage').click()">
                                        <i data-lucide="folder"></i>
                                        Choose File
                                    </button>
                                </div>
                                <div class="image-preview" id="imagePreview"></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="serviceDescription">Description</label>
                        <textarea id="serviceDescription" name="serviceDescription" rows="4" placeholder="Describe your service..." required></textarea>
                    </div>
                </div>

                <!-- Benefits Section -->
                <div class="section-card">
                    <h2 class="section-title">
                        <i data-lucide="sparkles"></i>
                        Benefits
                    </h2>
                    
                    <div id="benefitsContainer" class="fields-container"></div>
                    
                    <div class="add-field-controls">
                        <input type="number" id="benefitsCount" min="1" max="10" value="1">
                        <button type="button" class="btn-add" onclick="addMultipleFields('benefits')">
                            <i data-lucide="plus"></i>
                            Add
                        </button>
                    </div>
                </div>

                <!-- What's Included Section -->
                <div class="section-card">
                    <h2 class="section-title">
                        <i data-lucide="package"></i>
                        What's Included
                    </h2>
                    
                    <div id="includedContainer" class="fields-container"></div>
                    
                    <div class="add-field-controls">
                        <input type="number" id="includedCount" min="1" max="10" value="1">
                        <button type="button" class="btn-add" onclick="addMultipleFields('included')">
                            <i data-lucide="plus"></i>
                            Add
                        </button>
                    </div>
                </div>

                <!-- Process Steps Section -->
                <div class="section-card">
                    <h2 class="section-title">
                        <i data-lucide="list-checks"></i>
                        Process Steps
                    </h2>
                    
                    <div id="stepsContainer" class="fields-container"></div>
                    
                    <div class="add-field-controls">
                        <input type="number" id="stepsCount" min="1" max="10" value="1">
                        <button type="button" class="btn-add" onclick="addMultipleFields('steps')">
                            <i data-lucide="plus"></i>
                            Add
                        </button>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i data-lucide="save"></i>
                        Save Service
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    // Initialize Lucide icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../loyouts/base.php';
?>
