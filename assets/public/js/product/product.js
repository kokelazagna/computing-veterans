import { message, showButtonSpinner, hideButtonSpinner } from '../helper';
import { getAllProductsApi, saveProductApi, deleteProductApi, getProductByIdApi } from './product_api.js';
import { getAllCategoriesApi } from '../category/category_api.js';

// Counter for unique field IDs
let fieldCounters = {
    specs: 0,
    features: 0
};

let categories = [];

// Product Management State
let allProducts = [];
let filteredProducts = [];
let currentPage = 1;
let itemsPerPage = 10;
let selectedProducts = new Set();
let currentSearch = '';
let currentCategory = '';
let currentBrand = '';
let currentStatus = '';

// Load list for manage_product.php
async function loadProductsList() {
    if (!document.getElementById('productsList')) return;
    
    const tbody = document.getElementById('productsList');
    tbody.innerHTML = '<tr><td colspan="10" class="loading-state"><i class="fas fa-spinner fa-spin"></i> Loading products...</td></tr>';
    
    try {
        const res = await getAllProductsApi();
        if (res.success) {
            allProducts = res.data || [];
            filteredProducts = [...allProducts];
            setupFilters();
            applyFilters();
            // Setup event listeners after data is loaded
            if (!window.eventListenersSetup) {
                setupEventListeners();
                window.eventListenersSetup = true;
            }
        } else {
            tbody.innerHTML = '<tr><td colspan="10" class="empty-state"><i class="fas fa-box-open"></i><p>No products found</p></td></tr>';
        }
    } catch (e) {
        console.error('Error loading products:', e);
        tbody.innerHTML = '<tr><td colspan="10" class="empty-state"><i class="fas fa-exclamation-circle"></i><p>Failed to load products</p></td></tr>';
        if (typeof message === 'function') {
            message('Load failed', 'error');
        }
    }
}

// Setup filters dropdowns
function setupFilters() {
    // Setup category filter
    const categoryFilter = document.getElementById('categoryFilter');
    if (categoryFilter) {
        const categories = [...new Set(allProducts.map(p => ({ id: p.category_id, name: p.category_name })).filter(c => c.name))];
        const uniqueCategories = Array.from(new Map(categories.map(c => [c.id, c])).values());
        categoryFilter.innerHTML = '<option value="">All Categories</option>' +
            uniqueCategories.sort((a, b) => a.name.localeCompare(b.name))
                .map(cat => `<option value="${cat.id}">${cat.name}</option>`).join('');
    }
    
    // Setup brand filter
    const brandFilter = document.getElementById('brandFilter');
    if (brandFilter) {
        const brands = [...new Set(allProducts.map(p => p.brand).filter(Boolean))].sort();
        brandFilter.innerHTML = '<option value="">All Brands</option>' +
            brands.map(brand => `<option value="${brand}">${brand}</option>`).join('');
    }
}

// Apply filters and search
function applyFilters() {
    filteredProducts = allProducts.filter(product => {
        // Search filter
        if (currentSearch) {
            const searchText = `${product.name} ${product.brand || ''} ${product.category_name || ''} ${product.description || ''}`.toLowerCase();
            if (!searchText.includes(currentSearch.toLowerCase())) {
                return false;
            }
        }
        
        // Category filter
        if (currentCategory && String(product.category_id) !== String(currentCategory)) {
            return false;
        }
        
        // Brand filter
        if (currentBrand && product.brand !== currentBrand) {
            return false;
        }
        
        // Status filter
        if (currentStatus) {
            const hasStock = product.stock_quantity && product.stock_quantity > 0;
            if (currentStatus === 'in_stock' && !hasStock) return false;
            if (currentStatus === 'out_of_stock' && hasStock) return false;
        }
        
        return true;
    });
    
    currentPage = 1;
    renderProducts();
    renderPagination();
    updateResultsCount();
}

// Update results count
function updateResultsCount() {
    const countEl = document.getElementById('resultsCountTop');
    if (countEl) {
        countEl.textContent = `Showing ${filteredProducts.length} product${filteredProducts.length !== 1 ? 's' : ''} found`;
    }
}

