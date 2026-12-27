import { getAllNewsApi, getNewsByIdApi } from './news_api.js';
import { getAllNewsCategoriesApi } from './news_category_api.js';

let allArticles = [];
let allCategories = [];
let filteredArticles = [];
let categoryArticles = []; // Articles in the selected category
let otherArticles = []; // Articles not in the selected category
let displayedCount = 12; // Number of articles to show initially
const articlesPerPage = 12;
let currentCategory = 'all';
let currentSearch = '';
let currentDateFilter = 'all';

// Get URL parameters
function getUrlParameter(name) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(name);
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Read category from URL parameter
    const categoryFromUrl = getUrlParameter('category');
    if (categoryFromUrl) {
        currentCategory = categoryFromUrl;
    }
    
    // Read search from URL parameter
    const searchFromUrl = getUrlParameter('search');
    if (searchFromUrl) {
        currentSearch = searchFromUrl;
        const searchInput = document.getElementById('newsSearchInput');
        if (searchInput) {
            searchInput.value = searchFromUrl;
        }
    }
    
    loadCategories();
    loadNewsArticles();
    setupEventListeners();
});

function setupEventListeners() {
    // Search functionality
    const searchInput = document.getElementById('newsSearchInput');
    const searchBtn = document.getElementById('newsSearchBtn');
    const searchSuggestions = document.getElementById('searchSuggestions');
    
    if (searchInput) {
        let searchTimeout;
        
        // Handle input for autocomplete suggestions
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.trim();
            clearTimeout(searchTimeout);
            
            if (searchTerm.length > 0) {
                searchTimeout = setTimeout(() => {
                    showSearchSuggestions(searchTerm);
                }, 300);
            } else {
                hideSearchSuggestions();
            }
        });
        
        // Handle focus to show suggestions if there's text
        searchInput.addEventListener('focus', function() {
            const searchTerm = this.value.trim();
            if (searchTerm.length > 0) {
                showSearchSuggestions(searchTerm);
            }
        });
        
        // Hide suggestions when clicking outside
        document.addEventListener('click', function(e) {
            const searchBox = searchInput.closest('.search-box');
            if (searchBox && !searchBox.contains(e.target)) {
                hideSearchSuggestions();
            }
        });
    }
    
    if (searchBtn) {
        searchBtn.addEventListener('click', function() {
            currentSearch = searchInput.value.trim();
            hideSearchSuggestions();
            applyFilters();
        });
    }
    
    // Handle Enter key in search input
    if (searchInput) {
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                currentSearch = this.value.trim();
                hideSearchSuggestions();
                applyFilters();
            }
        });
    }

    // Date filter
    const dateFilter = document.getElementById('date-filter');
    if (dateFilter) {
        dateFilter.addEventListener('change', function() {
            currentDateFilter = this.value;
            applyFilters();
        });
    }

    // Category links
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('category-link')) {
            e.preventDefault();
            document.querySelectorAll('.category-link').forEach(link => {
                link.classList.remove('active');
            });
            e.target.classList.add('active');
            currentCategory = e.target.dataset.category;
            applyFilters();
        }
    });

    // Load more button
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', loadMoreArticles);
    }
}

