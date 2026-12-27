<?php
function validateProductData($data) {
    $errors = [];
    
    if (empty($data['name']) || strlen($data['name']) < 3) {
        $errors[] = 'Product name must be at least 3 characters';
    }
    
    if (empty($data['price']) || !is_numeric($data['price']) || $data['price'] < 0) {
        $errors[] = 'Valid price is required';
    }
    
    if (isset($data['stock_quantity']) && (!is_numeric($data['stock_quantity']) || $data['stock_quantity'] < 0)) {
        $errors[] = 'Stock quantity must be a valid number';
    }
    
    if (!empty($data['category_id']) && (!is_numeric($data['category_id']) || $data['category_id'] < 1)) {
        $errors[] = 'Invalid category';
    }
    
    if (!empty($data['slug']) && (strlen($data['slug']) < 3 || !preg_match('/^[a-z0-9-]+$/', $data['slug']))) {
        $errors[] = 'Slug must be lowercase alphanumeric with hyphens only';
    }
    
    // Validate specifications
    if (!empty($data['specifications'])) {
        foreach ($data['specifications'] as $spec) {
            if (empty($spec['spec_name'])) {
                $errors[] = 'All specifications must have a name';
            }
            if (empty($spec['spec_value'])) {
                $errors[] = 'All specifications must have a value';
            }
        }
    }
    
    // Validate features
    if (!empty($data['features'])) {
        foreach ($data['features'] as $feature) {
            if (empty($feature['title'])) {
                $errors[] = 'All features must have a title';
            }
        }
    }
    
    return $errors;
}

function validateProductId($id) {
    return !empty($id) && is_numeric($id) && $id > 0;
}

function validateCategoryId($id) {
    return !empty($id) && is_numeric($id) && $id > 0;
}
?>

