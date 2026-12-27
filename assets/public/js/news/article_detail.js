import { getNewsBySlugApi, getRelatedNewsApi, getAllNewsApi } from './news_api.js';
import { getAllNewsCategoriesApi } from './news_category_api.js';

let allArticles = [];

// Get slug or ID from URL
function getSlugFromUrl() {
    const url = window.location.pathname;
    let parts = url.split('/').filter(p => p); // Remove empty parts
    
    // Remove base path if present (e.g., 'cv')
    if (parts.length > 0 && parts[0].toLowerCase() === 'cv') {
        parts = parts.slice(1);
    }
    
    const newsIndex = parts.indexOf('news');
    if (newsIndex !== -1 && newsIndex < parts.length - 1) {
        const identifier = parts[newsIndex + 1];
        // If it's 'article', get the ID from next part
        if (identifier === 'article' && newsIndex + 2 < parts.length) {
            return parts[newsIndex + 2]; // Return ID
        }
        return identifier; // Return slug or ID
    }
    return null;
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    const slugOrId = getSlugFromUrl();
    if (!slugOrId) {
        showError('Invalid article URL');
        if (window.hidePageLoader) {
            window.hidePageLoader();
        }
        return;
    }
    
    if (window.showPageLoader) {
        window.showPageLoader('Loading article...');
    }
    
    Promise.all([
        loadAllArticles(),
        loadCategories(),
        loadArticleDetail(slugOrId)
    ]).then(() => {
        if (window.hidePageLoader) {
            window.hidePageLoader();
        }
        setupSearchFunctionality();
    }).catch(() => {
        if (window.hidePageLoader) {
            window.hidePageLoader();
        }
    });
});

async function loadAllArticles() {
    try {
        const res = await getAllNewsApi('published');
        if (res.success && res.data) {
            allArticles = res.data;
        }
    } catch (error) {
        console.error('Error loading articles:', error);
    }
}

async function loadCategories() {
    try {
        const res = await getAllNewsCategoriesApi();
        if (res.success && res.data) {
            renderCategories(res.data);
        }
    } catch (error) {
        console.error('Error loading categories:', error);
    }
}

function renderCategories(categories) {
    const categoriesList = document.getElementById('categoriesList');
    if (!categoriesList) return;
    
    // Filter categories to only show those with articles (news_count > 0)
    const categoriesWithArticles = categories.filter(category => {
        const newsCount = parseInt(category.news_count || 0);
        return newsCount > 0;
    });
    
    const categoriesHTML = categoriesWithArticles.map(category => {
        return `
            <li>
                <a href="${window.baseUrl ? window.baseUrl(`view/news?category=${category.id}`) : `/view/news?category=${category.id}`}" class="category-link" data-category="${category.id}">
                    ${escapeHtml(category.name)}
                </a>
            </li>
        `;
    }).join('');
    
    const allNewsUrl = window.baseUrl ? window.baseUrl('view/news') : '/view/news';
    categoriesList.innerHTML = `<li><a href="${allNewsUrl}" class="category-link" data-category="all">All News</a></li>` + categoriesHTML;
}

async function loadArticleDetail(slugOrId) {
    const loadingSpinner = document.getElementById('articleLoadingSpinner');
    const articleBody = document.getElementById('articleDetailBody');
    const articleError = document.getElementById('articleError');
    
    if (loadingSpinner) loadingSpinner.style.display = 'flex';
    if (articleBody) articleBody.style.display = 'none';
    if (articleError) articleError.style.display = 'none';
    
    try {
        // Try as slug first
        let res = await getNewsBySlugApi(slugOrId);
        console.log(res);
        
        // If not found and it's numeric, try as ID
        if ((!res.success || !res.data) && /^\d+$/.test(slugOrId)) {
            const { getNewsByIdApi } = await import('./news_api.js');
            res = await getNewsByIdApi(slugOrId);
        }
        
        if (res.success && res.data) {
            const article = res.data;
            renderArticleDetail(article);
            
            // Load related articles (or other articles if no category)
            loadRelatedArticles(article.news_id, article.category_id || null);
            if (window.hidePageLoader) {
                window.hidePageLoader();
            }
        } else {
            showError('Article not found');
            if (window.hidePageLoader) {
                window.hidePageLoader();
            }
        }
    } catch (error) {
        console.error('Error loading article:', error);
        showError('Failed to load article. Please try again.');
        if (window.hidePageLoader) {
            window.hidePageLoader();
        }
    } finally {
        if (loadingSpinner) loadingSpinner.style.display = 'none';
    }
}

