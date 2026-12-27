<?php
require_once __DIR__ . '/../helpers/php_helper.php';

function deletePasswordResetTokensByEmail($email, $conn) {
    $query = "DELETE FROM password_resets WHERE email = ?";
    return executeQuery($query, [$email], $conn);
}

function insertPasswordResetToken($email, $tokenHash, $conn) {
    // Use DB server time to avoid PHP/DB timezone drift
    $query = "INSERT INTO password_resets (email, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))";
    return executeQuery($query, [$email, $tokenHash], $conn);
}

function findValidPasswordResetToken($email, $tokenHash, $conn) {
    $query = "SELECT id, email, token_hash, expires_at, used_at
              FROM password_resets
              WHERE email = ?
                AND token_hash = ?
                AND used_at IS NULL
                AND expires_at > NOW()
              LIMIT 1";
    return executeQuery($query, [$email, $tokenHash], $conn);
}

function markPasswordResetTokenUsed($id, $conn) {
    $query = "UPDATE password_resets SET used_at = NOW() WHERE id = ?";
    return executeQuery($query, [$id], $conn);
}


