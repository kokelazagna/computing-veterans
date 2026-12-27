import { ajaxPost, ajaxGet } from "../helper"

export const getAllNewsCategoriesApi = async () => {
    try {
        return await ajaxGet('/newsCategory/list');
    } catch (error) {
        console.error('Error in getAllNewsCategoriesApi:', error);
        throw error;
    }   
}

export const getNewsCategoryByIdApi = async (categoryId) => {
    try {
        return await ajaxGet(`/newsCategory/get?id=${categoryId}`);
    } catch (error) {
        console.error('Error in getNewsCategoryByIdApi:', error);
        throw error;
    }
}

export const saveNewsCategoryApi = async (data) => {
    try {
        const url = data.id ? '/newsCategory/update' : '/newsCategory/add';
        return await ajaxPost(url, data);
    } catch (error) {
        console.error('Error in saveNewsCategoryApi:', error);
        throw error;
    }
}

export const deleteNewsCategoryApi = async (categoryId) => {
    try {
        return await ajaxPost('/newsCategory/delete', { id: categoryId });
    } catch (error) {
        console.error('Error in deleteNewsCategoryApi:', error);
        throw error;
    }
}

