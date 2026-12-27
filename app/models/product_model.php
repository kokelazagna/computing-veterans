<?php
require_once __DIR__ . '/../helpers/php_helper.php';

// Product CRUD
function insertProduct($productData, $conn) {
    $keys = array_keys($productData);
    $columns = implode(',', $keys);
    $placeholders = implode(',', array_fill(0, count($keys), '?'));
    $query = "INSERT INTO products ($columns) VALUES ($placeholders)";
    $result = executeQuery($query, array_values($productData), $conn);
    if ($result['success']) {
        $result['data']['id'] = $conn->insert_id;
    }
    return $result;
}

function updateProduct($productData, $productId, $conn) {
    $setClauses = [];
    foreach (array_keys($productData) as $column) {
        if ($column !== 'id') $setClauses[] = "$column = ?";
    }
    $setClause = implode(', ', $setClauses);
    $values = array_values($productData);
    $values[] = $productId;
    $query = "UPDATE products SET $setClause WHERE id = ?";
    return executeQuery($query, $values, $conn);
}

function deleteProductById($productId, $conn) {
    return executeQuery("DELETE FROM products WHERE id = ?", [$productId], $conn);
}

function getAllProducts($conn) {
    $query = "SELECT p.*, 
        c.name as category_name,
        (SELECT COUNT(*) FROM product_specifications WHERE product_id = p.id) as specs_count,
        (SELECT COUNT(*) FROM product_features WHERE product_id = p.id) as features_count
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY p.created_at DESC";
    return executeQuery($query, null, $conn);
}

