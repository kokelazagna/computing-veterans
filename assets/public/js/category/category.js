import { message, showButtonSpinner, hideButtonSpinner, modalForm } from '../helper';
import { getAllCategoriesApi, saveCategoryApi, deleteCategoryApi, getCategoryByIdApi } from './category_api.js';

let categoryModal = null;

// State
let allCategories = [];
let filteredCategories = [];
let currentSearch = '';
let selectedCategories = new Set();

// Load list for manage_category.php
async function loadCategoriesList() {
    const listEl = document.getElementById('categoriesList');
    if (!listEl) return;

    listEl.innerHTML = `<tr><td colspan="5" class="loading-state"><i class="fas fa-spinner fa-spin"></i> Loading categories...</td></tr>`;

    try {
        const res = await getAllCategoriesApi();
        if (res.success) {
            allCategories = res.data || [];
            filteredCategories = [...allCategories];
            // Clear selections when reloading
            selectedCategories.clear();
            setupEventListeners();
            applyFilters();
        } else {
            listEl.innerHTML = `<tr><td colspan="5" class="empty-state"><i class="fas fa-box-open"></i><p>No categories found</p></td></tr>`;
        }
    } catch (e) {
        console.error('Error loading categories:', e);
        listEl.innerHTML = `<tr><td colspan="5" class="empty-state"><i class="fas fa-exclamation-circle"></i><p>Failed to load categories</p></td></tr>`;
        message('Load failed', 'error');
    }
}

