<?php
	function validateUserRegistration($data) {
	    $errors = [];
	    
	    if (empty($data['first_name']) || strlen($data['first_name']) < 2) {
	        $errors[] = 'First name must be at least 2 characters';
	    }
	    
	    if (empty($data['last_name']) || strlen($data['last_name']) < 2) {
	        $errors[] = 'Last name must be at least 2 characters';
	    }
	    
	    if (empty($data['email'])) {
	        $errors[] = 'Email is required';
	    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
	        $errors[] = 'Invalid email format';
	    }
	    
	    if (empty($data['password']) || strlen($data['password']) < 6) {
	        $errors[] = 'Password must be at least 6 characters';
	    }
	    
	    if (empty($data['phone']) || !validateRwandanPhone($data['phone'])) {
	        $errors[] = 'Valid Rwandan phone number is required (e.g., +250 7XX XXX XXX or 07XX XXX XXX)';
	    }
	    
		if (empty($data['role'])) {
			$errors[] = 'Status is required';
		} elseif (!in_array($data['role'], ['admin', 'user','moderator'])) {
			$errors[] = 'Must select a valid status';
		}
		

	    if (!empty($data['status']) && !in_array($data['status'], ['active', 'inactive'])) {
	        $errors[] = 'Status must be: active, inactive';
	    }
	    
	    return $errors;
	}

function validateUserLogin($data) {
    $errors = [];
    
    if (empty($data['email'])) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($data['password'])) {
        $errors[] = 'Password is required';
    }
    
    return $errors;
}

function validateRwandanPhone($phone) {
    if (empty($phone)) {
        return false;
    }
    
    // Remove all non-digit characters except +
    $cleanPhone = preg_replace('/[^0-9+]/', '', $phone);
    
    if (preg_match('/^\+250[0-9]{9}$/', $cleanPhone)) {
        $number = substr($cleanPhone, 4); // Remove +250
        return preg_match('/^(7[0-9]{2}|2[0-9]{2})[0-9]{6}$/', $number);
    }
    
    if (preg_match('/^0[0-9]{9}$/', $cleanPhone)) {
        return preg_match('/^0(7[0-9]{2}|2[0-9]{2})[0-9]{6}$/', $cleanPhone);
    }
    
    return false;
}

function validateUserId($userId) {
	return !empty($userId) && is_numeric($userId) && $userId > 0;
}

function validateUserUpdate($data) {
	$errors = [];
	

	if (empty($data['userId']) || !is_numeric($data['userId'])) {
		$errors[] = 'Valid user ID is required';
	}
	
	if (!empty($data['first_name']) && strlen($data['first_name']) < 2) {
		$errors[] = 'First name must be at least 2 characters';
	}
	
	if (!empty($data['last_name']) && strlen($data['last_name']) < 2) {
		$errors[] = 'Last name must be at least 2 characters';
	}
	
	if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
		$errors[] = 'Invalid email format';
	}
	
	if (!empty($data['password']) && strlen($data['password']) < 6) {
		$errors[] = 'Password must be at least 6 characters';
	}
	
	if (!empty($data['phone']) && !validateRwandanPhone($data['phone'])) {
		$errors[] = 'Invalid Rwandan phone number format (e.g., +250 7XX XXX XXX or 07XX XXX XXX)';
	}
	
	// if (!empty($data['role']) && !in_array($data['role'], ['admin', 'user', 'moderator'])) {
	// 	$errors[] = 'Invalid role';
	// }
	
	return $errors;
}

function validateForgotPassword($data) {
    $errors = [];

    if (empty($data['email'])) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }

    return $errors;
}

function validateResetToken($data) {
    $errors = validateForgotPassword($data);

    if (empty($data['token'])) {
        $errors[] = 'Reset token is required';
    } elseif (strlen($data['token']) < 40) {
        $errors[] = 'Invalid reset token';
    }

    return $errors;
}

function validateResetPassword($data) {
    $errors = validateResetToken($data);

    if (empty($data['password']) || strlen($data['password']) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    }
    if (empty($data['confirmPassword'])) {
        $errors[] = 'Confirm password is required';
    } elseif (($data['password'] ?? '') !== $data['confirmPassword']) {
        $errors[] = 'Passwords do not match';
    }

    return $errors;
}