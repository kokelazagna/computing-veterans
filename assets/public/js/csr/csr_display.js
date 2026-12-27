// CSR Display JavaScript - Loads and displays programs and impacts
import { getPublicProgramsApi, getPublicImpactsApi } from './csr_api.js';

document.addEventListener('DOMContentLoaded', function() {
    if (window.showPageLoader) {
        window.showPageLoader('Loading content...');
    }
    Promise.all([loadPrograms(), loadImpacts()]).then(() => {
        if (window.hidePageLoader) {
            window.hidePageLoader();
        }
    });
});

async function loadPrograms() {
    const grid = document.getElementById('programsGrid');
    if (!grid) {
        console.error('Programs grid element not found');
        return;
    }
    
    try {
        const res = await getPublicProgramsApi();
        
        if (!res || !res.success) {
            grid.innerHTML = '<div class="empty-state"><i class="fas fa-exclamation-circle"></i><p>Error loading programs. Please try again later.</p></div>';
            return;
        }
        
        // Ensure data is an array
        const programs = Array.isArray(res.data) ? res.data : (res.data ? [res.data] : []);
        
        if (programs.length === 0) {
            grid.innerHTML = '<div class="empty-state"><i class="fas fa-folder-open"></i><p>No programs available at this time.</p></div>';
            return;
        }
        grid.innerHTML = programs.map(program => createCard(program, 'program')).join('');
    } catch (error) {
        console.error('Error loading programs:', error);
        const grid = document.getElementById('programsGrid');
        if (grid) {
            grid.innerHTML = '<div class="empty-state"><i class="fas fa-exclamation-circle"></i><p>Error loading programs. Please try again later.</p></div>';
        }
    }
}

async function loadImpacts() {
    const grid = document.getElementById('impactsGrid');
    if (!grid) {
        console.error('Impacts grid element not found');
        return;
    }
    
    try {
        const res = await getPublicImpactsApi();
        
        if (!res || !res.success) {
            grid.innerHTML = '<div class="empty-state"><i class="fas fa-exclamation-circle"></i><p>Error loading impacts. Please try again later.</p></div>';
            return;
        }
        
        // Ensure data is an array
        const impacts = Array.isArray(res.data) ? res.data : (res.data ? [res.data] : []);
        
        if (impacts.length === 0) {
            grid.innerHTML = '<div class="empty-state"><i class="fas fa-folder-open"></i><p>No impacts available at this time.</p></div>';
            return;
        }
        grid.innerHTML = impacts.map(impact => createCard(impact, 'impact')).join('');
    } catch (error) {
        console.error('Error loading impacts:', error);
        const grid = document.getElementById('impactsGrid');
        if (grid) {
            grid.innerHTML = '<div class="empty-state"><i class="fas fa-exclamation-circle"></i><p>Error loading impacts. Please try again later.</p></div>';
        }
    }
}

function createCard(item, type) {
    const baseUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl : (path) => '/' + path;
    const imageUrl = item.image 
        ? baseUrl(`assets/public/images/csr_imgs/${item.image}`)
        : null;
    
    // Determine accent color based on type or random

    
    const description = item.description || '';
    const detailUrl = baseUrl(`view/csr/${type}/${item.id}`);
    
    return `
        <div class="csr-card">
            <a href="${detailUrl}" class="csr-card-link">
                ${imageUrl 
                    ? `<img src="${imageUrl}" alt="${item.title}" class="csr-card-image" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">`
                    : ''
                }
                ${!imageUrl || (imageUrl && !item.image) 
                    ? `<div class="csr-card-image placeholder"><i class="fas fa-${type === 'program' ? 'handshake' : 'chart-line'}"></i></div>`
                    : ''
                }
                <div class="csr-card-content">
                    <h3 class="csr-card-title">${escapeHtml(item.title)}</h3>
                    <p class="csr-card-description">${escapeHtml(description)}</p>                    
                </div>
            </a>
        </div>
    `;
}

function openModal(item) {
    const baseUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl : (path) => '/' + path;
    const modal = document.getElementById('csrModal');
    const modalBody = document.getElementById('modalBody');
    const imageUrl = item.image 
        ? baseUrl(`assets/public/images/csr_imgs/${item.image}`)
        : null;
    
    modalBody.innerHTML = `
        ${imageUrl 
            ? `<img src="${imageUrl}" alt="${item.title}" onerror="this.style.display='none';">`
            : ''
        }
        <h3>${escapeHtml(item.title)}</h3>
        <div class="description">${escapeHtml(item.full_description || item.description)}</div>
    `;
    
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeCsrModal() {
    const modal = document.getElementById('csrModal');
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeCsrModal();
    }
});

