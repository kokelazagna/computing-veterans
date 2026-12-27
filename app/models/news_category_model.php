<?php
require_once __DIR__ . '/../helpers/php_helper.php';

// News Category CRUD operations
function insertNewsCategory($categoryData, $conn) {
    $keys = array_keys($categoryData);
    $columns = implode(',', $keys);
    $placeholders = implode(',', array_fill(0, count($keys), '?'));
    $query = "INSERT INTO news_categories ($columns) VALUES ($placeholders)";
    $result = executeQuery($query, array_values($categoryData), $conn);
    if ($result['success']) {
        $result['data']['id'] = $conn->insert_id;
    }
    return $result;
}

function updateNewsCategory($categoryData, $categoryId, $conn) {
    $setClauses = [];
    foreach (array_keys($categoryData) as $column) {
        if ($column !== 'id') $setClauses[] = "$column = ?";
    }
    $setClause = implode(', ', $setClauses);
    $values = array_values($categoryData);
    $values[] = $categoryId;
    $query = "UPDATE news_categories SET $setClause WHERE id = ?";
    return executeQuery($query, $values, $conn);
}

function deleteNewsCategoryById($categoryId, $conn) {
    // Check if category is being used by any news articles
    $checkQuery = "SELECT COUNT(*) as count FROM news WHERE category_id = ?";
    $checkResult = executeQuery($checkQuery, [$categoryId], $conn);
    
    if ($checkResult['success'] && !empty($checkResult['data']) && $checkResult['data'][0]['count'] > 0) {
        return errorMsg('Cannot delete category: It is being used by one or more news articles');
    }
    
    return executeQuery("DELETE FROM news_categories WHERE id = ?", [$categoryId], $conn);
}

function getAllNewsCategories($conn) {
    $query = "SELECT nc.*, 
        (SELECT COUNT(*) FROM news WHERE category_id = nc.id) as news_count
        FROM news_categories nc 
        ORDER BY nc.name ASC";
    return executeQuery($query, null, $conn);
}

function getNewsCategoryById($categoryId, $conn) {
    $query = "SELECT nc.*, 
        (SELECT COUNT(*) FROM news WHERE category_id = nc.id) as news_count
        FROM news_categories nc 
        WHERE nc.id = ?";
    $result = executeQuery($query, [$categoryId], $conn);
    if (!$result['success'] || empty($result['data'])) {
        return errorMsg('News category not found');
    }
    return $result;
}

function getNewsCategoryBySlug($slug, $conn) {
    $query = "SELECT * FROM news_categories WHERE slug = ?";
    $result = executeQuery($query, [$slug], $conn);
    if (!$result['success'] || empty($result['data'])) {
        return errorMsg('News category not found');
    }
    return $result;
}

function checkNewsCategorySlugExists($slug, $excludeId = null, $conn) {
    $query = "SELECT COUNT(*) as count FROM news_categories WHERE slug = ?";
    $params = [$slug];
    
    if ($excludeId) {
        $query .= " AND id != ?";
        $params[] = $excludeId;
    }
    
    $result = executeQuery($query, $params, $conn);
    if ($result['success'] && !empty($result['data'])) {
        return (int)$result['data'][0]['count'] > 0;
    }
    return false;
}
?>

