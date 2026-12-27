<?php
require_once __DIR__.'/../helpers/php_helper.php';
require_once __DIR__.'/../services/news_category_service.php';
require_once __DIR__.'/../validators/news_category_validator.php';

function handleNewsCategoryRequest($action, $data, $conn) {
    try {
        switch($action) {
            case 'list': return handleNewsCategoryList($conn);
            case 'add': return handleNewsCategoryAdd($data, $conn);
            case 'get': 
                $categoryId = $_GET['id'] ?? $data['id'] ?? null;
                return handleNewsCategoryGet($categoryId, $conn);
            case 'update': return handleNewsCategoryUpdate($data, $conn);
            case 'delete': 
                $categoryId = $data['id'] ?? null;
                return handleNewsCategoryDelete($categoryId, $conn);
            default: return sendJsonError('Invalid action');
        }
    } catch (Exception $e) {
        return sendJsonError('Server error: ' . $e->getMessage(), 500);
    }
}

function handleNewsCategoryList($conn) {
    $res = getAllNewsCategoriesService($conn);
    $error = $res['error'] ?? !$res['success'];
    return $error ? sendJsonError($res['msg'] ?? 'Failed to load news categories') : sendJsonSuccess($res['msg'] ?? 'News categories loaded', $res['data'] ?? []);
}

function handleNewsCategoryAdd($postData, $conn) {
    // Clean input data
    $categoryData = cleanInputData($postData, []);
    
    $res = addNewsCategory($categoryData, $conn);
    if (!is_array($res)) return sendJsonError('Failed to save news category');
    $error = $res['error'] ?? !$res['success'];
    return $error ? sendJsonError($res['msg'] ?? 'Failed to save news category') : sendJsonSuccess($res['msg'] ?? 'News category saved', $res['data'] ?? []);
}

function handleNewsCategoryGet($categoryId, $conn) {
    if (!validateNewsCategoryId($categoryId)) return sendJsonError('Invalid ID');
    $res = getNewsCategoryByIdService($categoryId, $conn);
    if (!is_array($res)) return sendJsonError('News category not found');
    $error = $res['error'] ?? true;
    return $error ? sendJsonError($res['msg'] ?? 'News category not found') : sendJsonSuccess($res['msg'] ?? 'News category loaded', $res['data'][0] ?? null);
}

function handleNewsCategoryUpdate($postData, $conn) {
    // Clean input data
    $categoryData = cleanInputData($postData, []);
    
    $res = updateNewsCategoryService($categoryData, $conn);
    if (!is_array($res)) return sendJsonError('Failed to update news category');
    $error = $res['error'] ?? true;
    return $error ? sendJsonError($res['msg'] ?? 'Failed to update news category') : sendJsonSuccess($res['msg'] ?? 'News category updated', $res['data'] ?? []);
}

function handleNewsCategoryDelete($categoryId, $conn) {
    if (!validateNewsCategoryId($categoryId)) return sendJsonError('Invalid ID');
    $res = deleteNewsCategoryService($categoryId, $conn);
    if (!is_array($res)) return sendJsonError('Failed to delete news category');
    $error = $res['error'] ?? true;
    return $error ? sendJsonError($res['msg'] ?? 'Failed to delete news category') : sendJsonSuccess($res['msg'] ?? 'News category deleted');
}
?>

