<?php
require_once __DIR__ . '/../helpers/php_helper.php';

function insertNews($newsData, $conn) {
    $keys = array_keys($newsData);
    $columns = implode(',', $keys);
    $placeholders = implode(',', array_fill(0, count($keys), '?'));
    $query = "INSERT INTO news ($columns) VALUES ($placeholders)";
    $result = executeQuery($query, array_values($newsData), $conn);
    if ($result['success']) {
        $result['data']['news_id'] = $conn->insert_id;
    }
    return $result;
}

function updateNews($newsData, $newsId, $conn) {
    $setClauses = [];
    foreach (array_keys($newsData) as $column) {
        if ($column !== 'news_id') $setClauses[] = "$column = ?";
    }
    $setClause = implode(', ', $setClauses);
    $values = array_values($newsData);
    $values[] = $newsId;
    $query = "UPDATE news SET $setClause WHERE news_id = ?";
    return executeQuery($query, $values, $conn);
}

function deleteNewsById($newsId, $conn) {
    return executeQuery("DELETE FROM news WHERE news_id = ?", [$newsId], $conn);
}

function getAllNews($conn, $status = null, $categoryId = null) {
    $query = "SELECT n.*, 
        nc.id as category_id_full, 
        nc.name as category_name, 
        nc.slug as category_slug 
        FROM news n 
        LEFT JOIN news_categories nc ON n.category_id = nc.id";
    $params = [];
    $conditions = [];
    
    if ($status) {
        $conditions[] = "n.status = ?";
        $params[] = $status;
    }
    
    if ($categoryId) {
        $conditions[] = "n.category_id = ?";
        $params[] = $categoryId;
    }
    
    if (!empty($conditions)) {
        $query .= " WHERE " . implode(" AND ", $conditions);
    }
    
    $query .= " ORDER BY n.created_at DESC";
    return executeQuery($query, empty($params) ? null : $params, $conn);
}

function getNewsById($newsId, $conn) {
    $query = "SELECT n.*, 
        nc.id as category_id_full, 
        nc.name as category_name, 
        nc.slug as category_slug 
        FROM news n 
        LEFT JOIN news_categories nc ON n.category_id = nc.id 
        WHERE n.news_id = ?";
    $result = executeQuery($query, [$newsId], $conn);
    if (!$result['success'] || empty($result['data'])) {
        return errorMsg('News article not found');
    }
    return $result;
}

function getNewsBySlug($slug, $conn) {
    $query = "SELECT n.*, 
        nc.id as category_id_full, 
        nc.name as category_name, 
        nc.slug as category_slug 
        FROM news n 
        LEFT JOIN news_categories nc ON n.category_id = nc.id 
        WHERE n.slug = ?";
    $result = executeQuery($query, [$slug], $conn);
    if (!$result['success'] || empty($result['data'])) {
        return errorMsg('News article not found');
    }
    return $result;
}

function getRelatedNews($newsId, $categoryId, $limit = 5, $conn) {
    $query = "SELECT n.*, 
        nc.id as category_id_full, 
        nc.name as category_name, 
        nc.slug as category_slug 
        FROM news n 
        LEFT JOIN news_categories nc ON n.category_id = nc.id 
        WHERE n.category_id = ? AND n.news_id != ? AND n.status = 'published'
        ORDER BY n.created_at DESC 
        LIMIT ?";
    return executeQuery($query, [$categoryId, $newsId, $limit], $conn);
}

function incrementNewsViews($newsId, $conn) {
    $query = "UPDATE news SET views = views + 1 WHERE news_id = ?";
    return executeQuery($query, [$newsId], $conn);
}

function checkSlugExists($slug, $excludeId = null, $conn) {
    $query = "SELECT COUNT(*) as count FROM news WHERE slug = ?";
    $params = [$slug];
    
    if ($excludeId) {
        $query .= " AND news_id != ?";
        $params[] = $excludeId;
    }
    
    $result = executeQuery($query, $params, $conn);
    if ($result['success'] && !empty($result['data'])) {
        return (int)$result['data'][0]['count'] > 0;
    }
    return false;
}
?>

