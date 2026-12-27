import { message } from '../helper';
import { getAllNewsApi, deleteNewsApi } from './news_api.js';

// News management state
let allNews = [];
let filteredNews = [];
let currentSearch = '';
let currentStatus = '';
const selectedNews = new Set();

// Load list for manage_news.php
async function loadNewsList() {
    const listEl = document.getElementById('newsList');
    if (!listEl) return;

    listEl.innerHTML = `<tr><td colspan="9" class="loading-state"><i class="fas fa-spinner fa-spin"></i> Loading articles...</td></tr>`;

    try {
        const res = await getAllNewsApi();
        if (res.success) {
            allNews = res.data || [];
            filteredNews = [...allNews];
            selectedNews.clear();
            setupEventListeners();
            applyFilters();
        } else {
            listEl.innerHTML = `<tr><td colspan="9" class="empty-state"><i class="fas fa-box-open"></i><p>No articles found</p></td></tr>`;
        }
    } catch (e) {
        console.error('Error loading news:', e);
        listEl.innerHTML = `<tr><td colspan="9" class="empty-state"><i class="fas fa-exclamation-circle"></i><p>Failed to load articles</p></td></tr>`;
        message('Load failed', 'error');
    }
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

function formatDateTime(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    if (isNaN(date)) return 'N/A';
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' });
}

function getStatusBadge(status) {
    const badges = {
        'draft': '<span class="status-badge draft">Draft</span>',
        'published': '<span class="status-badge published">Published</span>',
        'archived': '<span class="status-badge archived">Archived</span>'
    };
    return badges[status] || status;
}

// Apply filters and search
function applyFilters() {
    filteredNews = allNews.filter((article) => {
        // search
        if (currentSearch) {
            const searchText = `${article.title || ''} ${article.author_name || ''}`.toLowerCase();
            if (!searchText.includes(currentSearch.toLowerCase())) return false;
        }
        // status
        if (currentStatus) {
            if (article.status !== currentStatus) return false;
        }
        return true;
    });

    renderNews();
    updateResultsCount();
    updateBulkActionsBar();
}

// Render table rows
function renderNews() {
    const tbody = document.getElementById('newsList');
    if (!tbody) return;

    if (filteredNews.length === 0) {
        tbody.innerHTML = `<tr><td colspan="9" class="empty-state"><i class="fas fa-box-open"></i><p>No articles found</p></td></tr>`;
        updateBulkActionsBar();
        return;
    }

    tbody.innerHTML = filteredNews.map((article) => {
        const imageUrl = article.featured_image ? (window.baseUrl ? window.baseUrl(`assets/public/images/news_imgs/${article.featured_image}`) : `/assets/public/images/news_imgs/${article.featured_image}`) : null;
        const created = formatDate(article.created_at);
        const published = article.published_at ? formatDateTime(article.published_at) : 'N/A';
        const title = escapeHtml(article.title || 'Untitled');
        const author = escapeHtml(article.author_name || 'Unknown');
        const shortTitle = title.length > 50 ? `${title.substring(0, 50)}…` : title;
        const isSelected = selectedNews.has(article.news_id);
        const statusBadge = getStatusBadge(article.status);

        return `
            <tr>
                <td><input type="checkbox" class="news-checkbox" ${isSelected ? 'checked' : ''} onchange="toggleNewsSelection(${article.news_id}, this.checked)"></td>
                <td>
                    <div class="news-thumb">
                        ${imageUrl ? `<img src="${imageUrl}" alt="${title}">` : `<div class="news-avatar"><i class="fas fa-newspaper"></i></div>`}
                    </div>
                </td>
                <td>
                    <div class="news-title" title="${title}">${shortTitle}</div>
                </td>
                <td>${author}</td>
                <td>${statusBadge}</td>
                <td><span class="count-badge"><i class="fas fa-eye"></i>${article.views || 0}</span></td>
                <td>${published}</td>
                <td>${created}</td>
                <td>
                    <div class="action-buttons">
                        <a href="${window.baseUrl ? window.baseUrl(`view/addNews?id=${article.news_id}`) : `/view/addNews?id=${article.news_id}`}" class="action-btn edit" title="Edit"><i class="fas fa-pen"></i></a>
                        <button class="action-btn delete" title="Delete" onclick="deleteNews(${article.news_id})"><i class="fas fa-trash"></i></button>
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
        el.textContent = `Showing ${filteredNews.length} article${filteredNews.length !== 1 ? 's' : ''} found`;
    }
}

function updateBulkActionsBar() {
    const bar = document.getElementById('bulkActionsBar');
    const countEl = document.getElementById('selectedCount');
    if (!bar || !countEl) return;
    const count = selectedNews.size;
    if (count > 0) {
        bar.style.display = 'flex';
        countEl.textContent = count;
    } else {
        bar.style.display = 'none';
    }
}

// Event listeners for search/filter
function setupEventListeners() {
    const searchInput = document.getElementById('newsSearch');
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

    const statusFilter = document.getElementById('newsStatusFilter');
    if (statusFilter && !statusFilter.dataset.listenerAdded) {
        statusFilter.addEventListener('change', (e) => {
            currentStatus = e.target.value;
            applyFilters();
        });
        statusFilter.dataset.listenerAdded = 'true';
    }

    const selectAll = document.getElementById('selectAllNews');
    if (selectAll && !selectAll.dataset.listenerAdded) {
        selectAll.addEventListener('change', (e) => {
            document.querySelectorAll('.news-checkbox').forEach(cb => {
                cb.checked = e.target.checked;
                const id = parseInt(cb.getAttribute('onchange').match(/\d+/)[0], 10);
                if (e.target.checked) selectedNews.add(id);
                else selectedNews.delete(id);
            });
            updateBulkActionsBar();
        });
        selectAll.dataset.listenerAdded = 'true';
    }
}

// Selection helpers
function toggleNewsSelection(id, checked) {
    if (checked) selectedNews.add(id);
    else selectedNews.delete(id);

    const selectAll = document.getElementById('selectAllNews');
    if (selectAll) {
        const allChecked = filteredNews.every(a => selectedNews.has(a.news_id));
        selectAll.checked = allChecked;
    }
    updateBulkActionsBar();
}

function clearNewsSelection() {
    selectedNews.clear();
    document.querySelectorAll('.news-checkbox').forEach(cb => cb.checked = false);
    const selectAll = document.getElementById('selectAllNews');
    if (selectAll) selectAll.checked = false;
    updateBulkActionsBar();
}

async function bulkDeleteNews() {
    if (selectedNews.size === 0) {
        message('No articles selected', 'warning');
        return;
    }
    if (!confirm(`Delete ${selectedNews.size} article(s)?`)) return;
    try {
        const deletes = Array.from(selectedNews).map(id => deleteNewsApi(id));
        await Promise.all(deletes);
        message('Selected articles deleted', 'success');
        selectedNews.clear();
        loadNewsList();
    } catch (e) {
        message('Error deleting selected articles', 'error');
    }
}

// Global delete function
window.deleteNews = async (id) => {
    if (!confirm('Are you sure you want to delete this article?')) return;
    try {
        const res = await deleteNewsApi(id);
        if (res.success) {
            message(res.msg || 'Article deleted successfully', 'success');
            loadNewsList();
        } else {
            message(res.msg || 'Failed to delete article', 'error');
        }
    } catch (e) {
        message('Error deleting article', 'error');
    }
};

// Make functions globally available
window.loadNewsList = loadNewsList;
window.clearNewsSelection = clearNewsSelection;
window.bulkDeleteNews = bulkDeleteNews;
window.toggleNewsSelection = toggleNewsSelection;

