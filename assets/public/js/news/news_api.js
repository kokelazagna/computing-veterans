import { ajaxPost, ajaxGet } from "../helper.js"

export const getAllNewsApi = async (status = null) => {
    try {
        const url = status ? `/news/list?status=${status}` : '/news/list';
        return await ajaxGet(url);
    } catch (error) {
        console.error('Error in getAllNewsApi:', error);
        throw error;
    }   
}

export const deleteNewsApi = async (newsId) => {
    try {
        return await ajaxPost('/news/delete', { news_id: newsId });
    } catch (error) {
        console.error('Error in deleteNewsApi:', error);
        throw error;
    }
}

export const saveNewsApi = async (formData) => {
    try {
        const url = formData.get('news_id') ? '/news/update' : '/news/add';
        const fullUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl(url) : url;
        return await fetch(fullUrl, {
            method: 'POST',
            body: formData
        }).then(r => r.json());
    } catch (error) {
        console.error('Error in saveNewsApi:', error);
        throw error;
    }
}

export const getNewsByIdApi = async (newsId) => {
    try {
        return await ajaxGet(`/news/get?id=${newsId}`);
    } catch (error) {
        console.error('Error in getNewsByIdApi:', error);
        throw error;
    }
}

export const getNewsBySlugApi = async (slug) => {
    try {
        return await ajaxGet(`/news/getBySlug?slug=${slug}`);
    } catch (error) {
        console.error('Error in getNewsBySlugApi:', error);
        throw error;
    }
}

export const getRelatedNewsApi = async (newsId, categoryId, limit = 5) => {
    try {
        return await ajaxGet(`/news/related?news_id=${newsId}&category_id=${categoryId}&limit=${limit}`);
    } catch (error) {
        console.error('Error in getRelatedNewsApi:', error);
        throw error;
    }
}

