<?php
if (!function_exists('baseUrl')) {
    require_once __DIR__ . '/../config/base_path.php';
}
$activeNav = 'dashboard';
$headExtras = '<script type="module" src="' . baseUrl('assets/public/js/dashboard.js') . '"></script>';

ob_start();
?>

<section class="page-header">
    <div>
        <h1 id="page-title">Dashboard</h1>
        <p class="page-subtitle">High-level overview of your Computing Veterans content and quick actions.</p>
    </div>
    <div class="page-header-actions">
        <a href="<?= baseUrl('view/addService') ?>" class="btn btn-primary">
            <i class="ri-add-line" aria-hidden="true"></i>
            <span>Add new service</span>
        </a>
        <a href="<?= baseUrl('view/manageProduct') ?>" class="btn btn-ghost">
            <i class="ri-box-3-line" aria-hidden="true"></i>
            <span>Manage products</span>
        </a>
        <a href="<?= baseUrl('view/addNews') ?>" class="btn btn-ghost">
            <i class="ri-add-line" aria-hidden="true"></i>
            <span>Write article</span>
        </a>
    </div>
</section>

<section class="dashboard-grid" aria-label="Key metrics">
    <article class="kpi-card" data-kpi="services">
        <div class="kpi-icon kpi-icon-accent">
            <i class="ri-book-open-line" aria-hidden="true"></i>
        </div>
        <div class="kpi-content">
            <p class="kpi-label">Published services</p>
            <p class="kpi-value">0</p>
            <p class="kpi-meta">Keep your services up to date and clearly described.</p>
        </div>
    </article>

    <article class="kpi-card" data-kpi="products">
        <div class="kpi-icon kpi-icon-secondary">
            <i class="ri-box-3-line" aria-hidden="true"></i>
        </div>
        <div class="kpi-content">
            <p class="kpi-label">Active products</p>
            <p class="kpi-value">0</p>
            <p class="kpi-meta">Highlight the solutions that matter most to your clients.</p>
        </div>
    </article>

    <article class="kpi-card" data-kpi="categories">
        <div class="kpi-icon kpi-icon-muted">
            <i class="ri-price-tag-3-line" aria-hidden="true"></i>
        </div>
        <div class="kpi-content">
            <p class="kpi-label">Categories</p>
            <p class="kpi-value">0</p>
            <p class="kpi-meta">Organise services and products into clear, simple groups.</p>
        </div>
    </article>

    <article class="kpi-card" data-kpi="news">
        <div class="kpi-icon kpi-icon-accent">
            <i class="ri-newspaper-line" aria-hidden="true"></i>
        </div>
        <div class="kpi-content">
            <p class="kpi-label">Published articles</p>
            <p class="kpi-value">0</p>
            <p class="kpi-meta">Keep your audience informed with timely news and updates.</p>
        </div>
    </article>
</section>

<section class="dashboard-layout" aria-label="Overview and shortcuts">
    <section class="dashboard-panel">
        <header class="panel-header">
            <h2>Today’s focus</h2>
            <p>Use these shortcuts to jump directly into common management tasks.</p>
        </header>
        <div class="quick-actions">
            <a href="<?= baseUrl('view/manageService') ?>" class="quick-action">
                <div class="quick-action-icon">
                    <i class="ri-settings-5-line" aria-hidden="true"></i>
                </div>
                <div class="quick-action-body">
                    <h3>Review services</h3>
                    <p>Check descriptions, pricing details and visibility status.</p>
                </div>
                <span class="quick-action-chevron" aria-hidden="true">
                    <i class="ri-arrow-right-s-line"></i>
                </span>
            </a>

            <a href="<?= baseUrl('view/manageProduct') ?>" class="quick-action">
                <div class="quick-action-icon quick-action-icon-secondary">
                    <i class="ri-cpu-line" aria-hidden="true"></i>
                </div>
                <div class="quick-action-body">
                    <h3>Curate products</h3>
                    <p>Ensure featured products reflect your current priorities.</p>
                </div>
                <span class="quick-action-chevron" aria-hidden="true">
                    <i class="ri-arrow-right-s-line"></i>
                </span>
            </a>

            <a href="<?= baseUrl('view/manageCategory') ?>" class="quick-action">
                <div class="quick-action-icon quick-action-icon-muted">
                    <i class="ri-node-tree" aria-hidden="true"></i>
                </div>
                <div class="quick-action-body">
                    <h3>Refine categories</h3>
                    <p>Group offerings so clients can quickly discover what they need.</p>
                </div>
                <span class="quick-action-chevron" aria-hidden="true">
                    <i class="ri-arrow-right-s-line"></i>
                </span>
            </a>
        </div>
    </section>

    <section class="dashboard-panel dashboard-panel-secondary" aria-label="Activity and guidance">
        <header class="panel-header">
            <h2>Content quality checklist</h2>
            <p>Simple steps to keep your public site looking sharp and professional.</p>
        </header>
        <ul class="checklist">
            <li>
                <span class="check-icon" aria-hidden="true"><i class="ri-checkbox-circle-line"></i></span>
                <div>
                    <p class="check-title">Clear service value</p>
                    <p class="check-text">Each service explains who it is for, what is included and the outcome clients can expect.</p>
                </div>
            </li>
            <li>
                <span class="check-icon" aria-hidden="true"><i class="ri-checkbox-circle-line"></i></span>
                <div>
                    <p class="check-title">Consistent visuals</p>
                    <p class="check-text">Service and product images follow a consistent style and have meaningful alt text.</p>
                </div>
            </li>
            <li>
                <span class="check-icon" aria-hidden="true"><i class="ri-checkbox-circle-line"></i></span>
                <div>
                    <p class="check-title">Up-to-date information</p>
                    <p class="check-text">Pricing, availability and timelines are validated every few weeks.</p>
                </div>
            </li>
        </ul>
    </section>
</section>

<?php
$content = ob_get_clean();
require_once __DIR__.'/../loyouts/base.php';