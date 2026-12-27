import { message, showButtonSpinner, hideButtonSpinner } from '../helper';
import { getAllServicesApi, saveServiceApi, deleteServiceApi, getServiceByIdApi } from './service_api.js';

// Counter for unique field IDs
let fieldCounters = {
    benefits: 0,
    included: 0,
    steps: 0
};

// Service management state
let allServices = [];
let filteredServices = [];
let currentSearch = '';
let currentStatus = '';
// Track selected rows for bulk actions
const selectedServices = new Set();

// Load list for manage_service.php
async function loadServicesList() {
    const listEl = document.getElementById('servicesList');
    if (!listEl) return;

    listEl.innerHTML = `<tr><td colspan="10" class="loading-state"><i class="fas fa-spinner fa-spin"></i> Loading services...</td></tr>`;

    try {
        const res = await getAllServicesApi();
        if (res.success) {
            allServices = res.data || [];
            filteredServices = [...allServices];
            selectedServices.clear();
            setupEventListeners();
            applyFilters();
        } else {
            listEl.innerHTML = `<tr><td colspan="9" class="empty-state"><i class="fas fa-box-open"></i><p>No services found</p></td></tr>`;
        }
    } catch (e) {
        console.error('Error loading services:', e);
        listEl.innerHTML = `<tr><td colspan="9" class="empty-state"><i class="fas fa-exclamation-circle"></i><p>Failed to load services</p></td></tr>`;
        message('Load failed', 'error');
    }
}

// Helpers
function getInitials(text) {
    if (!text) return 'SV';
    const words = text.trim().split(/\s+/);
    if (words.length >= 2) return (words[0][0] + words[1][0]).toUpperCase();
    return text.substring(0, 2).toUpperCase();
}

function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    const div = document.createElement('div');
    div.textContent = String(text);
    return div.innerHTML;
}

