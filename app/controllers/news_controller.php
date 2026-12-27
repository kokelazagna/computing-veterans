<?php
require_once __DIR__.'/../services/news_service.php';
require_once __DIR__.'/../validators/news_validator.php';
require_once __DIR__.'/../config/base_path.php';

function handleNewsRequest($action, $data, $conn) {
    try {
        switch($action) {
            case 'list': return handleNewsList($conn, $data);
            case 'add': return handleNewsAdd($data, $conn);
            case 'get': 
                $newsId = $_GET['id'] ?? $data['news_id'] ?? null;
                return handleNewsGet($newsId, $conn);
            case 'getBySlug':
                $slug = $_GET['slug'] ?? $data['slug'] ?? null;
                return handleNewsGetBySlug($slug, $conn);
            case 'related':
                $newsId = $_GET['news_id'] ?? $data['news_id'] ?? null;
                $categoryId = $_GET['category_id'] ?? $data['category_id'] ?? null;
                $limit = $_GET['limit'] ?? $data['limit'] ?? 5;
                return handleRelatedNews($newsId, $categoryId, $limit, $conn);
            case 'update': return handleNewsUpdate($data, $conn);
            case 'delete': 
                $newsId = $data['news_id'] ?? null;
                return handleNewsDelete($newsId, $conn);
            case 'upload-image': return handleNewsImageUpload();
            default: return sendJsonError('Invalid action');
        }
    } catch (Exception $e) {
        error_log('News controller error: ' . $e->getMessage());
        return sendJsonError('Server error', 500);
    } catch (Error $e) {
        error_log('News controller fatal error: ' . $e->getMessage());
        return sendJsonError('Server error', 500);
    }
}

function handleNewsList($conn, $data = []) {
    $status = $data['status'] ?? $_GET['status'] ?? null;
    $categoryId = $data['category_id'] ?? $_GET['category_id'] ?? null;
    $res = getAllNewsService($conn, $status, $categoryId);

    // If a status filter is applied and returns empty, fall back to all news to avoid blank UI in prod
    if (($res['success'] ?? false) && empty($res['data']) && $status) {
        $fallback = getAllNewsService($conn, null, $categoryId);
        $res = $fallback;
        $res['msg'] = ($fallback['msg'] ?? 'News loaded') . ' (fallback without status filter)';
    }

    $error = $res['error'] ?? !$res['success'];
    return $error
        ? sendJsonError($res['msg'] ?? 'Failed to load news')
        : sendJsonSuccess($res['msg'] ?? 'News loaded', $res['data'] ?? []);
}

function handleNewsAdd($postData, $conn) {
    $imageName = '';
    
    // Handle featured image upload
    if (!empty($_FILES['featured_image']['name'])) {
        $uploadResult = uploadNewsFeaturedImage($_FILES['featured_image']);
        if (!$uploadResult['success']) {
            return sendJsonError($uploadResult['msg']);
        }
        $imageName = $uploadResult['data'];
    }
    
    $postData['featured_image'] = $imageName;
    
    // Clean input data - exclude helper fields (but keep content as-is, don't escape it)
    $newsData = cleanInputData(
        $postData,
        ['existing_image', 'featured_image', 'content']
    );
    
    // Manually add featured_image field (it's excluded from cleaning but needs to be included)
    if (isset($postData['featured_image'])) {
        $newsData['featured_image'] = $postData['featured_image'];
    }
    
    // Manually add content field (it's HTML, don't escape it)
    // Content comes from FormData, preserve it exactly as-is
    if (isset($postData['content']) && $postData['content'] !== '') {
        $newsData['content'] = $postData['content'];
    } else {
        return sendJsonError('Article content is required');
    }
    
    // Set status (default to draft if not provided)
    if (empty($newsData['status'])) {
        $newsData['status'] = 'draft';
    }
    
    try {
        $res = addNews($newsData, $conn);
        if (!is_array($res)) {
            return sendJsonError('Failed to save news article');
        }
        $error = $res['error'] ?? !$res['success'];
        return $error ? sendJsonError($res['msg'] ?? 'Failed to save news article') : sendJsonSuccess($res['msg'] ?? 'News article saved', $res['data'] ?? []);
    } catch (Exception $e) {
        error_log('Error in handleNewsAdd: ' . $e->getMessage());
        return sendJsonError('Failed to save news article', 500);
    } catch (Error $e) {
        error_log('Fatal error in handleNewsAdd: ' . $e->getMessage());
        return sendJsonError('Failed to save news article', 500);
    }
}

