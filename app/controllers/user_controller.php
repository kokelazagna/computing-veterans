<?php
require_once __DIR__.'/../services/user_service.php';
require_once __DIR__.'/../validators/user_validator.php';
require_once __DIR__.'/../config/base_path.php';

function handleUserRequest($action, $data, $conn) {
    try {
        switch($action) {
            case 'register':
                return handleUserRegistration($data, $conn);
            case 'login':
                return handleUserLogin($data, $conn);
            case 'uInfo':
                return handleUserInfo($userId, $conn);
            case 'editInfo':
                return handleEditInfo($userId, $conn);
            case 'get':
                $userId = $_GET['id'] ?? $data['userId'] ?? null;
                return handleUserGet($userId, $conn);
            case 'update':
                return handleUserUpdate($data, $conn);
            case 'del':
                return handleUserDelete($data, $conn);
            case 'list':
                return handleUserList($conn);
            case 'forgotPassword':
                return handleForgotPassword($data, $conn);
            case 'resetPassword':
                return handleResetPassword($data, $conn);
            case 'validateToken':
                return handleValidateToken($data, $conn);
            case 'changePassword':
                return handleChangePassword($data, $conn);
            default:
                return sendJsonError('Invalid action', 400);
        }
    } catch (Exception $e) {
        return sendJsonError('Server error: ' . $e->getMessage(), 500);
    }
}

function handleUserRegistration($data, $conn) {
    if (empty($data)) {
        return sendJsonError('Registration data is required');
    }
    $cleanData = cleanInputData($data);

    $validation = validateUserRegistration($cleanData);
    if (!empty($validation)) {
        return sendJsonError(implode(', ', $validation));
    }
    
    $result = registerUser($cleanData, $conn);
    
    if ($result['success']) {      
        return sendJsonSuccess($result['msg']);
    } else {
        return sendJsonError($result['msg']);
    }
}

function handleUserLogin($data, $conn) {
    if (empty($data)) {
        return sendJsonError('Login data is required');
    }

    $cleanData = cleanInputData($data);
    
    if(!empty(validateUserLogin($cleanData))) {
        return sendJsonError(implode(',', validateUserLogin($cleanData)));
    }    

    $email = $cleanData['email'];
    $password = $cleanData['password'];
    $res = loginUser($email, $password, $conn);
    
    if ($res['success']) {
        $userData = getUserByEmailService($email, $conn);
        if($userData['error']){
            return sendJsonError($userData['msg']);
        }
        
        $_SESSION['userId'] = $userData['data']['uId'];
        $_SESSION['role']   = $userData['data']['uRole'];
        $_SESSION['email']  = $userData['data']['uEmail'];
        $_SESSION['fName']  = $userData['data']['uFname'] ?? '';
        $_SESSION['lName']  = $userData['data']['uLname'] ?? '';
        $_SESSION['phone']  = $userData['data']['uPhone'] ?? '';
        
        return sendJsonSuccess($res['msg'], baseUrl('view/dashboard'));
    } else {
        return sendJsonError($res['msg']);
    }
}

function handleForgotPassword($data, $conn) {
    if (empty($data)) {
        return sendJsonError('Email is required');
    }

    $cleanData = cleanInputData($data);
    $errors = validateForgotPassword($cleanData);
    if (!empty($errors)) {
        return sendJsonError(implode(', ', $errors));
    }

    $res = requestPasswordReset($cleanData['email'], $conn);
    if ($res['success']) {
        return sendJsonSuccess($res['msg']);
    }
    return sendJsonError($res['msg'], 500);
}

function handleValidateToken($data, $conn) {
    $cleanData = cleanInputData($data);
    $errors = validateResetToken($cleanData);
    if (!empty($errors)) {
        return sendJsonError(implode(', ', $errors));
    }

    $res = validateResetTokenService($cleanData['email'], $cleanData['token'], $conn);
    if ($res['success']) {
        return sendJsonSuccess($res['msg']);
    }
    return sendJsonError($res['msg'], 400);
}

function handleResetPassword($data, $conn) {
    if (empty($data)) {
        return sendJsonError('Password reset data is required');
    }

    $cleanData = cleanInputData($data);
    $errors = validateResetPassword($cleanData);
    if (!empty($errors)) {
        return sendJsonError(implode(', ', $errors));
    }

    $res = resetPasswordService(
        $cleanData['email'],
        $cleanData['token'],
        $cleanData['password'],
        $cleanData['confirmPassword'],
        $conn
    );

    if ($res['success']) {
        return sendJsonSuccess($res['msg'], baseUrl('login.php'));
    }
    return sendJsonError($res['msg'], 400);
}

