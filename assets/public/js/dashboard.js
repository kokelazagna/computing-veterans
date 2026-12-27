import { getAllServicesApi } from './service/service_api.js';
import { getAllProductsApi, getAllCategoriesApi } from './product/product_api.js';
import { getAllNewsApi } from './news/news_api.js';

document.addEventListener('DOMContentLoaded', async () => {
    // Only run on dashboard
    const pageTitle = document.getElementById('page-title');
    if (!pageTitle || pageTitle.textContent.trim() !== 'Dashboard') return;

    const serviceEl = document.querySelector('[data-kpi="services"]');
    const productEl = document.querySelector('[data-kpi="products"]');
    const categoryEl = document.querySelector('[data-kpi="categories"]');
    const newsEl = document.querySelector('[data-kpi="news"]');

    if (!serviceEl || !productEl || !categoryEl) return;

    const serviceValueEl = serviceEl.querySelector('.kpi-value');
    const productValueEl = productEl.querySelector('.kpi-value');
    const categoryValueEl = categoryEl.querySelector('.kpi-value');
    const newsValueEl = newsEl?.querySelector('.kpi-value');

    const setValue = (el, value) => {
        if (!el) return;
        el.textContent = typeof value === 'number' ? value.toLocaleString() : '0';
    };

    try {
        const promises = [
            getAllServicesApi(),
            getAllProductsApi(),
            getAllCategoriesApi(),
        ];
        
        if (newsEl) {
            promises.push(getAllNewsApi('published'));
        }

        const results = await Promise.all(promises);
        const [servicesRes, productsRes, categoriesRes, newsRes] = results;

        const servicesCount = Array.isArray(servicesRes?.data) ? servicesRes.data.length : 0;
        const productsCount = Array.isArray(productsRes?.data) ? productsRes.data.length : 0;
        const categoriesCount = Array.isArray(categoriesRes?.data) ? categoriesRes.data.length : 0;
        const newsCount = newsRes && Array.isArray(newsRes?.data) ? newsRes.data.length : 0;

        setValue(serviceValueEl, servicesCount);
        setValue(productValueEl, productsCount);
        setValue(categoryValueEl, categoriesCount);
        if (newsValueEl) setValue(newsValueEl, newsCount);
    } catch (e) {
        // Fallback to 0 on error
        setValue(serviceValueEl, 0);
        setValue(productValueEl, 0);
        setValue(categoryValueEl, 0);
        if (newsValueEl) setValue(newsValueEl, 0);
    }
});