// Helpers
function formatDate(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    if (isNaN(date)) return 'N/A';
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

function applyFilters() {
    filteredCategories = allCategories.filter((cat) => {
        if (currentSearch) {
            const searchText = `${cat.name || ''} ${cat.description || ''}`.toLowerCase();
            if (!searchText.includes(currentSearch.toLowerCase())) return false;
        }
        return true;
    });
    renderCategories();
    updateResultsCount();
    updateBulkActionsBar();
}

function renderCategories() {
    const tbody = document.getElementById('categoriesList');
    if (!tbody) return;

    if (filteredCategories.length === 0) {
        tbody.innerHTML = `<tr><td colspan="5" class="empty-state"><i class="fas fa-box-open"></i><p>No categories found</p></td></tr>`;
        return;
    }

    // Update select all checkbox state
    const selectAll = document.getElementById('selectAllCategories');
    if (selectAll) {
        const allChecked = filteredCategories.length > 0 && filteredCategories.every(c => selectedCategories.has(c.id));
        selectAll.checked = allChecked;
    }

    tbody.innerHTML = filteredCategories.map((cat) => {
        const productsCount = cat.products_count || 0;
        const created = formatDate(cat.created_at);
        const isSelected = selectedCategories.has(cat.id);
        return `
            <tr>
                <td><input type="checkbox" class="category-checkbox" ${isSelected ? 'checked' : ''} onchange="toggleCategorySelection(${cat.id}, this.checked)"></td>
                <td>
                    <div class="cat-name">${cat.name}</div>
                    <div class="cat-desc">${cat.description ? cat.description.substring(0, 80) + (cat.description.length > 80 ? '...' : '') : 'N/A'}</div>
                </td>
                <td><span class="count-badge"><i class="fas fa-boxes"></i>${productsCount}</span></td>
                <td>${created}</td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn edit" onclick="openEditCategory(${cat.id})" title="Edit"><i class="fas fa-pen"></i></button>
                        <button class="action-btn delete" onclick="deleteCategory(${cat.id})" title="Delete"><i class="fas fa-trash"></i></button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

function updateResultsCount() {
    const el = document.getElementById('resultsCountTop');
    if (el) {
        el.textContent = `Showing ${filteredCategories.length} categor${filteredCategories.length === 1 ? 'y' : 'ies'} found`;
    }
}

function updateBulkActionsBar() {
    const bar = document.getElementById('bulkActionsBar');
    const countEl = document.getElementById('selectedCount');
    const pluralEl = document.getElementById('selectedCountPlural');
    if (!bar || !countEl) return;
    const count = selectedCategories.size;
    if (count > 0) {
        bar.style.display = 'flex';
        countEl.textContent = count;
        if (pluralEl) {
            pluralEl.textContent = count === 1 ? 'y' : 'ies';
        }
    } else {
        bar.style.display = 'none';
    }
}

function setupEventListeners() {
    const searchInput = document.getElementById('categorySearch');
    if (searchInput && !searchInput.dataset.listenerAdded) {
        let t;
        searchInput.addEventListener('input', (e) => {
            clearTimeout(t);
            t = setTimeout(() => {
                currentSearch = e.target.value.trim();
                applyFilters();
            }, 250);
        });
        searchInput.dataset.listenerAdded = 'true';
    }

    const selectAll = document.getElementById('selectAllCategories');
    if (selectAll && !selectAll.dataset.listenerAdded) {
        selectAll.addEventListener('change', (e) => {
            document.querySelectorAll('.category-checkbox').forEach(cb => {
                cb.checked = e.target.checked;
                // Extract ID from onchange attribute: "toggleCategorySelection(123, this.checked)"
                const onchangeAttr = cb.getAttribute('onchange');
                if (onchangeAttr) {
                    const match = onchangeAttr.match(/\d+/);
                    if (match) {
                        const id = parseInt(match[0], 10);
                        if (e.target.checked) {
                            selectedCategories.add(id);
                        } else {
                            selectedCategories.delete(id);
                        }
                    }
                }
            });
            updateBulkActionsBar();
        });
        selectAll.dataset.listenerAdded = 'true';
    }
}

// Selection helpers
function toggleCategorySelection(id, checked) {
    if (checked) selectedCategories.add(id);
    else selectedCategories.delete(id);

    const selectAll = document.getElementById('selectAllCategories');
    if (selectAll) {
        const allChecked = filteredCategories.every(c => selectedCategories.has(c.id));
        selectAll.checked = allChecked;
    }
    updateBulkActionsBar();
}

function clearCategorySelection() {
    selectedCategories.clear();
    document.querySelectorAll('.category-checkbox').forEach(cb => cb.checked = false);
    const selectAll = document.getElementById('selectAllCategories');
    if (selectAll) selectAll.checked = false;
    updateBulkActionsBar();
}

async function bulkDeleteCategories() {
    if (selectedCategories.size === 0) {
        message('No categories selected', 'warning');
        return;
    }
    if (!confirm(`Delete ${selectedCategories.size} categor${selectedCategories.size === 1 ? 'y' : 'ies'}?`)) return;
    try {
        const deletes = Array.from(selectedCategories).map(id => deleteCategoryApi(id));
        await Promise.all(deletes);
        message('Selected categories deleted', 'success');
        selectedCategories.clear();
        loadCategoriesList();
    } catch (e) {
        message('Error deleting selected categories', 'error');
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('categoriesTable')) {
        loadCategoriesList();
        initializeModal();
    }
});

// Initialize modal
function initializeModal() {
    const modalFormEl = document.getElementById('categoryModalForm');
    if (!modalFormEl) return;
    
    categoryModal = modalForm(modalFormEl);
    
    // Open modal button
    const openBtn = document.getElementById('openCategoryModal');
    if (openBtn) {
        openBtn.addEventListener('click', () => {
            openCategoryModal();
        });
    }
    
    // Close modal button
    const closeBtn = document.getElementById('closeCategoryModal');
    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            categoryModal.close();
        });
    }
    
    // Cancel button
    const cancelBtn = document.getElementById('cancelCategory');
    if (cancelBtn) {
        cancelBtn.addEventListener('click', () => {
            categoryModal.close();
        });
    }
    
    // Form submission
    const form = document.getElementById('categoryForm');
    if (form) {
        form.addEventListener('submit', handleFormSubmit);
    }
}

// Open modal for adding new category
function openCategoryModal() {
    resetForm();
    document.getElementById('modalTitle').textContent = 'Add Category';
    categoryModal.open();
}

// Open modal for editing existing category
async function openEditCategory(categoryId) {
    resetForm();
    document.getElementById('modalTitle').textContent = 'Edit Category';
    document.getElementById('category_id').value = categoryId;
    
    categoryModal.open();
    
    try {
        const res = await getCategoryByIdApi(categoryId);
        if (res.success && res.data) {
            populateForm(res.data);
        } else {
            message(res.msg || 'Failed to load category', 'error');
            categoryModal.close();
        }
    } catch (e) {
        message('Failed to load category', 'error');
        categoryModal.close();
    }
}

// Reset form
function resetForm() {
    const form = document.getElementById('categoryForm');
    form.reset();
    document.getElementById('category_id').value = '';
}

// Populate form with data
function populateForm(data) {
    document.getElementById('categoryName').value = data.name || '';
    document.getElementById('categoryDescription').value = data.description || '';
}

// Handle form submission
async function handleFormSubmit(event) {
    event.preventDefault();
    
    const form = document.getElementById('categoryForm');
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    const formData = new FormData(form);
    const data = {
        name: formData.get('categoryName') || '',
        description: formData.get('categoryDescription') || ''
    };
    
    const categoryId = formData.get('id');
    if (categoryId) {
        data.id = categoryId;
    }
    
    // Show loading state
    const saveBtn = document.getElementById('saveCategory');
    const origText = saveBtn.textContent;
    showButtonSpinner(saveBtn, 'Saving...');
    
    try {
        const res = await saveCategoryApi(data);
        if (res.success) {
            message(res.msg || 'Category saved successfully!', 'success');
            categoryModal.close();
            // Refresh table instantly
            await loadCategoriesList();
        } else {
            message(res.msg || 'Failed to save category', 'error');
        }
    } catch (e) {
        message('Error saving category. Please try again.', 'error');
    } finally {
        hideButtonSpinner(saveBtn, origText);
    }
}

// Global delete function
window.deleteCategory = async (id) => {
    if (!confirm('Are you sure you want to delete this category? If it is being used by products, it cannot be deleted.')) return;
    try {
        const res = await deleteCategoryApi(id);
        if (res.success) {
            message(res.msg || 'Category deleted successfully', 'success');
            loadCategoriesList();
        } else {
            message(res.msg || 'Failed to delete category', 'error');
        }
    } catch (e) {
        message('Error deleting category', 'error');
    }
};

// Global function to open edit modal
window.openEditCategory = openEditCategory;

// Make functions globally available
window.loadCategoriesList = loadCategoriesList;
window.clearCategorySelection = clearCategorySelection;
window.bulkDeleteCategories = bulkDeleteCategories;
window.toggleCategorySelection = toggleCategorySelection;


