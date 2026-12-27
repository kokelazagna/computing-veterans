import { getAllProductsApi, getProductsPaginatedApi, getProductByIdApi } from './product_api.js';
import { getAllCategoriesApi } from '../category/category_api.js';
import { modalForm, message } from '../helper.js';

// Pagination state
let currentPage = 1;
let hasMorePages = true;
let isLoading = false;
let allProducts = []; // Accumulated products for display
let displayedProducts = [];

// Filter state
let currentCategory = '';
let currentSearch = '';
let currentBrand = '';
let currentFilter = 'all';
let searchTimeout = null;

const PRODUCTS_PER_PAGE = 24;

// Initialize
document.addEventListener('DOMContentLoaded', async () => {
    await loadBrands();
    await loadInitialProducts();
    setupEventListeners();
    setupInfiniteScroll();
});

// Load initial products (page 1)
async function loadInitialProducts() {
    currentPage = 1;
    allProducts = [];
    hasMorePages = true;
    
    await loadProductsPage(1);
}

// Load a specific page of products
async function loadProductsPage(page, append = false) {
    if (isLoading) return;
    
    isLoading = true;
    const spinner = document.getElementById('loadingSpinner');
    const grid = document.getElementById('productsGrid');
    
    if (!append) {
        if (window.showPageLoader) {
            window.showPageLoader('Loading products...');
        }
        spinner.style.display = 'block';
        grid.style.display = 'none';
        allProducts = [];
    } else {
        spinner.style.display = 'block';
    }
    
    try {
        const filters = buildFilters();
        const res = await getProductsPaginatedApi(page, PRODUCTS_PER_PAGE, filters);
        console.log(res);
        
        if (res && res.success && res.data) {
            // Handle both paginated format {products: [], pagination: {}} and flat array format
            let products = [];
            let pagination = {};
            
            if (Array.isArray(res.data)) {
                // Backward compatibility: flat array (old format)
                products = res.data;
            } else if (res.data.products && Array.isArray(res.data.products)) {
                // New paginated format: {products: [], pagination: {}}
                products = res.data.products;
                pagination = res.data.pagination || {};
            } else {
                // Fallback: try to get data directly
                products = Array.isArray(res.data) ? res.data : [];
            }
            
            if (append) {
                allProducts = [...allProducts, ...products];
            } else {
                allProducts = products;
            }
            
            hasMorePages = pagination.has_next || false;
            currentPage = pagination.page || page;
            
            // Always display products, even if empty (will show "no results" message)
            displayProducts(allProducts);
            updateResultsCount(pagination.total !== undefined ? pagination.total : allProducts.length);
            updateAllCount(pagination.total !== undefined ? pagination.total : allProducts.length);
        } else {
            console.error('API Error - Response:', res);
            if (!append) {
                showNoResults();
            }
            hasMorePages = false;
        }
        
        if (window.hidePageLoader) {
            window.hidePageLoader();
        }
    } catch (e) {
        console.error('Error loading products:', e);
        
        // Fallback: try loading all products if pagination fails (backward compatibility)
        if (!append) {
            console.log('Attempting fallback to load all products...');
            try {
                const fallbackRes = await getAllProductsApi();
                if (fallbackRes && fallbackRes.success && fallbackRes.data) {
                    allProducts = Array.isArray(fallbackRes.data) ? fallbackRes.data : [];
                    displayProducts(allProducts);
                    updateResultsCount(allProducts.length);
                    updateAllCount(allProducts.length);
                    hasMorePages = false;
                } else {
                    showNoResults();
                    hasMorePages = false;
                }
            } catch (fallbackError) {
                console.error('Fallback also failed:', fallbackError);
                showNoResults();
                hasMorePages = false;
            }
        } else {
            hasMorePages = false;
        }
        
        if (window.hidePageLoader) {
            window.hidePageLoader();
        }
    } finally {
        isLoading = false;
        spinner.style.display = 'none';
        grid.style.display = 'grid';
    }
}

// Build filter object for API
function buildFilters() {
    const filters = {};
    
    if (currentCategory) filters.category_id = currentCategory;
    if (currentBrand) filters.brand = currentBrand;
    if (currentSearch) filters.search = currentSearch;
    if (currentFilter === 'stock') filters.in_stock = true;
    if (currentFilter === 'new') filters.new_arrivals = true;
    
    return filters;
}

