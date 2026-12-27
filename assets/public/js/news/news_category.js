import { message, showButtonSpinner, hideButtonSpinner, modalForm } from '../helper';
import { getAllNewsCategoriesApi, saveNewsCategoryApi, deleteNewsCategoryApi, getNewsCategoryByIdApi } from './news_category_api.js';

let newsCategoryModal = null;

// State
let allNewsCategories = [];
let filteredNewsCategories = [];
let currentSearch = '';
let selectedNewsCategories = new Set();

// Load list for manage_news_category.php
async function loadNewsCategoriesList() {
    const listEl = document.getElementById('newsCategoriesList');
    if (!listEl) return;

    listEl.innerHTML = `<tr><td colspan="7" class="loading-state"><i class="fas fa-spinner fa-spin"></i> Loading categories...</td></tr>`;

    try {
        const res = await getAllNewsCategoriesApi();
        if (res.success) {
            allNewsCategories = res.data || [];
            filteredNewsCategories = [...allNewsCategories];
            setupEventListeners();
            applyFilters();
        } else {
            listEl.innerHTML = `<tr><td colspan="7" class="empty-state"><i class="fas fa-box-open"></i><p>No categories found</p></td></tr>`;
        }
    } catch (e) {
        console.error('Error loading news categories:', e);
        listEl.innerHTML = `<tr><td colspan="7" class="empty-state"><i class="fas fa-exclamation-circle"></i><p>Failed to load categories</p></td></tr>`;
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
    filteredNewsCategories = allNewsCategories.filter((cat) => {
        if (currentSearch) {
            const searchText = `${cat.name || ''} ${cat.description || ''} ${cat.slug || ''}`.toLowerCase();
            if (!searchText.includes(currentSearch.toLowerCase())) return false;
        }
        return true;
    });
    renderNewsCategories();
    updateResultsCount();
    updateBulkActionsBar();
}

function renderNewsCategories() {
    const tbody = document.getElementById('newsCategoriesList');
    if (!tbody) return;

    if (filteredNewsCategories.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" class="empty-state"><i class="fas fa-box-open"></i><p>No categories found</p></td></tr>`;
        return;
    }

    tbody.innerHTML = filteredNewsCategories.map((cat) => {
        const newsCount = cat.news_count || 0;
        const created = formatDate(cat.created_at);
        const isSelected = selectedNewsCategories.has(cat.id);
        return `
            <tr>
                <td><input type="checkbox" class="news-category-checkbox" ${isSelected ? 'checked' : ''} onchange="toggleNewsCategorySelection(${cat.id}, this.checked)"></td>
                <td>
                    <div class="cat-name">${escapeHtml(cat.name)}</div>
                </td>
                <td>
                    <div class="cat-slug">${escapeHtml(cat.slug || 'N/A')}</div>
                </td>
                <td>
                    <div class="cat-desc">${cat.description ? escapeHtml(cat.description.substring(0, 80) + (cat.description.length > 80 ? '...' : '')) : 'N/A'}</div>
                </td>
                <td><span class="count-badge"><i class="fas fa-newspaper"></i> ${newsCount}</span></td>
                <td>${created}</td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn edit" onclick="openEditNewsCategory(${cat.id})" title="Edit"><i class="fas fa-pen"></i></button>
                        <button class="action-btn delete" onclick="deleteNewsCategory(${cat.id})" title="Delete"><i class="fas fa-trash"></i></button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function updateResultsCount() {
    const el = document.getElementById('resultsCountTop');
    if (el) {
        el.textContent = `Showing ${filteredNewsCategories.length} categor${filteredNewsCategories.length === 1 ? 'y' : 'ies'} found`;
    }
}

function updateBulkActionsBar() {
    const bar = document.getElementById('bulkActionsBar');
    const countEl = document.getElementById('selectedCount');
    if (!bar || !countEl) return;
    const count = selectedNewsCategories.size;
    if (count > 0) {
        bar.style.display = 'flex';
        countEl.textContent = count;
    } else {
        bar.style.display = 'none';
    }
}

function setupEventListeners() {
    const searchInput = document.getElementById('newsCategorySearch');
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

    const selectAll = document.getElementById('selectAllNewsCategories');
    if (selectAll && !selectAll.dataset.listenerAdded) {
        selectAll.addEventListener('change', (e) => {
            document.querySelectorAll('.news-category-checkbox').forEach(cb => {
                cb.checked = e.target.checked;
                const id = parseInt(cb.getAttribute('onchange').match(/\d+/)[0], 10);
                if (e.target.checked) selectedNewsCategories.add(id);
                else selectedNewsCategories.delete(id);
            });
            updateBulkActionsBar();
        });
        selectAll.dataset.listenerAdded = 'true';
    }
}

// Selection helpers
function toggleNewsCategorySelection(id, checked) {
    if (checked) selectedNewsCategories.add(id);
    else selectedNewsCategories.delete(id);

    const selectAll = document.getElementById('selectAllNewsCategories');
    if (selectAll) {
        const allChecked = filteredNewsCategories.every(c => selectedNewsCategories.has(c.id));
        selectAll.checked = allChecked;
    }
    updateBulkActionsBar();
}

function clearNewsCategorySelection() {
    selectedNewsCategories.clear();
    document.querySelectorAll('.news-category-checkbox').forEach(cb => cb.checked = false);
    const selectAll = document.getElementById('selectAllNewsCategories');
    if (selectAll) selectAll.checked = false;
    updateBulkActionsBar();
}

async function bulkDeleteNewsCategories() {
    if (selectedNewsCategories.size === 0) {
        message('No categories selected', 'warning');
        return;
    }
    if (!confirm(`Delete ${selectedNewsCategories.size} categor${selectedNewsCategories.size === 1 ? 'y' : 'ies'}?`)) return;
    try {
        const deletes = Array.from(selectedNewsCategories).map(id => deleteNewsCategoryApi(id));
        await Promise.all(deletes);
        message('Selected categories deleted', 'success');
        selectedNewsCategories.clear();
        loadNewsCategoriesList();
    } catch (e) {
        message('Error deleting selected categories', 'error');
    }
}

// Initialize modal
function initializeModal() {
    const modalFormEl = document.getElementById('newsCategoryModalForm');
    if (!modalFormEl) return;
    
    newsCategoryModal = modalForm(modalFormEl);
    
    // Open modal button
    const openBtn = document.getElementById('openNewsCategoryModal');
    if (openBtn) {
        openBtn.addEventListener('click', () => {
            openNewsCategoryModal();
        });
    }
    
    // Close modal button
    const closeBtn = document.getElementById('closeNewsCategoryModal');
    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            newsCategoryModal.close();
        });
    }
    
    // Cancel button
    const cancelBtn = document.getElementById('cancelNewsCategory');
    if (cancelBtn) {
        cancelBtn.addEventListener('click', () => {
            newsCategoryModal.close();
        });
    }
    
    // Form submission
    const form = document.getElementById('newsCategoryForm');
    if (form) {
        form.addEventListener('submit', handleFormSubmit);
    }
}

// Open modal for adding new category
function openNewsCategoryModal() {
    resetForm();
    document.getElementById('modalTitle').textContent = 'Add News Category';
    newsCategoryModal.open();
}

// Open modal for editing existing category
async function openEditNewsCategory(categoryId) {
    resetForm();
    document.getElementById('modalTitle').textContent = 'Edit News Category';
    document.getElementById('news_category_id').value = categoryId;
    
    newsCategoryModal.open();
    
    try {
        const res = await getNewsCategoryByIdApi(categoryId);
        if (res.success && res.data) {
            populateForm(res.data);
        } else {
            message(res.msg || 'Failed to load category', 'error');
            newsCategoryModal.close();
        }
    } catch (e) {
        message('Failed to load category', 'error');
        newsCategoryModal.close();
    }
}

// Reset form
function resetForm() {
    const form = document.getElementById('newsCategoryForm');
    form.reset();
    document.getElementById('news_category_id').value = '';
}

// Populate form with data
function populateForm(data) {
    document.getElementById('newsCategoryName').value = data.name || '';
    document.getElementById('newsCategoryDescription').value = data.description || '';
}

// Handle form submission
async function handleFormSubmit(event) {
    event.preventDefault();
    
    const form = document.getElementById('newsCategoryForm');
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    const formData = new FormData(form);
    const data = {
        name: formData.get('name') || '',
        description: formData.get('description') || ''
    };
    
    const categoryId = formData.get('id');
    if (categoryId) {
        data.id = categoryId;
    }
    
    // Show loading state
    const saveBtn = document.getElementById('saveNewsCategory');
    const origText = saveBtn.textContent;
    showButtonSpinner(saveBtn, 'Saving...');
    
    try {
        const res = await saveNewsCategoryApi(data);
        if (res.success) {
            message(res.msg || 'Category saved successfully!', 'success');
            newsCategoryModal.close();
            // Refresh table instantly
            await loadNewsCategoriesList();
        } else {
            message(res.msg || 'Failed to save category', 'error');
            console.log('Failed to save category');
            console.log(res.data);
        }
    } catch (e) {
        message('Error saving category. Please try again.', 'error');
    } finally {
        hideButtonSpinner(saveBtn, origText);
    }
}

// Global delete function
window.deleteNewsCategory = async (id) => {
    if (!confirm('Are you sure you want to delete this category? If it is being used by news articles, it cannot be deleted.')) return;
    try {
        const res = await deleteNewsCategoryApi(id);
        if (res.success) {
            message(res.msg || 'Category deleted successfully', 'success');
            loadNewsCategoriesList();
        } else {
            message(res.msg || 'Failed to delete category', 'error');
        }
    } catch (e) {
        message('Error deleting category', 'error');
    }
};

// Global function to open edit modal
window.openEditNewsCategory = openEditNewsCategory;

// Make functions globally available
window.loadNewsCategoriesList = loadNewsCategoriesList;
window.clearNewsCategorySelection = clearNewsCategorySelection;
window.bulkDeleteNewsCategories = bulkDeleteNewsCategories;
window.toggleNewsCategorySelection = toggleNewsCategorySelection;

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('newsCategoriesTable')) {
        loadNewsCategoriesList();
        initializeModal();
    }
});

