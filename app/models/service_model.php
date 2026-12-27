<?php
require_once __DIR__ . '/../helpers/php_helper.php';

function insertService($serviceData, $conn) {
    $keys = array_keys($serviceData);
    $columns = implode(',', $keys);
    $placeholders = implode(',', array_fill(0, count($keys), '?'));
    $query = "INSERT INTO services ($columns) VALUES ($placeholders)";
    $result = executeQuery($query, array_values($serviceData), $conn);
    if ($result['success']) {
        $result['data']['service_id'] = $conn->insert_id; // NEW ID!
    }
    return $result;
}

function insertServiceBenefits($serviceId, $benefits, $conn) {
    if (empty($benefits)) return ['success' => true];
    $values = [];
    foreach ($benefits as $benefit) {
        $values[] = [$serviceId, $benefit['icon'] ?? '', $benefit['title'] ?? ''];
    }
    $placeholders = implode(',', array_fill(0, count($benefits), '(?,?,?)'));
    $query = "INSERT INTO service_benefits (service_id, icon, title) VALUES $placeholders";
    $flatValues = [];
    foreach ($values as $v) $flatValues = array_merge($flatValues, $v);
    return executeQuery($query, $flatValues, $conn);
}

function insertServiceIncluded($serviceId, $included, $conn) {
    if (empty($included)) return ['success' => true];
    $values = [];
    foreach ($included as $item) {
        $values[] = [$serviceId, $item['title'] ?? ''];
    }
    $placeholders = implode(',', array_fill(0, count($included), '(?,?)'));
    $query = "INSERT INTO service_included (service_id, title) VALUES $placeholders";
    $flatValues = [];
    foreach ($values as $v) $flatValues = array_merge($flatValues, $v);
    return executeQuery($query, $flatValues, $conn);
}

function insertServiceProcess($serviceId, $process, $conn) {
    if (empty($process)) return ['success' => true];
    $values = [];
    foreach ($process as $step) {
        $values[] = [$serviceId, $step['step_number'] ?? 0, $step['title'] ?? '', $step['description'] ?? ''];
    }
    $placeholders = implode(',', array_fill(0, count($process), '(?,?,?,?)'));
    $query = "INSERT INTO service_process (service_id, step_number, title, description) VALUES $placeholders";
    $flatValues = [];
    foreach ($values as $v) $flatValues = array_merge($flatValues, $v);
    return executeQuery($query, $flatValues, $conn);
}

// FULL INSERT: Service + Children
function insertServiceWithChildren($serviceData, $benefits, $included, $process, $conn) {
    $serviceResult = insertService($serviceData, $conn);
    if (!$serviceResult['success']) return $serviceResult;
    
    $serviceId = $serviceResult['data']['service_id'];
    $benefitsResult = insertServiceBenefits($serviceId, $benefits, $conn);
    $includedResult = insertServiceIncluded($serviceId, $included, $conn);
    $processResult = insertServiceProcess($serviceId, $process, $conn);
    
    $ok = $benefitsResult['success'] && $includedResult['success'] && $processResult['success'];
    return [
        'success' => $ok,
        'error' => !$ok,
        'data' => ['service_id' => $serviceId],
        'msg' => 'Service and children saved'
    ];
}

function getAllServices($conn) {
    $query = "SELECT s.*, 
        (SELECT COUNT(*) FROM service_benefits WHERE service_id = s.service_id) as benefits_count,
        (SELECT COUNT(*) FROM service_included WHERE service_id = s.service_id) as included_count,
        (SELECT COUNT(*) FROM service_process WHERE service_id = s.service_id) as process_count
        FROM services s ORDER BY s.created_at DESC";
    return executeQuery($query, null, $conn);
}

function getServiceByIdFull($serviceId, $conn) {
    $query = "SELECT s.* FROM services s WHERE s.service_id = ?";
    $serviceResult = executeQuery($query, [$serviceId], $conn);
    if (!$serviceResult['success'] || empty($serviceResult['data'])) return errorMsg('Service not found');
    
    // Benefits
    $benefitsQuery = "SELECT * FROM service_benefits WHERE service_id = ? ORDER BY sort_order";
    $benefits = executeQuery($benefitsQuery, [$serviceId], $conn);
    
    // Included
    $includedQuery = "SELECT * FROM service_included WHERE service_id = ? ORDER BY sort_order";
    $included = executeQuery($includedQuery, [$serviceId], $conn);
    
    // Process
    $processQuery = "SELECT * FROM service_process WHERE service_id = ? ORDER BY sort_order, step_number";
    $process = executeQuery($processQuery, [$serviceId], $conn);
    
    $serviceResult['data'][0]['benefits'] = $benefits['data'] ?? [];
    $serviceResult['data'][0]['included'] = $included['data'] ?? [];
    $serviceResult['data'][0]['process'] = $process['data'] ?? [];
    
    return $serviceResult;
}