// Setup infinite scroll
function setupInfiniteScroll() {
    // Wait for DOM to be ready
    setTimeout(() => {
        const observerOptions = {
            root: null,
            rootMargin: '200px', // Start loading when 200px from bottom
            threshold: 0
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && hasMorePages && !isLoading) {
                    loadProductsPage(currentPage + 1, true);
                }
            });
        }, observerOptions);
        
        // Create or get sentinel element for infinite scroll
        let sentinel = document.getElementById('scroll-sentinel');
        if (!sentinel) {
            sentinel = document.createElement('div');
            sentinel.id = 'scroll-sentinel';
            const grid = document.getElementById('productsGrid');
            if (grid && grid.parentElement) {
                grid.parentElement.appendChild(sentinel);
            }
        }
        
        observer.observe(sentinel);
    }, 100);
}

// Load unique brands for filter (load first page to get brands)
async function loadBrands() {
    const brandFilter = document.getElementById('brandFilter');
    
    if (!brandFilter) return;
    
    try {
        // Load first page to get all brands (or we could create a separate endpoint)
        const res = await getProductsPaginatedApi(1, 100, {});
        if (res.success && res.data) {
            const products = res.data.products || res.data;
            const brands = [...new Set(products.map(p => p.brand).filter(Boolean))].sort();
            brandFilter.innerHTML = '<option value="">All Brands</option>' +
                brands.map(brand => `<option value="${brand}">${brand}</option>`).join('');
        }
    } catch (e) {
        console.error('Error loading brands:', e);
    }
}

// Update "All Categories" count
function updateAllCount(total) {
    const allCountEl = document.getElementById('allCount');
    if (allCountEl) {
        allCountEl.textContent = total || allProducts.length;
    }
}

// Setup event listeners
function setupEventListeners() {
    // Category sidebar items
    document.querySelectorAll('.category-item').forEach(item => {
        item.addEventListener('click', () => {
            document.querySelectorAll('.category-item').forEach(i => i.classList.remove('active'));
            item.classList.add('active');
            currentCategory = item.dataset.categoryId || '';
            
            // Update category filter dropdown
            const categoryFilter = document.getElementById('categoryFilter');
            if (categoryFilter) {
                categoryFilter.value = currentCategory;
            }
            
            loadInitialProducts();
        });
    });
    
    // Category search
    const categorySearch = document.getElementById('categorySearch');
    if (categorySearch) {
        categorySearch.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            document.querySelectorAll('.category-item').forEach(item => {
                const name = item.querySelector('.category-name').textContent.toLowerCase();
                const categoryId = item.dataset.categoryId || '';
                
                // Only show if it matches search (categories are already filtered on server side)
                const matchesSearch = name.includes(searchTerm);
                item.style.display = matchesSearch ? 'flex' : 'none';
            });
        });
    }
    
    // Product search with debounce
    const productSearch = document.getElementById('productSearch');
    if (productSearch) {
        productSearch.addEventListener('input', (e) => {
            currentSearch = e.target.value.trim();
            
            // Clear existing timeout
            if (searchTimeout) {
                clearTimeout(searchTimeout);
            }
            
            // Debounce search - wait 500ms after user stops typing
            searchTimeout = setTimeout(() => {
                loadInitialProducts();
            }, 500);
        });
    }
    
    // Brand filter
    const brandFilter = document.getElementById('brandFilter');
    if (brandFilter) {
        brandFilter.addEventListener('change', (e) => {
            currentBrand = e.target.value;
            loadInitialProducts();
        });
    }
    
    // Category filter dropdown
    const categoryFilter = document.getElementById('categoryFilter');
    if (categoryFilter) {
        categoryFilter.addEventListener('change', (e) => {
            currentCategory = e.target.value;
            
            // Update sidebar
            document.querySelectorAll('.category-item').forEach(item => {
                if (item.dataset.categoryId === currentCategory) {
                    item.classList.add('active');
                } else {
                    item.classList.remove('active');
                }
            });
            
            if (!currentCategory) {
                document.querySelector('.category-item[data-category-id=""]')?.classList.add('active');
            }
            
            loadInitialProducts();
        });
    }
    
    // Tab filters
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentFilter = btn.dataset.filter;
            loadInitialProducts();
        });
    });
}

// Results count update
function updateResultsCount(total) {
    const resultsCount = document.getElementById('resultsCount');
    if (resultsCount) {
        const count = total || allProducts.length;
        resultsCount.textContent = `Showing ${count} product${count !== 1 ? 's' : ''} found`;
    }
}

