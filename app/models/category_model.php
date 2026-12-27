<?php
require_once __DIR__ . '/../helpers/php_helper.php';

// Category CRUD operations
function insertCategory($categoryData, $conn) {
    $keys = array_keys($categoryData);
    $columns = implode(',', $keys);
    $placeholders = implode(',', array_fill(0, count($keys), '?'));
    $query = "INSERT INTO categories ($columns) VALUES ($placeholders)";
    $result = executeQuery($query, array_values($categoryData), $conn);
    if ($result['success']) {
        $result['data']['id'] = $conn->insert_id;
    }
    return $result;
}

function updateCategory($categoryData, $categoryId, $conn) {
    $setClauses = [];
    foreach (array_keys($categoryData) as $column) {
        if ($column !== 'id') $setClauses[] = "$column = ?";
    }
    $setClause = implode(', ', $setClauses);
    $values = array_values($categoryData);
    $values[] = $categoryId;
    $query = "UPDATE categories SET $setClause WHERE id = ?";
    return executeQuery($query, $values, $conn);
}

function deleteCategoryById($categoryId, $conn) {
    // Check if category is being used by any products
    $checkQuery = "SELECT COUNT(*) as count FROM products WHERE category_id = ?";
    $checkResult = executeQuery($checkQuery, [$categoryId], $conn);
    
    if ($checkResult['success'] && !empty($checkResult['data']) && $checkResult['data'][0]['count'] > 0) {
        return errorMsg('Cannot delete category: It is being used by one or more products');
    }
    
    return executeQuery("DELETE FROM categories WHERE id = ?", [$categoryId], $conn);
}

function getAllCategories($conn) {
    $query = "SELECT c.*, 
        (SELECT COUNT(*) FROM products WHERE category_id = c.id) as products_count
        FROM categories c 
        ORDER BY c.name ASC";
    return executeQuery($query, null, $conn);
}

function getCategoryById($categoryId, $conn) {
    $query = "SELECT c.*, 
        (SELECT COUNT(*) FROM products WHERE category_id = c.id) as products_count
        FROM categories c 
        WHERE c.id = ?";
    return executeQuery($query, [$categoryId], $conn);
}
?>

