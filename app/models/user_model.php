<?php
require_once __DIR__ . '/../helpers/php_helper.php';

function insertUser($userData, $conn) {
    $keys = array_keys($userData);
    $columns = implode(',', $keys);
    $placeholders = implode(',', array_fill(0, count($keys), '?'));
    
    $query = "INSERT INTO users ($columns) VALUES ($placeholders)";
    $result = executeQuery($query, array_values($userData), $conn);    
    return $result;
}

function getAllUsers($conn) {
    $query = "SELECT 
                u.user_id as uId,
                u.first_name as uFname,
                u.last_name as uLname,
                u.email as uEmail,
                u.role as uRole,
                u.phone as uPhone,
                u.created_at as uCreatedAt,
                u.status as uStatus
              FROM users u";
    return executeQuery($query, null, $conn);
}

function updateUserById($userData, $conn) {
    $userId = $userData['userId'];
    unset($userData['userId']);
    
    $setClauses = [];
    foreach (array_keys($userData) as $column) {
        $setClauses[] = $column . ' = ?';
    }
    $setClause = implode(', ', $setClauses);
    
    $values = array_values($userData);
    $values[] = $userId;
    
    $query = "UPDATE users SET $setClause WHERE user_id = ?";
    return executeQuery($query, $values, $conn);
}

function deleteUserById($userId, $conn) {
    $query = "DELETE FROM users WHERE user_id = ?";
    return executeQuery($query, [$userId], $conn);
}

function findUserByEmail($email, $conn) {
	$query = "SELECT u.user_id as uId,
                u.password_hash as uPassword,
                u.first_name as uFname,
                u.last_name as uLname,
                u.email as uEmail,
                u.role as uRole,
                u.phone as uPhone,
                u.created_at as uCreatedAt,
                u.status as uStatus
              FROM users u  
              WHERE u.email = ?";
	return executeQuery($query, [$email], $conn);
}

function findUserById($userId, $conn) {
    $query = "SELECT 
                u.user_id as uId,
                u.password_hash as uPassword,
                u.first_name as uFname,
                u.last_name as uLname,
                u.email as uEmail,
                u.role as uRole,
                u.phone as uPhone,
                u.created_at as uCreatedAt,
                u.status as uStatus
              FROM users u         
              WHERE u.user_id = ?";
    return executeQuery($query, [$userId], $conn);
}

function updateUserPassword($userId, $hashedPassword, $conn) {
    $query = "UPDATE users SET password_hash = ? WHERE user_id = ?";
    return executeQuery($query, [$hashedPassword, $userId], $conn);
}