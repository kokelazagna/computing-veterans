import { message, showButtonSpinner, hideButtonSpinner } from '../helper';
import { getAllUsersApi, saveUserApi, deleteUserApi, getUserByIdApi } from './user_api.js';

// User Management State
let allUsers = [];
let filteredUsers = [];
let currentPage = 1;
let itemsPerPage = 10;
let selectedUsers = new Set();
let currentSearch = '';
let currentRole = '';
let currentStatus = '';

// Load list for manage_user.php
async function loadUsersList() {
    if (!document.getElementById('usersList')) return;
    
    const tbody = document.getElementById('usersList');
    tbody.innerHTML = '<tr><td colspan="9" class="loading-state"><i class="fas fa-spinner fa-spin"></i> Loading users...</td></tr>';
    
    try {
        const res = await getAllUsersApi();
        if (res.success) {
            allUsers = res.data || [];
            filteredUsers = [...allUsers];
            setupFilters();
            applyFilters();
            // Setup event listeners after data is loaded
            if (!window.eventListenersSetup) {
                setupEventListeners();
                window.eventListenersSetup = true;
            }
        } else {
            tbody.innerHTML = '<tr><td colspan="9" class="empty-state"><i class="fas fa-users"></i><p>No users found</p></td></tr>';
        }
    } catch (e) {
        console.error('Error loading users:', e);
        tbody.innerHTML = '<tr><td colspan="9" class="empty-state"><i class="fas fa-exclamation-circle"></i><p>Failed to load users</p></td></tr>';
        if (typeof message === 'function') {
            message('Load failed', 'error');
        }
    }
}

// Setup filters dropdowns
function setupFilters() {
    // Filters are already set up in HTML, no need to populate dynamically
}

// Apply filters and search
function applyFilters() {
    filteredUsers = allUsers.filter(user => {
        // Search filter
        if (currentSearch) {
            const searchText = `${user.uFname || ''} ${user.uLname || ''} ${user.uEmail || ''} ${user.uPhone || ''}`.toLowerCase();
            if (!searchText.includes(currentSearch.toLowerCase())) {
                return false;
            }
        }
        
        // Role filter
        if (currentRole && user.uRole !== currentRole) {
            return false;
        }
        
        // Status filter
        if (currentStatus && user.uStatus !== currentStatus) {
            return false;
        }
        
        return true;
    });
    
    currentPage = 1;
    renderUsers();
    renderPagination();
    updateResultsCount();
}

// Update results count
function updateResultsCount() {
    const countEl = document.getElementById('resultsCountTop');
    if (countEl) {
        countEl.textContent = `Showing ${filteredUsers.length} user${filteredUsers.length !== 1 ? 's' : ''} found`;
    }
}

