import { message, showButtonSpinner, hideButtonSpinner } from '../helper';
import { getAllProgramsApi, saveProgramApi, deleteProgramApi, getProgramByIdApi, getAllImpactsApi, saveImpactApi, deleteImpactApi, getImpactByIdApi } from './csr_api.js';

// CSR Management State
let allPrograms = [];
let allImpacts = [];
let filteredPrograms = [];
let filteredImpacts = [];
let currentTab = 'programs';
let programCounter = 0;
let impactCounter = 0;

// Tab switching
function switchTab(tab) {
    currentTab = tab;
    document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
    document.querySelector(`[data-tab="${tab}"]`).classList.add('active');
    document.getElementById(`${tab}Tab`).classList.add('active');
    
    if (tab === 'programs' && allPrograms.length === 0) {
        loadProgramsList();
    } else if (tab === 'impacts' && allImpacts.length === 0) {
        loadImpactsList();
    }
}

// Load Programs List
async function loadProgramsList() {
    if (!document.getElementById('programsList')) return;
    
    const tbody = document.getElementById('programsList');
    tbody.innerHTML = '<tr><td colspan="7" class="loading-state"><i class="fas fa-spinner fa-spin"></i> Loading programs...</td></tr>';
    
    try {
        const res = await getAllProgramsApi();
        if (res.success) {
            allPrograms = res.data || [];
            filteredPrograms = [...allPrograms];
            renderProgramsTable();
            setupProgramSearch();
        } else {
            tbody.innerHTML = '<tr><td colspan="7" class="empty-state"><i class="fas fa-folder-open"></i><p>No programs found</p></td></tr>';
        }
    } catch (e) {
        console.error('Error loading programs:', e);
        tbody.innerHTML = '<tr><td colspan="7" class="empty-state"><i class="fas fa-exclamation-circle"></i><p>Failed to load programs</p></td></tr>';
        if (typeof message === 'function') {
            message('Load failed', 'error');
        }
    }
}

// Load Impacts List
async function loadImpactsList() {
    if (!document.getElementById('impactsList')) return;
    
    const tbody = document.getElementById('impactsList');
    tbody.innerHTML = '<tr><td colspan="7" class="loading-state"><i class="fas fa-spinner fa-spin"></i> Loading impacts...</td></tr>';
    
    try {
        const res = await getAllImpactsApi();
        if (res.success) {
            allImpacts = res.data || [];
            filteredImpacts = [...allImpacts];
            renderImpactsTable();
            setupImpactSearch();
        } else {
            tbody.innerHTML = '<tr><td colspan="7" class="empty-state"><i class="fas fa-folder-open"></i><p>No impacts found</p></td></tr>';
        }
    } catch (e) {
        console.error('Error loading impacts:', e);
        tbody.innerHTML = '<tr><td colspan="7" class="empty-state"><i class="fas fa-exclamation-circle"></i><p>Failed to load impacts</p></td></tr>';
        if (typeof message === 'function') {
            message('Load failed', 'error');
        }
    }
}