function showSearchSuggestions(searchTerm) {
    const searchSuggestions = document.getElementById('searchSuggestions');
    const searchSuggestionsList = document.getElementById('searchSuggestionsList');
    
    if (!searchSuggestions || !searchSuggestionsList) return;
    
    // Search through all articles
    const matchingArticles = allArticles.filter(article => {
        const searchText = `${article.title || ''} ${article.excerpt || ''} ${article.content || ''}`.toLowerCase();
        return searchText.includes(searchTerm.toLowerCase());
    }).slice(0, 10); // Limit to 10 results
    
    if (matchingArticles.length > 0) {
        const suggestionsHTML = matchingArticles.map(article => {
            const imageUrl = article.featured_image 
                ? (window.baseUrl ? window.baseUrl(`assets/public/images/news_imgs/${article.featured_image}`) : `/assets/public/images/news_imgs/${article.featured_image}`)
                : 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=100&h=100&fit=crop';
            
            const baseUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl : (path) => '/' + path;
            const articleUrl = article.slug 
                ? baseUrl(`news/${article.slug}`) 
                : baseUrl(`news/article/${article.news_id}`);
            
            return `
                <a href="${articleUrl}" class="search-suggestion-item">
                    <div class="search-suggestion-image">
                        <img src="${imageUrl}" alt="${escapeHtml(article.title)}" onerror="this.src='https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=100&h=100&fit=crop'">
                    </div>
                    <div class="search-suggestion-title">
                        ${escapeHtml(article.title)}
                    </div>
                </a>
            `;
        }).join('');
        
        searchSuggestionsList.innerHTML = suggestionsHTML;
        searchSuggestions.style.display = 'block';
    } else {
        searchSuggestions.style.display = 'none';
    }
}

function hideSearchSuggestions() {
    const searchSuggestions = document.getElementById('searchSuggestions');
    if (searchSuggestions) {
        searchSuggestions.style.display = 'none';
    }
}

async function loadCategories() {
    try {
        const res = await getAllNewsCategoriesApi();
        if (res.success && res.data) {
            allCategories = res.data;
            renderCategories();
            
            // If articles are already loaded and we have a category filter, re-apply filters
            // to update the category name in the header
            if (allArticles.length > 0 && currentCategory !== 'all') {
                applyFilters();
            }
        }
    } catch (error) {
        console.error('Error loading categories:', error);
    }
}

function renderCategories() {
    const categoriesList = document.getElementById('categoriesList');
    if (!categoriesList) return;

    // Filter categories to only show those with articles (news_count > 0)
    const categoriesWithArticles = allCategories.filter(cat => {
        const newsCount = parseInt(cat.news_count || 0);
        return newsCount > 0;
    });

    const categoriesHTML = categoriesWithArticles.map(cat => `
        <li>
            <a href="#" class="category-link" data-category="${cat.id}">
                ${escapeHtml(cat.name)}
            </a>
        </li>
    `).join('');

    // Get the "All News" link (first child)
    const allNewsLink = categoriesList.querySelector('[data-category="all"]');
    const allNewsHTML = allNewsLink ? allNewsLink.outerHTML : '';
    
    categoriesList.innerHTML = allNewsHTML + categoriesHTML;
    
    // Set active category based on currentCategory
    document.querySelectorAll('.category-link').forEach(link => {
        link.classList.remove('active');
        if (link.dataset.category === currentCategory) {
            link.classList.add('active');
        }
    });
}

async function loadNewsArticles() {
    const spinner = document.getElementById('loadingSpinner');
    const noResults = document.getElementById('noResults');
    const articlesGrid = document.getElementById('articlesGrid');
    
    if (window.showPageLoader) {
        window.showPageLoader('Loading articles...');
    }
    if (spinner) spinner.style.display = 'block';
    if (noResults) noResults.style.display = 'none';
    if (articlesGrid) articlesGrid.innerHTML = '';

    try {
        // First try only published
        let res = await getAllNewsApi('published');

        // If published is empty, fall back to all (helps when prod data lacks status)
        if (res.success && (!res.data || res.data.length === 0)) {
            res = await getAllNewsApi(); // no status filter
        }
        
        if (window.hidePageLoader) {
            window.hidePageLoader();
        }
        if (spinner) spinner.style.display = 'none';
        
        if (res.success && res.data && res.data.length > 0) {
            allArticles = res.data;
            filteredArticles = [...allArticles];
            displayedCount = articlesPerPage;
            applyFilters();
        } else {
            if (noResults) noResults.style.display = 'block';
        }
    } catch (error) {
        console.error('Error loading news:', error);
        if (window.hidePageLoader) {
            window.hidePageLoader();
        }
        if (spinner) spinner.style.display = 'none';
        if (noResults) noResults.style.display = 'block';
    }
}

