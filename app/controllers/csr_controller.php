<?php
require_once __DIR__.'/../helpers/php_helper.php';
require_once __DIR__.'/../services/csr_service.php';

function handleCsrRequest($action, $data, $conn) {
    try {
        switch($action) {
            // Programs
            case 'programs/list': return handleCsrProgramsList($conn, true);
            case 'programs/add': return handleCsrProgramAdd($data, $conn);
            case 'programs/get': 
                $programId = $_GET['id'] ?? $data['id'] ?? null;
                return handleCsrProgramGet($programId, $conn);
            case 'programs/update': return handleCsrProgramUpdate($data, $conn);
            case 'programs/delete': 
                $programId = $data['id'] ?? null;
                return handleCsrProgramDelete($programId, $conn);
            
            // Impacts
            case 'impacts/list': return handleCsrImpactsList($conn, true);
            case 'impacts/add': return handleCsrImpactAdd($data, $conn);
            case 'impacts/get': 
                $impactId = $_GET['id'] ?? $data['id'] ?? null;
                return handleCsrImpactGet($impactId, $conn);
            case 'impacts/update': return handleCsrImpactUpdate($data, $conn);
            case 'impacts/delete': 
                $impactId = $data['id'] ?? null;
                return handleCsrImpactDelete($impactId, $conn);
            
            // Public endpoints (for frontend)
            case 'programs': return handleCsrProgramsList($conn, false);
            case 'impacts': return handleCsrImpactsList($conn, false);
            
            default: return sendJsonError('Invalid action');
        }
    } catch (Exception $e) {
        return sendJsonError('Server error: ' . $e->getMessage(), 500);
    }
}

// Program handlers
function handleCsrProgramsList($conn, $admin = false) {
    $res = getAllCsrProgramsService($conn, $admin);
    $error = $res['error'] ?? !$res['success'];
    // Ensure data is always an array, even if empty
    $data = $res['data'] ?? [];
    if (!is_array($data)) {
        $data = [];
    }
    return $error ? sendJsonError($res['msg'] ?? 'Failed to load programs') : sendJsonSuccess($res['msg'] ?? 'Programs loaded', $data);
}

function handleCsrProgramAdd($postData, $conn) {
    $imageName = '';
    if (!empty($_FILES['program_image']['name'])) {
        $uploadResult = uploadCsrImage($_FILES['program_image'], 'program');
        if (!$uploadResult['success']) {
            return sendJsonError($uploadResult['msg']);
        }
        $imageName = $uploadResult['data'];
    }
    $postData['image'] = $imageName;

    $programData = cleanInputData($postData, ['program_image', 'existing_image']);
    $res = addCsrProgram($programData, $conn);
    if (!is_array($res)) return sendJsonError('Failed to save program');
    $error = $res['error'] ?? !$res['success'];
    return $error ? sendJsonError($res['msg'] ?? 'Failed to save program') : sendJsonSuccess($res['msg'] ?? 'Program saved', $res['data'] ?? []);
}

function handleCsrProgramGet($programId, $conn) {
    if (empty($programId) || !is_numeric($programId)) return sendJsonError('Invalid ID');
    $res = getCsrProgramByIdService($programId, $conn);
    if (!is_array($res)) return sendJsonError('Program not found');
    $error = $res['error'] ?? !$res['success'];
    return $error ? sendJsonError($res['msg'] ?? 'Program not found') : sendJsonSuccess($res['msg'] ?? 'Program loaded', $res['data'][0] ?? null);
}

function handleCsrProgramUpdate($postData, $conn) {
    $imageName = $postData['existing_image'] ?? '';
    
    if (!empty($_FILES['program_image']['name']) && $_FILES['program_image']['error'] === UPLOAD_ERR_OK && $_FILES['program_image']['size'] > 0) {
        $uploadResult = uploadCsrImage($_FILES['program_image'], 'program');
        if (!$uploadResult['success']) {
            return sendJsonError($uploadResult['msg']);
        }
        $imageName = $uploadResult['data'];
    }
    
    $postData['image'] = $imageName;

    $programData = cleanInputData($postData, ['program_image', 'existing_image']);
    if (isset($postData['image'])) {
        $programData['image'] = $postData['image'];
    }
    
    $res = updateCsrProgramService($programData, $conn);
    if (!is_array($res)) return sendJsonError('Failed to update program');
    $error = $res['error'] ?? !$res['success'];
    return $error ? sendJsonError($res['msg'] ?? 'Failed to update program') : sendJsonSuccess($res['msg'] ?? 'Program updated', $res['data'] ?? []);
}