function handleNewsGet($newsId, $conn) {
    if (!validateNewsId($newsId)) return sendJsonError('Invalid ID');
    $res = getNewsByIdService($newsId, $conn);
    if (!is_array($res)) return sendJsonError('News article not found');
    $error = $res['error'] ?? true;
    return $error ? sendJsonError($res['msg'] ?? 'News article not found') : sendJsonSuccess($res['msg'] ?? 'News article loaded', $res['data'][0] ?? null);
}

function handleNewsGetBySlug($slug, $conn) {
    require_once __DIR__.'/../models/news_model.php';
    if (empty($slug)) return sendJsonError('Invalid slug');
    $res = getNewsBySlug($slug, $conn);
    if (!is_array($res)) return sendJsonError('News article not found');
    $error = $res['error'] ?? true;
    if (!$error && !empty($res['data'])) {
        // Increment views
        incrementNewsViews($res['data'][0]['news_id'], $conn);
    }
    return $error ? sendJsonError($res['msg'] ?? 'News article not found') : sendJsonSuccess($res['msg'] ?? 'News article loaded', $res['data'][0] ?? null);
}

function handleRelatedNews($newsId, $categoryId, $limit, $conn) {
    require_once __DIR__.'/../models/news_model.php';
    if (empty($categoryId)) return sendJsonError('Category ID is required');
    $limit = (int)$limit;
    if ($limit <= 0 || $limit > 20) $limit = 5;
    $res = getRelatedNews($newsId, $categoryId, $limit, $conn);
    if (!is_array($res)) return sendJsonError('Failed to load related articles');
    $error = $res['error'] ?? !$res['success'];
    return $error ? sendJsonError($res['msg'] ?? 'Failed to load related articles') : sendJsonSuccess($res['msg'] ?? 'Related articles loaded', $res['data'] ?? []);
}

function handleNewsUpdate($postData, $conn) {
    $imageName = $postData['existing_image'] ?? '';
    
    // Handle featured image upload if new image provided
    if (!empty($_FILES['featured_image']['name'])) {
        $uploadResult = uploadNewsFeaturedImage($_FILES['featured_image']);
        if (!$uploadResult['success']) {
            return sendJsonError($uploadResult['msg']);
        }
        $imageName = $uploadResult['data'];
    }
    
    $postData['featured_image'] = $imageName;
    
    // Clean input data - exclude helper fields (but keep content as-is, don't escape it)
    $newsData = cleanInputData(
        $postData,
        ['existing_image', 'featured_image']
    );
    
    // Manually add featured_image field (it's excluded from cleaning but needs to be included)
    if (isset($postData['featured_image'])) {
        $newsData['featured_image'] = $postData['featured_image'];
    }
    
    // Manually add content field (it's HTML, don't escape it)
    if (isset($postData['content'])) {
        $newsData['content'] = $postData['content'];
    } else {
        return sendJsonError('Content is required');
    }
    
    try {
        $res = updateNewsService($newsData, $conn);
        if (!is_array($res)) {
            return sendJsonError('Failed to update news article');
        }
        $error = $res['error'] ?? !$res['success'];
        return $error ? sendJsonError($res['msg'] ?? 'Failed to update news article') : sendJsonSuccess($res['msg'] ?? 'News article updated', $res['data'] ?? []);
    } catch (Exception $e) {
        error_log('Error in handleNewsUpdate: ' . $e->getMessage());
        return sendJsonError('Failed to update news article', 500);
    }
}

function handleNewsDelete($newsId, $conn) {
    if (!validateNewsId($newsId)) return sendJsonError('Invalid ID');
    $res = deleteNewsService($newsId, $conn);
    if (!is_array($res)) return sendJsonError('Failed to delete news article');
    $error = $res['error'] ?? !$res['success'];
    return $error ? sendJsonError($res['msg'] ?? 'Failed to delete news article') : sendJsonSuccess($res['msg'] ?? 'News article deleted');
}

