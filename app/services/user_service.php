<?php
require_once __DIR__.'/../models/user_model.php';
require_once __DIR__.'/../models/password_reset_model.php';
require_once __DIR__.'/../helpers/php_helper.php';
require_once __DIR__.'/../helpers/mailer_helper.php'; 

function registerUser($userData, $conn) {
    $existingUser = findUserByEmail($userData['email'], $conn);
    if ($existingUser['success'] && !empty($existingUser['data'])) {
        return errorMsg('User with this email already exists');
    }
    
    $cleanData = array_filter($userData, function($value) {
        return !empty($value);
    });
    
    if (!isset($cleanData['password']) || empty($cleanData['password'])){
        $cleanData['password'] = 123456; 
    }

    $password = $cleanData['password'];
    unset($cleanData['password']);
    $cleanData['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
    
    $result = insertUser($cleanData, $conn);
    error_log('the result from insert user is '. print_r($result, true));
    if ($result['error']) {
        $result['msg'] = 'User registration failed from service';
        return $result;
    }
    
    $result['msg'] = 'User registered successfully';
    return $result;
}

function loginUser($email, $password, $conn) {
    $userResult = findUserByEmail($email, $conn);
    if (!$userResult['success'] || empty($userResult['data'])) {
        return errorMsg('Invalid email or password');
    }
    $user = $userResult['data'][0];
    if ($user['uStatus'] !== 'active') {
        return errorMsg('Account is inactive or suspended');
    }
    if (!password_verify($password, $user['uPassword'])) {
        return errorMsg('Invalid email or password');
    } 
    
    unset($user['password']);
    return successMsg('Login successfully');
}

function getAllUsersService($conn) {
    $result = getAllUsers($conn);
    
    if ($result['error']) {
        $result['msg'] = 'Failed to load users';
        return $result;
    }

    if (!empty($result['data'])) {
        foreach ($result['data'] as &$user) {
            if (isset($user['uPassword'])){
                unset($user['uPassword']);
            }
        }
    }
    
    $result['msg'] = 'Users loaded successfully';
    return $result;
}

function getUserByIdService($userId, $conn) {
    $result = findUserById($userId, $conn);
    
    if (!$result['success'] || empty($result['data'])) {
        return errorMsg('User not found');
    }
    if($result['data'][0]['uPassword']){
        unset($result['data'][0]['uPassword']);
    }
    
    $result['msg'] = 'User found';
    return $result;
}

function getUserByEmailService ($email, $conn){
    $res = findUserByEmail($email, $conn);
    if (!$res['success'] || empty($res['data'])) {
        return errorMsg('User not found');
    }
    if($res['data'][0]['uPassword']){
        unset($res['data'][0]['uPassword']);
    }
    return successMsg('User found', $res['data'][0]);
}

function updateUserService($userData, $conn) {
    $userId = $userData['userId'];
    error_log('this is the current session of user: '. print_r($_SESSION['lName'] ?? null, true));
    
    $existingUser = findUserById($userId, $conn);
    if (!$existingUser['success'] || empty($existingUser['data'])) {
        echo error_log('search user data '. json_encode($existingUser));
        return errorMsg('User not found');
    }
    
    if (!empty($userData['email'])) {
        $emailCheck = findUserByEmail($userData['email'], $conn);
        if ($emailCheck['success'] && !empty($emailCheck['data'])) {
            $existingUserId = $emailCheck['data'][0]['uId'];
            if ($existingUserId != $userId) {
                return errorMsg('Email already exists for another user');
            }
        }
    }
    
    $cleanData = [];
    
    foreach ($userData as $key => $value) {
        if ($key === 'password') {
            if (!empty($value) && trim($value) !== '') {
                $cleanData['password_hash'] = password_hash($value, PASSWORD_DEFAULT);
            }
        } else {
            if (!empty($value)) {
                $cleanData[$key] = $value;
            }
        }
    }
    
    $result = updateUserById($cleanData, $conn);
    
    if ($result['error']) {
        return $result;
    }
    
    $result['msg'] = 'User updated successfully';
    return $result;
}

function deleteUserService($userId, $conn) {
    $userCheck = findUserById($userId, $conn);
    if (!$userCheck['success'] || empty($userCheck['data'])) {
        return errorMsg('User not found');
    }

    $result = deleteUserById($userId, $conn);
    
    if ($result['error']) {
        $result['msg'] = 'User deletion failed';
        return $result;
    }
    
    $result['msg'] = 'User deleted successfully';
    return $result;
}

function changeUserPassword($userId, $oldPassword, $newPassword, $conn) {
    $userResult = findUserById($userId, $conn);
    if (!$userResult['success'] || empty($userResult['data'])) {
        return errorMsg('User not found');
    }
    
    $user = $userResult['data'][0];
    
    if (!password_verify($oldPassword, $user['uPassword'])) {
        return errorMsg('Current password is incorrect');
    }
    
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    
    $result = updateUserPassword($userId, $hashedPassword, $conn);
    
    if ($result['error']) {
        $result['msg'] = 'Password change failed';
        return $result;
    }
    
    $result['msg'] = 'Password changed successfully';
    return $result;
}

function requestPasswordReset($email, $conn) {
    $userResult = findUserByEmail($email, $conn);

    // Always respond generically to avoid account enumeration
    $genericSuccess = successMsg('If an account exists for this email, a reset link has been sent');

    if (!$userResult['success'] || empty($userResult['data'])) {
        return $genericSuccess;
    }

    $user = $userResult['data'][0];
    if ($user['uStatus'] !== 'active') {
        return $genericSuccess;
    }

    // Clear previous tokens for this email
    deletePasswordResetTokensByEmail($email, $conn);

    $token = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $token);
    $insertRes = insertPasswordResetToken($email, $tokenHash, $conn);
    if ($insertRes['error']) {
        return errorMsg('Unable to initiate password reset. Please try again.');
    }

    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $resetLinkPath = baseUrl('reset-password.php') . '?token=' . urlencode($token) . '&email=' . urlencode($email);
    $resetUrl = $scheme . '://' . $host . $resetLinkPath;

    $firstName = $user['uFname'] ?? 'there';
    $body = "
        <p>Hello {$firstName},</p>
        <p>We received a request to reset the password for your account.</p>
        <p>Please click the button below to set a new password. This link will expire in 1 hour.</p>
        <p><a href=\"{$resetUrl}\" style=\"display:inline-block;padding:10px 16px;background:#007bff;color:#fff;text-decoration:none;border-radius:4px;\">Reset Password</a></p>
        <p>If you did not request a reset, you can safely ignore this email.</p>
        <p>Thanks,<br>The Team</p>
    ";

    $mailRes = sendEmail($email, $firstName, 'Password Reset Instructions', $body);
    if ($mailRes['error']) {
        return errorMsg('Failed to send reset email. Please try again later.');
    }

    return $genericSuccess;
}