// Render Programs Table
function renderProgramsTable() {
    const tbody = document.getElementById('programsList');
    const countEl = document.getElementById('programsCountTop');
    
    if (filteredPrograms.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="empty-state"><i class="fas fa-folder-open"></i><p>No programs found</p></td></tr>';
        if (countEl) countEl.textContent = 'Showing 0 programs found';
        return;
    }
    
    // Ensure table header-cont structure exists
    const tableHeaderCont = document.querySelector('#programsTab .table-header-cont');
    if (tableHeaderCont) {
        tableHeaderCont.style.display = 'flex';
        tableHeaderCont.style.flexDirection = 'column';
        tableHeaderCont.style.gap = '20px';
    }
    
    const baseUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl : (path) => '/' + path;
    
    tbody.innerHTML = filteredPrograms.map((program, index) => {
        const imageUrl = program.image 
            ? baseUrl(`assets/public/images/csr_imgs/${program.image}`)
            : null;
        const description = (program.description || '').substring(0, 100) + ((program.description || '').length > 100 ? '...' : '');
        
        return `
            <tr>
                <td>${index + 1}</td>
                <td>
                    <div class="csr-thumb">
                        ${imageUrl 
                            ? `<img src="${imageUrl}" alt="${program.title}" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'csr-avatar\'><i class=\'fas fa-handshake\'></i></div>';">`
                            : '<div class="csr-avatar"><i class="fas fa-handshake"></i></div>'
                        }
                    </div>
                </td>
                <td>
                    <div class="csr-title">${escapeHtml(program.title)}</div>
                    ${program.description ? `<div class="csr-desc">${escapeHtml((program.description || '').substring(0, 60))}${(program.description || '').length > 60 ? '...' : ''}</div>` : ''}
                </td>
                <td>${escapeHtml(description)}</td>
                <td>
                    <span class="status-badge ${program.is_active ? 'active' : 'inactive'}">
                        ${program.is_active ? 'Active' : 'Inactive'}
                    </span>
                </td>
                <td>${program.sort_order || 0}</td>
                <td>
                    <div class="action-buttons">
                        <a href="${baseUrl('view/addCsr?id=' + program.id + '&type=program')}" class="action-btn edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button onclick="deleteProgram(${program.id})" class="action-btn delete" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
    
    if (countEl) countEl.textContent = `Showing ${filteredPrograms.length} program(s) found`;
}

// Render Impacts Table
function renderImpactsTable() {
    const tbody = document.getElementById('impactsList');
    const countEl = document.getElementById('impactsCountTop');
    
    if (filteredImpacts.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="empty-state"><i class="fas fa-folder-open"></i><p>No impacts found</p></td></tr>';
        if (countEl) countEl.textContent = 'Showing 0 impacts found';
        return;
    }
    
    // Ensure table header-cont structure exists
    const tableHeaderCont = document.querySelector('#impactsTab .table-header-cont');
    if (tableHeaderCont) {
        tableHeaderCont.style.display = 'flex';
        tableHeaderCont.style.flexDirection = 'column';
        tableHeaderCont.style.gap = '20px';
    }
    
    const baseUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl : (path) => '/' + path;
    
    tbody.innerHTML = filteredImpacts.map((impact, index) => {
        const imageUrl = impact.image 
            ? baseUrl(`assets/public/images/csr_imgs/${impact.image}`)
            : null;
        const description = (impact.description || '').substring(0, 100) + ((impact.description || '').length > 100 ? '...' : '');
        
        return `
            <tr>
                <td>${index + 1}</td>
                <td>
                    <div class="csr-thumb">
                        ${imageUrl 
                            ? `<img src="${imageUrl}" alt="${impact.title}" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'csr-avatar\'><i class=\'fas fa-chart-line\'></i></div>';">`
                            : '<div class="csr-avatar"><i class="fas fa-chart-line"></i></div>'
                        }
                    </div>
                </td>
                <td>
                    <div class="csr-title">${escapeHtml(impact.title)}</div>
                    ${impact.description ? `<div class="csr-desc">${escapeHtml((impact.description || '').substring(0, 60))}${(impact.description || '').length > 60 ? '...' : ''}</div>` : ''}
                </td>
                <td>${escapeHtml(description)}</td>
                <td>
                    <span class="status-badge ${impact.is_active ? 'active' : 'inactive'}">
                        ${impact.is_active ? 'Active' : 'Inactive'}
                    </span>
                </td>
                <td>${impact.sort_order || 0}</td>
                <td>
                    <div class="action-buttons">
                        <a href="${baseUrl('view/addCsr?id=' + impact.id + '&type=impact')}" class="action-btn edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button onclick="deleteImpact(${impact.id})" class="action-btn delete" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
    
    if (countEl) countEl.textContent = `Showing ${filteredImpacts.length} impact(s) found`;
}

// Setup Search
function setupProgramSearch() {
    const searchInput = document.getElementById('programSearch');
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            const search = e.target.value.toLowerCase();
            filteredPrograms = allPrograms.filter(p => 
                (p.title || '').toLowerCase().includes(search) ||
                (p.description || '').toLowerCase().includes(search)
            );
            renderProgramsTable();
        });
    }
}

function setupImpactSearch() {
    const searchInput = document.getElementById('impactSearch');
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            const search = e.target.value.toLowerCase();
            filteredImpacts = allImpacts.filter(i => 
                (i.title || '').toLowerCase().includes(search) ||
                (i.description || '').toLowerCase().includes(search)
            );
            renderImpactsTable();
        });
    }
}