// Handle CKEditor image uploads (content images)
function handleNewsImageUpload() {
    if (!isset($_FILES['upload']) || $_FILES['upload']['error'] !== UPLOAD_ERR_OK) {
        return sendJsonError('Invalid file upload');
    }
    
    $uploadResult = uploadNewsContentImage($_FILES['upload']);
    if (!$uploadResult['success']) {
        return sendJsonError($uploadResult['msg']);
    }
    
    // CKEditor expects this format
    // Use absolute path from root (not baseUrl) so it works in both local and production
    // CKEditor saves the exact URL in the database, so we need it to be environment-agnostic
    $imageUrl = '/assets/public/images/news_content/' . $uploadResult['data'];
    
    header('Content-Type: application/json');
    echo json_encode([
        'uploaded' => true,
        'url' => $imageUrl
    ], JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

// Upload featured image (similar to service_image)
function uploadNewsFeaturedImage($file) {
    if (!isset($file) || empty($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => true, 'data' => null, 'msg' => 'Invalid file'];
    }
    
    $fname = basename($file['name']);
    $ftype = $file['type'];
    $fsize = $file['size'];
    $tname = $file['tmp_name'];
    
    if (empty($tname) || !is_uploaded_file($tname)) {
        return ['success' => false, 'error' => true, 'data' => null, 'msg' => 'File not found'];
    }
    
    $allowed_size = 5 * 1024 * 1024; // 5MB
    $uploaded_size = round($fsize / 1024 / 1024, 2);
    if ($fsize > $allowed_size) {
        return [
            'success' => false,
            'error' => true,
            'data' => null,
            'msg' => "Too large file, uploaded: {$uploaded_size}MB - Max allowed size: 5MB"
        ];
    }
    
    $allowed_type = ['png', 'jpeg', 'gif', 'jpg'];
    $up_ftype_ext = pathinfo($fname, PATHINFO_EXTENSION);
    if (!in_array(strtolower($up_ftype_ext), $allowed_type)) {
        return [
            'success' => false,
            'error' => true,
            'data' => null,
            'msg' => 'Only png, jpeg, gif, jpg files allowed'
        ];
    }
    
    $upload_path = 'assets/public/images/news_imgs/';
    
    if (!file_exists($upload_path)) {
        mkdir($upload_path, 0777, true);
    }
    
    $new_name = 'NEWS_IMG' . uniqid() . '.' . $up_ftype_ext;
    $upload_file = $upload_path . $new_name;
    
    if (!move_uploaded_file($tname, $upload_file)) {
        return [
            'success' => false,
            'error' => true,
            'data' => null,
            'msg' => 'Failed to upload file'
        ];
    }
    
    return [
        'success' => true,
        'error' => false,
        'data' => $new_name,
        'msg' => "File saved successfully at: {$upload_path}"
    ];
}

// Upload content image (for CKEditor)
function uploadNewsContentImage($file) {
    if (!isset($file) || empty($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => true, 'data' => null, 'msg' => 'Invalid file'];
    }
    
    $fname = basename($file['name']);
    $fsize = $file['size'];
    $tname = $file['tmp_name'];
    
    if (empty($tname) || !is_uploaded_file($tname)) {
        return ['success' => false, 'error' => true, 'data' => null, 'msg' => 'File not found'];
    }
    
    $allowed_size = 5 * 1024 * 1024; // 5MB
    if ($fsize > $allowed_size) {
        return [
            'success' => false,
            'error' => true,
            'data' => null,
            'msg' => 'File too large (max 5MB)'
        ];
    }
    
    $allowed_type = ['png', 'jpeg', 'gif', 'jpg'];
    $up_ftype_ext = pathinfo($fname, PATHINFO_EXTENSION);
    if (!in_array(strtolower($up_ftype_ext), $allowed_type)) {
        return [
            'success' => false,
            'error' => true,
            'data' => null,
            'msg' => 'Only image files allowed'
        ];
    }
    
    $upload_path = 'assets/public/images/news_content/';
    
    if (!file_exists($upload_path)) {
        mkdir($upload_path, 0777, true);
    }
    
    $new_name = 'CONTENT_' . uniqid() . '.' . $up_ftype_ext;
    $upload_file = $upload_path . $new_name;
    
    if (!move_uploaded_file($tname, $upload_file)) {
        return [
            'success' => false,
            'error' => true,
            'data' => null,
            'msg' => 'Failed to upload file'
        ];
    }
    
    return [
        'success' => true,
        'error' => false,
        'data' => $new_name,
        'msg' => 'Image uploaded successfully'
    ];
}
?>