// Paginated product list with filters
function getProductsPaginated($page = 1, $perPage = 24, $filters = [], $conn) {
    $page = max(1, (int)$page);
    $perPage = max(1, min(100, (int)$perPage)); // Limit max per page
    $offset = ($page - 1) * $perPage;
    
    // Build WHERE clause from filters
    $whereConditions = [];
    $params = [];
    
    if (!empty($filters['category_id'])) {
        $whereConditions[] = "p.category_id = ?";
        $params[] = $filters['category_id'];
    }
    
    if (!empty($filters['brand'])) {
        $whereConditions[] = "p.brand = ?";
        $params[] = $filters['brand'];
    }
    
    if (!empty($filters['search'])) {
        $whereConditions[] = "(p.name LIKE ? OR p.brand LIKE ? OR p.description LIKE ?)";
        $searchTerm = '%' . $filters['search'] . '%';
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    if (isset($filters['in_stock']) && $filters['in_stock'] === true) {
        $whereConditions[] = "p.stock_quantity > 0";
    }
    
    if (!empty($filters['new_arrivals'])) {
        $whereConditions[] = "p.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
    }
    
    $whereClause = !empty($whereConditions) ? "WHERE " . implode(" AND ", $whereConditions) : "";
    
    // Get total count for pagination (use separate params array to avoid conflicts)
    $countParams = [];
    foreach ($params as $param) {
        $countParams[] = $param;
    }
    
    $countQuery = "SELECT COUNT(*) as total 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        $whereClause";
    $countResult = executeQuery($countQuery, $countParams, $conn);
    $total = 0;
    if ($countResult['success'] && !empty($countResult['data']) && is_array($countResult['data'])) {
        $total = isset($countResult['data'][0]['total']) ? (int)$countResult['data'][0]['total'] : 0;
    }
    
    // Get paginated products
    $query = "SELECT p.*, 
        c.name as category_name,
        (SELECT COUNT(*) FROM product_specifications WHERE product_id = p.id) as specs_count,
        (SELECT COUNT(*) FROM product_features WHERE product_id = p.id) as features_count
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id
        $whereClause
        ORDER BY p.created_at DESC
        LIMIT ? OFFSET ?";
    
    $params[] = $perPage;
    $params[] = $offset;
    
    $result = executeQuery($query, $params, $conn);
    
    // Ensure data is always an array
    if (!isset($result['data']) || $result['data'] === null) {
        $result['data'] = [];
    }
    
    if ($result['success']) {
        $result['pagination'] = [
            'page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $total > 0 ? ceil($total / $perPage) : 0,
            'has_next' => ($page * $perPage) < $total,
            'has_prev' => $page > 1
        ];
    }
    
    return $result;
}

function getProductByIdFull($productId, $conn) {
    $query = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.id = ?";
    $productResult = executeQuery($query, [$productId], $conn);
    if (!$productResult['success'] || empty($productResult['data'])) return errorMsg('Product not found');
    
    // Specifications
    $specsQuery = "SELECT * FROM product_specifications WHERE product_id = ? ORDER BY id";
    $specs = executeQuery($specsQuery, [$productId], $conn);
    
    // Features
    $featuresQuery = "SELECT * FROM product_features WHERE product_id = ? ORDER BY id";
    $features = executeQuery($featuresQuery, [$productId], $conn);
    
    $productResult['data'][0]['specifications'] = $specs['data'] ?? [];
    $productResult['data'][0]['features'] = $features['data'] ?? [];
    
    return $productResult;
}

// Get single product by slug (with specifications & features)
function getProductBySlugFull($slug, $conn) {
    $query = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.slug = ?";
    $productResult = executeQuery($query, [$slug], $conn);
    if (!$productResult['success'] || empty($productResult['data'])) return errorMsg('Product not found');
    
    $productId = $productResult['data'][0]['id'];
    
    // Specifications
    $specsQuery = "SELECT * FROM product_specifications WHERE product_id = ? ORDER BY id";
    $specs = executeQuery($specsQuery, [$productId], $conn);
    
    // Features
    $featuresQuery = "SELECT * FROM product_features WHERE product_id = ? ORDER BY id";
    $features = executeQuery($featuresQuery, [$productId], $conn);
    
    $productResult['data'][0]['specifications'] = $specs['data'] ?? [];
    $productResult['data'][0]['features'] = $features['data'] ?? [];
    
    return $productResult;
}

// Product Specifications
function insertProductSpecifications($productId, $specifications, $conn) {
    if (empty($specifications)) return ['success' => true];
    $values = [];
    foreach ($specifications as $spec) {
        $values[] = [$productId, $spec['spec_name'] ?? '', $spec['spec_value'] ?? ''];
    }
    $placeholders = implode(',', array_fill(0, count($specifications), '(?,?,?)'));
    $query = "INSERT INTO product_specifications (product_id, spec_name, spec_value) VALUES $placeholders";
    $flatValues = [];
    foreach ($values as $v) $flatValues = array_merge($flatValues, $v);
    return executeQuery($query, $flatValues, $conn);
}

function deleteProductSpecifications($productId, $conn) {
    return executeQuery("DELETE FROM product_specifications WHERE product_id = ?", [$productId], $conn);
}

// Product Features
function insertProductFeatures($productId, $features, $conn) {
    if (empty($features)) return ['success' => true];
    $values = [];
    foreach ($features as $feature) {
        $values[] = [$productId, $feature['title'] ?? '', $feature['description'] ?? ''];
    }
    $placeholders = implode(',', array_fill(0, count($features), '(?,?,?)'));
    $query = "INSERT INTO product_features (product_id, title, description) VALUES $placeholders";
    $flatValues = [];
    foreach ($values as $v) $flatValues = array_merge($flatValues, $v);
    return executeQuery($query, $flatValues, $conn);
}

function deleteProductFeatures($productId, $conn) {
    return executeQuery("DELETE FROM product_features WHERE product_id = ?", [$productId], $conn);
}

// Full Product with Children
function insertProductWithChildren($productData, $specifications, $features, $conn) {
    $productResult = insertProduct($productData, $conn);
    if (!$productResult['success']) return $productResult;
    
    $productId = $productResult['data']['id'];
    $specsResult = insertProductSpecifications($productId, $specifications, $conn);
    $featuresResult = insertProductFeatures($productId, $features, $conn);
    
    $ok = $specsResult['success'] && $featuresResult['success'];
    return [
        'success' => $ok,
        'error' => !$ok,
        'data' => ['id' => $productId],
        'msg' => 'Product and children saved'
    ];
}

function updateProductWithChildren($productData, $specifications, $features, $productId, $conn) {
    // Delete old children
    deleteProductSpecifications($productId, $conn);
    deleteProductFeatures($productId, $conn);
    
    // Update product
    $productResult = updateProduct($productData, $productId, $conn);
    if (!$productResult['success']) return $productResult;
    
    // Insert new children
    $specsResult = insertProductSpecifications($productId, $specifications, $conn);
    $featuresResult = insertProductFeatures($productId, $features, $conn);
    
    $ok = $specsResult['success'] && $featuresResult['success'];
    return [
        'success' => $ok,
        'error' => !$ok,
        'data' => ['id' => $productId],
        'msg' => 'Product and children updated'
    ];
}

// Related / other products for detail page
function getRelatedProducts($categoryId, $excludeProductId, $limit, $conn) {
    $query = "SELECT p.*, c.name as category_name 
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.category_id = ? AND p.id != ?
        ORDER BY p.created_at DESC
        LIMIT ?";
    return executeQuery($query, [$categoryId, $excludeProductId, (int)$limit], $conn);
}

function getOtherProducts($excludeProductId, $limit, $conn) {
    $query = "SELECT p.*, c.name as category_name 
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.id != ?
        ORDER BY p.created_at DESC
        LIMIT ?";
    return executeQuery($query, [$excludeProductId, (int)$limit], $conn);
}

// Deprecated: Category functions moved to category_model.php
// These are kept for backward compatibility but should use category_model functions instead

// Slug generation helper
function generateSlug($name) {
    $slug = strtolower(trim($name));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

function checkSlugExists($slug, $excludeId = null, $conn) {
    $query = "SELECT id FROM products WHERE slug = ?";
    $params = [$slug];
    if ($excludeId) {
        $query .= " AND id != ?";
        $params[] = $excludeId;
    }
    $result = executeQuery($query, $params, $conn);
    return $result['success'] && !empty($result['data']);
}

function generateUniqueSlug($name, $excludeId = null, $conn) {
    $baseSlug = generateSlug($name);
    $slug = $baseSlug;
    $counter = 1;
    
    while (checkSlugExists($slug, $excludeId, $conn)) {
        $slug = $baseSlug . '-' . $counter;
        $counter++;
    }
    
    return $slug;
}
?>