// Delete Functions
async function deleteProgram(programId) {
    if (!confirm('Are you sure you want to delete this program?')) return;
    
    try {
        const res = await deleteProgramApi(programId);
        if (res.success) {
            message('Program deleted successfully', 'success');
            loadProgramsList();
        } else {
            message(res.msg || 'Failed to delete program', 'error');
        }
    } catch (e) {
        console.error('Error deleting program:', e);
        message('Failed to delete program', 'error');
    }
}

async function deleteImpact(impactId) {
    if (!confirm('Are you sure you want to delete this impact?')) return;
    
    try {
        const res = await deleteImpactApi(impactId);
        if (res.success) {
            message('Impact deleted successfully', 'success');
            loadImpactsList();
        } else {
            message(res.msg || 'Failed to delete impact', 'error');
        }
    } catch (e) {
        console.error('Error deleting impact:', e);
        message('Failed to delete impact', 'error');
    }
}

// Form Functions for add_csr.php
function addProgram() {
    programCounter++;
    const container = document.getElementById('programsContainer');
    if (!container) return;
    
    const programHtml = `
        <div class="item-container" id="program_${programCounter}">
            <div class="item-header">
                <h4>Program ${programCounter}</h4>
                <button type="button" class="btn-remove-item" onclick="removeProgram(${programCounter})">Remove</button>
            </div>
            <input type="hidden" name="programs[${programCounter}][id]" value="">
            <div class="form-group">
                <label>Title *</label>
                <input type="text" name="programs[${programCounter}][title]" required>
            </div>
            <div class="form-group">
                <label>Description *</label>
                <textarea name="programs[${programCounter}][description]" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label>Full Description (for "Read more")</label>
                <textarea name="programs[${programCounter}][full_description]" rows="5"></textarea>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label>Image (optional)</label>
                    <input type="file" name="programs[${programCounter}][program_image]" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="programs[${programCounter}][sort_order]" value="0">
                </div>
            </div>
            <div class="form-group">
                <label>
                    <input type="checkbox" name="programs[${programCounter}][is_active]" value="1" checked>
                    Active
                </label>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', programHtml);
}

function removeProgram(id) {
    const item = document.getElementById(`program_${id}`);
    if (item) item.remove();
}

function addImpact() {
    impactCounter++;
    const container = document.getElementById('impactsContainer');
    if (!container) return;
    
    const impactHtml = `
        <div class="item-container" id="impact_${impactCounter}">
            <div class="item-header">
                <h4>Impact ${impactCounter}</h4>
                <button type="button" class="btn-remove-item" onclick="removeImpact(${impactCounter})">Remove</button>
            </div>
            <input type="hidden" name="impacts[${impactCounter}][id]" value="">
            <div class="form-group">
                <label>Title *</label>
                <input type="text" name="impacts[${impactCounter}][title]" required>
            </div>
            <div class="form-group">
                <label>Description *</label>
                <textarea name="impacts[${impactCounter}][description]" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label>Full Description (for "View more")</label>
                <textarea name="impacts[${impactCounter}][full_description]" rows="5"></textarea>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label>Image (optional)</label>
                    <input type="file" name="impacts[${impactCounter}][impact_image]" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="impacts[${impactCounter}][sort_order]" value="0">
                </div>
            </div>
            <div class="form-group">
                <label>
                    <input type="checkbox" name="impacts[${impactCounter}][is_active]" value="1" checked>
                    Active
                </label>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', impactHtml);
}

function removeImpact(id) {
    const item = document.getElementById(`impact_${id}`);
    if (item) item.remove();
}

// Load existing CSR item for editing
async function loadExistingCsrItem(itemId, itemType) {
    if (!itemId || !itemType) return;
    
    try {
        let res;
        if (itemType === 'program') {
            res = await getProgramByIdApi(itemId);
        } else if (itemType === 'impact') {
            res = await getImpactByIdApi(itemId);
        } else {
            return;
        }
        
        if (!res || !res.success) {
            if (typeof message === 'function') {
                message(res?.msg || 'Failed to load item', 'error');
            }
            return;
        }
        
        if (!res.data) {
            if (typeof message === 'function') {
                message('Item data not found', 'error');
            }
            return;
        }
        
        populateCsrForm(res.data, itemType);
    } catch (e) {
        if (typeof message === 'function') {
            message('Failed to load item: ' + e.message, 'error');
        }
    }
}

