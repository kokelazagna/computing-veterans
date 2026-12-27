<?php
// Product detail page
require_once __DIR__ . '/../../../../app/config/base_path.php';

// Data provided by controller via $GLOBALS
$product = $GLOBALS['product'] ?? null;
$otherProducts = $GLOBALS['otherProducts'] ?? [];

if (!$product) {
    http_response_code(404);
    echo 'Product not found';
    exit;
}

$hasStock = !empty($product['stock_quantity']) && $product['stock_quantity'] > 0;
$features = $product['features'] ?? [];
$specs = $product['specifications'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> - Product Detail</title>
    <?php include __DIR__ . '/../../../includes/head_common.php'; ?>
    <link rel="stylesheet" href="<?= baseUrl('assets/public/css/style.css') ?>">
    <link rel="stylesheet" href="<?= baseUrl('assets/public/css/base.css') ?>">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Manrope', sans-serif;
            background-color: #ffffff;
            color: #111827;
            line-height: 1.5;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Main Product Section */
        .product-section {
            padding: 2rem 0;
            margin-top: 7rem;
        }

        .product-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 3rem;
            margin-bottom: 4rem;
        }

        @media (min-width: 1024px) {
            .product-section {
                padding: 3rem 0;
            }

            .product-grid {
                grid-template-columns: 1fr 1fr;
                gap: 4rem;
            }
        }

        /* Product Image */
        .product-image-container {
            background: linear-gradient(to bottom right, #f9fafb, #f3f4f6);
            border-radius: 1rem;
            padding: 3rem;
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (min-width: 1024px) {
            .product-image-container {
                padding: 4rem;
            }
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* Product Info */
        .product-info {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .badge {
            padding: 0.25rem 0.75rem;
            font-size: 0.875rem;
            border-radius: 9999px;
        }

        .badge-primary {
            background-color: #eef2ff;
            color: #4338ca;
        }

        .badge-accent {
            background-color: #4f46e5;
            color: #ffffff;
        }

        .category {
            font-size: 0.875rem;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .product-title {
            font-size: 2.25rem;
            color: #111827;
            font-weight: 600;
            line-height: 1.2;
        }

        @media (min-width: 1024px) {
            .product-title {
                font-size: 3rem;
            }
        }

        .price-section {
            padding: 1rem 0;
            border-top: 1px solid #e5e7eb;
            border-bottom: 1px solid #e5e7eb;
        }

        .price-container {
            display: flex;
            align-items: baseline;
            gap: 0.75rem;
        }

        .price {
            font-size: 2.25rem;
            color: #111827;
            font-weight: 600;
        }

        .stock-badge {
            padding: 0.25rem 0.75rem;
            background-color: #f0fdf4;
            color: #15803d;
            font-size: 0.875rem;
            border-radius: 0.5rem;
        }

        .section-title {
            font-size: 1.125rem;
            color: #111827;
            font-weight: 500;
            margin-bottom: 0.75rem;
        }

        .description {
            color: #4b5563;
            line-height: 1.625;
        }

        .features-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }

        @media (min-width: 640px) {
            .features-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #374151;
        }

        .check-icon {
            width: 1.25rem;
            height: 1.25rem;
            color: #4f46e5;
            flex-shrink: 0;
        }

        /* Tabs Section */
        .tabs-section {
            border-top: 1px solid #e5e7eb;
            padding-top: 3rem;
            margin-bottom: 4rem;
        }

        .tab-buttons {
            display: flex;
            gap: 2rem;
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 2rem;
        }

        .tab-button {
            padding-bottom: 1rem;
            padding-left: 0.5rem;
            padding-right: 0.5rem;
            background: none;
            border: none;
            color: #4b5563;
            cursor: pointer;
            font-size: 1rem;
            position: relative;
            transition: color 0.2s;
        }

        .tab-button:hover {
            color: #111827;
        }

        .tab-button.active {
            color: #4f46e5;
        }

        .tab-button.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background-color: #4f46e5;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .specs-grid {
            display: grid;
            gap: 1rem 2rem;
        }

        @media (min-width: 768px) {
            .specs-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .spec-row {
            display: flex;
            border-bottom: 1px solid #f3f4f6;
            padding: 0.75rem 0;
        }

        .spec-label {
            width: 50%;
            color: #000000;
            font-weight: 600;
        }

        .spec-value {
            width: 50%;
            color: #111827;
        }

        .features-content {
            color: #4b5563;
            line-height: 1.625;
        }

        .features-content p {
            margin-bottom: 1rem;
        }

        .features-grid-detailed {
            display: grid;
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        @media (min-width: 768px) {
            .features-grid-detailed {
                grid-template-columns: 1fr 1fr;
            }
        }

        .feature-detail {
            margin-bottom: 1rem;
        }

        .feature-detail h4 {
            font-size: 1.125rem;
            color: #111827;
            margin-bottom: 0.75rem;
        }

        .feature-detail p {
            color: #4b5563;
        }

        /* Related Products */
        .related-section {
            border-top: 1px solid #e5e7eb;
            padding-top: 3rem;
        }

        .related-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .related-title {
            font-size: 1.875rem;
            color: #111827;
            margin-bottom: 0.75rem;
        }

        .related-subtitle {
            color: #4b5563;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }

        @media (min-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .products-grid {
                grid-template-columns: repeat(6, 1fr);
            }
        }

        .product-card {
            cursor: pointer;
        }

        .product-card-image {
            position: relative;
            background-color: #f3f4f6;
            border-radius: 0.75rem;
            overflow: hidden;
            aspect-ratio: 1;
            margin-bottom: 0.75rem;
        }

        .product-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .product-card:hover .product-card-image img {
            transform: scale(1.05);
        }

        .product-category {
            font-size: 0.75rem;
            color: #6b7280;
            margin-bottom: 0.25rem;
        }

        .product-name {
            font-size: 0.875rem;
            color: #111827;
            min-height: 2.5rem;
            margin-bottom: 0.25rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-price {
            color: #4f46e5;
            font-weight: 500;
        }

        .product-card-button {
            width: 100%;
            margin-top: 0.5rem;
            padding: 0.5rem 1rem;
            background-color: #4f46e5;
            color: #ffffff;
            border: none;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            cursor: pointer;
            opacity: 0;
            transition: all 0.2s;
        }

        .product-card:hover .product-card-button {
            opacity: 1;
        }

        .product-card-button:hover {
            background-color: #4338ca;
        }

        svg {
            display: inline-block;
            vertical-align: middle;
        }

        .no-image {
            color: #9ca3af;
            text-align: center;
            padding: 2rem;
        }
    </style>
</head>
<body data-auto-loader="true">
    <?php
    $activePage = 'products';
    $showStaffLink = false;
    include __DIR__ . '/../../../includes/navbar.php';
    ?>

    <main class="container product-section">
        <!-- Product Detail Grid -->
        <div class="product-grid">
            <!-- Left Column - Product Image -->
            <div>
                <div class="product-image-container">
                    <?php if (!empty($product['image'])): ?>
                        <img 
                            src="<?= baseUrl('assets/public/images/product_imgs/' . $product['image']) ?>"
                            alt="<?= htmlspecialchars($product['name']) ?>"
                            class="product-image"
                        />
                    <?php else: ?>
                        <div class="no-image">IMAGE NOT AVAILABLE</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Column - Product Info -->
            <div class="product-info">
                <!-- Badges -->
                <div class="badges">
                    <span class="badge badge-primary">Bestselling Item</span>
                    <span class="badge badge-accent">Premium Camera</span>
                </div>

                <!-- Product Title -->
                <div>
                    <?php if (!empty($product['category_name'])): ?>
                        <p class="category"><?= strtoupper(htmlspecialchars($product['category_name'])) ?></p>
                    <?php endif; ?>
                    <h1 class="product-title"><?= htmlspecialchars($product['name']) ?></h1>
                </div>

                <!-- Price -->
                <div class="price-section">
                    <div class="price-container">
                        <span class="price"><?= number_format((float)$product['price'], 2) ?> RWF</span>
                        <?php if ($hasStock): ?>
                            <span class="stock-badge">✓ In Stock</span>
                        <?php else: ?>
                            <span class="stock-badge" style="background-color: #fee2e2; color: #dc2626;">Out of Stock</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Description -->
                <?php if (!empty($product['description'])): ?>
                    <div>
                        <h3 class="section-title">Description</h3>
                        <p class="description">
                            <?= nl2br(htmlspecialchars($product['description'])) ?>
                        </p>
                    </div>
                <?php endif; ?>

                <!-- Key Features -->
                <?php if (!empty($features)): ?>
                    <div>
                        <h3 class="section-title">Key Features</h3>
                        <div class="features-grid">
                            <?php 
                            $displayFeatures = array_slice($features, 0, 6); // Show first 6 features
                            foreach ($displayFeatures as $feature): 
                            ?>
                                <div class="feature-item">
                                    <svg class="check-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span><?= htmlspecialchars($feature['title'] ?? '') ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tabs Section -->
        <div class="tabs-section">
            <div class="tab-buttons">
                <button class="tab-button active" data-tab="features">Features</button>
                <button class="tab-button" data-tab="specs">Specifications</button>
            </div>

            <!-- Features Tab Content -->
            <div class="tab-content active" id="features-tab">
                <div class="features-content">
                    <?php if (!empty($product['description'])): ?>
                        <p>
                            <?= htmlspecialchars($product['description']) ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($features)): ?>
                        <div class="features-grid-detailed">
                            <?php foreach ($features as $feature): ?>
                                <div class="feature-detail">
                                    <h4><?= htmlspecialchars($feature['title'] ?? '') ?></h4>
                                    <?php if (!empty($feature['description'])): ?>
                                        <p><?= htmlspecialchars($feature['description']) ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p>No features available.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Specifications Tab Content -->
            <div class="tab-content" id="specs-tab">
                <?php if (!empty($specs)): ?>
                    <div class="specs-grid">
                        <?php foreach ($specs as $spec): ?>
                            <div class="spec-row">
                                <div class="spec-label"><?= htmlspecialchars($spec['spec_name'] ?? '') ?>:</div>
                                <div class="spec-value"><?= htmlspecialchars($spec['spec_value'] ?? '') ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>No specifications available.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Related Products -->
        <div class="related-section">
            <div class="related-header">
                <h2 class="related-title">Other Products You May Like</h2>
                <p class="related-subtitle">Explore more items from our catalog</p>
            </div>
            
            <div class="products-grid">
                <?php if (!empty($otherProducts)): ?>
                    <?php foreach ($otherProducts as $p): ?>
                        <div class="product-card" onclick="window.location.href='<?= baseUrl('product/' . urlencode($p['slug'])) ?>'">
                            <div class="product-card-image">
                                <?php if (!empty($p['image'])): ?>
                                    <img 
                                        src="<?= baseUrl('assets/public/images/product_imgs/' . $p['image']) ?>"
                                        alt="<?= htmlspecialchars($p['name']) ?>"
                                    />
                                <?php else: ?>
                                    <div class="no-image" style="display: flex; align-items: center; justify-content: center; height: 100%;">IMAGE NOT AVAILABLE</div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <?php if (!empty($p['category_name'])): ?>
                                    <p class="product-category"><?= htmlspecialchars($p['category_name']) ?></p>
                                <?php endif; ?>
                                <h3 class="product-name"><?= htmlspecialchars($p['name']) ?></h3>
                                <p class="product-price"><?= number_format((float)$p['price'], 2) ?> RWF</p>
                                <button class="product-card-button" onclick="event.stopPropagation(); window.location.href='<?= baseUrl('product/' . urlencode($p['slug'])) ?>';">View details</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No other products available.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../../../includes/footer.php'; ?>

    <button id="back-to-top" aria-label="Back to top">
        <i data-lucide="arrow-up"></i>
    </button>

    <script>
        // Tab switching functionality
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');

        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const tabName = button.getAttribute('data-tab');
                
                // Remove active class from all buttons and contents
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabContents.forEach(content => content.classList.remove('active'));
                
                // Add active class to clicked button and corresponding content
                button.classList.add('active');
                document.getElementById(`${tabName}-tab`).classList.add('active');
            });
        });
    </script>
</body>
</html>
