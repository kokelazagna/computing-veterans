<?php
require_once __DIR__.'/../services/service_service.php';
require_once __DIR__.'/../validators/service_validator.php';

function handleServiceRequest($action, $data, $conn) {
    try {
        switch($action) {
            case 'list': return handleServiceList($conn);
            case 'add': return handleServiceAdd($data, $conn);  // <-- $data=$_POST
            case 'get': 
                $serviceId = $_GET['id'] ?? $data['service_id'] ?? $id ?? null;  // Flexible
                return handleServiceEdit($serviceId, $conn);
            case 'update': return handleServiceUpdate($data, $conn);
            case 'delete': 
                $serviceId = $data['service_id'] ?? $id ?? null;
                return handleServiceDelete($serviceId, $conn);
            default: return sendJsonError('Invalid action');
        }
    } catch (Exception $e) {
        return sendJsonError('Server error: ' . $e->getMessage(), 500);
    }
}

function handleServiceList($conn) {
    $res = getAllServicesService($conn);
    // Default error to opposite of success when key missing (older responses)
    $error = $res['error'] ?? !$res['success'];
    return $error ? sendJsonError($res['msg'] ?? 'Failed to load services') : sendJsonSuccess($res['msg'] ?? 'Services loaded', $res['data'] ?? []);
}

function handleServiceAdd($postData, $conn) {  // <-- $postData = $_POST from router
    $imageName = '';
    if (!empty($_FILES['service_image']['name'])) {  // <-- Global $_FILES
        $uploadResult = uploadFile($_FILES['service_image']);
        if (!$uploadResult['success']) {
            return sendJsonError($uploadResult['msg']);
        }
        $imageName = $uploadResult['data'];
    }
    $postData['image'] = $imageName;

    // PARSE JSON (benefits_json etc. from $_POST)
    $benefits = json_decode($postData['benefits_json'] ?? '[]', true) ?? [];
    $included = json_decode($postData['included_json'] ?? '[]', true) ?? [];
    $process = json_decode($postData['process_json'] ?? '[]', true) ?? [];

    // Strip helper fields so we only insert valid columns
    // Exclude helper/form-only fields so they don't become DB columns
    $serviceData = cleanInputData(
        $postData,
        ['benefits_json', 'included_json', 'process_json', 'existing_image', 'service_image']
    );
    $serviceData['benefits'] = $benefits;
    $serviceData['included'] = $included;
    $serviceData['process'] = $process;

    $res = addService($serviceData, $conn);
    if (!is_array($res)) return sendJsonError('Failed to save service');
    $error = $res['error'] ?? !$res['success'];
    return $error ? sendJsonError($res['msg'] ?? 'Failed to save service') : sendJsonSuccess($res['msg'] ?? 'Service saved', $res['data'] ?? []);
}

function handleServiceEdit($serviceId, $conn) {
    if (!validateServiceId($serviceId)) return sendJsonError('Invalid ID');
    $res = getServiceByIdService($serviceId, $conn);
    if (!is_array($res)) return sendJsonError('Service not found');
    $error = $res['error'] ?? true;
    return $error ? sendJsonError($res['msg'] ?? 'Service not found') : sendJsonSuccess($res['msg'] ?? 'Service loaded', $res['data'][0] ?? null);
}

function handleServiceUpdate($postData, $conn) {
    $imageName = $postData['existing_image'] ?? '';
    if (!empty($_FILES['service_image']['name'])) {
        $uploadResult = uploadFile($_FILES['service_image']);
        if (!$uploadResult['success']) {
            return sendJsonError($uploadResult['msg']);
        }
        $imageName = $uploadResult['data'];
    }
    $postData['image'] = $imageName;

    // PARSE JSON (benefits_json etc. from $_POST)
    $benefits = json_decode($postData['benefits_json'] ?? '[]', true) ?? [];
    $included = json_decode($postData['included_json'] ?? '[]', true) ?? [];
    $process = json_decode($postData['process_json'] ?? '[]', true) ?? [];

    // Strip helper fields so we only update valid columns
    // Exclude helper/form-only fields so they don't become DB columns
    $serviceData = cleanInputData(
        $postData,
        ['benefits_json', 'included_json', 'process_json', 'existing_image', 'service_image']
    );
    // Exclude helper/form-only fields so they don't become DB columns
    $serviceData = cleanInputData(
        $postData,
        ['benefits_json', 'included_json', 'process_json', 'existing_image', 'service_image']
    );
    $serviceData['benefits'] = $benefits;
    $serviceData['included'] = $included;
    $serviceData['process'] = $process;

    $res = updateServiceService($serviceData, $conn);
    if (!is_array($res)) return sendJsonError('Failed to update service');
    $error = $res['error'] ?? true;
    return $error ? sendJsonError($res['msg'] ?? 'Failed to update service') : sendJsonSuccess($res['msg'] ?? 'Service updated', $res['data'] ?? []);
}

function handleServiceDelete($serviceId, $conn) {
    if (!validateServiceId($serviceId)) return sendJsonError('Invalid ID');
    $res = deleteServiceService($serviceId, $conn);
    if (!is_array($res)) return sendJsonError('Failed to delete service');
    $error = $res['error'] ?? true;
    return $error ? sendJsonError($res['msg'] ?? 'Failed to delete service') : sendJsonSuccess($res['msg'] ?? 'Service deleted');
}
?>