// Populate form with existing data
function populateCsrForm(data, itemType) {
    const baseUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl : (path) => '/' + path;
    
    if (itemType === 'program') {
        // Hide impacts section, show only programs
        const impactsSection = document.getElementById('impactsSection');
        if (impactsSection) impactsSection.style.display = 'none';
        
        // Create program item with existing data
        programCounter = 1;
        const container = document.getElementById('programsContainer');
        if (!container) {
            console.error('programsContainer element not found!');
            return;
        }
        
        
        const imageUrl = data.image 
            ? baseUrl(`assets/public/images/csr_imgs/${data.image}`)
            : null;
        
        container.innerHTML = `
            <div class="item-container" id="program_1">
                <div class="item-header">
                    <h4>Edit Program</h4>
                </div>
                <input type="hidden" name="programs[1][id]" value="${data.id || ''}">
                <input type="hidden" name="programs[1][existing_image]" value="${data.image || ''}">
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="programs[1][title]" value="${escapeHtml(data.title || '')}" required>
                </div>
                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="programs[1][description]" rows="3" required>${escapeHtml(data.description || '')}</textarea>
                </div>
                <div class="form-group">
                    <label>Full Description (for "Read more")</label>
                    <textarea name="programs[1][full_description]" rows="5">${escapeHtml(data.full_description || '')}</textarea>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label>Image (optional)</label>
                        <div class="image-upload-area" id="programImageArea_1" onclick="document.getElementById('programImage_1').click()">
                            ${imageUrl 
                                ? `<div class="image-preview active">
                                    <img src="${imageUrl}" alt="Preview" style="max-width: 100%; max-height: 200px; border-radius: 6px;">
                                    <button type="button" class="image-preview-remove" onclick="event.stopPropagation(); removeProgramImage(1)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>`
                                : `<div class="upload-content">
                                    <h3>Upload Program Image</h3>
                                    <p>Click to upload or drag and drop</p>
                                    <button type="button" class="btn-add" onclick="event.stopPropagation(); document.getElementById('programImage_1').click()">Choose File</button>
                                </div>`
                            }
                            <input type="file" id="programImage_1" name="programs[1][program_image]" accept="image/*" style="display: none;" onchange="previewProgramImage(1, this)">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Sort Order</label>
                        <input type="number" name="programs[1][sort_order]" value="${data.sort_order || 0}">
                    </div>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="programs[1][is_active]" value="1" ${data.is_active == 1 ? 'checked' : ''}>
                        Active
                    </label>
                </div>
            </div>
        `;
        
        // Update save button text
        const saveBtn = document.querySelector('.btn-save');
        if (saveBtn) {
            saveBtn.innerHTML = '<i data-lucide="save"></i> Update Program';
        }
    } else if (itemType === 'impact') {
        // Hide programs section, show only impacts
        const programsSection = document.getElementById('programsSection');
        if (programsSection) programsSection.style.display = 'none';
        
        // Create impact item with existing data
        impactCounter = 1;
        const container = document.getElementById('impactsContainer');
        if (!container) {
            return;
        }
        
        
        const imageUrl = data.image 
            ? baseUrl(`assets/public/images/csr_imgs/${data.image}`)
            : null;
        
        container.innerHTML = `
            <div class="item-container" id="impact_1">
                <div class="item-header">
                    <h4>Edit Impact</h4>
                </div>
                <input type="hidden" name="impacts[1][id]" value="${data.id || ''}">
                <input type="hidden" name="impacts[1][existing_image]" value="${data.image || ''}">
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="impacts[1][title]" value="${escapeHtml(data.title || '')}" required>
                </div>
                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="impacts[1][description]" rows="3" required>${escapeHtml(data.description || '')}</textarea>
                </div>
                <div class="form-group">
                    <label>Full Description (for "View more")</label>
                    <textarea name="impacts[1][full_description]" rows="5">${escapeHtml(data.full_description || '')}</textarea>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label>Image (optional)</label>
                        <div class="image-upload-area" id="impactImageArea_1" onclick="document.getElementById('impactImage_1').click()">
                            ${imageUrl 
                                ? `<div class="image-preview active">
                                    <img src="${imageUrl}" alt="Preview" style="max-width: 100%; max-height: 200px; border-radius: 6px;">
                                    <button type="button" class="image-preview-remove" onclick="event.stopPropagation(); removeImpactImage(1)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>`
                                : `<div class="upload-content">
                                    <h3>Upload Impact Image</h3>
                                    <p>Click to upload or drag and drop</p>
                                    <button type="button" class="btn-add" onclick="event.stopPropagation(); document.getElementById('impactImage_1').click()">Choose File</button>
                                </div>`
                            }
                            <input type="file" id="impactImage_1" name="impacts[1][impact_image]" accept="image/*" style="display: none;" onchange="previewImpactImage(1, this)">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Sort Order</label>
                        <input type="number" name="impacts[1][sort_order]" value="${data.sort_order || 0}">
                    </div>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="impacts[1][is_active]" value="1" ${data.is_active == 1 ? 'checked' : ''}>
                        Active
                    </label>
                </div>
            </div>
        `;
        
        // Update save button text
        const saveBtn = document.querySelector('.btn-save');
        if (saveBtn) {
            saveBtn.innerHTML = '<i data-lucide="save"></i> Update Impact';
        }
    }
    
    // Reinitialize lucide icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

// Image preview functions
function previewProgramImage(index, input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const reader = new FileReader();
        const area = document.getElementById(`programImageArea_${index}`);
        
        reader.onload = function(e) {
            // Find existing preview and file input
            const existingPreview = area.querySelector('.image-preview');
            const fileInput = document.getElementById(`programImage_${index}`);
            
            // Create or update preview
            if (existingPreview) {
                // Update existing preview
                const img = existingPreview.querySelector('img');
                if (img) img.src = e.target.result;
            } else {
                // Create new preview (keep the file input intact)
                const previewDiv = document.createElement('div');
                previewDiv.className = 'image-preview active';
                previewDiv.innerHTML = `
                    <img src="${e.target.result}" alt="Preview" style="max-width: 100%; max-height: 200px; border-radius: 6px; object-fit: contain;">
                    <button type="button" class="image-preview-remove" onclick="removeProgramImage(${index})">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                
                // Hide upload content if it exists
                const uploadContent = area.querySelector('.upload-content');
                if (uploadContent) uploadContent.style.display = 'none';
                
                // Insert preview but keep the file input
                area.insertBefore(previewDiv, fileInput);
            }
            
        };
        reader.readAsDataURL(file);
    }
}

