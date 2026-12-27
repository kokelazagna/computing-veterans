<?php
require_once __DIR__.'/../models/news_category_model.php';
require_once __DIR__.'/../validators/news_category_validator.php';
require_once __DIR__.'/../helpers/php_helper.php';

function addNewsCategory($data, $conn) {
    $validation = validateNewsCategoryData($data);
    if (!empty($validation)) {
        return errorMsg(implode(', ', $validation));
    }
    
    // Generate slug if not provided
    if (empty($data['slug'])) {
        // Simple slug generation
        $slug = strtolower(trim($data['name']));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');
        $baseSlug = $slug;
        $counter = 1;
        
        // Ensure unique slug
        while (checkNewsCategorySlugExists($slug, null, $conn)) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        $data['slug'] = $slug;
    } else {
        // Check if slug already exists
        if (checkNewsCategorySlugExists($data['slug'], null, $conn)) {
            return errorMsg('A news category with this slug already exists');
        }
    }
    
    // Check if category name already exists
    $existing = getAllNewsCategories($conn);
    if ($existing['success'] && !empty($existing['data'])) {
        foreach ($existing['data'] as $cat) {
            if (strtolower(trim($cat['name'])) === strtolower(trim($data['name']))) {
                return errorMsg('Category name already exists');
            }
        }
    }
    
    return insertNewsCategory($data, $conn);
}

function getAllNewsCategoriesService($conn) {
    $result = getAllNewsCategories($conn);
    if ($result['error']) {
        return errorMsg('Failed to load news categories');
    }
    $result['msg'] = 'News categories loaded';
    return $result;
}

function getNewsCategoryByIdService($categoryId, $conn) {
    if (!validateNewsCategoryId($categoryId)) {
        return errorMsg('Invalid news category ID');
    }
    $result = getNewsCategoryById($categoryId, $conn);
    if (!$result['success']) {
        return errorMsg('News category not found');
    }
    $result['msg'] = 'News category loaded';
    return $result;
}

function updateNewsCategoryService($data, $conn) {
    if (empty($data['id'])) {
        return errorMsg('Category ID is required for update');
    }
    
    $categoryId = $data['id'];
    unset($data['id']);
    
    $validation = validateNewsCategoryData($data);
    if (!empty($validation)) {
        return errorMsg(implode(', ', $validation));
    }
    
    // Handle slug uniqueness if changed
    if (!empty($data['slug'])) {
        if (checkNewsCategorySlugExists($data['slug'], $categoryId, $conn)) {
            return errorMsg('A news category with this slug already exists');
        }
    }
    
    $result = updateNewsCategory($data, $categoryId, $conn);
    if (!$result['success']) {
        return errorMsg('Failed to update news category');
    }
    $result['msg'] = 'News category updated';
    $result['data'] = ['id' => $categoryId];
    return $result;
}

function deleteNewsCategoryService($categoryId, $conn) {
    if (!validateNewsCategoryId($categoryId)) {
        return errorMsg('Invalid news category ID');
    }
    
    $result = deleteNewsCategoryById($categoryId, $conn);
    if (!$result['success']) {
        return errorMsg('Failed to delete news category');
    }
    $result['msg'] = 'News category deleted';
    return $result;
}
?>