// Display products in grid
function displayProducts(products) {
    const grid = document.getElementById('productsGrid');
    const noResults = document.getElementById('noResults');
    
    if (!products || products.length === 0) {
        if (grid) grid.innerHTML = '';
        if (noResults) noResults.style.display = 'block';
        return;
    }
    
    if (noResults) noResults.style.display = 'none';
    
    grid.innerHTML = products.map(product => {
        const imageUrl = product.image 
            ? (window.baseUrl ? window.baseUrl('assets/public/images/product_imgs/' + product.image) : '/assets/public/images/product_imgs/' + product.image)
            : null;
        
        return `
        <div class="product-card" onclick="window.location.href='${buildProductDetailUrl(product.slug)}'">
            <div class="product-card-image">
                ${imageUrl 
                    ? `<img 
                        src="${imageUrl}" 
                        alt="${escapeHtml(product.name)}"
                        loading="lazy"
                    />`
                    : `<div class="no-image" style="display: flex; align-items: center; justify-content: center; height: 100%;">IMAGE NOT AVAILABLE</div>`
                }
            </div>
            <div>
                ${product.category_name 
                    ? `<p class="product-category">${escapeHtml(product.category_name)}</p>` 
                    : ''
                }
                <h3 class="product-name">${escapeHtml(product.name)}</h3>
                <p class="product-price">${parseFloat(product.price).toFixed(2)} RWF</p>
                <button class="product-card-button" onclick="event.stopPropagation(); window.location.href='${buildProductDetailUrl(product.slug)}';">View details</button>
            </div>
        </div>
        `;
    }).join('');
    
    // Initialize lazy loading for images
    initLazyLoading();
}

// Helper function to escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Initialize lazy loading with Intersection Observer
function initLazyLoading() {
    const lazyImages = document.querySelectorAll('.product-img-lazy');
    
    if (!lazyImages.length) return;
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    const imageWrapper = img.closest('.image-wrapper');
                    const placeholder = imageWrapper?.querySelector('.image-placeholder');
                    const errorDiv = imageWrapper?.querySelector('.image-error');
                    
                    // Load the image
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                    }
                    
                    // Handle image load
                    const handleLoad = () => {
                        img.classList.add('loaded');
                        if (placeholder) {
                            placeholder.style.opacity = '0';
                            setTimeout(() => {
                                placeholder.style.display = 'none';
                            }, 300);
                        }
                    };
                    
                    // Handle image error
                    const handleError = () => {
                        img.style.display = 'none';
                        if (errorDiv) {
                            errorDiv.style.display = 'flex';
                        }
                        if (placeholder) {
                            placeholder.style.display = 'none';
                        }
                    };
                    
                    // Check if image is already loaded (from cache)
                    if (img.complete && img.naturalHeight !== 0) {
                        handleLoad();
                    } else {
                        img.addEventListener('load', handleLoad, { once: true });
                        img.addEventListener('error', handleError, { once: true });
                    }
                    
                    observer.unobserve(img);
                }
            });
        }, {
            rootMargin: '50px' // Start loading 50px before image enters viewport
        });
        
        lazyImages.forEach(img => imageObserver.observe(img));
    } else {
        // Fallback for browsers without IntersectionObserver
        lazyImages.forEach(img => {
            if (img.dataset.src) {
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                
                // Handle load and error events
                img.addEventListener('load', function() {
                    this.classList.add('loaded');
                    const placeholder = this.closest('.image-wrapper')?.querySelector('.image-placeholder');
                    if (placeholder) {
                        placeholder.style.display = 'none';
                    }
                }, { once: true });
                
                img.addEventListener('error', function() {
                    this.style.display = 'none';
                    const errorDiv = this.closest('.image-wrapper')?.querySelector('.image-error');
                    const placeholder = this.closest('.image-wrapper')?.querySelector('.image-placeholder');
                    if (errorDiv) errorDiv.style.display = 'flex';
                    if (placeholder) placeholder.style.display = 'none';
                }, { once: true });
            }
        });
    }
}

function buildProductDetailUrl(slug) {
    if (!slug) return '#';
    if (window.baseUrl) {
        return window.baseUrl('product/' + encodeURIComponent(slug));
    }
    return '/product/' + encodeURIComponent(slug);
}


// Show no results message
function showNoResults() {
    const grid = document.getElementById('productsGrid');
    const noResults = document.getElementById('noResults');
    grid.innerHTML = '';
    noResults.style.display = 'block';
    updateResultsCount();
}


