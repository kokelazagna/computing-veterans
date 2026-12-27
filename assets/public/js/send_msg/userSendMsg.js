import { getFormData, message, showButtonSpinner, hideButtonSpinner } from "../helper"
import { userSendMsgApi } from "./api"

document.addEventListener('DOMContentLoaded', async()=>{
    const form = document.getElementById('contact-form');
    const sendMsgBtn = document.getElementById('sendMsgBtn');
    const orginalText = sendMsgBtn.innerHTML;
    
    form.addEventListener('submit', async(e)=>{
        e.preventDefault()

        const data = getFormData(form)
        showButtonSpinner(sendMsgBtn, 'Sending...');
        const res = await userSendMsgApi(data)

        hideButtonSpinner(sendMsgBtn, orginalText);
        if (res.success) {
            message(res.msg, 'success')
            form.reset()
        } else {

            message(res.msg, 'error')
        }
    })
})