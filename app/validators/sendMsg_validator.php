<?php
    function validateSendMsg($data) {
	    $errors = [];
	    
	    if (empty($data['name']) || strlen($data['name']) < 2) {
	        $errors[] = 'Name must be at least 2 characters';
	    }elseif (!preg_match("/^[a-zA-Z\s]+$/", $data['name'])) {
	        $errors[] = 'Name must contain only letters and spaces';
	    }
	    
	    if (empty($data['email'])) {
	        $errors[] = 'Email is required';
	    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
	        $errors[] = 'Invalid email format';
	    }
	     
	    if (empty($data['phone']) || !validateRwandanPhone($data['phone'])) {
	        $errors[] = 'Valid Rwandan phone number is required (e.g., +250 7XX XXX XXX or 07XX XXX XXX)';
	    }

        if (empty($data['message'])) {
            $errors[] = "Message is required.";
        } elseif (strlen($data['message']) < 10) {
            $errors[] = "Message must be at least 10 characters.";
        }
	    
	    return $errors;
	}
    
	function validateRwandanPhone($phone) {
	    if (empty($phone)) {
	        return false;
	    }
	    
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
?>