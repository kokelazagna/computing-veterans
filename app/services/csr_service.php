<?php
require_once __DIR__.'/../models/csr_model.php';

function addCsrProgram($data, $conn) {
    $required = ['title', 'description'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            return errorMsg("$field is required");
        }
    }
    
    $programData = [
        'title' => $data['title'],
        'description' => $data['description'],
        'full_description' => $data['full_description'] ?? null,
        'image' => $data['image'] ?? null,
        'sort_order' => $data['sort_order'] ?? 0,
        'is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 1
    ];
    
    return insertCsrProgram($programData, $conn);
}

function getAllCsrProgramsService($conn, $admin = false) {
    $result = $admin ? getAllCsrProgramsAdmin($conn) : getAllCsrPrograms($conn);
    if ($result['error']) return errorMsg('Failed to load programs');
    // Ensure data is always an array
    if (!isset($result['data']) || !is_array($result['data'])) {
        $result['data'] = [];
    }
    $result['msg'] = 'Programs loaded';
    return $result;
}

function getCsrProgramByIdService($programId, $conn) {
    if (empty($programId) || !is_numeric($programId)) return errorMsg('Invalid program ID');
    $result = getCsrProgramById($programId, $conn);
    if (!$result['success']) return errorMsg('Program not found');
    $result['msg'] = 'Program loaded';
    return $result;
}

function updateCsrProgramService($data, $conn) {
    $programId = $data['id'] ?? null;
    if (empty($programId) || !is_numeric($programId)) return errorMsg('Valid program ID required');
    
    $required = ['title', 'description'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            return errorMsg("$field is required");
        }
    }
    
    $existing = getCsrProgramById($programId, $conn);
    if (!$existing['success']) return errorMsg('Program not found');
    
    $imageValue = isset($data['image']) ? $data['image'] : ($existing['data'][0]['image'] ?? null);
    
    $programData = [
        'title' => $data['title'],
        'description' => $data['description'],
        'full_description' => $data['full_description'] ?? null,
        'image' => $imageValue,
        'sort_order' => $data['sort_order'] ?? 0,
        'is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 1
    ];
    
    return updateCsrProgram($programData, $programId, $conn);
}

function deleteCsrProgramService($programId, $conn) {
    if (empty($programId) || !is_numeric($programId)) return errorMsg('Invalid program ID');
    $existing = getCsrProgramByIdService($programId, $conn);
    if (!$existing['success']) return errorMsg('Program not found');
    
    $result = deleteCsrProgramById($programId, $conn);
    if ($result['error']) return errorMsg('Delete failed');
    $result['msg'] = 'Program deleted';
    return $result;
}

// CSR Impacts
function addCsrImpact($data, $conn) {
    $required = ['title', 'description'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            return errorMsg("$field is required");
        }
    }
    
    $impactData = [
        'title' => $data['title'],
        'description' => $data['description'],
        'full_description' => $data['full_description'] ?? null,
        'image' => $data['image'] ?? null,
        'sort_order' => $data['sort_order'] ?? 0,
        'is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 1
    ];
    
    return insertCsrImpact($impactData, $conn);
}

function getAllCsrImpactsService($conn, $admin = false) {
    $result = $admin ? getAllCsrImpactsAdmin($conn) : getAllCsrImpacts($conn);
    if ($result['error']) return errorMsg('Failed to load impacts');
    // Ensure data is always an array
    if (!isset($result['data']) || !is_array($result['data'])) {
        $result['data'] = [];
    }
    $result['msg'] = 'Impacts loaded';
    return $result;
}

function getCsrImpactByIdService($impactId, $conn) {
    if (empty($impactId) || !is_numeric($impactId)) return errorMsg('Invalid impact ID');
    $result = getCsrImpactById($impactId, $conn);
    if (!$result['success']) return errorMsg('Impact not found');
    $result['msg'] = 'Impact loaded';
    return $result;
}

function updateCsrImpactService($data, $conn) {
    $impactId = $data['id'] ?? null;
    if (empty($impactId) || !is_numeric($impactId)) return errorMsg('Valid impact ID required');
    
    $required = ['title', 'description'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            return errorMsg("$field is required");
        }
    }
    
    $existing = getCsrImpactById($impactId, $conn);
    if (!$existing['success']) return errorMsg('Impact not found');
    
    $imageValue = isset($data['image']) ? $data['image'] : ($existing['data'][0]['image'] ?? null);
    
    $impactData = [
        'title' => $data['title'],
        'description' => $data['description'],
        'full_description' => $data['full_description'] ?? null,
        'image' => $imageValue,
        'sort_order' => $data['sort_order'] ?? 0,
        'is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 1
    ];
    
    return updateCsrImpact($impactData, $impactId, $conn);
}

function deleteCsrImpactService($impactId, $conn) {
    if (empty($impactId) || !is_numeric($impactId)) return errorMsg('Invalid impact ID');
    $existing = getCsrImpactByIdService($impactId, $conn);
    if (!$existing['success']) return errorMsg('Impact not found');
    
    $result = deleteCsrImpactById($impactId, $conn);
    if ($result['error']) return errorMsg('Delete failed');
    $result['msg'] = 'Impact deleted';
    return $result;
}

