<?php
/**
 * Base Path Configuration
 * 
 * This file defines the base path for the application.
 * For local development with subdirectory (e.g., /cv/), set BASE_PATH to '/cv'
 * For production hosting at root level, set BASE_PATH to ''
 * 
 * Set BASE_PATH manually or leave empty for auto-detection
 */

// Auto-detect base path from script location
if (!defined('BASE_PATH')) {
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $scriptDir = dirname($scriptName);
    
    // If script is in root, base path is empty
    if ($scriptDir === '/' || $scriptDir === '\\' || $scriptDir === '.') {
        define('BASE_PATH', '');
    } else {
        // Extract base path from script directory (e.g., /cv from /cv/index.php)
        $basePath = rtrim($scriptDir, '/');
        // Remove leading slash for consistency (we'll add it in baseUrl if needed)
        $basePath = ltrim($basePath, '/');
        define('BASE_PATH', $basePath);
    }
}

// Helper function to get base path
function getBasePath() {
    if (!defined('BASE_PATH')) {
        return '';
    }
    $base = BASE_PATH;
    // Ensure it starts with / if not empty
    return $base ? '/' . ltrim($base, '/') : '';
}

// Helper function to create absolute URL
function baseUrl($path = '') {
    $base = getBasePath();
    $path = ltrim($path, '/');
    if (empty($path)) {
        return $base ?: '/';
    }
    return $base ? $base . '/' . $path : '/' . $path;
}