function applyFilters() {
    // First, apply search and date filters
    let filtered = allArticles.filter(article => {
        // Search filter
        if (currentSearch) {
            const searchText = `${article.title || ''} ${article.excerpt || ''} ${article.content || ''}`.toLowerCase();
            if (!searchText.includes(currentSearch.toLowerCase())) {
                return false;
            }
        }

        // Date filter
        if (currentDateFilter !== 'all' && article.published_at) {
            const articleDate = new Date(article.published_at);
            const now = new Date();
            const diffTime = now - articleDate;
            const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));

            switch (currentDateFilter) {
                case 'today':
                    if (diffDays !== 0) return false;
                    break;
                case 'week':
                    if (diffDays > 7) return false;
                    break;
                case 'month':
                    if (diffDays > 30) return false;
                    break;
                case 'year':
                    if (diffDays > 365) return false;
                    break;
            }
        }

        return true;
    });

    // Then, handle category sorting/grouping
    if (currentCategory !== 'all') {
        // Separate articles into category articles and other articles
        categoryArticles = [];
        otherArticles = [];
        
        filtered.forEach(article => {
            // Check if article belongs to the selected category
            const articleCategoryId = article.category_id ? parseInt(article.category_id) : null;
            const selectedCategoryId = parseInt(currentCategory);
            
            if (articleCategoryId === selectedCategoryId) {
                categoryArticles.push(article);
            } else {
                otherArticles.push(article);
            }
        });
        
        // Don't combine - we'll render them separately in blocks
        filteredArticles = [...categoryArticles, ...otherArticles];
    } else {
        // If "all" is selected, just use the filtered results
        categoryArticles = [];
        otherArticles = [];
        filteredArticles = filtered;
    }

    displayedCount = articlesPerPage;
    renderArticles();
    updateLoadMoreButton();
}

function renderArticles() {
    const articlesGrid = document.getElementById('articlesGrid');
    const noResults = document.getElementById('noResults');
    const sectionHeader = document.querySelector('.section-header.news h2');
    
    if (!articlesGrid) return;

    // Check if we're filtering by category
    if (currentCategory !== 'all') {
        // Get category name
        const selectedCategory = allCategories.find(cat => parseInt(cat.id) === parseInt(currentCategory));
        const categoryName = selectedCategory ? selectedCategory.name : 'Category';
        
        // Update the main section header to show category name
        if (sectionHeader) {
            sectionHeader.textContent = categoryName;
        }
        
        let html = '';
        
        // Block 1: Category articles (no header, main header already shows category name)
        if (categoryArticles.length > 0) {
            html += `<div class="news-category-block">
                <div class="news-block-articles">
                    ${categoryArticles.map(article => renderArticleCard(article)).join('')}
                </div>
            </div>`;
        }
        
        // Block 2: Other News
        if (otherArticles.length > 0) {
            html += `<div class="news-category-block">
                <div class="news-block-header">
                    <h2>Other News</h2>
                </div>
                <div class="news-block-articles">
                    ${otherArticles.map(article => renderArticleCard(article)).join('')}
                </div>
            </div>`;
        }
        
        articlesGrid.innerHTML = html;
        
        if (categoryArticles.length === 0 && otherArticles.length === 0) {
            if (noResults) noResults.style.display = 'block';
        } else {
            if (noResults) noResults.style.display = 'none';
        }
    } else {
        // Normal rendering when "all" is selected - single grid, no blocks
        // Reset section header to "All News"
        if (sectionHeader) {
            sectionHeader.textContent = 'All News';
        }
        
        const articlesToShow = filteredArticles.slice(0, displayedCount);
        
        if (articlesToShow.length === 0) {
            articlesGrid.innerHTML = '';
            if (noResults) noResults.style.display = 'block';
            return;
        }

        if (noResults) noResults.style.display = 'none';

        articlesGrid.innerHTML = articlesToShow.map(article => renderArticleCard(article)).join('');
    }
}