function removeProgramImage(index) {
    const area = document.getElementById(`programImageArea_${index}`);
    if (area) {
        // Remove preview but keep file input
        const preview = area.querySelector('.image-preview');
        if (preview) preview.remove();
        
        // Show upload content
        const uploadContent = area.querySelector('.upload-content');
        if (uploadContent) {
            uploadContent.style.display = 'block';
        } else {
            // Create upload content if it doesn't exist
            const uploadDiv = document.createElement('div');
            uploadDiv.className = 'upload-content';
            uploadDiv.innerHTML = `
                <h3>Upload Program Image</h3>
                <p>Click to upload or drag and drop</p>
                <button type="button" class="btn-add" onclick="document.getElementById('programImage_${index}').click()">Choose File</button>
            `;
            const fileInput = document.getElementById(`programImage_${index}`);
            if (fileInput) {
                area.insertBefore(uploadDiv, fileInput);
            } else {
                area.appendChild(uploadDiv);
            }
        }
        
        // Clear file input
        const fileInput = document.getElementById(`programImage_${index}`);
        if (fileInput) {
            fileInput.value = ''; // Clear file selection
        }
        
        // Clear existing_image if it exists
        const existingImageInput = document.querySelector(`input[name="programs[${index}][existing_image]"]`);
        if (existingImageInput) existingImageInput.value = '';
    }
}

