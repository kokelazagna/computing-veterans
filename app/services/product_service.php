<?php
require_once __DIR__.'/../models/product_model.php';
require_once __DIR__.'/../validators/product_validator.php';

function addProduct($data, $conn) {
    $validation = validateProductData($data);
    if (!empty($validation)) return errorMsg(implode(', ', $validation));
    
    // Generate slug if not provided
    if (empty($data['slug'])) {
        $data['slug'] = generateUniqueSlug($data['name'], null, $conn);
    } else {
        // Check if slug is unique
        if (checkSlugExists($data['slug'], null, $conn)) {
            return errorMsg('Slug already exists');
        }
    }
    
    $nestedData = $data;
    $specifications = $nestedData['specifications'] ?? [];
    $features = $nestedData['features'] ?? [];
    unset($nestedData['specifications'], $nestedData['features']);
    
    return insertProductWithChildren($nestedData, $specifications, $features, $conn);
}

function getAllProductsService($conn) {
    $result = getAllProducts($conn);
    if ($result['error']) return errorMsg('Failed to load products');
    $result['msg'] = 'Products loaded';
    return $result;
}

function getProductsPaginatedService($page = 1, $perPage = 24, $filters = [], $conn) {
    try {
        $result = getProductsPaginated($page, $perPage, $filters, $conn);
        if ($result['error']) {
            return errorMsg('Failed to load products');
        }
        
        // Ensure data is always an array
        if (!isset($result['data']) || $result['data'] === null) {
            $result['data'] = [];
        }
        
        $result['msg'] = 'Products loaded';
        return $result;
    } catch (Exception $e) {
        error_log('getProductsPaginatedService error: ' . $e->getMessage());
        return errorMsg('Failed to load products');
    }
}

function getProductByIdService($productId, $conn) {
    if (!validateProductId($productId)) return errorMsg('Invalid product ID');
    $result = getProductByIdFull($productId, $conn);
    if (!$result['success']) return errorMsg('Product not found');
    $result['msg'] = 'Product loaded';
    return $result;
}

function getProductBySlugService($slug, $conn) {
    if (empty($slug)) return errorMsg('Invalid product slug');
    $result = getProductBySlugFull($slug, $conn);
    if (!$result['success']) return errorMsg('Product not found');
    $result['msg'] = 'Product loaded';
    return $result;
}

function updateProductService($data, $conn) {
    $productId = $data['id'] ?? null;
    if (!validateProductId($productId)) return errorMsg('Valid product ID required');
    
    $validation = validateProductData($data);
    if (!empty($validation)) return errorMsg(implode(', ', $validation));
    
    // Handle slug uniqueness for updates
    if (!empty($data['slug'])) {
        if (checkSlugExists($data['slug'], $productId, $conn)) {
            return errorMsg('Slug already exists');
        }
    } else if (!empty($data['name'])) {
        // Regenerate slug from name if slug is empty but name changed
        $existing = getProductByIdFull($productId, $conn);
        if ($existing['success'] && !empty($existing['data'][0])) {
            $existingName = $existing['data'][0]['name'];
            if ($existingName !== $data['name']) {
                $data['slug'] = generateUniqueSlug($data['name'], $productId, $conn);
            }
        }
    }
    
    $nestedData = $data;
    $specifications = $nestedData['specifications'] ?? [];
    $features = $nestedData['features'] ?? [];
    unset($nestedData['specifications'], $nestedData['features'], $nestedData['id']);
    
    $existing = getProductByIdFull($productId, $conn);
    if (!$existing['success']) return errorMsg('Product not found');
    
    return updateProductWithChildren($nestedData, $specifications, $features, $productId, $conn);
}

function deleteProductService($productId, $conn) {
    if (!validateProductId($productId)) return errorMsg('Invalid product ID');
    $existing = getProductByIdService($productId, $conn);
    if (!$existing['success']) return errorMsg('Product not found');
    
    $result = deleteProductById($productId, $conn);
    if ($result['error']) return errorMsg('Delete failed');
    $result['msg'] = 'Product deleted';
    return $result;
}

/**
 * Get up to $limit products for the detail page:
 * - First prefer related products (same category, excluding current).
 * - If fewer than $limit, fill with other products (excluding current & already selected).
 */
function getDetailPageProducts($currentProduct, $limit, $conn) {
    $limit = (int)$limit;
    if ($limit <= 0) $limit = 6;
    
    $currentId = $currentProduct['id'] ?? null;
    $categoryId = $currentProduct['category_id'] ?? null;
    if (!$currentId) return errorMsg('Invalid current product');
    
    $related = ['data' => []];
    if ($categoryId) {
        $related = getRelatedProducts($categoryId, $currentId, $limit, $conn);
        if (!$related['success']) {
            $related['data'] = [];
        }
    }
    
    $relatedProducts = $related['data'] ?? [];
    $remaining = $limit - count($relatedProducts);
    
    $otherProducts = [];
    if ($remaining > 0) {
        $othersRes = getOtherProducts($currentId, $limit * 2, $conn); // fetch extra, we'll slice later
        if ($othersRes['success'] && !empty($othersRes['data'])) {
            // Exclude any already selected related products (by id)
            $relatedIds = array_column($relatedProducts, 'id');
            foreach ($othersRes['data'] as $p) {
                if (count($otherProducts) >= $remaining) break;
                if (in_array($p['id'], $relatedIds, true)) continue;
                $otherProducts[] = $p;
            }
        }
    }
    
    $final = array_slice(array_merge($relatedProducts, $otherProducts), 0, $limit);
    
    return successMsg('Detail page products loaded', [
        'related' => $relatedProducts,
        'others' => $otherProducts,
        'display' => $final
    ]);
}

// Deprecated: Categories should be accessed via category service
// Keeping for backward compatibility - redirects to category service
function getAllCategoriesService($conn) {
    require_once __DIR__.'/../services/category_service.php';
    return getAllCategoriesService($conn);
}
?>

