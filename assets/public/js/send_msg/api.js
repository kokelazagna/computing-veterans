import { ajaxPost } from "../helper";

export const userSendMsgApi = async (data)=>{
    return await ajaxPost('/sendMsg/userSendMsg',data)
}