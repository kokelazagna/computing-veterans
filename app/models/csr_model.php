<?php
require_once __DIR__ . '/../helpers/php_helper.php';

// CSR Programs
function insertCsrProgram($programData, $conn) {
    $keys = array_keys($programData);
    $columns = implode(',', $keys);
    $placeholders = implode(',', array_fill(0, count($keys), '?'));
    $query = "INSERT INTO csr_programs ($columns) VALUES ($placeholders)";
    $result = executeQuery($query, array_values($programData), $conn);
    if ($result['success']) {
        $result['data']['id'] = $conn->insert_id;
    }
    return $result;
}

function updateCsrProgram($programData, $programId, $conn) {
    $setClauses = [];
    foreach (array_keys($programData) as $column) {
        if ($column !== 'id') $setClauses[] = "$column = ?";
    }
    $setClauses[] = "updated_at = NOW()";
    $setClause = implode(', ', $setClauses);
    $values = array_values($programData);
    $values[] = $programId;
    $query = "UPDATE csr_programs SET $setClause WHERE id = ?";
    return executeQuery($query, $values, $conn);
}

function deleteCsrProgramById($programId, $conn) {
    return executeQuery("DELETE FROM csr_programs WHERE id = ?", [$programId], $conn);
}

function getAllCsrPrograms($conn) {
    $query = "SELECT * FROM csr_programs WHERE is_active = 1 ORDER BY sort_order ASC, created_at DESC";
    return executeQuery($query, null, $conn);
}

function getAllCsrProgramsAdmin($conn) {
    $query = "SELECT * FROM csr_programs ORDER BY sort_order ASC, created_at DESC";
    return executeQuery($query, null, $conn);
}

function getCsrProgramById($programId, $conn) {
    $query = "SELECT * FROM csr_programs WHERE id = ?";
    return executeQuery($query, [$programId], $conn);
}

// CSR Impacts
function insertCsrImpact($impactData, $conn) {
    $keys = array_keys($impactData);
    $columns = implode(',', $keys);
    $placeholders = implode(',', array_fill(0, count($keys), '?'));
    $query = "INSERT INTO csr_impacts ($columns) VALUES ($placeholders)";
    $result = executeQuery($query, array_values($impactData), $conn);
    if ($result['success']) {
        $result['data']['id'] = $conn->insert_id;
    }
    return $result;
}

function updateCsrImpact($impactData, $impactId, $conn) {
    $setClauses = [];
    foreach (array_keys($impactData) as $column) {
        if ($column !== 'id') $setClauses[] = "$column = ?";
    }
    $setClauses[] = "updated_at = NOW()";
    $setClause = implode(', ', $setClauses);
    $values = array_values($impactData);
    $values[] = $impactId;
    $query = "UPDATE csr_impacts SET $setClause WHERE id = ?";
    return executeQuery($query, $values, $conn);
}

function deleteCsrImpactById($impactId, $conn) {
    return executeQuery("DELETE FROM csr_impacts WHERE id = ?", [$impactId], $conn);
}

function getAllCsrImpacts($conn) {
    $query = "SELECT * FROM csr_impacts WHERE is_active = 1 ORDER BY sort_order ASC, created_at DESC";
    return executeQuery($query, null, $conn);
}

function getAllCsrImpactsAdmin($conn) {
    $query = "SELECT * FROM csr_impacts ORDER BY sort_order ASC, created_at DESC";
    return executeQuery($query, null, $conn);
}

function getCsrImpactById($impactId, $conn) {
    $query = "SELECT * FROM csr_impacts WHERE id = ?";
    return executeQuery($query, [$impactId], $conn);
}

