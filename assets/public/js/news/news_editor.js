import { message, showButtonSpinner, hideButtonSpinner } from '../helper';
import { saveNewsApi, getNewsByIdApi } from './news_api.js';
import { getAllNewsCategoriesApi } from './news_category_api.js';

let editor = null;

// Custom Upload Adapter for CKEditor content images
class NewsUploadAdapter {
    constructor(loader) {
        this.loader = loader;
    }

    upload() {
        return this.loader.file.then(file => new Promise((resolve, reject) => {
            const data = new FormData();
            data.append('upload', file);

            const uploadUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl('/news/upload-image') : '/news/upload-image';
            fetch(uploadUrl, {
                method: 'POST',
                body: data
            })
            .then(response => response.json())
            .then(result => {
                if (result.uploaded && result.url) {
                    resolve({
                        default: result.url
                    });
                } else if (result.error || result.msg) {
                    reject(result.msg || result.error || 'Upload failed');
                } else {
                    reject('Upload failed - no URL returned');
                }
            })
            .catch(error => {
                reject('Upload failed: ' + error.message);
            });
        }));
    }

    abort() {
        // Reject promise if upload is aborted
        return Promise.reject('Upload aborted');
    }
}

function MyCustomUploadAdapterPlugin(editor) {
    editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
        return new NewsUploadAdapter(loader);
    };
}

// Store content to load after editor is ready
let pendingContent = null;

// Initialize CKEditor
async function initializeEditor() {
    const contentDiv = document.getElementById('newsContent');
    if (!contentDiv) return;

    try {
        editor = await ClassicEditor.create(contentDiv, {
            extraPlugins: [MyCustomUploadAdapterPlugin],
            toolbar: {
                items: [
                    'heading', '|',
                    'bold', 'italic', 'underline', 'strikethrough', '|',
                    'link', 'blockQuote', 'codeBlock', '|',
                    'bulletedList', 'numberedList', 'todoList', '|',
                    'uploadImage', 'insertTable', 'mediaEmbed', '|',
                    'horizontalLine', '|',
                    'undo', 'redo', '|',
                    'sourceEditing'
                ]
            },
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                    { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
                ]
            },
            image: {
                toolbar: [
                    'imageTextAlternative',
                    'imageStyle:inline',
                    'imageStyle:block',
                    'imageStyle:side',
                    '|',
                    'toggleImageCaption',
                    'imageResize'
                ]
            },
            table: {
                contentToolbar: [
                    'tableColumn',
                    'tableRow',
                    'mergeTableCells'
                ]
            },
            mediaEmbed: {
                previewsInData: true
            }
        });
        
        // If there's pending content, set it now (with small delay to ensure editor is fully ready)
        if (pendingContent !== null && pendingContent !== '') {
            setTimeout(() => {
                if (editor && pendingContent) {
                    try {
                        editor.setData(pendingContent);
                        pendingContent = null;
                    } catch (e) {
                        console.error('Error setting editor data:', e);
                        message('Error loading content into editor', 'error');
                    }
                }
            }, 100);
        }
    } catch (error) {
        console.error('CKEditor initialization error:', error);
        message('Failed to initialize editor. Please refresh the page.', 'error');
    }
}

// Setup image upload for featured image
function setupImageUpload() {
    const imageInput = document.getElementById('featuredImage');
    const uploadArea = document.getElementById('imageUploadArea');
    const uploadContent = document.getElementById('uploadContent');
    const previewContainer = document.getElementById('imagePreview');

    if (!imageInput || !uploadArea) return;

    // File input change
    imageInput.addEventListener('change', handleImageSelect);

    // Drag and drop events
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
    event.currentTarget.style.background = '#fafafa';
}