function handleCsrProgramDelete($programId, $conn) {
    if (empty($programId) || !is_numeric($programId)) return sendJsonError('Invalid ID');
    $res = deleteCsrProgramService($programId, $conn);
    if (!is_array($res)) return sendJsonError('Failed to delete program');
    $error = $res['error'] ?? true;
    return $error ? sendJsonError($res['msg'] ?? 'Failed to delete program') : sendJsonSuccess($res['msg'] ?? 'Program deleted');
}

// Impact handlers
function handleCsrImpactsList($conn, $admin = false) {
    $res = getAllCsrImpactsService($conn, $admin);
    $error = $res['error'] ?? !$res['success'];
    // Ensure data is always an array, even if empty
    $data = $res['data'] ?? [];
    if (!is_array($data)) {
        $data = [];
    }
    return $error ? sendJsonError($res['msg'] ?? 'Failed to load impacts') : sendJsonSuccess($res['msg'] ?? 'Impacts loaded', $data);
}

function handleCsrImpactAdd($postData, $conn) {
    $imageName = '';
    if (!empty($_FILES['impact_image']['name'])) {
        $uploadResult = uploadCsrImage($_FILES['impact_image'], 'impact');
        if (!$uploadResult['success']) {
            return sendJsonError($uploadResult['msg']);
        }
        $imageName = $uploadResult['data'];
    }
    $postData['image'] = $imageName;

    $impactData = cleanInputData($postData, ['impact_image', 'existing_image']);
    $res = addCsrImpact($impactData, $conn);
    if (!is_array($res)) return sendJsonError('Failed to save impact');
    $error = $res['error'] ?? !$res['success'];
    return $error ? sendJsonError($res['msg'] ?? 'Failed to save impact') : sendJsonSuccess($res['msg'] ?? 'Impact saved', $res['data'] ?? []);
}

function handleCsrImpactGet($impactId, $conn) {
    if (empty($impactId) || !is_numeric($impactId)) return sendJsonError('Invalid ID');
    $res = getCsrImpactByIdService($impactId, $conn);
    if (!is_array($res)) return sendJsonError('Impact not found');
    $error = $res['error'] ?? !$res['success'];
    return $error ? sendJsonError($res['msg'] ?? 'Impact not found') : sendJsonSuccess($res['msg'] ?? 'Impact loaded', $res['data'][0] ?? null);
}

function handleCsrImpactUpdate($postData, $conn) {
    $imageName = $postData['existing_image'] ?? '';
    
    if (!empty($_FILES['impact_image']['name']) && $_FILES['impact_image']['error'] === UPLOAD_ERR_OK && $_FILES['impact_image']['size'] > 0) {
        $uploadResult = uploadCsrImage($_FILES['impact_image'], 'impact');
        if (!$uploadResult['success']) {
            return sendJsonError($uploadResult['msg']);
        }
        $imageName = $uploadResult['data'];
    }
    
    $postData['image'] = $imageName;

    $impactData = cleanInputData($postData, ['impact_image', 'existing_image']);
    if (isset($postData['image'])) {
        $impactData['image'] = $postData['image'];
    }
    
    $res = updateCsrImpactService($impactData, $conn);
    if (!is_array($res)) return sendJsonError('Failed to update impact');
    $error = $res['error'] ?? !$res['success'];
    return $error ? sendJsonError($res['msg'] ?? 'Failed to update impact') : sendJsonSuccess($res['msg'] ?? 'Impact updated', $res['data'] ?? []);
}

function handleCsrImpactDelete($impactId, $conn) {
    if (empty($impactId) || !is_numeric($impactId)) return sendJsonError('Invalid ID');
    $res = deleteCsrImpactService($impactId, $conn);
    if (!is_array($res)) return sendJsonError('Failed to delete impact');
    $error = $res['error'] ?? true;
    return $error ? sendJsonError($res['msg'] ?? 'Failed to delete impact') : sendJsonSuccess($res['msg'] ?? 'Impact deleted');
}

// CSR image upload helper
function uploadCsrImage($file, $type = 'program') {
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

    $allowed_type = ['png','jpeg','gif','jpg','webp'];
    $up_ftype_ext = pathinfo($fname, PATHINFO_EXTENSION);
    if (!in_array(strtolower($up_ftype_ext), $allowed_type)) {
        return [
            'success'=>false,
            'error'=>true,
            'data'=>null,
            'msg'=>"only png,jpeg,gif,jpg,webp file allowed"
        ];
    }

    $upload_path = 'assets/public/images/csr_imgs/';

    if (!file_exists($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

    $new_name = 'CSR_' . strtoupper($type) . '_' . uniqid() . '.' . $up_ftype_ext;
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

