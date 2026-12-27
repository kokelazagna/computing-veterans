import { ajaxPost, ajaxGet } from "../helper"

export const getAllCategoriesApi = async () => {
    try {
        return await ajaxGet('/category/list');
    } catch (error) {
        console.error('Error in getAllCategoriesApi:', error);
        throw error;
    }   
}

export const deleteCategoryApi = async (categoryId) => {
    try {
        return await ajaxPost('/category/delete', { id: categoryId });
    } catch (error) {
        console.error('Error in deleteCategoryApi:', error);
        throw error;
    }
}

export const saveCategoryApi = async (data) => {
    try {
        const url = data.id ? '/category/update' : '/category/add';
        return await ajaxPost(url, data);
    } catch (error) {
        console.error('Error in saveCategoryApi:', error);
        throw error;
    }
}

export const getCategoryByIdApi = async (categoryId) => {
    try {
        return await ajaxGet(`/category/get?id=${categoryId}`);
    } catch (error) {
        console.error('Error in getCategoryByIdApi:', error);
        throw error;
    }
}

