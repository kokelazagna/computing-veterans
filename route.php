<?php 
    if ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_ADDR'] === '127.0.0.1') {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
    } else {
        error_reporting(E_ALL);
        ini_set('display_errors', 0);
        ini_set('log_errors', 1);
    }
    ob_start();
    session_start();

    require_once __DIR__ . '/app/config/base_path.php';
    require_once __DIR__ . '/app/config/connection.php';

    if (!isset($_GET['url'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => true, 'data' => null, 'msg' => 'Invalid request']);
        exit;
    }

    $url = trim($_GET['url']);
    $url = explode('/', $url);
    // Remove empty elements and base path (cv/CV) if present
    $url = array_filter($url, function($part) {
        return !empty($part) && strtolower($part) !== 'cv';
    });
    $url = array_values($url); // Re-index array
    $module = $url[0] ?? '';
    $action = $url[1] ?? '';
    $id = $url[2] ?? '';

    $allowedModules = ['sendMsg','view','user','service','product','category','news','newsCategory','csr'];
    if (!in_array($module, $allowedModules)) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => true, 'data' => null, 'msg' => 'Module not found']);
        exit;
    }

    $controller = __DIR__ . "/app/controllers/{$module}_controller.php";
    if (!file_exists($controller)) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => true, 'data' => null, 'msg' => 'Controller not found']);
        exit;
    }

    require_once $controller;

    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (strpos($contentType, 'multipart/form-data') !== false) {
        $data = $_POST;
        if (!empty($_FILES)) {
            $data['cover_image'] = $_FILES['cover_image'] ?? null;
            $data['service_image'] = $_FILES['service_image'] ?? null;
            $data['product_image'] = $_FILES['product_image'] ?? null;
            $data['featured_image'] = $_FILES['featured_image'] ?? null;
            $data['program_image'] = $_FILES['program_image'] ?? null;
            $data['impact_image'] = $_FILES['impact_image'] ?? null;
            $data['upload'] = $_FILES['upload'] ?? null; // For CKEditor
        }
    } else {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
    }

    try {
        switch($module) {
            case 'sendMsg':
                handleSendMsg($action, $data);
                break;
            case 'view':
                handleViewRequest($action, $conn);
                break;
            case 'user':
                handleUserRequest($action, $data, $conn);
                break;
            case 'service':
                handleServiceRequest($action, $data, $conn);
                break;
            case 'product':
                handleProductRequest($action, $data, $conn);
                break;
            case 'category':
                handleCategoryRequest($action, $data, $conn);
                break;
            case 'news':
                $apiActions = ['list', 'add', 'get', 'getBySlug', 'related', 'update', 'delete', 'upload-image'];
                if (in_array($action, $apiActions) || empty($action)) {
                    handleNewsRequest($action, $data, $conn);
                } else {
   
                    require_once __DIR__ . '/app/controllers/view_controller.php';
                    handleViewRequest('article', $conn);
                }
                break;
            case 'newsCategory':
                handleNewsCategoryRequest($action, $data, $conn);
                break;
            case 'csr':
                $nestedAction = $url[1] ?? '';
                if (!empty($url[2])) {
                    $nestedAction .= '/' . $url[2];
                }
                handleCsrRequest($nestedAction, $data, $conn);
                break;
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => true, 'data' => null, 'msg' => 'Server error']);
    }
?>