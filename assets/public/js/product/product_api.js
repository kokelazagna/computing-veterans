import { ajaxPost, ajaxGet } from "../helper";

export const getAllProductsApi = async () => {
    try {
        return await ajaxGet('/product/list');
    } catch (error) {
        console.error('Error in getAllProductsApi:', error);
        throw error;
    }   
};

export const getProductsPaginatedApi = async (page = 1, perPage = 24, filters = {}) => {
    try {
        const params = new URLSearchParams({
            page: page.toString(),
            per_page: perPage.toString()
        });
        
        if (filters.category_id) params.append('category_id', filters.category_id);
        if (filters.brand) params.append('brand', filters.brand);
        if (filters.search) params.append('search', filters.search);
        if (filters.in_stock) params.append('in_stock', '1');
        if (filters.new_arrivals) params.append('new_arrivals', '1');
        
        return await ajaxGet(`/product/list?${params.toString()}`);
    } catch (error) {
        console.error('Error in getProductsPaginatedApi:', error);
        throw error;
    }
};

export const deleteProductApi = async (productId) => {
    try {
        return await ajaxPost('/product/delete', { id: productId });
    } catch (error) {
        console.error('Error in deleteProductApi:', error);
        throw error;
    }
}

export const saveProductApi = async (formData) => {
    try {
        const url = formData.get('id') ? '/product/update' : '/product/add';
        const fullUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl(url) : url;
        return await fetch(fullUrl, {
            method: 'POST',
            body: formData  // Multipart auto-detected
        }).then(r => r.json());
    } catch (error) {
        console.error('Error in saveProductApi:', error);
        throw error;
    }
}

export const getProductByIdApi = async (productId) => {
    try {
        return await ajaxGet(`/product/get?id=${productId}`);
    } catch (error) {
        console.error('Error in getProductByIdApi:', error);
        throw error;
    }
}

// Deprecated: Use category/category_api.js getAllCategoriesApi instead
export const getAllCategoriesApi = async () => {
    try {
        // Redirect to category API endpoint
        const categoryApi = await import('../category/category_api.js');
        return await categoryApi.getAllCategoriesApi();
    } catch (error) {
        console.error('Error in getAllCategoriesApi:', error);
        throw error;
    }
}