function handleUserGet($userId, $conn) {
    if (!validateUserId($userId)) {
        return sendJsonError('Invalid user ID');
    }
    
    require_once __DIR__.'/../services/user_service.php';
    $res = getUserByIdService($userId, $conn);
    
    if (!$res['success'] || empty($res['data'])) {
        return sendJsonError($res['msg'] ?? 'User not found');
    }
    
    return sendJsonSuccess($res['msg'] ?? 'User loaded', $res['data'][0] ?? null);
}

function handleUserInfo($userId, $conn){
    if(!validateUserId($userId)){
        return sendJsonError('Invalid user ID');
    }

    $res = getUserById($userId, $conn);
    if (!$res['success']) {
        return sendJsonError($res['msg']);
    }

    $userInfo = $res['data'][0]; 
    return sendJsonSuccess($res['msg'], $userInfo);
}

function handleEditInfo($userId, $conn){
    if (!validateUserId($userId)) {
        return sendJsonError('Invalid user ID is required');
    }
    
    $res = getUserById($userId, $conn);
    if ($res['success']) {
        return sendJsonSuccess($res['msg'], $res['data']);
    } else {
        return sendJsonError($res['msg']);
    }
}

function handleUserUpdate($data, $conn) {
    if (!isset($_SESSION['userId'])) {
        return sendJsonError('Authentication required', 401);
    }
    
    if (empty($data)) {
        return sendJsonError('Update data is required');
    }
    
    $cleanData = cleanInputData($data);  
    if (!isset($cleanData['userId'])) {
        $cleanData['userId'] = $_SESSION['userId'];
    }
        
 
    if (!empty(validateUserUpdate($cleanData))) {
        return sendJsonError('Validation failed: ' . implode(', ', validateUserUpdate($cleanData)));
    }
    
    $res = updateUserService($cleanData, $conn);
    
    if ($res['success']) {
        $updatedUserId = $cleanData['userId'] ?? $_SESSION['userId'] ?? null;
        if ($updatedUserId == $_SESSION['userId']) {
            if (isset($cleanData['first_name'])) {
                $_SESSION['fName'] = $cleanData['first_name'];
            }
            if (isset($cleanData['last_name'])) {
                $_SESSION['lName'] = $cleanData['last_name'];
            }
            if (isset($cleanData['email'])) {
                $_SESSION['email'] = $cleanData['email'];
            }
            if (isset($cleanData['phone'])) {
                $_SESSION['phone'] = $cleanData['phone'];
            }
        }
                
        return sendJsonSuccess($res['msg'], $res['data']);
    } else {
        return sendJsonError($res['msg']);
    }
}

function handleUserDelete($data, $conn) {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin'])) {
        return sendJsonError('Admin access required', 403);
    }
    
    $userId = $data['userId'] ?? $id ?? $data[0] ?? null;
    
    if (!validateUserId($userId)) {
        return sendJsonError('Valid user ID is required');
    }
    
    if ($userId == $_SESSION['userId']) {
        return sendJsonError('Cannot delete your own account');
    }
    
    $res = deleteUserService($userId, $conn);
    
    if ($res['success']) {      
        return sendJsonSuccess($res['msg'], $res['data'] ?? null);
    } else {
        return sendJsonError($res['msg']);
    }
}

function handleUserList($conn) {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin'])) {
        return sendJsonError('Insufficient permissions', 403);
    }
    
    $res = getAllUsersService($conn);
    if ($res['success']) {
        return sendJsonSuccess($res['msg'], $res['data']);
    } else {
        return sendJsonError($res['msg']);
    }
}

function handleChangePassword($data, $conn) {
    if (!isset($_SESSION['userId'])) {
        return sendJsonError('Authentication required', 401);
    }
    
    if (empty($data)) {
        return sendJsonError('Password change data is required');
    }
    
    $cleanData = cleanInputData($data);
    
    $errors = [];
    if (empty($cleanData['oldPassword'])) {
        $errors[] = 'Current password is required';
    }
    if (empty($cleanData['newPassword']) || strlen($cleanData['newPassword']) < 6) {
        $errors[] = 'New password must be at least 6 characters';
    }
    if (empty($cleanData['confirmNewPassword'])) {
        $errors[] = 'Confirm new password is required';
    }
    if ($cleanData['newPassword'] !== $cleanData['confirmNewPassword']) {
        $errors[] = 'New passwords do not match';
    }
    
    if (!empty($errors)) {
        return sendJsonError('Validation failed: ' . implode(', ', $errors));
    }
    
    $userId = $_SESSION['userId'];
    $res = changeUserPassword($userId, $cleanData['oldPassword'], $cleanData['newPassword'], $conn);
    
    if ($res['success']) {
        return sendJsonSuccess($res['msg']);
    } else {
        return sendJsonError($res['msg']);
    }
}
