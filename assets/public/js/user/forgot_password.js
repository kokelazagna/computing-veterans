import { getFormData, showButtonSpinner, hideButtonSpinner, message } from '../helper';
import { forgotPasswordApi } from './user_api';

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('forgotPasswordForm');
    const btn = document.getElementById('forgotBtn');
    if (!form || !btn) return;

    const btnText = btn.textContent;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        showButtonSpinner(btn, 'Sending...');
        try {
            const payload = getFormData(form);
            const res = await forgotPasswordApi(payload);
            message(res.msg, res.success ? 'success' : 'error');

            if (res.success) {
                form.reset();
                btn.disabled = true;
                btn.textContent = 'Email sent';
            } else {
                hideButtonSpinner(btn, btnText);
            }
        } catch (error) {
            console.error('Forgot password error:', error);
            hideButtonSpinner(btn, btnText);
            message('Something went wrong. Please try again.', 'error');
        }
    });
});

