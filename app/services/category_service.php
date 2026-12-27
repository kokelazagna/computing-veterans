<?php
require_once __DIR__.'/../models/category_model.php';
require_once __DIR__.'/../validators/category_validator.php';

function addCategory($data, $conn) {
    $validation = validateCategoryData($data);
    if (!empty($validation)) return errorMsg(implode(', ', $validation));
    
    // Check if category name already exists
    $existing = getAllCategories($conn);
    if ($existing['success'] && !empty($existing['data'])) {
        foreach ($existing['data'] as $cat) {
            if (strtolower(trim($cat['name'])) === strtolower(trim($data['name']))) {
                return errorMsg('Category name already exists');
            }
        }
    }
    
    return insertCategory($data, $conn);
}

function getAllCategoriesService($conn) {
    $result = getAllCategories($conn);
    if ($result['error']) return errorMsg('Failed to load categories');
    $result['msg'] = 'Categories loaded';
    return $result;
}

function getCategoryByIdService($categoryId, $conn) {
    if (!validateCategoryId($categoryId)) return errorMsg('Invalid category ID');
    $result = getCategoryById($categoryId, $conn);
    if (!$result['success'] || empty($result['data'])) return errorMsg('Category not found');
    $result['msg'] = 'Category loaded';
    // Return single category object instead of array
    $result['data'] = $result['data'][0] ?? null;
    return $result;
}

function updateCategoryService($data, $conn) {
    $categoryId = $data['id'] ?? null;
    if (!validateCategoryId($categoryId)) return errorMsg('Valid category ID required');
    
    $validation = validateCategoryData($data);
    if (!empty($validation)) return errorMsg(implode(', ', $validation));
    
    // Check if category name already exists (excluding current category)
    $existing = getAllCategories($conn);
    if ($existing['success'] && !empty($existing['data'])) {
        foreach ($existing['data'] as $cat) {
            if ($cat['id'] != $categoryId && strtolower(trim($cat['name'])) === strtolower(trim($data['name']))) {
                return errorMsg('Category name already exists');
            }
        }
    }
    
    $existingCategory = getCategoryById($categoryId, $conn);
    if (!$existingCategory['success'] || empty($existingCategory['data'])) {
        return errorMsg('Category not found');
    }
    
    unset($data['id']);
    $result = updateCategory($data, $categoryId, $conn);
    if ($result['error']) return errorMsg('Failed to update category');
    $result['msg'] = 'Category updated';
    return $result;
}

function deleteCategoryService($categoryId, $conn) {
    if (!validateCategoryId($categoryId)) return errorMsg('Invalid category ID');
    
    $existing = getCategoryByIdService($categoryId, $conn);
    if (!$existing['success']) return errorMsg('Category not found');
    
    $result = deleteCategoryById($categoryId, $conn);
    if ($result['error']) return $result; // This may contain "in use" message
    $result['msg'] = 'Category deleted';
    return $result;
}
?>

