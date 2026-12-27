<?php
// Common Head Includes
// Usage: include __DIR__ . '/../includes/head_common.php';
// This file includes common CSS/JS that should be in the <head> section

if (!function_exists('getBasePath')) {
    require_once __DIR__ . '/../config/base_path.php';
}
$basePath = getBasePath();
?>
<script>
    // Base path configuration for JavaScript
    window.BASE_PATH = '<?= $basePath ?>';
    
    // Helper function to build URLs with base path
    window.baseUrl = function(path) {
        const base = window.BASE_PATH || '';
        const cleanPath = path.startsWith('/') ? path.slice(1) : path;
        return base ? base + '/' + cleanPath : '/' + cleanPath;
    };
</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<!-- <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"> -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Manrope:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://unpkg.com/lucide@latest/" rel="stylesheet">
<link rel="stylesheet" href="<?= baseUrl('assets/public/css/spinner.css') ?>">
<script>
    // Page Loader Helper - Available globally
    (function() {
        let pageLoader = null;
        
        window.showPageLoader = function(text = "Loading...") {
            if (pageLoader) {
                window.hidePageLoader();
            }
            
            pageLoader = document.createElement('div');
            pageLoader.className = 'page-loader';
            pageLoader.innerHTML = `
                <div class="page-loader-content">
                    <div class="page-loader-spinner">
                        <i class="fas fa-spinner fa-spin"></i>
                    </div>
                    <p class="page-loader-text">${text}</p>
                </div>
            `;
            document.body.appendChild(pageLoader);
            document.body.classList.add('page-loading');
            
            setTimeout(function() {
                if (pageLoader) {
                    pageLoader.classList.add('active');
                }
            }, 10);
        };
        
        window.hidePageLoader = function() {
            if (pageLoader) {
                pageLoader.classList.remove('active');
                setTimeout(function() {
                    if (pageLoader && pageLoader.parentNode) {
                        pageLoader.parentNode.removeChild(pageLoader);
                    }
                    pageLoader = null;
                    document.body.classList.remove('page-loading');
                }, 300);
            }
        };
        
        // Auto-show loader on pages that opt-in via data-auto-loader attribute
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                if (document.body && document.body.getAttribute('data-auto-loader') === 'true') {
                    window.showPageLoader('Loading page...');
                    window.addEventListener('load', function() {
                        window.hidePageLoader();
                    });
                }
            });
        } else if (document.body && document.body.getAttribute('data-auto-loader') === 'true') {
            window.showPageLoader('Loading page...');
            if (document.readyState === 'complete') {
                window.hidePageLoader();
            } else {
                window.addEventListener('load', function() {
                    window.hidePageLoader();
                });
            }
        }
    })();
</script>

