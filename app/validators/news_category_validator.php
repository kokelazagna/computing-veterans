<?php
function validateNewsCategoryData($data) {
    $errors = [];
    
    if (empty($data['name']) || strlen($data['name']) < 2) {
        $errors[] = 'Category name must be at least 2 characters';
    }
    
    if (strlen($data['name'] ?? '') > 100) {
        $errors[] = 'Category name must not exceed 100 characters';
    }
    
    // Description is optional, but if provided, validate length
    if (!empty($data['description']) && strlen($data['description']) > 5000) {
        $errors[] = 'Description must not exceed 5000 characters';
    }
    
    return $errors;
}

function validateNewsCategoryId($id) {
    return !empty($id) && is_numeric($id) && $id > 0;
}
?>

