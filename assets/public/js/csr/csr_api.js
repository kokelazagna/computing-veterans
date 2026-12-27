import { ajaxPost, ajaxGet } from "../helper"

// Programs API
export const getAllProgramsApi = async () => {
    try {
        return await ajaxGet('/csr/programs/list');
    } catch (error) {
        console.error('Error in getAllProgramsApi:', error);
        throw error;
    }   
}

export const deleteProgramApi = async (programId) => {
    try {
        return await ajaxPost('/csr/programs/delete', { id: programId });
    } catch (error) {
        console.error('Error in deleteProgramApi:', error);
        throw error;
    }
}

export const saveProgramApi = async (formData) => {
    try {
        const url = formData.get('id') ? '/csr/programs/update' : '/csr/programs/add';
        const fullUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl(url) : url;
        return await fetch(fullUrl, {
            method: 'POST',
            body: formData
        }).then(r => r.json());
    } catch (error) {
        console.error('Error in saveProgramApi:', error);
        throw error;
    }
}

export const getProgramByIdApi = async (programId) => {
    try {
        return await ajaxGet(`/csr/programs/get?id=${programId}`);
    } catch (error) {
        console.error('Error in getProgramByIdApi:', error);
        throw error;
    }
}

// Impacts API
export const getAllImpactsApi = async () => {
    try {
        return await ajaxGet('/csr/impacts/list');
    } catch (error) {
        console.error('Error in getAllImpactsApi:', error);
        throw error;
    }   
}

export const deleteImpactApi = async (impactId) => {
    try {
        return await ajaxPost('/csr/impacts/delete', { id: impactId });
    } catch (error) {
        console.error('Error in deleteImpactApi:', error);
        throw error;
    }
}

export const saveImpactApi = async (formData) => {
    try {
        const url = formData.get('id') ? '/csr/impacts/update' : '/csr/impacts/add';
        const fullUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl(url) : url;
        return await fetch(fullUrl, {
            method: 'POST',
            body: formData
        }).then(r => r.json());
    } catch (error) {
        console.error('Error in saveImpactApi:', error);
        throw error;
    }
}

export const getImpactByIdApi = async (impactId) => {
    try {
        return await ajaxGet(`/csr/impacts/get?id=${impactId}`);
    } catch (error) {
        console.error('Error in getImpactByIdApi:', error);
        throw error;
    }
}

// Public endpoints for frontend display
export const getPublicProgramsApi = async () => {
    try {
        return await ajaxGet('/csr/programs');
    } catch (error) {
        console.error('Error in getPublicProgramsApi:', error);
        throw error;
    }
}

export const getPublicImpactsApi = async () => {
    try {
        return await ajaxGet('/csr/impacts');
    } catch (error) {
        console.error('Error in getPublicImpactsApi:', error);
        throw error;
    }
}
