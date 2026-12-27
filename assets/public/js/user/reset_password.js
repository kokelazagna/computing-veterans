import { getFormData, showButtonSpinner, hideButtonSpinner, message } from '../helper';
import { resetPasswordApi, validateResetTokenApi } from './user_api';

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('resetPasswordForm');
    const btn = document.getElementById('resetBtn');
    const emailInput = document.getElementById('resetEmail');
    const tokenInput = document.getElementById('resetToken');

    if (!form || !btn || !emailInput || !tokenInput) return;

    const btnText = btn.textContent;

    const disableForm = (msg) => {
        btn.disabled = true;
        Array.from(form.elements).forEach(el => el.disabled = true);
        message(msg, 'error');
    };

    const validateLink = async () => {
        const payload = {
            email: emailInput.value,
            token: tokenInput.value,
        };

        if (!payload.email || !payload.token) {
            disableForm('Invalid password reset link.');
            return;
        }

        try {
            const res = await validateResetTokenApi(payload);
            if (!res.success) {
                disableForm(res.msg || 'Reset link is invalid or expired.');
            }
        } catch (error) {
            console.error('Validate token error:', error);
            disableForm('Unable to validate reset link.');
        }
    };

    validateLink();

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        showButtonSpinner(btn, 'Updating...');
        try {
            const payload = getFormData(form);
            const res = await resetPasswordApi(payload);
            message(res.msg, res.success ? 'success' : 'error');

            if (res.success && res.data) {
                setTimeout(() => window.location.href = res.data, 800);
            } else {
                hideButtonSpinner(btn, btnText);
            }
        } catch (error) {
            console.error('Reset password error:', error);
            hideButtonSpinner(btn, btnText);
            message('Something went wrong. Please try again.', 'error');
        }
    });
});

