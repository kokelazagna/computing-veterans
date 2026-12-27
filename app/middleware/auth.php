<?php
requireLogin(); 

function isLoggedIn() {
    return isset($_SESSION['userId']) && !empty($_SESSION['userId']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        // Use baseUrl helper for redirect
        if (!function_exists('baseUrl')) {
            require_once __DIR__ . '/../config/base_path.php';
        }
        header('Location: ' . baseUrl('login'));
        exit();
    }
}

function getCurrentUser() {
    requireLogin();
    return [
        'userId' => $_SESSION['userId'] ?? null,
        'email'  => $_SESSION['email'] ?? null,
        'role'   => $_SESSION['role'] ?? null,
        'fName'  => $_SESSION['fName'] ?? null,
        'lName'  => $_SESSION['lName'] ?? null,
        'phone'  => $_SESSION['phone'] ?? null
    ];
}