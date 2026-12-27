<?php
require_once __DIR__.'/../helpers/php_helper.php';
require_once __DIR__.'/../services/category_service.php';
require_once __DIR__.'/../validators/category_validator.php';

function handleCategoryRequest($action, $data, $conn) {
    try {
        switch($action) {
            case 'list': return handleCategoryList($conn);
            case 'add': return handleCategoryAdd($data, $conn);
            case 'get': 
                $categoryId = $_GET['id'] ?? $data['id'] ?? null;
                return handleCategoryGet($categoryId, $conn);
            case 'update': return handleCategoryUpdate($data, $conn);
            case 'delete': 
                $categoryId = $data['id'] ?? null;
                return handleCategoryDelete($categoryId, $conn);
            default: return sendJsonError('Invalid action');
        }
    } catch (Exception $e) {
        return sendJsonError('Server error: ' . $e->getMessage(), 500);
    }
}

function handleCategoryList($conn) {
    $res = getAllCategoriesService($conn);
    $error = $res['error'] ?? !$res['success'];
    return $error ? sendJsonError($res['msg'] ?? 'Failed to load categories') : sendJsonSuccess($res['msg'] ?? 'Categories loaded', $res['data'] ?? []);
}

function handleCategoryAdd($postData, $conn) {
    // Clean input data
    $categoryData = cleanInputData($postData, []);
    
    $res = addCategory($categoryData, $conn);
    if (!is_array($res)) return sendJsonError('Failed to save category');
    $error = $res['error'] ?? !$res['success'];
    return $error ? sendJsonError($res['msg'] ?? 'Failed to save category') : sendJsonSuccess($res['msg'] ?? 'Category saved', $res['data'] ?? []);
}

function handleCategoryGet($categoryId, $conn) {
    if (!validateCategoryId($categoryId)) return sendJsonError('Invalid ID');
    $res = getCategoryByIdService($categoryId, $conn);
    if (!is_array($res)) return sendJsonError('Category not found');
    $error = $res['error'] ?? true;
    return $error ? sendJsonError($res['msg'] ?? 'Category not found') : sendJsonSuccess($res['msg'] ?? 'Category loaded', $res['data'] ?? null);
}

function handleCategoryUpdate($postData, $conn) {
    // Clean input data
    $categoryData = cleanInputData($postData, []);
    
    $res = updateCategoryService($categoryData, $conn);
    if (!is_array($res)) return sendJsonError('Failed to update category');
    $error = $res['error'] ?? true;
    return $error ? sendJsonError($res['msg'] ?? 'Failed to update category') : sendJsonSuccess($res['msg'] ?? 'Category updated', $res['data'] ?? []);
}

function handleCategoryDelete($categoryId, $conn) {
    if (!validateCategoryId($categoryId)) return sendJsonError('Invalid ID');
    $res = deleteCategoryService($categoryId, $conn);
    if (!is_array($res)) return sendJsonError('Failed to delete category');
    $error = $res['error'] ?? true;
    return $error ? sendJsonError($res['msg'] ?? 'Failed to delete category') : sendJsonSuccess($res['msg'] ?? 'Category deleted');
}
?>