function validateResetTokenService($email, $token, $conn) {
    $tokenHash = hash('sha256', $token);
    $res = findValidPasswordResetToken($email, $tokenHash, $conn);

    if (!$res['success'] || empty($res['data'])) {
        return errorMsg('Invalid or expired reset link');
    }

    return successMsg('Reset link is valid');
}

function resetPasswordService($email, $token, $password, $confirmPassword, $conn) {
    if ($password !== $confirmPassword) {
        return errorMsg('Passwords do not match');
    }

    $tokenHash = hash('sha256', $token);
    $tokenLookup = findValidPasswordResetToken($email, $tokenHash, $conn);
    if (!$tokenLookup['success'] || empty($tokenLookup['data'])) {
        return errorMsg('Invalid or expired reset link');
    }

    $userResult = findUserByEmail($email, $conn);
    if (!$userResult['success'] || empty($userResult['data'])) {
        return errorMsg('User not found');
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $updateRes = updateUserPassword($userResult['data'][0]['uId'], $hashedPassword, $conn);
    if ($updateRes['error']) {
        return errorMsg('Failed to update password');
    }

    markPasswordResetTokenUsed($tokenLookup['data'][0]['id'], $conn);
    deletePasswordResetTokensByEmail($email, $conn);

    return successMsg('Password reset successfully');
}

function toggleUserStatus($userId, $status, $conn) {
    if (!in_array($status, ['active', 'inactive'])) {
        return [
            'success' => false,
            'error' => true,
            'data' => null,
            'msg' => 'Invalid status'
        ];
    }
    
    $userCheck = findUserById($userId, $conn);
    if (!$userCheck['success'] || empty($userCheck['data'])) {
        return [
            'success' => false,
            'error' => true,
            'data' => null,
            'msg' => 'User not found'
        ];
    }
    
    $result = updateUserStatus($userId, $status, $conn);
    
    if ($result['error']) {
        $result['msg'] = 'Status update failed';
        return $result;
    }
    
    $result['msg'] = "User status updated to $status";
    return $result;
}