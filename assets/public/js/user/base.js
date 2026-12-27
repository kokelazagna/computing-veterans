import { modalForm, getFormData, message, showButtonSpinner, hideButtonSpinner } from '../helper';
import { updateUserApi, changePasswordApi } from './user_api';  // <-- ADDED changePasswordApi

document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('hamburger');
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('backdrop');
    const closeBtn = document.getElementById('close-sidebar');
    const openUserDropdown = document.getElementById('openUserDropdown');

    const accModalForm = document.getElementById('accModalForm');
    const accOpenModal = document.getElementById('accOpenModal');
    const accModal = modalForm(accModalForm);
    const tabLinks = document.querySelectorAll('.tab-link');
    const tabContents = document.querySelectorAll('.tab-content');
    const cancelProfileBtn = document.getElementById('cancelProfile');
    const saveProfileBtn = document.getElementById('saveProfile');
    const saveProfileBtnTxt = saveProfileBtn.textContent;
    const cancelPwdBtn = document.getElementById('cancelPwd');
    const savePwdBtn = document.getElementById('savePwd');
    const savePwdBtnTxt = savePwdBtn.textContent;
    const closeIcon = document.getElementById('closeIcon');

    const base = () => {
        const closeSidebar = ()=>{ sidebar.classList.remove('open'); backdrop.classList.remove('show'); };
        toggle?.addEventListener('click', ()=>{ sidebar.classList.add('open'); backdrop.classList.add('show'); });
        backdrop?.addEventListener('click', closeSidebar);
        closeBtn?.addEventListener('click', closeSidebar);
        document.querySelectorAll('.nav-item').forEach(el=>{
            el.setAttribute('tabindex','0');
            el.addEventListener('keydown', (e)=>{ if (e.key==='Enter' || e.key===' '){ e.preventDefault(); el.click(); } });
            el.addEventListener('click', (e)=>{
                const href = el.getAttribute('href');
                if (!href || href === '#') { e.preventDefault(); }
                document.querySelectorAll('.nav-item.active').forEach(a=> a.classList.remove('active'));
                el.classList.add('active');
                if (sidebar.classList.contains('open')) { closeSidebar(); }
            });
        });

        const toggleUserDropdown = () => {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('show');
        }

        document.addEventListener('click', function(event) {
            const userProfile = document?.querySelector('.user-profile');
            const dropdown = document?.getElementById('userDropdown');
            
            if (!userProfile.contains(event.target)) {
                dropdown.classList.remove('show');
            }
        });

        openUserDropdown.addEventListener('click', toggleUserDropdown)
    }
    base();

    // ACC MODAL FORM JS
    const accModalFormFn = () => {
        [cancelProfileBtn, cancelPwdBtn, closeIcon].forEach( btn =>{
            if(btn){
                btn.addEventListener('click', accModal.close)
            }
        })
        accOpenModal.addEventListener('click', accModal.open);

        tabLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                
                tabLinks.forEach(l => l.classList.remove('active'));
                tabContents.forEach(c => c.classList.remove('active'));
                
                link.classList.add('active');
                
                const tabId = link.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });
    }
    accModalFormFn();

    // SEND PROFILE CHANGES 
    const saveProfileChanges = ()=>{
        const profileForm = document.getElementById('profileForm');
        saveProfileBtn.addEventListener('click', async (e)=>{
            e.preventDefault();

            if(!profileForm.checkValidity()){
                profileForm.reportValidity();
                return
            }
            showButtonSpinner(saveProfileBtn, 'saving...')
            const profileFormData = getFormData(profileForm);
            const res = await updateUserApi(profileFormData);
            if(res.success){
                accModal.close();
                console.log(profileFormData);
                hideButtonSpinner(saveProfileBtn, saveProfileBtnTxt);
                message(res.msg, 'success');
            }else{
                hideButtonSpinner(saveProfileBtn, saveProfileBtnTxt);
                message(res.msg, 'error');
            }
        })
    }
    saveProfileChanges();

    // <-- NEW: SEND PASSWORD CHANGES (EXACT same pattern as profile)
    const savePasswordChanges = ()=>{
        const pwdForm = document.getElementById('changePwdForm');
        savePwdBtn.addEventListener('click', async (e)=>{
            e.preventDefault();

            if(!pwdForm.checkValidity()){
                pwdForm.reportValidity();
                return
            }
            showButtonSpinner(savePwdBtn, 'updating...')
            const pwdFormData = getFormData(pwdForm);
            const res = await changePasswordApi(pwdFormData);
            if(res.success){
                accModal.close();
                pwdForm.reset();  // Clear form fields
                hideButtonSpinner(savePwdBtn, savePwdBtnTxt);
                message(res.msg, 'success');
            }else{
                hideButtonSpinner(savePwdBtn, savePwdBtnTxt);
                message(res.msg, 'error');
            }
        })
    }
    savePasswordChanges();  // <-- CALL IT
});