function handleDrop(event) {
    event.preventDefault();
    event.stopPropagation();

    const uploadArea = event.currentTarget;
    uploadArea.style.borderColor = '#d0d0d0';
    uploadArea.style.background = '#fafafa';

    const files = event.dataTransfer.files;
    if (files.length > 0) {
        const file = files[0];
        if (file.type.startsWith('image/')) {
            const imageInput = document.getElementById('featuredImage');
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
            <button type="button" class="image-preview-remove" onclick="removeFeaturedImage()">
                <i data-lucide="x"></i>
            </button>
        `;
        previewContainer.classList.add('active');
        uploadArea.classList.add('has-image');

        if (typeof window.refreshIcons === 'function') {
            window.refreshIcons();
        }
    };
    reader.readAsDataURL(file);
}

function removeFeaturedImage() {
    const imageInput = document.getElementById('featuredImage');
    const uploadArea = document.getElementById('imageUploadArea');
    const uploadContent = document.getElementById('uploadContent');
    const previewContainer = document.getElementById('imagePreview');

    imageInput.value = '';
    uploadContent.style.display = 'flex';
    previewContainer.innerHTML = '';
    previewContainer.classList.remove('active');
    uploadArea.classList.remove('has-image');
}

window.removeFeaturedImage = removeFeaturedImage;

// Load existing article if editing
async function loadExistingNews() {
    const idInput = document.getElementById('news_id');
    const newsId = idInput?.value;
    if (!newsId) return;

    try {
        const res = await getNewsByIdApi(newsId);
        if (!res.success || !res.data) {
            message(res.msg || 'Failed to load article', 'error');
            return;
        }
        populateForm(res.data);
    } catch (e) {
        console.error('Error loading news:', e);
        message('Failed to load article', 'error');
    }
}

function populateForm(data) {
    // Basic fields
    document.getElementById('newsTitle').value = data.title || '';
    document.getElementById('newsAuthor').value = data.author_name || '';
    document.getElementById('newsStatus').value = data.status || 'draft';
    document.getElementById('existing_image').value = data.featured_image || '';
    
    // Category
    if (document.getElementById('newsCategory')) {
        document.getElementById('newsCategory').value = data.category_id || '';
    }

    // Featured image
    if (data.featured_image) {
        const uploadArea = document.getElementById('imageUploadArea');
        const uploadContent = document.getElementById('uploadContent');
        const previewContainer = document.getElementById('imagePreview');
        uploadContent.style.display = 'none';
        const imgSrc = (window.baseUrl ? window.baseUrl(`assets/public/images/news_imgs/${data.featured_image}`) : `/assets/public/images/news_imgs/${data.featured_image}`);
        previewContainer.innerHTML = `
            <img src="${imgSrc}" alt="Preview">
            <button type="button" class="image-preview-remove" onclick="removeFeaturedImage()">
                <i data-lucide="x"></i>
            </button>
        `;
        previewContainer.classList.add('active');
        uploadArea.classList.add('has-image');
        if (typeof window.refreshIcons === 'function') {
            window.refreshIcons();
        }
    }

    // Content - Handle properly whether editor is ready or not
    let content = data.content || '';
    
    // Decode HTML entities - handle both single and double escaping
    if (content && (content.includes('&lt;') || content.includes('&gt;') || content.includes('&amp;'))) {
        // Use textarea element for reliable HTML entity decoding
        const textarea = document.createElement('textarea');
        textarea.innerHTML = content;
        content = textarea.value;
        
        // Handle multiple levels of encoding (double/triple encoding)
        let decodeCount = 0;
        const maxDecodes = 5;
        
        while ((content.includes('&lt;') || content.includes('&gt;') || content.includes('&amp;')) && decodeCount < maxDecodes) {
            const tempTextarea = document.createElement('textarea');
            tempTextarea.innerHTML = content;
            content = tempTextarea.value;
            decodeCount++;
        }
    }
    
    // Set content in editor (editor.setData handles HTML properly)
    if (editor) {
        try {
            editor.setData(content);
        } catch (e) {
            console.error('Error setting data in editor:', e);
        }
    } else {
        // Editor not ready yet, store it for when it's ready
        pendingContent = content;
    }
}

// Handle form submission
async function handleFormSubmit(event) {
    event.preventDefault();

    const form = document.getElementById('newsForm');
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    if (!editor) {
        message('Editor not initialized. Please refresh the page.', 'error');
        return;
    }

    const formData = new FormData(form);
    const content = editor.getData();

    // Validate content is not empty
    const textContent = content.replace(/<[^>]*>/g, '').trim();
    if (textContent.length < 50) {
        message('Article content must be at least 50 characters', 'warning');
        return;
    }

    formData.append('content', content);

    // Show loading state
    const saveBtn = document.getElementById('saveBtn');
    const origText = saveBtn.innerHTML;
    showButtonSpinner(saveBtn, 'Saving...');

    try {
        const res = await saveNewsApi(formData);
        if (res.success) {
            message(res.msg || 'Article saved successfully!', 'success');
            setTimeout(() => {
                window.location.href = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl('view/manageNews') : '/view/manageNews';
            }, 1500);
        } else {
            message(res.msg || 'Failed to save article', 'error');
        }
    } catch (e) {
        console.error('Save error:', e);
        message('Error saving article. Please try again.', 'error');
    } finally {
        hideButtonSpinner(saveBtn, origText);
    }
}

// Load categories for dropdown
async function loadNewsCategories() {
    const categorySelect = document.getElementById('newsCategory');
    if (!categorySelect) return;
    
    try {
        const res = await getAllNewsCategoriesApi();
        if (res.success && res.data && Array.isArray(res.data)) {
            // Clear existing options except the first one
            categorySelect.innerHTML = '<option value="">Select a category (optional)</option>';
            
            // Add categories
            res.data.forEach(category => {
                const option = document.createElement('option');
                option.value = category.id;
                option.textContent = category.name;
                categorySelect.appendChild(option);
            });
        }
    } catch (e) {
        console.error('Error loading categories:', e);
    }
}

// Initialize on DOM load
document.addEventListener('DOMContentLoaded', async function() {
    if (document.getElementById('newsForm')) {
        setupImageUpload();
        
        // Load categories
        await loadNewsCategories();
        
        // Load existing article if editing (before initializing editor)
        // Store content to be set after editor is ready
        const idInput = document.getElementById('news_id');
        const newsId = idInput?.value;
        
        if (newsId) {
            try {
                const res = await getNewsByIdApi(newsId);
                
                if (res.success && res.data) {
                    // Store content for after editor initialization
                    const content = res.data.content || '';
                    
                    if (content) {
                        // Decode HTML entities - handle double-escaping
                        // Use textarea element for reliable HTML entity decoding
                        const textarea = document.createElement('textarea');
                        textarea.innerHTML = content;
                        let decodedContent = textarea.value;
                        
                        // Handle multiple levels of encoding (double/triple encoding)
                        let decodeCount = 0;
                        const maxDecodes = 5; // Prevent infinite loop
                        
                        while ((decodedContent.includes('&lt;') || decodedContent.includes('&gt;') || decodedContent.includes('&amp;')) && decodeCount < maxDecodes) {
                            const tempTextarea = document.createElement('textarea');
                            tempTextarea.innerHTML = decodedContent;
                            decodedContent = tempTextarea.value;
                            decodeCount++;
                        }
                        
                        pendingContent = decodedContent;
                    }
                    // Set other form fields immediately
                    document.getElementById('newsTitle').value = res.data.title || '';
                    document.getElementById('newsAuthor').value = res.data.author_name || '';
                    document.getElementById('newsStatus').value = res.data.status || 'draft';
                    document.getElementById('existing_image').value = res.data.featured_image || '';
                    
                    // Category
                    if (document.getElementById('newsCategory')) {
                        document.getElementById('newsCategory').value = res.data.category_id || '';
                    }
                    
                    // Handle featured image
                    if (res.data.featured_image) {
                        const uploadArea = document.getElementById('imageUploadArea');
                        const uploadContent = document.getElementById('uploadContent');
                        const previewContainer = document.getElementById('imagePreview');
                        uploadContent.style.display = 'none';
                        const imgSrc = (window.baseUrl ? window.baseUrl(`assets/public/images/news_imgs/${res.data.featured_image}`) : `/assets/public/images/news_imgs/${res.data.featured_image}`);
                        previewContainer.innerHTML = `
                            <img src="${imgSrc}" alt="Preview">
                            <button type="button" class="image-preview-remove" onclick="removeFeaturedImage()">
                                <i data-lucide="x"></i>
                            </button>
                        `;
                        previewContainer.classList.add('active');
                        uploadArea.classList.add('has-image');
                        if (typeof window.refreshIcons === 'function') {
                            window.refreshIcons();
                        }
                    }
                }
            } catch (e) {
                console.error('Error loading news:', e);
            }
        }
        
        // Now initialize editor (it will use pendingContent if set)
        await initializeEditor();

        // Setup form submission
        const form = document.getElementById('newsForm');
        form.addEventListener('submit', handleFormSubmit);
    }
});