function formatDate(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    if (isNaN(date)) return 'N/A';
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

// Apply filters and search
function applyFilters() {
    filteredServices = allServices.filter((service) => {
        // search
        if (currentSearch) {
            const searchText = `${service.title || ''} ${service.description || ''}`.toLowerCase();
            if (!searchText.includes(currentSearch.toLowerCase())) return false;
        }
        // status
        if (currentStatus) {
            const statusVal = (service.status || service.is_active)?.toString().toLowerCase();
            const isActive = statusVal === '1' || statusVal === 'true' || statusVal === 'active';
            if (currentStatus === 'active' && !isActive) return false;
            if (currentStatus === 'inactive' && isActive) return false;
        }
        return true;
    });

    renderServices();
    updateResultsCount();
    updateBulkActionsBar();
}

// Render table rows
function renderServices() {
    const tbody = document.getElementById('servicesList');
    if (!tbody) return;

    if (filteredServices.length === 0) {
        tbody.innerHTML = `<tr><td colspan="10" class="empty-state"><i class="fas fa-box-open"></i><p>No services found</p></td></tr>`;
        updateBulkActionsBar();
        return;
    }

    tbody.innerHTML = filteredServices.map((s) => {
        const imageUrl = s.image ? (window.baseUrl ? window.baseUrl(`assets/public/images/service_imgs/${s.image}`) : `/assets/public/images/service_imgs/${s.image}`) : null;
        const initials = getInitials(s.title);
        const created = formatDate(s.created_at);
        const benefitsCount = s.benefits_count ?? 0;
        const includedCount = s.included_count ?? 0;
        const processCount = s.process_count ?? 0;
        const description = s.description || 'No description';
        const shortDesc = description.length > 70 ? `${description.substring(0, 70)}…` : description;
        const isSelected = selectedServices.has(s.service_id);

        return `
            <tr>
                <td><input type="checkbox" class="service-checkbox" ${isSelected ? 'checked' : ''} onchange="toggleServiceSelection(${s.service_id}, this.checked)"></td>
                <td>
                    <div class="service-thumb">
                        ${imageUrl ? `<img src="${imageUrl}" alt="${s.title}">` : `<div class="service-avatar">${initials}</div>`}
                    </div>
                </td>
                <td>
                    <div class="service-title">${escapeHtml(s.title || 'Untitled')}</div>
                </td>
                <td>
                    <div class="service-slug">${escapeHtml(s.slug || '')}</div>
                </td>
                <td>
                    <div class="service-desc">${escapeHtml(shortDesc)}</div>
                </td>
                <td><span class="count-badge"><i class="fas fa-gift"></i>${benefitsCount}</span></td>
                <td><span class="count-badge"><i class="fas fa-box-open"></i>${includedCount}</span></td>
                <td><span class="count-badge"><i class="fas fa-tasks"></i>${processCount}</span></td>
                <td>${created}</td>
                <td>
                    <div class="action-buttons">
                        <a href="${window.baseUrl ? window.baseUrl(`view/addService?id=${s.service_id}`) : `/view/addService?id=${s.service_id}`}" class="action-btn edit" title="Edit"><i class="fas fa-pen"></i></a>
                        <button class="action-btn delete" title="Delete" onclick="deleteService(${s.service_id})"><i class="fas fa-trash"></i></button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');

    updateBulkActionsBar();
}

function updateResultsCount() {
    const el = document.getElementById('resultsCountTop');
    if (el) {
        el.textContent = `Showing ${filteredServices.length} service${filteredServices.length !== 1 ? 's' : ''} found`;
    }
}

function updateBulkActionsBar() {
    const bar = document.getElementById('bulkActionsBar');
    const countEl = document.getElementById('selectedCount');
    if (!bar || !countEl) return;
    const count = selectedServices.size;
    if (count > 0) {
        bar.style.display = 'flex';
        countEl.textContent = count;
    } else {
        bar.style.display = 'none';
    }
}

// Event listeners for search/filter
function setupEventListeners() {
    const searchInput = document.getElementById('serviceSearch');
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

    const statusFilter = document.getElementById('serviceStatusFilter');
    if (statusFilter && !statusFilter.dataset.listenerAdded) {
        statusFilter.addEventListener('change', (e) => {
            currentStatus = e.target.value;
            applyFilters();
        });
        statusFilter.dataset.listenerAdded = 'true';
    }

    const selectAll = document.getElementById('selectAllServices');
    if (selectAll && !selectAll.dataset.listenerAdded) {
        selectAll.addEventListener('change', (e) => {
            document.querySelectorAll('.service-checkbox').forEach(cb => {
                cb.checked = e.target.checked;
                const id = parseInt(cb.getAttribute('onchange').match(/\\d+/)[0], 10);
                if (e.target.checked) selectedServices.add(id);
                else selectedServices.delete(id);
            });
            updateBulkActionsBar();
        });
        selectAll.dataset.listenerAdded = 'true';
    }
}

// Selection helpers
function toggleServiceSelection(id, checked) {
    if (checked) selectedServices.add(id);
    else selectedServices.delete(id);

    const selectAll = document.getElementById('selectAllServices');
    if (selectAll) {
        const allChecked = filteredServices.every(s => selectedServices.has(s.service_id));
        selectAll.checked = allChecked;
    }
    updateBulkActionsBar();
}

function clearServiceSelection() {
    selectedServices.clear();
    document.querySelectorAll('.service-checkbox').forEach(cb => cb.checked = false);
    const selectAll = document.getElementById('selectAllServices');
    if (selectAll) selectAll.checked = false;
    updateBulkActionsBar();
}

async function bulkDeleteServices() {
    if (selectedServices.size === 0) {
        message('No services selected', 'warning');
        return;
    }
    if (!confirm(`Delete ${selectedServices.size} service(s)?`)) return;
    try {
        const deletes = Array.from(selectedServices).map(id => deleteServiceApi(id));
        await Promise.all(deletes);
        message('Selected services deleted', 'success');
        selectedServices.clear();
        loadServicesList();
    } catch (e) {
        message('Error deleting selected services', 'error');
    }
}

// Initialize on DOM load
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('servicesTable')) {
        loadServicesList();
    } else if (document.getElementById('serviceForm')) {
        initializeForm();
    }
});

// Initialize the form with default fields
function initializeForm() {
    // Add one default field to each dynamic section
    addField('benefits');
    addField('included');
    addField('steps');

    // Setup image upload
    setupImageUpload();

    // Setup form submission
    const form = document.getElementById('serviceForm');
    form.addEventListener('submit', handleFormSubmit);

    // If editing, load existing data
    loadExistingService();

    // Initialize icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

// Setup image upload with drag and drop
function setupImageUpload() {
    const imageInput = document.getElementById('serviceImage');
    const uploadArea = document.getElementById('imageUploadArea');

    if (!imageInput || !uploadArea) return;

    // File input change
    imageInput.addEventListener('change', handleImageSelect);

    // Drag and drop events
    uploadArea.addEventListener('dragover', handleDragOver);
    uploadArea.addEventListener('dragleave', handleDragLeave);
    uploadArea.addEventListener('drop', handleDrop);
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
    event.currentTarget.style.background = 'white';
}

function handleDrop(event) {
    event.preventDefault();
    event.stopPropagation();
    
    const uploadArea = event.currentTarget;
    uploadArea.style.borderColor = '#d0d0d0';
    uploadArea.style.background = 'white';

    const files = event.dataTransfer.files;
    if (files.length > 0) {
        const file = files[0];
        if (file.type.startsWith('image/')) {
            // Set the file to the input
            const imageInput = document.getElementById('serviceImage');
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
        uploadContent.style.display = 'none';
        previewContainer.innerHTML = `
            <img src="${e.target.result}" alt="Preview">
            <button type="button" class="image-preview-remove" onclick="removeImage()">
                <i data-lucide="x"></i>
            </button>
        `;
        previewContainer.classList.add('active');
        uploadArea.classList.add('has-image');
        
        // Re-initialize icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    };
    reader.readAsDataURL(file);
}

async function loadExistingService() {
    const idInput = document.getElementById('service_id');
    const serviceId = idInput?.value;
    if (!serviceId) return;

    try {
        const res = await getServiceByIdApi(serviceId);
        if (!res.success || !res.data) {
            message(res.msg || 'Failed to load service', 'error');
            return;
        }
        populateForm(res.data);
    } catch (e) {
        message('Failed to load service', 'error');
    }
}

function resetDynamicSection(sectionType) {
    const container = document.getElementById(`${sectionType}Container`);
    if (!container) return;
    container.innerHTML = '';
    fieldCounters[sectionType] = 0;
}

function populateForm(data) {
    // basic fields
    document.getElementById('serviceIcon').value = data.icon || '';
    document.getElementById('serviceTitle').value = data.title || '';
    document.getElementById('serviceDescription').value = data.description || '';
    const slugInput = document.getElementById('serviceSlug');
    if (slugInput) {
        slugInput.value = data.slug || '';
    }

    // existing image
    const existingImageInput = document.getElementById('existing_image');
    existingImageInput.value = data.image || '';

    if (data.image) {
        const uploadArea = document.getElementById('imageUploadArea');
        const uploadContent = document.getElementById('uploadContent');
        const previewContainer = document.getElementById('imagePreview');
        uploadContent.style.display = 'none';
        const imgSrc = (window.baseUrl ? window.baseUrl(`assets/public/images/service_imgs/${data.image}`) : `/assets/public/images/service_imgs/${data.image}`);
        previewContainer.innerHTML = `
            <img src="${imgSrc}" alt="Preview">
            <button type="button" class="image-preview-remove" onclick="removeImage()">
                <i data-lucide="x"></i>
            </button>
        `;
        previewContainer.classList.add('active');
        uploadArea.classList.add('has-image');
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    // benefits
    resetDynamicSection('benefits');
    (data.benefits || []).forEach((b, idx) => {
        addField('benefits');
        const container = document.getElementById('benefitsContainer');
        const item = container.querySelector(`[data-field-id="${idx}"]`);
        if (item) {
            const titleInput = item.querySelector('input[name="benefit_title[]"]');
            if (titleInput) titleInput.value = b.title || '';
            const iconInput = item.querySelector('input[name="benefit_icon[]"]');
            if (iconInput) iconInput.value = b.icon || '';
        }
    });

    // included
    resetDynamicSection('included');
    (data.included || []).forEach((inc, idx) => {
        addField('included');
        const container = document.getElementById('includedContainer');
        const item = container.querySelector(`[data-field-id="${idx}"]`);
        if (item) {
            const titleInput = item.querySelector('input[name="included_title[]"]');
            if (titleInput) titleInput.value = inc.title || '';
        }
    });

    // process
    resetDynamicSection('steps');
    (data.process || []).forEach((step, idx) => {
        addField('steps');
        const container = document.getElementById('stepsContainer');
        const item = container.querySelector(`[data-field-id="${idx}"]`);
        if (item) {
            const numInput = item.querySelector('input[name="step_number[]"]');
            const titleInput = item.querySelector('input[name="step_title[]"]');
            const descInput = item.querySelector('textarea[name="step_description[]"]');
            if (numInput) numInput.value = step.step_number || idx + 1;
            if (titleInput) titleInput.value = step.title || '';
            if (descInput) descInput.value = step.description || '';
        }
    });
}

function removeImage() {
    const imageInput = document.getElementById('serviceImage');
    const uploadArea = document.getElementById('imageUploadArea');
    const uploadContent = document.getElementById('uploadContent');
    const previewContainer = document.getElementById('imagePreview');

    imageInput.value = '';
    uploadContent.style.display = 'block';
    previewContainer.innerHTML = '';
    previewContainer.classList.remove('active');
    uploadArea.classList.remove('has-image');
}

// Add a single field to a section
function addField(sectionType) {
    const container = document.getElementById(`${sectionType}Container`);
    if (!container) return;
    
    const fieldId = fieldCounters[sectionType]++;
    
    const fieldItem = document.createElement('div');
    fieldItem.className = 'field-item';
    fieldItem.dataset.fieldId = fieldId;
    
    if (sectionType === 'steps') {
        // Process steps have step_number, title and description
        fieldItem.innerHTML = `
            <div class="field-inputs">
                <input 
                    type="number" 
                    name="step_number[]" 
                    placeholder="Step number"
                    min="1"
                    value="${fieldCounters.steps}"
                >
                <input 
                    type="text" 
                    name="step_title[]" 
                    placeholder="Step title"
                    required
                >
                <textarea 
                    name="step_description[]" 
                    placeholder="Step description"
                    rows="2"
                    required
                ></textarea>
            </div>
            <button type="button" class="btn-remove" onclick="removeField('${sectionType}', ${fieldId})">
                <i data-lucide="x"></i>
            </button>
        `;
    } else if (sectionType === 'benefits') {
        // Benefits have icon and title
        fieldItem.innerHTML = `
            <div class="field-inputs">
                <input 
                    type="text" 
                    name="benefit_title[]" 
                    placeholder="Benefit title"
                    required
                >
            </div>
            <button type="button" class="btn-remove" onclick="removeField('${sectionType}', ${fieldId})">
                <i data-lucide="x"></i>
            </button>
        `;
    } else {
        // Included items have single input
        fieldItem.innerHTML = `
            <input 
                type="text" 
                name="included_title[]" 
                placeholder="Included item"
                required
            >
            <button type="button" class="btn-remove" onclick="removeField('${sectionType}', ${fieldId})">
                <i data-lucide="x"></i>
            </button>
        `;
    }
    
    container.appendChild(fieldItem);
    
    // Re-initialize icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

// Add multiple fields at once
function addMultipleFields(sectionType) {
    const countInput = document.getElementById(`${sectionType}Count`);
    const count = parseInt(countInput.value) || 1;
    
    if (count < 1 || count > 100) {
        message('Please enter a number between 1 and 100', 'warning');
        return;
    }
    
    for (let i = 0; i < count; i++) {
        addField(sectionType);
    }
    
    // Reset the counter
    countInput.value = 1;
}

// Remove a field from a section
function removeField(sectionType, fieldId) {
    const container = document.getElementById(`${sectionType}Container`);
    const fieldItem = container.querySelector(`[data-field-id="${fieldId}"]`);
    
    // Ensure at least one field remains
    const remainingFields = container.querySelectorAll('.field-item').length;
    if (remainingFields <= 1) {
        message(`At least one ${getSectionLabel(sectionType)} field is required`, 'warning');
        return;
    }
    
    if (fieldItem) {
        fieldItem.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => {
            fieldItem.remove();
        }, 300);
    }
}

// Get section label for messaging
function getSectionLabel(sectionType) {
    const labels = {
        benefits: 'benefit',
        included: 'included item',
        steps: 'process step'
    };
    return labels[sectionType] || sectionType;
}

// Handle form submission
async function handleFormSubmit(event) {
    event.preventDefault();
    
    const form = document.getElementById('serviceForm');
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    const formData = new FormData(form);
    
    // Collect benefits (icon + title)
    const benefitIcons = formData.getAll('benefit_icon[]');
    const benefitTitles = formData.getAll('benefit_title[]');
    const benefits = [];
    for (let i = 0; i < benefitTitles.length; i++) {
        if (benefitTitles[i].trim()) {
            benefits.push({
                icon: benefitIcons[i]?.trim() || '',
                title: benefitTitles[i].trim()
            });
        }
    }
    
    // Collect included (title only)
    const includedTitles = formData.getAll('included_title[]');
    const included = includedTitles
        .filter(title => title.trim() !== '')
        .map(title => ({ title: title.trim() }));
    
    // Collect process steps (step_number + title + description)
    const stepNumbers = formData.getAll('step_number[]');
    const stepTitles = formData.getAll('step_title[]');
    const stepDescriptions = formData.getAll('step_description[]');
    const process = [];
    for (let i = 0; i < stepTitles.length; i++) {
        if (stepTitles[i].trim()) {
            process.push({
                step_number: parseInt(stepNumbers[i]) || (i + 1),
                title: stepTitles[i].trim(),
                description: stepDescriptions[i]?.trim() || ''
            });
        }
    }
    
    // Validate that each section has at least one entry
    if (benefits.length === 0) {
        message('Please add at least one benefit', 'warning');
        return;
    }
    if (included.length === 0) {
        message('Please add at least one included item', 'warning');
        return;
    }
    if (process.length === 0) {
        message('Please add at least one process step', 'warning');
        return;
    }
    
    // Create new FormData with correct field names
    const submitData = new FormData();
    
    // Add service fields
    submitData.append('icon', formData.get('serviceIcon') || '');
    submitData.append('title', formData.get('serviceTitle') || '');
    submitData.append('description', formData.get('serviceDescription') || '');
    submitData.append('slug', formData.get('serviceSlug') || '');
    
    // Add image file if selected
    const imageFile = formData.get('serviceImage');
    if (imageFile && imageFile.size > 0) {
        submitData.append('service_image', imageFile);
    }
    
    // Add service_id if editing
    const serviceId = formData.get('service_id');
    if (serviceId) {
        submitData.append('service_id', serviceId);
        submitData.append('existing_image', formData.get('existing_image') || '');
    }
    
    // Add JSON strings
    submitData.append('benefits_json', JSON.stringify(benefits));
    submitData.append('included_json', JSON.stringify(included));
    submitData.append('process_json', JSON.stringify(process));
    
    // Show loading state
    const saveBtn = document.querySelector('.btn-save');
    const origText = saveBtn.textContent;
    showButtonSpinner(saveBtn, 'Saving...');
    
    try {
        const res = await saveServiceApi(submitData);
        if (res.success) {
            message(res.msg || 'Service saved successfully!', 'success');
            setTimeout(() => {
                window.location.href = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl('view/manageService') : '/view/manageService';
            }, 1500);
        } else {
            message(res.msg || 'Failed to save service', 'error');
        }
    } catch (e) {
        message('Error saving service. Please try again.', 'error');
    } finally {
        hideButtonSpinner(saveBtn, origText);
    }
}

// Global delete function
window.deleteService = async (id) => {
    if (!confirm('Are you sure you want to delete this service?')) return;
    try {
        const res = await deleteServiceApi(id);
        if (res.success) {
            message(res.msg || 'Service deleted successfully', 'success');
            loadServicesList();
        } else {
            message(res.msg || 'Failed to delete service', 'error');
        }
    } catch (e) {
        message('Error deleting service', 'error');
    }
};

// Make functions globally available for onclick handlers
window.addMultipleFields = addMultipleFields;
window.removeField = removeField;
window.removeImage = removeImage;
window.loadServicesList = loadServicesList;
window.clearServiceSelection = clearServiceSelection;
window.bulkDeleteServices = bulkDeleteServices;
window.toggleServiceSelection = toggleServiceSelection;
