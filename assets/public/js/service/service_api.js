import { ajaxPost, ajaxGet } from "../helper"

export const getAllServicesApi = async () => {
    try {
        return await ajaxGet('/service/list');  // ?url=service/list
    } catch (error) {
        console.error('Error in getAllServicesApi:', error);
        throw error;
    }   
}

export const deleteServiceApi = async (serviceId) => {
    try {
        return await ajaxPost('/service/delete', { service_id: serviceId });
    } catch (error) {
        console.error('Error in deleteServiceApi:', error);
        throw error;
    }
}

export const saveServiceApi = async (formData) => {
    try {
        const url = formData.get('service_id') ? '/service/update' : '/service/add';
        const fullUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl(url) : url;
        return await fetch(fullUrl, {
            method: 'POST',
            body: formData  // Multipart auto-detected
        }).then(r => r.json());
    } catch (error) {
        console.error('Error in saveServiceApi:', error);
        throw error;
    }
}

// Fetch a single service by ID (used when editing)
export const getServiceByIdApi = async (serviceId) => {
    try {
        return await ajaxGet(`/service/get?id=${serviceId}`);
    } catch (error) {
        console.error('Error in getServiceByIdApi:', error);
        throw error;
    }
}