function renderArticleDetail(article) {
    const articleBody = document.getElementById('articleDetailBody');
    if (!articleBody) return;
    
    const imageUrl = article.featured_image 
        ? (window.baseUrl ? window.baseUrl(`assets/public/images/news_imgs/${article.featured_image}`) : `/assets/public/images/news_imgs/${article.featured_image}`)
        : 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=1200&h=600&fit=crop';
    
    const publishedDate = article.published_at 
        ? new Date(article.published_at).toLocaleDateString('en-US', { 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        })
        : '';
    
// Decode HTML entities in content
let decodedContent = decodeHtmlEntities(article.content || '');

// Fix image paths - remove /CV/ or /cv/ prefix from production
decodedContent = decodedContent.replace(/src="\/[Cc][Vv]\//g, 'src="/');
    
    // Update page title
    document.title = `${escapeHtml(article.title)} - Computing Veterans`;
    
    articleBody.innerHTML = `
        <div class="article-detail-body">
            <header class="article-detail-header">
                <h1 class="article-detail-title">${escapeHtml(article.title)}</h1>
                <div class="article-detail-meta">
                    <span><i class="fa-solid fa-user"></i> ${escapeHtml(article.author_name || 'Admin')}</span>
                    <span><i class="fa-solid fa-calendar"></i> ${publishedDate}</span>
                    <span><i class="fa-solid fa-eye"></i> ${article.views || 0} views</span>
                </div>
            </header>
            <div class="article-detail-content-body">
                ${decodedContent}
            </div>
        </div>
    `;
    
    articleBody.style.display = 'block';
}

async function loadRelatedArticles(newsId, categoryId) {
    const relatedLoading = document.getElementById('relatedArticlesLoading');
    const relatedList = document.getElementById('relatedArticlesList');
    const noRelated = document.getElementById('noRelatedArticles');
    const sidebarTitle = document.querySelector('.related-articles-sidebar .sidebar-title');
    
    if (relatedLoading) relatedLoading.style.display = 'flex';
    if (relatedList) relatedList.innerHTML = '';
    if (noRelated) noRelated.style.display = 'none';
    
    try {
        // First, try to get related articles (same category) only if categoryId exists
        let hasRelated = false;
        if (categoryId) {
            const res = await getRelatedNewsApi(newsId, categoryId, 5);
            
            if (res.success && res.data && res.data.length > 0) {
                // We have related articles
                hasRelated = true;
                if (sidebarTitle) sidebarTitle.textContent = 'Other Articles';
                renderRelatedArticles(res.data);
            }
        }
        
        // If no related articles found, show other articles
        if (!hasRelated) {
            // Wait for allArticles to be loaded if not ready yet
            if (allArticles.length === 0) {
                await loadAllArticles();
            }
            
            // Filter out current article and get other articles (limit 3)
            const otherArticles = allArticles
                .filter(article => article.news_id != newsId && article.status === 'published')
                .slice(0, 3);
            
            if (otherArticles.length > 0) {
                // Update sidebar title to "Other Articles"
                if (sidebarTitle) sidebarTitle.textContent = 'Other Articles';
                renderRelatedArticles(otherArticles);
            } else {
                // No articles at all
                if (noRelated) noRelated.style.display = 'block';
            }
        }
    } catch (error) {
        console.error('Error loading related articles:', error);
        // On error, try to show other articles as fallback
        try {
            if (allArticles.length === 0) {
                await loadAllArticles();
            }
            const otherArticles = allArticles
                .filter(article => article.news_id != newsId && article.status === 'published')
                .slice(0, 3);
            
            if (otherArticles.length > 0) {
                if (sidebarTitle) sidebarTitle.textContent = 'Other Articles';
                renderRelatedArticles(otherArticles);
            } else {
                if (noRelated) noRelated.style.display = 'block';
            }
        } catch (fallbackError) {
            console.error('Error loading other articles:', fallbackError);
            if (noRelated) noRelated.style.display = 'block';
        }
    } finally {
        if (relatedLoading) relatedLoading.style.display = 'none';
    }
}

function renderRelatedArticles(articles) {
    const relatedList = document.getElementById('relatedArticlesList');
    if (!relatedList) return;
    
    const baseUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl : (path) => '/' + path;
    
    const articlesHTML = articles.map(article => {
        const imageUrl = article.featured_image 
            ? (window.baseUrl ? window.baseUrl(`assets/public/images/news_imgs/${article.featured_image}`) : `/assets/public/images/news_imgs/${article.featured_image}`)
            : 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=400&h=300&fit=crop';
        
        const articleUrl = article.slug ? baseUrl(`news/${article.slug}`) : baseUrl(`news/article/${article.news_id}`);
        
        return `
            <a href="${articleUrl}" class="related-article-card">
                <div class="related-article-image">
                    <img src="${imageUrl}" alt="${escapeHtml(article.title)}" onerror="this.src='https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=400&h=300&fit=crop'">
                </div>
                <div class="related-article-info">
                    <h4 class="related-article-title">${escapeHtml(article.title)}</h4>
                    <div class="related-article-meta">
                        ${article.published_at ? formatDate(article.published_at) : ''}
                    </div>
                </div>
            </a>
        `;
    }).join('');
    
    relatedList.innerHTML = articlesHTML;
}

function showError(message) {
    const articleError = document.getElementById('articleError');
    const articleBody = document.getElementById('articleDetailBody');
    
    if (articleError) {
        articleError.innerHTML = `
            <i class="fas fa-exclamation-circle"></i>
            <p>${escapeHtml(message)}</p>
        `;
        articleError.style.display = 'block';
    }
    
    if (articleBody) articleBody.style.display = 'none';
}

function formatDate(dateString) {
    if (!dateString) return '';
    const date = new Date(dateString);
    if (isNaN(date)) return '';
    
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

function setupSearchFunctionality() {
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
            const searchTerm = searchInput.value.trim();
            if (searchTerm) {
                window.location.href = `/view/news?search=${encodeURIComponent(searchTerm)}`;
            }
        });
    }
    
    // Handle Enter key in search input
    if (searchInput) {
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim();
                if (searchTerm) {
                    window.location.href = `/view/news?search=${encodeURIComponent(searchTerm)}`;
                }
            }
        });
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
        const baseUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl : (path) => '/' + path;
        
        const suggestionsHTML = matchingArticles.map(article => {
            const imageUrl = article.featured_image 
                ? (window.baseUrl ? window.baseUrl(`assets/public/images/news_imgs/${article.featured_image}`) : `/assets/public/images/news_imgs/${article.featured_image}`)
                : 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=100&h=100&fit=crop';
            
            const articleUrl = article.slug ? baseUrl(`news/${article.slug}`) : baseUrl(`news/article/${article.news_id}`);
            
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

