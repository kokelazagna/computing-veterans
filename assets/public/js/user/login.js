import { getFormData, showButtonSpinner, hideButtonSpinner, message, togglePassword } from '../helper.js'
import { userLoginApi } from './user_api.js';
document.addEventListener('DOMContentLoaded', async () => {

    const loginBtn = document.getElementById('loginBtn');
    const loginForm = document.getElementById('loginForm');
    const loginBtnOgTxt = loginBtn.textContent;
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('toggle-eye');
    loginBtn.addEventListener('click', async (e) => {
        e.preventDefault();

        if(!loginForm.checkValidity()){
            loginForm.reportValidity();
            return
        }

        showButtonSpinner(loginBtn, 'Logging...')

        if(!loginForm) return;
        const formData = getFormData(loginForm);
        const res = await userLoginApi(formData);
        if(res.success){
            window.location.href = res.data.trim();   
            hideButtonSpinner(loginBtn, loginBtnOgTxt);
        }else{
            hideButtonSpinner(loginBtn, loginBtnOgTxt);
            message(res.msg, 'error')
            console.log(res);
        }
        
    })

    eyeIcon.addEventListener('click', () => {
        togglePassword(passwordInput, eyeIcon);
    }) 
})
