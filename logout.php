<?php
session_start();

// Destroy all session data
$_SESSION = [];

// Destroy the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy the session
session_destroy();

// Redirect to login page
require_once __DIR__ . '/app/config/base_path.php';
header('Location: ' . baseUrl('login'));
exit();

