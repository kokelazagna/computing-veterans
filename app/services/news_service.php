<?php
require_once __DIR__.'/../models/news_model.php';
require_once __DIR__.'/../validators/news_validator.php';
require_once __DIR__.'/../helpers/php_helper.php';

function addNews($data, $conn) {
    $validation = validateNewsData($data);
    if (!empty($validation)) {
        return errorMsg(implode(', ', $validation));
    }
    
    // Generate slug if not provided
    if (empty($data['slug'])) {
        $baseSlug = generateSlug($data['title']);
        $slug = $baseSlug;
        $counter = 1;
        
        // Ensure unique slug
        while (checkSlugExists($slug, null, $conn)) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        $data['slug'] = $slug;
    } else {
        // Check if slug already exists
        if (checkSlugExists($data['slug'], null, $conn)) {
            return errorMsg('A news article with this slug already exists');
        }
    }
    
    // Generate excerpt if not provided
    if (empty($data['excerpt'])) {
        $data['excerpt'] = generateExcerpt($data['content']);
    }
    
    // Set published_at if status is published and not set
    if ($data['status'] === 'published' && empty($data['published_at'])) {
        $data['published_at'] = date('Y-m-d H:i:s');
    }
    
    return insertNews($data, $conn);
}

function getAllNewsService($conn, $status = null, $categoryId = null) {
    $result = getAllNews($conn, $status, $categoryId);
    if ($result['error']) {
        return errorMsg('Failed to load news articles');
    }
    $result['msg'] = 'News articles loaded';
    return $result;
}

function getNewsByIdService($newsId, $conn) {
    if (!validateNewsId($newsId)) {
        return errorMsg('Invalid news ID');
    }
    $result = getNewsById($newsId, $conn);
    if (!$result['success']) {
        return errorMsg('News article not found');
    }
    $result['msg'] = 'News article loaded';
    return $result;
}

function updateNewsService($data, $conn) {
    if (empty($data['news_id'])) {
        return errorMsg('News ID is required for update');
    }
    
    $newsId = $data['news_id'];
    unset($data['news_id']);
    
    $validation = validateNewsData($data);
    if (!empty($validation)) {
        return errorMsg(implode(', ', $validation));
    }
    
    // Handle slug uniqueness if changed
    if (!empty($data['slug'])) {
        if (checkSlugExists($data['slug'], $newsId, $conn)) {
            return errorMsg('A news article with this slug already exists');
        }
    }
    
    // Generate excerpt if content changed and excerpt not provided
    if (!empty($data['content']) && empty($data['excerpt'])) {
        $data['excerpt'] = generateExcerpt($data['content']);
    }
    
    // Set published_at if status changed to published
    if (isset($data['status']) && $data['status'] === 'published' && empty($data['published_at'])) {
        // Check if already published
        $existing = getNewsById($newsId, $conn);
        if ($existing['success'] && empty($existing['data'][0]['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }
    }
    
    $result = updateNews($data, $newsId, $conn);
    if (!$result['success']) {
        return errorMsg('Failed to update news article');
    }
    $result['msg'] = 'News article updated';
    $result['data'] = ['news_id' => $newsId];
    return $result;
}

function deleteNewsService($newsId, $conn) {
    if (!validateNewsId($newsId)) {
        return errorMsg('Invalid news ID');
    }
    
    $result = deleteNewsById($newsId, $conn);
    if (!$result['success']) {
        return errorMsg('Failed to delete news article');
    }
    $result['msg'] = 'News article deleted';
    return $result;
}

function getPublishedNewsService($conn, $limit = null) {
    $query = "SELECT * FROM news WHERE status = 'published' ORDER BY published_at DESC";
    if ($limit) {
        $query .= " LIMIT " . (int)$limit;
    }
    $result = executeQuery($query, null, $conn);
    if ($result['error']) {
        return errorMsg('Failed to load published news');
    }
    $result['msg'] = 'Published news loaded';
    return $result;
}
?>

