<?php
require_once __DIR__.'/../helpers/php_helper.php';
require_once __DIR__.'/../services/product_service.php';
require_once __DIR__.'/../validators/product_validator.php';

function handleProductRequest($action, $data, $conn) {
    try {
        switch($action) {
            case 'list': return handleProductList($conn);
            case 'add': return handleProductAdd($data, $conn);
            case 'get': 
                $productId = $_GET['id'] ?? $data['id'] ?? null;
                return handleProductGet($productId, $conn);
            case 'update': return handleProductUpdate($data, $conn);
            case 'delete': 
                $productId = $data['id'] ?? null;
                return handleProductDelete($productId, $conn);
            case 'categories': return handleCategoriesList($conn);
            default:
                // If action is not a known API action, treat it as product slug
                // URL format: route.php?url=product/{slug}
                return handleProductDetailPage($action, $conn);
        }
    } catch (Exception $e) {
        return sendJsonError('Server error: ' . $e->getMessage(), 500);
    }
}

function handleProductList($conn) {
    // Clean any output before sending JSON
    if (ob_get_level() > 0) {
        ob_clean();
    }
    
    // Check if pagination is requested
    $page = isset($_GET['page']) && $_GET['page'] !== '' ? (int)$_GET['page'] : null;
    $perPage = isset($_GET['per_page']) && $_GET['per_page'] !== '' ? (int)$_GET['per_page'] : 24;
    
    // Build filters from query params
    $filters = [];
    if (!empty($_GET['category_id'])) $filters['category_id'] = $_GET['category_id'];
    if (!empty($_GET['brand'])) $filters['brand'] = $_GET['brand'];
    if (!empty($_GET['search'])) $filters['search'] = $_GET['search'];
    if (isset($_GET['in_stock']) && $_GET['in_stock'] === '1') $filters['in_stock'] = true;
    if (isset($_GET['new_arrivals']) && $_GET['new_arrivals'] === '1') $filters['new_arrivals'] = true;
    
    // Use paginated endpoint if page is specified, otherwise return all (backward compatibility)
    if ($page !== null && $page > 0) {
        try {
            $res = getProductsPaginatedService($page, $perPage, $filters, $conn);
            $error = $res['error'] ?? !$res['success'];
            if ($error) {
                return sendJsonError($res['msg'] ?? 'Failed to load products');
            }
            $responseData = [
                'products' => $res['data'] ?? [],
                'pagination' => $res['pagination'] ?? []
            ];
            return sendJsonSuccess($res['msg'] ?? 'Products loaded', $responseData);
        } catch (Exception $e) {
            error_log('handleProductList error: ' . $e->getMessage());
            return sendJsonError('Failed to load products');
        }
    } else {
        // Backward compatibility - return all products
        try {
            $res = getAllProductsService($conn);
            $error = $res['error'] ?? !$res['success'];
            return $error ? sendJsonError($res['msg'] ?? 'Failed to load products') : sendJsonSuccess($res['msg'] ?? 'Products loaded', $res['data'] ?? []);
        } catch (Exception $e) {
            error_log('handleProductList error: ' . $e->getMessage());
            return sendJsonError('Failed to load products');
        }
    }
}

function handleProductAdd($postData, $conn) {
    $imageName = '';
    if (!empty($_FILES['product_image']['name'])) {
        $uploadResult = uploadProductImage($_FILES['product_image']);
        if (!$uploadResult['success']) {
            return sendJsonError($uploadResult['msg']);
        }
        $imageName = $uploadResult['data'];
    }
    $postData['image'] = $imageName;

    // Parse JSON (specifications_json, features_json from $_POST)
    $specifications = json_decode($postData['specifications_json'] ?? '[]', true) ?? [];
    $features = json_decode($postData['features_json'] ?? '[]', true) ?? [];

    // Clean input data - exclude helper fields
    $productData = cleanInputData(
        $postData,
        ['specifications_json', 'features_json', 'existing_image', 'product_image']
    );
    $productData['specifications'] = $specifications;
    $productData['features'] = $features;

    $res = addProduct($productData, $conn);
    if (!is_array($res)) return sendJsonError('Failed to save product');
    $error = $res['error'] ?? !$res['success'];
    return $error ? sendJsonError($res['msg'] ?? 'Failed to save product') : sendJsonSuccess($res['msg'] ?? 'Product saved', $res['data'] ?? []);
}

function handleProductGet($productId, $conn) {
    if (!validateProductId($productId)) return sendJsonError('Invalid ID');
    $res = getProductByIdService($productId, $conn);
    if (!is_array($res)) return sendJsonError('Product not found');
    $error = $res['error'] ?? true;
    return $error ? sendJsonError($res['msg'] ?? 'Product not found') : sendJsonSuccess($res['msg'] ?? 'Product loaded', $res['data'][0] ?? null);
}