// Get service by slug, including children
function getServiceBySlugFull($slug, $conn) {
    $query = "SELECT s.* FROM services s WHERE s.slug = ?";
    $serviceResult = executeQuery($query, [$slug], $conn);
    if (!$serviceResult['success'] || empty($serviceResult['data'])) return errorMsg('Service not found');

    $serviceId = $serviceResult['data'][0]['service_id'];

    // Benefits
    $benefitsQuery = "SELECT * FROM service_benefits WHERE service_id = ? ORDER BY sort_order";
    $benefits = executeQuery($benefitsQuery, [$serviceId], $conn);

    // Included
    $includedQuery = "SELECT * FROM service_included WHERE service_id = ? ORDER BY sort_order";
    $included = executeQuery($includedQuery, [$serviceId], $conn);

    // Process
    $processQuery = "SELECT * FROM service_process WHERE service_id = ? ORDER BY sort_order, step_number";
    $process = executeQuery($processQuery, [$serviceId], $conn);

    $serviceResult['data'][0]['benefits'] = $benefits['data'] ?? [];
    $serviceResult['data'][0]['included'] = $included['data'] ?? [];
    $serviceResult['data'][0]['process'] = $process['data'] ?? [];

    return $serviceResult;
}

function updateService($serviceData, $serviceId, $conn) {
    $setClauses = [];
    foreach (array_keys($serviceData) as $column) {
        if ($column !== 'service_id') $setClauses[] = "$column = ?";
    }
    $setClause = implode(', ', $setClauses);
    $values = array_values($serviceData);
    $values[] = $serviceId;
    $query = "UPDATE services SET $setClause WHERE service_id = ?";
    return executeQuery($query, $values, $conn);
}

function deleteServiceChildren($serviceId, $conn) {
    // CASCADE should handle, but explicit for safety
    $queries = [
        "DELETE FROM service_benefits WHERE service_id = ?",
        "DELETE FROM service_included WHERE service_id = ?",
        "DELETE FROM service_process WHERE service_id = ?"
    ];
    foreach ($queries as $q) {
        executeQuery($q, [$serviceId], $conn);
    }
    return ['success' => true];
}

function updateServiceWithChildren($serviceData, $benefits, $included, $process, $serviceId, $conn) {
    // Delete old children
    deleteServiceChildren($serviceId, $conn);
    
    // Update service
    $serviceResult = updateService($serviceData, $serviceId, $conn);
    if (!$serviceResult['success']) return $serviceResult;
    
    // Insert new children
    $benefitsResult = insertServiceBenefits($serviceId, $benefits, $conn);
    $includedResult = insertServiceIncluded($serviceId, $included, $conn);
    $processResult = insertServiceProcess($serviceId, $process, $conn);
    
    $ok = $benefitsResult['success'] && $includedResult['success'] && $processResult['success'];
    return [
        'success' => $ok,
        'error' => !$ok,
        'data' => ['service_id' => $serviceId],
        'msg' => 'Service and children updated'
    ];
}

function deleteServiceById($serviceId, $conn) {
    return executeQuery("DELETE FROM services WHERE service_id = ?", [$serviceId], $conn);
}

// Slug helpers
function serviceGenerateSlug($title) {
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

function serviceCheckSlugExists($slug, $excludeId, $conn) {
    $query = "SELECT service_id FROM services WHERE slug = ?";
    $params = [$slug];
    if (!empty($excludeId)) {
        $query .= " AND service_id != ?";
        $params[] = $excludeId;
    }
    $result = executeQuery($query, $params, $conn);
    return $result['success'] && !empty($result['data']);
}

function serviceGenerateUniqueSlug($title, $excludeId, $conn) {
    $baseSlug = serviceGenerateSlug($title);
    $slug = $baseSlug;
    $counter = 1;

    while (serviceCheckSlugExists($slug, $excludeId, $conn)) {
        $slug = $baseSlug . '-' . $counter;
        $counter++;
    }

    return $slug;
}
?>