// Render users table
function renderUsers() {
    const tbody = document.getElementById('usersList');
    if (!tbody) return;
    
    if (filteredUsers.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" class="empty-state"><i class="fas fa-users"></i><p>No users found</p></td></tr>';
        updateResultsCount();
        return;
    }
    
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    const pageUsers = filteredUsers.slice(startIndex, endIndex);
    
    tbody.innerHTML = pageUsers.map((u, index) => {
        const rowNumber = startIndex + index + 1;
        const isSelected = selectedUsers.has(u.uId);
        const fullName = `${u.uFname || ''} ${u.uLname || ''}`.trim() || 'N/A';
        const initials = `${(u.uFname || '').charAt(0).toUpperCase()}${(u.uLname || '').charAt(0).toUpperCase()}` || 'U';
        const createdDate = u.uCreatedAt ? new Date(u.uCreatedAt).toLocaleDateString() : 'N/A';
        
        return `
            <tr>
                <td>
                    <input type="checkbox" class="user-checkbox" value="${u.uId}" 
                           ${isSelected ? 'checked' : ''} 
                           onchange="toggleUserSelection(${u.uId}, this.checked)">
                </td>
                <td>${rowNumber}</td>
                <td>
                    <div class="user-info">
                        <div class="user-avatar">${initials}</div>
                        <div class="user-details">
                            <div class="user-name">${escapeHtml(fullName)}</div>
                            <div class="user-email">${escapeHtml(u.uEmail || 'N/A')}</div>
                        </div>
                    </div>
                </td>
                <td>${escapeHtml(u.uEmail || 'N/A')}</td>
                <td>${escapeHtml(u.uPhone || 'N/A')}</td>
                <td>
                    <span class="role-badge ${u.uRole || 'user'}">${escapeHtml((u.uRole || 'user').toUpperCase())}</span>
                </td>
                <td>
                    <span class="status-badge ${u.uStatus || 'active'}">${escapeHtml((u.uStatus || 'active').toUpperCase())}</span>
                </td>
                <td>${createdDate}</td>
                <td>
                    <div class="action-buttons">
                        <a href="${window.baseUrl ? window.baseUrl(`view/addUser?id=${u.uId}`) : `/view/addUser?id=${u.uId}`}" class="action-btn edit" title="Edit">
                            <i class="fas fa-pencil-alt"></i>
                        </a>
                        <button class="action-btn delete" onclick="deleteUser(${u.uId})" title="Delete">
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
    
    const totalPages = Math.ceil(filteredUsers.length / itemsPerPage);
    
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
    const endItem = Math.min(currentPage * itemsPerPage, filteredUsers.length);
    paginationHTML += `
        <div class="pagination-info">
            Showing ${startItem}-${endItem} of ${filteredUsers.length} users
        </div>
    `;
    
    container.innerHTML = paginationHTML;
}

// Change page
function changePage(page) {
    const totalPages = Math.ceil(filteredUsers.length / itemsPerPage);
    if (page < 1 || page > totalPages) return;
    currentPage = page;
    renderUsers();
    renderPagination();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Toggle select all
function toggleSelectAll(checkbox) {
    const checkboxes = document.querySelectorAll('.user-checkbox');
    const pageUsers = filteredUsers.slice(
        (currentPage - 1) * itemsPerPage,
        currentPage * itemsPerPage
    );
    
    checkboxes.forEach(cb => {
        cb.checked = checkbox.checked;
        const userId = parseInt(cb.value);
        if (checkbox.checked) {
            selectedUsers.add(userId);
        } else {
            selectedUsers.delete(userId);
        }
    });
    
    updateBulkActionsBar();
}

// Toggle user selection
function toggleUserSelection(userId, isSelected) {
    if (isSelected) {
        selectedUsers.add(userId);
    } else {
        selectedUsers.delete(userId);
    }
    
    // Update select all checkbox
    const selectAll = document.getElementById('selectAll');
    if (selectAll) {
        const pageUsers = filteredUsers.slice(
            (currentPage - 1) * itemsPerPage,
            currentPage * itemsPerPage
        );
        const allSelected = pageUsers.every(u => selectedUsers.has(u.uId));
        selectAll.checked = allSelected;
    }
    
    updateBulkActionsBar();
}

// Update bulk actions bar
function updateBulkActionsBar() {
    const bar = document.getElementById('bulkActionsBar');
    const countSpan = document.getElementById('selectedCount');
    
    if (selectedUsers.size > 0) {
        bar.style.display = 'flex';
        if (countSpan) countSpan.textContent = selectedUsers.size;
    } else {
        bar.style.display = 'none';
    }
}

// Clear selection
function clearSelection() {
    selectedUsers.clear();
    const checkboxes = document.querySelectorAll('.user-checkbox');
    checkboxes.forEach(cb => cb.checked = false);
    const selectAll = document.getElementById('selectAll');
    if (selectAll) selectAll.checked = false;
    updateBulkActionsBar();
}

// Bulk delete
async function bulkDelete() {
    if (selectedUsers.size === 0) {
        message('No users selected', 'warning');
        return;
    }
    
    if (!confirm(`Are you sure you want to delete ${selectedUsers.size} user(s)?`)) {
        return;
    }
    
    try {
        const deletePromises = Array.from(selectedUsers).map(id => deleteUserApi(id));
        await Promise.all(deletePromises);
        
        message(`${selectedUsers.size} user(s) deleted successfully`, 'success');
        selectedUsers.clear();
        await loadUsersList();
    } catch (e) {
        message('Error deleting users', 'error');
    }
}

// Escape HTML
function escapeHtml(text) {
    if (text == null || text === undefined) return '';
    const div = document.createElement('div');
    div.textContent = String(text);
    return div.innerHTML;
}

// Setup event listeners for user management
function setupEventListeners() {
    // Search input
    const searchInput = document.getElementById('userSearch');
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
    
    // Role filter
    const roleFilter = document.getElementById('roleFilter');
    if (roleFilter && !roleFilter.dataset.listenerAdded) {
        roleFilter.addEventListener('change', (e) => {
            currentRole = e.target.value;
            applyFilters();
        });
        roleFilter.dataset.listenerAdded = 'true';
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

// Initialize form on page load
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('usersTable')) {
        loadUsersList();
    } else if (document.getElementById('userForm')) {
        initializeForm();
    }
});

// Initialize the form
function initializeForm() {
    // Setup form submission
    const form = document.getElementById('userForm');
    form.addEventListener('submit', handleFormSubmit);

    // If editing, load existing data
    loadExistingUser();
}

// Load existing user data
async function loadExistingUser() {
    const idInput = document.getElementById('user_id');
    const userId = idInput?.value;
    if (!userId) return;

    try {
        const res = await getUserByIdApi(userId);
        if (!res.success || !res.data) {
            message(res.msg || 'Failed to load user', 'error');
            return;
        }
        populateForm(res.data);
    } catch (e) {
        message('Failed to load user', 'error');
    }
}

// Populate form with user data
function populateForm(data) {
    document.getElementById('firstName').value = data.uFname || '';
    document.getElementById('lastName').value = data.uLname || '';
    document.getElementById('email').value = data.uEmail || '';
    document.getElementById('phone').value = data.uPhone || '';
    
    if (data.uRole) {
        document.getElementById('role').value = data.uRole;
    }
    
    if (data.uStatus) {
        document.getElementById('status').value = data.uStatus;
    }
}

// Handle form submission
async function handleFormSubmit(event) {
    event.preventDefault();
    
    const form = document.getElementById('userForm');
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    const formData = new FormData(form);
    const userData = {
        userId: formData.get('userId') || null,
        first_name: formData.get('first_name'),
        last_name: formData.get('last_name'),
        email: formData.get('email'),
        phone: formData.get('phone') || '',
        role: formData.get('role'),
        status: formData.get('status'),
    };
    
    // Only include password if provided (for new users)
    const password = formData.get('password');
    if (password && password.trim()) {
        userData.password = password;
    }
    
    // Show loading state
    const saveBtn = document.querySelector('.btn-save');
    const origText = saveBtn.textContent;
    showButtonSpinner(saveBtn, 'Saving...');
    
    try {
        const res = await saveUserApi(userData);
        if (res.success) {
            message(res.msg || 'User saved successfully!', 'success');
            setTimeout(() => {
                window.location.href = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl('view/manageUser') : '/view/manageUser';
            }, 1500);
        } else {
            message(res.msg || 'Failed to save user', 'error');
        }
    } catch (e) {
        message('Error saving user. Please try again.', 'error');
    } finally {
        hideButtonSpinner(saveBtn, origText);
    }
}

// Global delete function
window.deleteUser = async (id) => {
    if (!confirm('Are you sure you want to delete this user?')) return;
    try {
        const res = await deleteUserApi(id);
        if (res.success) {
            message(res.msg || 'User deleted successfully', 'success');
            selectedUsers.delete(id);
            await loadUsersList();
        } else {
            message(res.msg || 'Failed to delete user', 'error');
        }
    } catch (e) {
        message('Error deleting user', 'error');
    }
};

// Make functions globally available
window.loadUsersList = loadUsersList;
window.toggleSelectAll = toggleSelectAll;
window.toggleUserSelection = toggleUserSelection;
window.clearSelection = clearSelection;
window.bulkDelete = bulkDelete;
window.changePage = changePage;
window.applyFilters = applyFilters;
window.renderUsers = renderUsers;
window.renderPagination = renderPagination;
window.updateBulkActionsBar = updateBulkActionsBar;