// Render product detail page by slug (HTML, not JSON)
function handleProductDetailPage($slug, $conn) {
    require_once __DIR__ . '/../config/base_path.php';
    
    if (empty($slug)) {
        header('Location: ' . baseUrl('view/products'));
        exit;
    }
    
    $res = getProductBySlugService($slug, $conn);
    if (!$res['success'] || empty($res['data'][0])) {
        http_response_code(404);
        echo 'Product not found';
        exit;
    }
    
    $product = $res['data'][0];
    
    // Load related / other products for the detail page
    $relatedRes = getDetailPageProducts($product, 6, $conn);
    $detailProducts = $relatedRes['success'] ? ($relatedRes['data']['display'] ?? []) : [];
    
    // Make data available to the view
    $GLOBALS['product'] = $product;
    $GLOBALS['otherProducts'] = $detailProducts;
    
    require __DIR__ . '/../views/pages/products/product_detail.php';
    exit;
}

function handleProductUpdate($postData, $conn) {
    $imageName = $postData['existing_image'] ?? '';
    if (!empty($_FILES['product_image']['name'])) {
        $uploadResult = uploadProductImage($_FILES['product_image']);
        if (!$uploadResult['success']) {
            return sendJsonError($uploadResult['msg']);
        }
        $imageName = $uploadResult['data'];
    }
    $postData['image'] = $imageName;

    // Parse JSON
    $specifications = json_decode($postData['specifications_json'] ?? '[]', true) ?? [];
    $features = json_decode($postData['features_json'] ?? '[]', true) ?? [];

    // Clean input data
    $productData = cleanInputData(
        $postData,
        ['specifications_json', 'features_json', 'existing_image', 'product_image']
    );
    $productData['specifications'] = $specifications;
    $productData['features'] = $features;

    $res = updateProductService($productData, $conn);
    if (!is_array($res)) return sendJsonError('Failed to update product');
    $error = $res['error'] ?? true;
    return $error ? sendJsonError($res['msg'] ?? 'Failed to update product') : sendJsonSuccess($res['msg'] ?? 'Product updated', $res['data'] ?? []);
}

function handleProductDelete($productId, $conn) {
    if (!validateProductId($productId)) return sendJsonError('Invalid ID');
    $res = deleteProductService($productId, $conn);
    if (!is_array($res)) return sendJsonError('Failed to delete product');
    $error = $res['error'] ?? true;
    return $error ? sendJsonError($res['msg'] ?? 'Failed to delete product') : sendJsonSuccess($res['msg'] ?? 'Product deleted');
}

function handleCategoriesList($conn) {
    // This endpoint is deprecated - use /category/list instead
    // Keeping for backward compatibility
    require_once __DIR__.'/../services/category_service.php';
    $res = getAllCategoriesService($conn);
    $error = $res['error'] ?? !$res['success'];
    return $error ? sendJsonError($res['msg'] ?? 'Failed to load categories') : sendJsonSuccess($res['msg'] ?? 'Categories loaded', $res['data'] ?? []);
}

// Product image upload helper
function uploadProductImage($file) {
    if (!isset($file) || empty($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success'=>false,'error'=>true,'data'=>null,'msg'=>"Invalid file"];
    }
    $fname = basename($file['name']);
    $ftype = $file['type'];
    $fsize = $file['size'];
    $tname = $file['tmp_name'];

    if (empty($tname) || !is_uploaded_file($tname)) {
        return ['success'=>false,'error'=>true,'data'=>null,'msg'=>"file not found"];
    }

    $allowed_size = 5 * 1024 * 1024; // 5MB
    $uploaded_size = round($fsize/1024/1024,2);
    if ($fsize > $allowed_size) {
        return [
            'success'=>false,
            'error'=>true,
            'data'=>null,
            'msg'=>"Too large file, uploaded: {$uploaded_size}MB - Max allowed size: 5MB"
        ];
    }

    $allowed_type = ['png','jpeg','gif','jpg'];
    $up_ftype_ext = pathinfo($fname, PATHINFO_EXTENSION);
    if (!in_array(strtolower($up_ftype_ext), $allowed_type)) {
        return [
            'success'=>false,
            'error'=>true,
            'data'=>null,
            'msg'=>"only png,jpeg,gif,jpg file allowed"
        ];
    }

    $upload_path = 'assets/public/images/product_imgs/';

    if (!file_exists($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

    $new_name = 'PRODUCT_IMG' . uniqid() . '.' . $up_ftype_ext;
    $upload_file = $upload_path . $new_name;

    if (!move_uploaded_file($tname, $upload_file)) {
        return [
            'success'=>false,
            'error'=>true,
            'data'=>null,
            'msg'=>"Failed to Upload file"
        ];
    }

    return [
        'success'=>true,
        'error'=>false,
        'data'=>$new_name,
        'msg'=>"file saved successfully at: {$upload_path}"
    ];
}
?>