// Render products table
function renderProducts() {
    const tbody = document.getElementById('productsList');
    if (!tbody) return;
    
    if (filteredProducts.length === 0) {
        tbody.innerHTML = '<tr><td colspan="10" class="empty-state"><i class="fas fa-box-open"></i><p>No products found</p></td></tr>';
        updateResultsCount();
        return;
    }
    
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    const pageProducts = filteredProducts.slice(startIndex, endIndex);
    
    tbody.innerHTML = pageProducts.map((p, index) => {
        const rowNumber = startIndex + index + 1;
        const hasStock = p.stock_quantity && p.stock_quantity > 0;
        const isSelected = selectedProducts.has(p.id);
        const imageUrl = p.image 
            ? (window.baseUrl ? window.baseUrl(`assets/public/images/product_imgs/${p.image}`) : `/assets/public/images/product_imgs/${p.image}`)
            : null;
        
        return `
            <tr>
                <td>
                    <input type="checkbox" class="product-checkbox" value="${p.id}" 
                           ${isSelected ? 'checked' : ''} 
                           onchange="toggleProductSelection(${p.id}, this.checked)">
                </td>
                <td>${rowNumber}</td>
                <td>
                    <div class="product-info">
                        <div class="product-image">
                            ${imageUrl 
                                ? `<img src="${imageUrl}" alt="${p.name}">`
                                : `<div class="no-image"><i class="fas fa-box"></i></div>`
                            }
                        </div>
                        <div class="product-details">
                            <div class="product-name">${escapeHtml(p.name)}</div>
                            <div class="product-sku">SKU: ${p.slug || 'N/A'}</div>
                        </div>
                    </div>
                </td>
                <td>
                    ${p.category_name 
                        ? `<span class="category-badge"><i class="fas fa-tag"></i> ${escapeHtml(p.category_name)}</span>`
                        : '<span class="category-badge">N/A</span>'
                    }
                </td>
                <td>${escapeHtml(p.brand || 'N/A')}</td>
                <td><span class="price-value">${parseFloat(p.price || 0).toFixed(2)} RWF</span></td>
                <td><span class="stock-value">${p.stock_quantity || 0}</span></td>
                <td>
                    <span class="status-badge ${hasStock ? 'available' : 'out-of-stock'}">
                        ${hasStock ? 'AVAILABLE' : 'OUT OF STOCK'}
                    </span>
                </td>
                <td>
                    <span class="availability-info ${hasStock ? '' : 'out-of-stock'}">
                        <i class="fas ${hasStock ? 'fa-check-circle' : 'fa-times-circle'}"></i>
                        ${p.stock_quantity || 0} of ${p.stock_quantity || 0}
                    </span>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn view" onclick="viewProduct(${p.id})" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <a href="${window.baseUrl ? window.baseUrl(`view/addProduct?id=${p.id}`) : `/view/addProduct?id=${p.id}`}" class="action-btn edit" title="Edit">
                            <i class="fas fa-pencil-alt"></i>
                        </a>
                        <button class="action-btn delete" onclick="deleteProduct(${p.id})" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
    
    updateResultsCount();
}

// Render pagination
function renderPagination() {
    const container = document.getElementById('paginationContainer');
    if (!container) return;
    
    const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
    
    if (totalPages <= 1) {
        container.innerHTML = '';
        return;
    }
    
    let paginationHTML = '<div class="pagination">';
    
    // Previous button
    paginationHTML += `
        <button class="pagination-btn" ${currentPage === 1 ? 'disabled' : ''} 
                onclick="changePage(${currentPage - 1})">
            <i class="fas fa-chevron-left"></i>
        </button>
    `;
    
    // Page numbers
    const maxVisible = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxVisible / 2));
    let endPage = Math.min(totalPages, startPage + maxVisible - 1);
    
    if (endPage - startPage < maxVisible - 1) {
        startPage = Math.max(1, endPage - maxVisible + 1);
    }
    
    if (startPage > 1) {
        paginationHTML += `<button class="pagination-btn" onclick="changePage(1)">1</button>`;
        if (startPage > 2) {
            paginationHTML += `<span class="pagination-btn" style="border: none; background: transparent;">...</span>`;
        }
    }
    
    for (let i = startPage; i <= endPage; i++) {
        paginationHTML += `
            <button class="pagination-btn ${i === currentPage ? 'active' : ''}" 
                    onclick="changePage(${i})">${i}</button>
        `;
    }
    
    if (endPage < totalPages) {
        if (endPage < totalPages - 1) {
            paginationHTML += `<span class="pagination-btn" style="border: none; background: transparent;">...</span>`;
        }
        paginationHTML += `<button class="pagination-btn" onclick="changePage(${totalPages})">${totalPages}</button>`;
    }
    
    // Next button
    paginationHTML += `
        <button class="pagination-btn" ${currentPage === totalPages ? 'disabled' : ''} 
                onclick="changePage(${currentPage + 1})">
            <i class="fas fa-chevron-right"></i>
        </button>
    `;
    
    paginationHTML += '</div>';
    
    // Pagination info
    const startItem = (currentPage - 1) * itemsPerPage + 1;
    const endItem = Math.min(currentPage * itemsPerPage, filteredProducts.length);
    paginationHTML += `
        <div class="pagination-info">
            Showing ${startItem}-${endItem} of ${filteredProducts.length} products
        </div>
    `;
    
    container.innerHTML = paginationHTML;
}

// Change page
function changePage(page) {
    const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
    if (page < 1 || page > totalPages) return;
    currentPage = page;
    renderProducts();
    renderPagination();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Toggle select all
function toggleSelectAll(checkbox) {
    const checkboxes = document.querySelectorAll('.product-checkbox');
    const pageProducts = filteredProducts.slice(
        (currentPage - 1) * itemsPerPage,
        currentPage * itemsPerPage
    );
    
    checkboxes.forEach(cb => {
        cb.checked = checkbox.checked;
        const productId = parseInt(cb.value);
        if (checkbox.checked) {
            selectedProducts.add(productId);
        } else {
            selectedProducts.delete(productId);
        }
    });
    
    updateBulkActionsBar();
}

// Toggle product selection
function toggleProductSelection(productId, isSelected) {
    if (isSelected) {
        selectedProducts.add(productId);
    } else {
        selectedProducts.delete(productId);
    }
    
    // Update select all checkbox
    const selectAll = document.getElementById('selectAll');
    if (selectAll) {
        const pageProducts = filteredProducts.slice(
            (currentPage - 1) * itemsPerPage,
            currentPage * itemsPerPage
        );
        const allSelected = pageProducts.every(p => selectedProducts.has(p.id));
        selectAll.checked = allSelected;
    }
    
    updateBulkActionsBar();
}

// Update bulk actions bar
function updateBulkActionsBar() {
    const bar = document.getElementById('bulkActionsBar');
    const countSpan = document.getElementById('selectedCount');
    
    if (selectedProducts.size > 0) {
        bar.style.display = 'flex';
        if (countSpan) countSpan.textContent = selectedProducts.size;
    } else {
        bar.style.display = 'none';
    }
}

// Clear selection
function clearSelection() {
    selectedProducts.clear();
    const checkboxes = document.querySelectorAll('.product-checkbox');
    checkboxes.forEach(cb => cb.checked = false);
    const selectAll = document.getElementById('selectAll');
    if (selectAll) selectAll.checked = false;
    updateBulkActionsBar();
}

// Bulk delete
async function bulkDelete() {
    if (selectedProducts.size === 0) {
        message('No products selected', 'warning');
        return;
    }
    
    if (!confirm(`Are you sure you want to delete ${selectedProducts.size} product(s)?`)) {
        return;
    }
    
    try {
        const deletePromises = Array.from(selectedProducts).map(id => deleteProductApi(id));
        await Promise.all(deletePromises);
        
        message(`${selectedProducts.size} product(s) deleted successfully`, 'success');
        selectedProducts.clear();
        await loadProductsList();
    } catch (e) {
        message('Error deleting products', 'error');
    }
}

// View product (can be extended to show modal)
function viewProduct(id) {
    window.location.href = `/view/addProduct?id=${id}`;
}

// Escape HTML
function escapeHtml(text) {
    if (text == null || text === undefined) return '';
    const div = document.createElement('div');
    div.textContent = String(text);
    return div.innerHTML;
}

// Load categories for dropdown
async function loadCategories() {
    try {
        const res = await getAllCategoriesApi();
        if (res.success) {
            categories = res.data || [];
            const select = document.getElementById('productCategory');
            if (select) {
                select.innerHTML = '<option value="">Select Category</option>' +
                    categories.map(cat => `<option value="${cat.id}">${cat.name}</option>`).join('');
            }
        }
    } catch (e) {
        console.error('Failed to load categories', e);
    }
}

// Initialize form on page load
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('productsTable')) {
        loadProductsList();
    } else if (document.getElementById('productForm')) {
        initializeForm();
    }
});

// Setup event listeners for product management
function setupEventListeners() {
    // Search input
    const searchInput = document.getElementById('productSearch');
    if (searchInput && !searchInput.dataset.listenerAdded) {
        let searchTimeout;
        searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                currentSearch = e.target.value;
                applyFilters();
            }, 300);
        });
        searchInput.dataset.listenerAdded = 'true';
    }
    
    // Category filter
    const categoryFilter = document.getElementById('categoryFilter');
    if (categoryFilter && !categoryFilter.dataset.listenerAdded) {
        categoryFilter.addEventListener('change', (e) => {
            currentCategory = e.target.value;
            applyFilters();
        });
        categoryFilter.dataset.listenerAdded = 'true';
    }
    
    // Brand filter
    const brandFilter = document.getElementById('brandFilter');
    if (brandFilter && !brandFilter.dataset.listenerAdded) {
        brandFilter.addEventListener('change', (e) => {
            currentBrand = e.target.value;
            applyFilters();
        });
        brandFilter.dataset.listenerAdded = 'true';
    }
    
    // Status filter
    const statusFilter = document.getElementById('statusFilter');
    if (statusFilter && !statusFilter.dataset.listenerAdded) {
        statusFilter.addEventListener('change', (e) => {
            currentStatus = e.target.value;
            applyFilters();
        });
        statusFilter.dataset.listenerAdded = 'true';
    }
}

// Initialize the form
function initializeForm() {
    // Add one default field to each dynamic section
    addField('specs');
    addField('features');

    // Load categories
    loadCategories();

    // Setup image upload
    setupImageUpload();

    // Setup form submission
    const form = document.getElementById('productForm');
    form.addEventListener('submit', handleFormSubmit);

    // Setup slug auto-generation
    const nameInput = document.getElementById('productName');
    const slugInput = document.getElementById('productSlug');
    if (nameInput && slugInput) {
        nameInput.addEventListener('blur', () => {
            if (!slugInput.value) {
                slugInput.value = generateSlug(nameInput.value);
            }
        });
    }

    // If editing, load existing data
    loadExistingProduct();

    // Initialize icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

// Generate slug from name
function generateSlug(name) {
    return name.toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

// Setup image upload
function setupImageUpload() {
    const imageInput = document.getElementById('productImage');
    const uploadArea = document.getElementById('imageUploadArea');

    if (!imageInput || !uploadArea) return;

    imageInput.addEventListener('change', handleImageSelect);
    uploadArea.addEventListener('dragover', handleDragOver);
    uploadArea.addEventListener('dragleave', handleDragLeave);
    uploadArea.addEventListener('drop', handleDrop);
    uploadArea.addEventListener('click', () => imageInput.click());
}

function handleImageSelect(event) {
    const file = event.target.files[0];
    if (file) {
        displayImagePreview(file);
    }
}

function handleDragOver(event) {
    event.preventDefault();
    event.stopPropagation();
    event.currentTarget.style.borderColor = '#667eea';
    event.currentTarget.style.background = '#f8f9ff';
}

function handleDragLeave(event) {
    event.preventDefault();
    event.stopPropagation();
    event.currentTarget.style.borderColor = '#d0d0d0';
    event.currentTarget.style.background = '#f9f9f9';
}

function handleDrop(event) {
    event.preventDefault();
    event.stopPropagation();
    
    const uploadArea = event.currentTarget;
    uploadArea.style.borderColor = '#d0d0d0';
    uploadArea.style.background = '#f9f9f9';

    const files = event.dataTransfer.files;
    if (files.length > 0) {
        const file = files[0];
        if (file.type.startsWith('image/')) {
            const imageInput = document.getElementById('productImage');
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            imageInput.files = dataTransfer.files;
            displayImagePreview(file);
        } else {
            message('Please upload an image file', 'error');
        }
    }
}

function displayImagePreview(file) {
    const uploadArea = document.getElementById('imageUploadArea');
    const uploadContent = document.getElementById('uploadContent');
    const previewContainer = document.getElementById('imagePreview');

    const reader = new FileReader();
    reader.onload = function(e) {
        if (uploadContent) uploadContent.style.display = 'none';
        previewContainer.innerHTML = `
            <img src="${e.target.result}" alt="Preview">
            <button type="button" class="image-preview-remove" onclick="removeImage()">
                <i data-lucide="x"></i>
            </button>
        `;
        previewContainer.classList.add('active');
        
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    };
    reader.readAsDataURL(file);
}

async function loadExistingProduct() {
    const idInput = document.getElementById('product_id');
    const productId = idInput?.value;
    if (!productId) return;

    try {
        const res = await getProductByIdApi(productId);
        if (!res.success || !res.data) {
            message(res.msg || 'Failed to load product', 'error');
            return;
        }
        populateForm(res.data);
    } catch (e) {
        message('Failed to load product', 'error');
    }
}

function resetDynamicSection(sectionType) {
    const container = document.getElementById(`${sectionType}Container`);
    if (!container) return;
    container.innerHTML = '';
    fieldCounters[sectionType] = 0;
}

function populateForm(data) {
    // Basic fields
    document.getElementById('productName').value = data.name || '';
    document.getElementById('productSlug').value = data.slug || '';
    document.getElementById('productBrand').value = data.brand || '';
    document.getElementById('productPrice').value = data.price || '';
    document.getElementById('productStock').value = data.stock_quantity || 1;
    document.getElementById('productDescription').value = data.description || '';
    
    if (data.category_id) {
        document.getElementById('productCategory').value = data.category_id;
    }

    // Existing image
    const existingImageInput = document.getElementById('existing_image');
    existingImageInput.value = data.image || '';

    if (data.image) {
        const uploadArea = document.getElementById('imageUploadArea');
        const uploadContent = document.getElementById('uploadContent');
        const previewContainer = document.getElementById('imagePreview');
        if (uploadContent) uploadContent.style.display = 'none';
        const imgSrc = (window.baseUrl ? window.baseUrl(`assets/public/images/product_imgs/${data.image}`) : `/assets/public/images/product_imgs/${data.image}`);
        previewContainer.innerHTML = `
            <img src="${imgSrc}" alt="Preview">
            <button type="button" class="image-preview-remove" onclick="removeImage()">
                <i data-lucide="x"></i>
            </button>
        `;
        previewContainer.classList.add('active');
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    // Specifications
    resetDynamicSection('specs');
    (data.specifications || []).forEach((spec, idx) => {
        addField('specs');
        const container = document.getElementById('specsContainer');
        const item = container.querySelector(`[data-field-id="${idx}"]`);
        if (item) {
            const nameInput = item.querySelector('input[name="spec_name[]"]');
            const valueInput = item.querySelector('input[name="spec_value[]"]');
            if (nameInput) nameInput.value = spec.spec_name || '';
            if (valueInput) valueInput.value = spec.spec_value || '';
        }
    });

    // Features
    resetDynamicSection('features');
    (data.features || []).forEach((feature, idx) => {
        addField('features');
        const container = document.getElementById('featuresContainer');
        const item = container.querySelector(`[data-field-id="${idx}"]`);
        if (item) {
            const titleInput = item.querySelector('input[name="feature_title[]"]');
            const descInput = item.querySelector('textarea[name="feature_description[]"]');
            if (titleInput) titleInput.value = feature.title || '';
            if (descInput) descInput.value = feature.description || '';
        }
    });
}

function removeImage() {
    const imageInput = document.getElementById('productImage');
    const uploadArea = document.getElementById('imageUploadArea');
    const uploadContent = document.getElementById('uploadContent');
    const previewContainer = document.getElementById('imagePreview');

    if (imageInput) imageInput.value = '';
    if (uploadContent) uploadContent.style.display = 'block';
    if (previewContainer) {
        previewContainer.innerHTML = '';
        previewContainer.classList.remove('active');
    }
}

// Add a single field
function addField(sectionType) {
    const container = document.getElementById(`${sectionType}Container`);
    if (!container) return;
    
    const fieldId = fieldCounters[sectionType]++;
    
    const fieldItem = document.createElement('div');
    fieldItem.className = 'field-item';
    fieldItem.dataset.fieldId = fieldId;
    
    if (sectionType === 'specs') {
        fieldItem.innerHTML = `
            <div class="field-inputs">
                <input type="text" name="spec_name[]" placeholder="Specification name" required>
                <input type="text" name="spec_value[]" placeholder="Specification value" required>
            </div>
            <button type="button" class="btn-remove" onclick="removeField('${sectionType}', ${fieldId})">
                <i data-lucide="x"></i>
            </button>
        `;
    } else if (sectionType === 'features') {
        fieldItem.innerHTML = `
            <div class="field-inputs">
                <input type="text" name="feature_title[]" placeholder="Feature title" required>
                <textarea name="feature_description[]" placeholder="Feature description" rows="2"></textarea>
            </div>
            <button type="button" class="btn-remove" onclick="removeField('${sectionType}', ${fieldId})">
                <i data-lucide="x"></i>
            </button>
        `;
    }
    
    container.appendChild(fieldItem);
    
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

// Add multiple fields
function addMultipleFields(sectionType) {
    const countInput = document.getElementById(`${sectionType}Count`);
    const count = parseInt(countInput.value) || 1;
    
    if (count < 1 || count > 20) {
        message('Please enter a number between 1 and 20', 'warning');
        return;
    }
    
    for (let i = 0; i < count; i++) {
        addField(sectionType);
    }
    
    countInput.value = 1;
}

// Remove a field
function removeField(sectionType, fieldId) {
    const container = document.getElementById(`${sectionType}Container`);
    const fieldItem = container.querySelector(`[data-field-id="${fieldId}"]`);
    
    const remainingFields = container.querySelectorAll('.field-item').length;
    if (remainingFields <= 1) {
        message(`At least one ${sectionType === 'specs' ? 'specification' : 'feature'} is required`, 'warning');
        return;
    }
    
    if (fieldItem) {
        fieldItem.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => {
            fieldItem.remove();
        }, 300);
    }
}

// Handle form submission
async function handleFormSubmit(event) {
    event.preventDefault();
    
    const form = document.getElementById('productForm');
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    const formData = new FormData(form);
    
    // Collect specifications
    const specNames = formData.getAll('spec_name[]');
    const specValues = formData.getAll('spec_value[]');
    const specifications = [];
    for (let i = 0; i < specNames.length; i++) {
        if (specNames[i].trim() && specValues[i].trim()) {
            specifications.push({
                spec_name: specNames[i].trim(),
                spec_value: specValues[i].trim()
            });
        }
    }
    
    // Collect features
    const featureTitles = formData.getAll('feature_title[]');
    const featureDescriptions = formData.getAll('feature_description[]');
    const features = [];
    for (let i = 0; i < featureTitles.length; i++) {
        if (featureTitles[i].trim()) {
            features.push({
                title: featureTitles[i].trim(),
                description: featureDescriptions[i]?.trim() || ''
            });
        }
    }
    
    // Create new FormData with correct field names
    const submitData = new FormData();
    
    // Add product fields
    submitData.append('name', formData.get('productName') || '');
    submitData.append('slug', formData.get('productSlug') || '');
    submitData.append('brand', formData.get('productBrand') || '');
    submitData.append('category_id', formData.get('productCategory') || '');
    submitData.append('price', formData.get('productPrice') || '0');
    submitData.append('stock_quantity', formData.get('productStock') || '1');
    submitData.append('description', formData.get('productDescription') || '');
    
    // Add image file if selected
    const imageFile = formData.get('productImage');
    if (imageFile && imageFile.size > 0) {
        submitData.append('product_image', imageFile);
    }
    
    // Add product_id if editing
    const productId = formData.get('id');
    if (productId) {
        submitData.append('id', productId);
        submitData.append('existing_image', formData.get('existing_image') || '');
    }
    
    // Add JSON strings
    submitData.append('specifications_json', JSON.stringify(specifications));
    submitData.append('features_json', JSON.stringify(features));
    
    // Show loading state
    const saveBtn = document.querySelector('.btn-save');
    const origText = saveBtn.textContent;
    showButtonSpinner(saveBtn, 'Saving...');
    
    try {
        const res = await saveProductApi(submitData);
        if (res.success) {
            message(res.msg || 'Product saved successfully!', 'success');
            setTimeout(() => {
                window.location.href = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl('view/manageProduct') : '/view/manageProduct';
            }, 1500);
        } else {
            message(res.msg || 'Failed to save product', 'error');
        }
    } catch (e) {
        message('Error saving product. Please try again.', 'error');
    } finally {
        hideButtonSpinner(saveBtn, origText);
    }
}

// Global delete function
window.deleteProduct = async (id) => {
    if (!confirm('Are you sure you want to delete this product?')) return;
    try {
        const res = await deleteProductApi(id);
        if (res.success) {
            message(res.msg || 'Product deleted successfully', 'success');
            selectedProducts.delete(id);
            await loadProductsList();
        } else {
            message(res.msg || 'Failed to delete product', 'error');
        }
    } catch (e) {
        message('Error deleting product', 'error');
    }
};

// Make functions globally available
window.addMultipleFields = addMultipleFields;
window.removeField = removeField;
window.removeImage = removeImage;
window.loadProductsList = loadProductsList;
window.toggleSelectAll = toggleSelectAll;
window.toggleProductSelection = toggleProductSelection;
window.clearSelection = clearSelection;
window.bulkDelete = bulkDelete;
window.viewProduct = viewProduct;
window.changePage = changePage;
window.applyFilters = applyFilters;
window.renderProducts = renderProducts;
window.renderPagination = renderPagination;
window.updateBulkActionsBar = updateBulkActionsBar;

