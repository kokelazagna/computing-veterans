<?php
require_once __DIR__.'/../models/service_model.php';
require_once __DIR__.'/../validators/service_validator.php'; // We'll create next

function addService($data, $conn) {
    $validation = validateServiceData($data);
    if (!empty($validation)) return errorMsg(implode(', ', $validation));

    // Slug handling: generate if missing, ensure unique
    if (empty($data['slug']) && !empty($data['title'])) {
        $data['slug'] = serviceGenerateUniqueSlug($data['title'], null, $conn);
    } elseif (!empty($data['slug'])) {
        if (serviceCheckSlugExists($data['slug'], null, $conn)) {
            return errorMsg('Slug already exists');
        }
    }

    $nestedData = $data;
    $benefits = $nestedData['benefits'] ?? [];
    $included = $nestedData['included'] ?? [];
    $process = $nestedData['process'] ?? [];
    unset($nestedData['benefits'], $nestedData['included'], $nestedData['process']);
    
    return insertServiceWithChildren($nestedData, $benefits, $included, $process, $conn);
}

function getAllServicesService($conn) {
    $result = getAllServices($conn);
    if ($result['error']) return errorMsg('Failed to load services');
    $result['msg'] = 'Services loaded';
    return $result;
}

function getServiceByIdService($serviceId, $conn) {
    if (!validateServiceId($serviceId)) return errorMsg('Invalid service ID');
    $result = getServiceByIdFull($serviceId, $conn);
    if (!$result['success']) return errorMsg('Service not found');
    $result['msg'] = 'Service loaded';
    return $result;
}

function updateServiceService($data, $conn) {
    $serviceId = $data['service_id'] ?? null;
    if (!validateServiceId($serviceId)) return errorMsg('Valid service ID required');

    $validation = validateServiceData($data);
    if (!empty($validation)) return errorMsg(implode(', ', $validation));

    // Slug handling for updates
    if (!empty($data['slug'])) {
        if (serviceCheckSlugExists($data['slug'], $serviceId, $conn)) {
            return errorMsg('Slug already exists');
        }
    } elseif (!empty($data['title'])) {
        $existing = getServiceByIdFull($serviceId, $conn);
        if ($existing['success'] && !empty($existing['data'][0])) {
            $existingTitle = $existing['data'][0]['title'];
            if ($existingTitle !== $data['title']) {
                $data['slug'] = serviceGenerateUniqueSlug($data['title'], $serviceId, $conn);
            }
        }
    }

    $nestedData = $data;
    $benefits = $nestedData['benefits'] ?? [];
    $included = $nestedData['included'] ?? [];
    $process = $nestedData['process'] ?? [];
    unset($nestedData['benefits'], $nestedData['included'], $nestedData['process'], $nestedData['service_id']);
    
    $existing = getServiceByIdFull($serviceId, $conn);
    if (!$existing['success']) return errorMsg('Service not found');
    
    return updateServiceWithChildren($nestedData, $benefits, $included, $process, $serviceId, $conn);
}

function deleteServiceService($serviceId, $conn) {
    if (!validateServiceId($serviceId)) return errorMsg('Invalid service ID');
    $existing = getServiceByIdService($serviceId, $conn);
    if (!$existing['success']) return errorMsg('Service not found');
    
    $result = deleteServiceById($serviceId, $conn);
    if ($result['error']) return errorMsg('Delete failed');
    $result['msg'] = 'Service deleted';
    return $result;
}

function getServiceBySlugService($slug, $conn) {
    if (empty($slug)) return errorMsg('Invalid service slug');
    $result = getServiceBySlugFull($slug, $conn);
    if (!$result['success']) return errorMsg('Service not found');
    $result['msg'] = 'Service loaded';
    return $result;
}
?>