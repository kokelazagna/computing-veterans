import { ajaxPost, ajaxGet } from "../helper"

export const registerUserApi = async (regData) =>{
    try {
        return await ajaxPost('/user/register', regData);
    } catch (error) {
        console.error('Error in registerUserApi:', error);
        throw error;
    }   
}
export const userLoginApi = async (loginData) => {
    try {
        return await ajaxPost('/user/login', loginData);
    } catch (error) {
        console.log('Error in userLoginApi:', error);
        throw error;
    }       
}

export const getUserInfoApi = async (userID) => {
    try {   
        return await ajaxPost('/user/uInfo', userID);
    } catch (error) {
        console.error('Error in getUserInfoApi:', error);
        throw error;
    }
} 

export const updateUserApi = async (updateData) => {
    try {
        return await ajaxPost('/user/update', updateData);
    } catch (error) {
        console.error('Error in updateUserApi:', error);
        throw error;
    }
}

export const deleteUserApi = async (userId) => {
    try {
        return await ajaxPost('/user/del', { userId: userId });
    } catch (error) {
        console.error('Error in deleteUserApi:', error);
        throw error;
    }
}

export const getUserByIdApi = async (userId) => {
    try {
        return await ajaxGet(`/user/get?id=${userId}`);
    } catch (error) {
        console.error('Error in getUserByIdApi:', error);
        throw error;
    }
}

export const saveUserApi = async (userData) => {
    try {
        const url = userData.userId ? '/user/update' : '/user/register';
        return await ajaxPost(url, userData);
    } catch (error) {
        console.error('Error in saveUserApi:', error);
        throw error;
    }
}

export const getAllUsersApi = async () => {
    try {
        return await ajaxGet('/user/list');
    } catch (error) {
        console.error('Error in getAllUsersApi:', error);
        throw error;
    }
}

// Keep for backward compatibility
export const getAllUserApi = getAllUsersApi;

export const changePasswordApi = async (pwdData) => {
    try {
        return await ajaxPost('/user/changePassword', pwdData);
    } catch (error) {
        console.error('Error in changePasswordApi:', error);
        throw error;
    }
}

export const forgotPasswordApi = async (payload) => {
    try {
        return await ajaxPost('/user/forgotPassword', payload);
    } catch (error) {
        console.error('Error in forgotPasswordApi:', error);
        throw error;
    }
}

export const validateResetTokenApi = async (payload) => {
    try {
        return await ajaxPost('/user/validateToken', payload);
    } catch (error) {
        console.error('Error in validateResetTokenApi:', error);
        throw error;
    }
}

export const resetPasswordApi = async (payload) => {
    try {
        return await ajaxPost('/user/resetPassword', payload);
    } catch (error) {
        console.error('Error in resetPasswordApi:', error);
        throw error;
    }
}