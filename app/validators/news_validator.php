<?php
function validateNewsData($data) {
    $errors = [];
    
    if (empty($data['title']) || strlen(trim($data['title'])) < 3) {
        $errors[] = 'Title must be at least 3 characters';
    }
    
    if (empty($data['author_name']) || strlen(trim($data['author_name'])) < 2) {
        $errors[] = 'Author name must be at least 2 characters';
    }
    
    // if (empty($data['content']) || strlen(trim(strip_tags($data['content']))) < 50) {
    //     $errors[] = 'Content must be at least 50 characters';
    // }
    
    if (!empty($data['status']) && !in_array($data['status'], ['draft', 'published', 'archived'])) {
        $errors[] = 'Status must be draft, published, or archived';
    }
    
    if (!empty($data['slug'])) {
        if (!preg_match('/^[a-z0-9-]+$/', $data['slug'])) {
            $errors[] = 'Slug can only contain lowercase letters, numbers, and hyphens';
        }
        if (strlen($data['slug']) > 255) {
            $errors[] = 'Slug must be 255 characters or less';
        }
    }
    
    return $errors;
}

function validateNewsId($id) {
    return !empty($id) && is_numeric($id) && $id > 0;
}

function generateSlug($title) {
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

function generateExcerpt($content, $length = 200) {
    $text = strip_tags($content);
    $text = preg_replace('/\s+/', ' ', $text);
    $text = trim($text);
    
    if (strlen($text) <= $length) {
        return $text;
    }
    
    return substr($text, 0, $length) . '...';
}
?>