function previewImpactImage(index, input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const reader = new FileReader();
        const area = document.getElementById(`impactImageArea_${index}`);
        
        reader.onload = function(e) {
            // Find existing preview and file input
            const existingPreview = area.querySelector('.image-preview');
            const fileInput = document.getElementById(`impactImage_${index}`);
            
            // Create or update preview
            if (existingPreview) {
                // Update existing preview
                const img = existingPreview.querySelector('img');
                if (img) img.src = e.target.result;
            } else {
                // Create new preview (keep the file input intact)
                const previewDiv = document.createElement('div');
                previewDiv.className = 'image-preview active';
                previewDiv.innerHTML = `
                    <img src="${e.target.result}" alt="Preview" style="max-width: 100%; max-height: 200px; border-radius: 6px; object-fit: contain;">
                    <button type="button" class="image-preview-remove" onclick="removeImpactImage(${index})">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                
                // Hide upload content if it exists
                const uploadContent = area.querySelector('.upload-content');
                if (uploadContent) uploadContent.style.display = 'none';
                
                // Insert preview but keep the file input
                area.insertBefore(previewDiv, fileInput);
            }
            
        };
        reader.readAsDataURL(file);
    }
}

function removeImpactImage(index) {
    const area = document.getElementById(`impactImageArea_${index}`);
    if (area) {
        // Remove preview but keep file input
        const preview = area.querySelector('.image-preview');
        if (preview) preview.remove();
        
        // Show upload content
        const uploadContent = area.querySelector('.upload-content');
        if (uploadContent) {
            uploadContent.style.display = 'block';
        } else {
            // Create upload content if it doesn't exist
            const uploadDiv = document.createElement('div');
            uploadDiv.className = 'upload-content';
            uploadDiv.innerHTML = `
                <h3>Upload Impact Image</h3>
                <p>Click to upload or drag and drop</p>
                <button type="button" class="btn-add" onclick="document.getElementById('impactImage_${index}').click()">Choose File</button>
            `;
            const fileInput = document.getElementById(`impactImage_${index}`);
            if (fileInput) {
                area.insertBefore(uploadDiv, fileInput);
            } else {
                area.appendChild(uploadDiv);
            }
        }
        
        // Clear file input
        const fileInput = document.getElementById(`impactImage_${index}`);
        if (fileInput) {
            fileInput.value = ''; // Clear file selection
        }
        
        // Clear existing_image if it exists
        const existingImageInput = document.querySelector(`input[name="impacts[${index}][existing_image]"]`);
        if (existingImageInput) existingImageInput.value = '';
    }
}

// Form Submission Handler
if (document.getElementById('csrForm')) {
    document.getElementById('csrForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const form = this;
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }
        
        // Check if we're in edit mode (single item)
        const editItemId = document.getElementById('editItemId')?.value;
        const editItemType = document.getElementById('editItemType')?.value;
        
        const formData = new FormData(form);
        
        // If editing a single item, handle it differently
        if (editItemId && editItemType) {
            // Single item edit mode
            const saveBtn = document.querySelector('.btn-save');
            const origText = saveBtn.innerHTML;
            showButtonSpinner(saveBtn, 'Saving...');
            saveBtn.disabled = true;
            
            try {
                if (editItemType === 'program') {
                    const programFormData = new FormData();
                    programFormData.append('id', editItemId);
                    programFormData.append('title', formData.get('programs[1][title]') || '');
                    programFormData.append('description', formData.get('programs[1][description]') || '');
                    programFormData.append('full_description', formData.get('programs[1][full_description]') || '');
                    programFormData.append('sort_order', formData.get('programs[1][sort_order]') || '0');
                    const isActiveProgram = formData.get('programs[1][is_active]');
                    programFormData.append('is_active', (isActiveProgram === '1' || isActiveProgram === 1) ? '1' : '0');
                    
                    const existingImage = formData.get('programs[1][existing_image]') || '';
                    const programImageInput = document.getElementById('programImage_1');
                    let programImageFile = null;
                    let imageChanged = false;
                    
                    if (programImageInput && programImageInput.files && programImageInput.files.length > 0) {
                        programImageFile = programImageInput.files[0];
                        if (programImageFile instanceof File && programImageFile.size > 0) {
                            imageChanged = true;
                        }
                    }
                    
                    if (imageChanged) {
                        programFormData.append('program_image', programImageFile);
                    } else {
                        if (existingImage) {
                            programFormData.append('existing_image', existingImage);
                        }
                    }
                    
                    const res = await saveProgramApi(programFormData);
                    if (res.success) {
                        message(res.msg || 'Program updated successfully!', 'success');
                        setTimeout(() => {
                            const baseUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl : (path) => '/' + path;
                            window.location.href = baseUrl('view/manageCsr');
                        }, 1500);
                    } else {
                        message(res.msg || 'Failed to update program', 'error');
                    }
                } else if (editItemType === 'impact') {
                    const impactFormData = new FormData();
                    impactFormData.append('id', editItemId);
                    impactFormData.append('title', formData.get('impacts[1][title]') || '');
                    impactFormData.append('description', formData.get('impacts[1][description]') || '');
                    impactFormData.append('full_description', formData.get('impacts[1][full_description]') || '');
                    impactFormData.append('sort_order', formData.get('impacts[1][sort_order]') || '0');
                    const isActiveImpact = formData.get('impacts[1][is_active]');
                    impactFormData.append('is_active', (isActiveImpact === '1' || isActiveImpact === 1) ? '1' : '0');
                    
                    const existingImage = formData.get('impacts[1][existing_image]') || '';
                    const impactImageInput = document.getElementById('impactImage_1');
                    let impactImageFile = null;
                    let imageChanged = false;
                    
                    if (impactImageInput && impactImageInput.files && impactImageInput.files.length > 0) {
                        impactImageFile = impactImageInput.files[0];
                        if (impactImageFile instanceof File && impactImageFile.size > 0) {
                            imageChanged = true;
                        }
                    }
                    
                    if (imageChanged) {
                        impactFormData.append('impact_image', impactImageFile);
                    } else {
                        if (existingImage) {
                            impactFormData.append('existing_image', existingImage);
                        }
                    }
                    
                    const res = await saveImpactApi(impactFormData);
                    if (res.success) {
                        message(res.msg || 'Impact updated successfully!', 'success');
                        setTimeout(() => {
                            const baseUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl : (path) => '/' + path;
                            window.location.href = baseUrl('view/manageCsr');
                        }, 1500);
                    } else {
                        message(res.msg || 'Failed to update impact', 'error');
                    }
                }
            } catch (e) {
                console.error('Error in form submission:', e);
                message('Error saving item. Please try again.', 'error');
            } finally {
                hideButtonSpinner(saveBtn, origText);
                saveBtn.disabled = false;
            }
            return; // Exit early for edit mode
        }
        
        // Multiple items add mode (original logic)
        // Collect all programs
        const programs = [];
        const programKeys = new Set();
        for (const [key, value] of formData.entries()) {
            const match = key.match(/^programs\[(\d+)\]\[(.+)\]$/);
            if (match) {
                const index = match[1];
                const field = match[2];
                if (!programKeys.has(index)) {
                    programKeys.add(index);
                    programs.push({
                        index: index,
                        data: {},
                        imageFile: null
                    });
                }
                const program = programs.find(p => p.index === index);
                if (field === 'program_image' && value instanceof File && value.size > 0) {
                    program.imageFile = value;
                } else {
                    program.data[field] = value;
                }
            }
        }
        
        // Collect all impacts
        const impacts = [];
        const impactKeys = new Set();
        for (const [key, value] of formData.entries()) {
            const match = key.match(/^impacts\[(\d+)\]\[(.+)\]$/);
            if (match) {
                const index = match[1];
                const field = match[2];
                if (!impactKeys.has(index)) {
                    impactKeys.add(index);
                    impacts.push({
                        index: index,
                        data: {},
                        imageFile: null
                    });
                }
                const impact = impacts.find(i => i.index === index);
                if (field === 'impact_image' && value instanceof File && value.size > 0) {
                    impact.imageFile = value;
                } else {
                    impact.data[field] = value;
                }
            }
        }
        
        // Filter out empty programs and impacts
        const validPrograms = programs.filter(p => p.data.title && p.data.title.trim() && p.data.description && p.data.description.trim());
        const validImpacts = impacts.filter(i => i.data.title && i.data.title.trim() && i.data.description && i.data.description.trim());
        
        if (validPrograms.length === 0 && validImpacts.length === 0) {
            message('Please add at least one program or impact', 'warning');
            return;
        }
        
        // Show loading state
        const saveBtn = document.querySelector('.btn-save');
        const origText = saveBtn.innerHTML;
        showButtonSpinner(saveBtn, 'Saving...');
        saveBtn.disabled = true;
        
        let successCount = 0;
        let errorCount = 0;
        const errors = [];
        
        try {
            // Submit all programs
            for (const program of validPrograms) {
                try {
                    const programFormData = new FormData();
                    programFormData.append('title', program.data.title || '');
                    programFormData.append('description', program.data.description || '');
                    programFormData.append('full_description', program.data.full_description || '');
                    programFormData.append('sort_order', program.data.sort_order || '0');
                    programFormData.append('is_active', program.data.is_active === '1' || program.data.is_active === 1 ? '1' : '0');
                    
                    if (program.data.id && program.data.id.trim()) {
                        programFormData.append('id', program.data.id);
                    }
                    
                    if (program.imageFile) {
                        programFormData.append('program_image', program.imageFile);
                    } else if (program.data.existing_image) {
                        programFormData.append('existing_image', program.data.existing_image);
                    }
                    
                    const res = await saveProgramApi(programFormData);
                    if (res.success) {
                        successCount++;
                    } else {
                        errorCount++;
                        errors.push(`Program "${program.data.title}": ${res.msg || 'Failed to save'}`);
                    }
                } catch (e) {
                    errorCount++;
                    errors.push(`Program "${program.data.title}": ${e.message || 'Error saving'}`);
                }
            }
            
            // Submit all impacts
            for (const impact of validImpacts) {
                try {
                    const impactFormData = new FormData();
                    impactFormData.append('title', impact.data.title || '');
                    impactFormData.append('description', impact.data.description || '');
                    impactFormData.append('full_description', impact.data.full_description || '');
                    impactFormData.append('sort_order', impact.data.sort_order || '0');
                    impactFormData.append('is_active', impact.data.is_active === '1' || impact.data.is_active === 1 ? '1' : '0');
                    
                    if (impact.data.id && impact.data.id.trim()) {
                        impactFormData.append('id', impact.data.id);
                    }
                    
                    if (impact.imageFile) {
                        impactFormData.append('impact_image', impact.imageFile);
                    } else if (impact.data.existing_image) {
                        impactFormData.append('existing_image', impact.data.existing_image);
                    }
                    
                    const res = await saveImpactApi(impactFormData);
                    if (res.success) {
                        successCount++;
                    } else {
                        errorCount++;
                        errors.push(`Impact "${impact.data.title}": ${res.msg || 'Failed to save'}`);
                    }
                } catch (e) {
                    errorCount++;
                    errors.push(`Impact "${impact.data.title}": ${e.message || 'Error saving'}`);
                }
            }
            
            // Show results
            if (errorCount === 0) {
                message(`Successfully saved ${successCount} item(s)!`, 'success');
                setTimeout(() => {
                    const baseUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl : (path) => '/' + path;
                    window.location.href = baseUrl('view/manageCsr');
                }, 1500);
            } else if (successCount > 0) {
                message(`Saved ${successCount} item(s), but ${errorCount} failed. ${errors.join('; ')}`, 'warning');
            } else {
                message(`Failed to save items. ${errors.join('; ')}`, 'error');
            }
        } catch (e) {
            console.error('Error in form submission:', e);
            message('Error saving items. Please try again.', 'error');
        } finally {
            hideButtonSpinner(saveBtn, origText);
            saveBtn.disabled = false;
        }
    });
}

// Utility
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Initialize management page
if (document.getElementById('programsList')) {
    loadProgramsList();
}

// Initialize add/edit page - wait for DOM
document.addEventListener('DOMContentLoaded', function() {
    const editItemId = document.getElementById('editItemId')?.value;
    const editItemType = document.getElementById('editItemType')?.value;
    
    if (editItemId && editItemType) {
        // Editing mode - load existing data
        loadExistingCsrItem(editItemId, editItemType);
    } else if (document.getElementById('programsContainer')) {
        // Adding mode - initialize with one empty program and impact
        addProgram();
        addImpact();
    }
});

// Make functions global for onclick handlers
window.switchTab = switchTab;
window.deleteProgram = deleteProgram;
window.deleteImpact = deleteImpact;
window.addProgram = addProgram;
window.removeProgram = removeProgram;
window.addImpact = addImpact;
window.removeImpact = removeImpact;
window.loadExistingCsrItem = loadExistingCsrItem;
window.populateCsrForm = populateCsrForm;
window.previewProgramImage = previewProgramImage;
window.removeProgramImage = removeProgramImage;
window.previewImpactImage = previewImpactImage;
window.removeImpactImage = removeImpactImage;

