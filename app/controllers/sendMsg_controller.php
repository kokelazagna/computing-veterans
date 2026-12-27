<?php 
    require_once __DIR__.'/../helpers/php_helper.php';
    require_once __DIR__.'/../services/sendMsg_service.php';
    require_once __DIR__.'/../validators/sendMsg_validator.php';

    function handleSendMsg($action, $data) {
        try {
            switch($action) {
                case 'userSendMsg':
                    return handleUserSendMsg($data);
                default:
                    http_response_code(404);
                break;
            }   
        } catch (Exception $e) {
            return sendJsonError('Server error: ' . $e->getMessage(), 500);
        }
    }
    
    function handleUserSendMsg ($data){

        $cleanData = cleanInputData($data);

        $errors = validateSendMsg($cleanData);
        if (!empty($errors)) {
            return sendJsonError($errors[0], 400);
        }

        $result = userSendMsgService($cleanData);

        if($result['success']){
            return sendJsonSuccess($result['msg']);
        }
        return sendJsonError($result['msg']);
    }
    
?>