function renderArticleCard(article) {
    const imageUrl = article.featured_image 
        ? (window.baseUrl ? window.baseUrl(`assets/public/images/news_imgs/${article.featured_image}`) : `/assets/public/images/news_imgs/${article.featured_image}`)
        : 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=600&h=400&fit=crop';

    const publishedDate = article.published_at 
        ? formatDate(article.published_at)
        : '';

    const articleSlug = article.slug ? `'${article.slug}'` : null;
    const onClickHandler = articleSlug 
        ? `showArticleDetail(${article.news_id}, ${articleSlug})`
        : `showArticleDetail(${article.news_id})`;

    return `
        <article class="news-card" onclick="${onClickHandler}">
            <img src="${imageUrl}" alt="${escapeHtml(article.title)}" onerror="this.src='https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=600&h=400&fit=crop'">
            <h3>${escapeHtml(article.title)}</h3>
            <div class="news-meta">${publishedDate}</div>
            <p class="news-excerpt">${escapeHtml(article.excerpt || article.content.substring(0, 100) + '...')}</p>
        </article>
    `;
}

function updateLoadMoreButton() {
    const loadMoreContainer = document.getElementById('loadMoreContainer');
    
    if (loadMoreContainer) {
        // When filtering by category, show all articles (no pagination needed)
        if (currentCategory !== 'all') {
            loadMoreContainer.style.display = 'none';
        } else {
            // When showing "all", use pagination
            const remainingArticles = Math.max(0, filteredArticles.length - displayedCount);
            if (remainingArticles > 0) {
                loadMoreContainer.style.display = 'block';
            } else {
                loadMoreContainer.style.display = 'none';
            }
        }
    }
}

function loadMoreArticles() {
    displayedCount += articlesPerPage;
    renderArticles();
    updateLoadMoreButton();
}

async function showArticleDetail(articleId, slug = null) {
    const baseUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl : (path) => '/' + path;
    
    // If slug is provided, use it directly
    if (slug) {
        // Remove quotes if present (from string literal)
        const cleanSlug = slug.toString().replace(/^['"]|['"]$/g, '');
        window.location.href = baseUrl(`news/${cleanSlug}`);
        return;
    }
    
    // Otherwise, get the article to find the slug
    try {
        const res = await getNewsByIdApi(articleId);
        if (res.success && res.data && res.data.slug) {
            window.location.href = baseUrl(`news/${res.data.slug}`);
        } else {
            // Fallback to article ID if slug not available
            window.location.href = baseUrl(`news/article/${articleId}`);
        }
    } catch (error) {
        console.error('Error loading article:', error);
        // Fallback to article ID
        window.location.href = baseUrl(`news/article/${articleId}`);
    }
}

// Make showArticleDetail globally available
window.showArticleDetail = showArticleDetail;

function formatDate(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    if (isNaN(date)) return 'N/A';
    
    const now = new Date();
    const diffTime = now - date;
    const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));

    if (diffDays === 0) return 'Today';
    if (diffDays === 1) return 'Yesterday';
    if (diffDays < 7) return `${diffDays} days ago`;
    if (diffDays < 30) return `${Math.floor(diffDays / 7)} weeks ago`;
    if (diffDays < 365) return `${Math.floor(diffDays / 30)} months ago`;
    return `${Math.floor(diffDays / 365)} years ago`;
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function decodeHtmlEntities(text) {
    if (!text) return '';
    
    // Create a temporary textarea element to decode HTML entities
    const textarea = document.createElement('textarea');
    textarea.innerHTML = text;
    let decoded = textarea.value;
    
    // Handle multiple levels of encoding (double/triple encoding)
    let decodeCount = 0;
    const maxDecodes = 5;
    
    while ((decoded.includes('&lt;') || decoded.includes('&gt;') || decoded.includes('&amp;')) && decodeCount < maxDecodes) {
        const tempTextarea = document.createElement('textarea');
        tempTextarea.innerHTML = decoded;
        decoded = tempTextarea.value;
        decodeCount++;
    }
    
    return decoded;
}
