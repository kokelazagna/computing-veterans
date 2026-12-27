<?php
function validateInpt($input){
    // If the value is an array/object (e.g., files or decoded JSON), skip string cleaning
    if (is_array($input) || is_object($input)) return $input;
	if(is_null($input) || $input === '') return '';
	$input = trim((string)$input);
	$input = stripslashes($input);
	// Removed htmlspecialchars() - data should be stored as-is, encoding only on output
	$input = str_replace(chr(0),'',$input);
	return $input;
}

function cleanInputData($data, $excludeFields = []) {
    $cleaned = [];
    foreach ($data as $key => $value) {
        if (!empty($value) && !in_array($key, $excludeFields)) {
            if (in_array($key, ['login_pwd', 'password'])) {
                $cleaned[$key] = $value;
            } else {
                $cleaned[$key] = validateInpt($value);
            }
        }
    }
    return $cleaned;
}

function sendJsonSuccess($message = 'Success', $data = null) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'error' => false,
        'data' => $data,
        'msg' => $message
    ]);
    exit; 
}

function sendJsonError($message = 'Error', $code = 400) {
    header('Content-Type: application/json');
    http_response_code($code);
    echo json_encode([
        'success' => false,
        'error' => true,
        'data' => null,
        'msg' => $message
    ]);
    exit; 
}

function successMsg ($message = 'success', $data = null){
    return [
        'success' => true,
        'error' => false,
        'data' => $data,
        'msg' => $message
    ];
}

function errorMsg ($message){
    return [
        'success' => false,
        'error' => true,
        'data' => null,
        'msg' => $message
    ];
}

function uploadFile($file){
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

    $allowed_size = 5 * 1024 *1024;
    $uploaded_size = round($fsize/1024/1024,2);
    if ($fsize > $allowed_size) {
        return [
            'success'=>false,
            'error'=>true,
            'data'=>null,
            'msg'=>"Too large file,uploaded: {$uploaded_size} - Max allowed size: {$allowed_size}MB,"
        ];
    }

    $allowed_type = ['png','jpeg','gif','jpg'];
    $up_ftype_ext = pathinfo($fname,PATHINFO_EXTENSION);
    if (!in_array(strtolower($up_ftype_ext),$allowed_type)) {
        return [
            'success'=>false,
            'error'=>true,
            'data'=>null,
            'msg'=>"only png,jpeg,gif,jpg file allowed"
        ];
    }

    $upload_path = 'assets/public/images/service_imgs/';

    if (!file_exists($upload_path)) {
        mkdir($upload_path, 0755, true);  // Changed from 0777 for security
    }

    $new_name = 'SERVICE_IMG'.uniqid().'.'.$up_ftype_ext;
    $upload_file = $upload_path.$new_name;

    if (!move_uploaded_file($tname,$upload_file)) {
        return [
            'success'=>false,
            'error'=>true,
            'data'=>null,
            'msg'=>"Failed to Upload file"];
    }
    

    return [
        'success'=>true,
        'error'=>false,
        'data'=>$new_name,
        'msg'=>"file saved successfully at: {$upload_path}"
    ];
}

function prepared($query,$conn,$type="",$params=[]){
    $stmt = $conn->prepare($query);
    if(!$stmt){
        throw new Exception('prepare failed'.$conn->error);
    }
    if($type && $params){
        $stmt->bind_param($type,...$params);
    }
    if (!$stmt->execute()) {
        throw new Exception('execute failed'.$stmt->error);
    }
    return $stmt;
}

function getPreparedData ($values){
    $vals = array_values($values);
    $type = '';
    foreach($vals as $val){
        if (is_null($val)) {
            $type .= 's'; 
        }
        elseif (is_string($val)) {
            $type .= 's';
        }
        elseif (is_int($val)) {
            $type .= 'i';
        }
        elseif(is_float($val)){
            $type .= 'd';
        }
        elseif(is_bool($val)){
            $type .= 'i'; 
        }
    } 
    return ['values'=>$vals,'types'=>$type];
}

function executeQuery($query,$values,$conn){
    try{
        $operations = ['SELECT','INSERT','UPDATE','DELETE'];
        $queryType = '';

        foreach($operations as $ops){
            if(stripos($query,$ops) === 0){
                $queryType = $ops;
                break; 
            }
        }

        if(!in_array($queryType,$operations)){
            return errorMsg('unknown operation');
        }

        if(!is_null($values)){
            $data = getPreparedData($values);
            $tp = $data['types'];
            $vls = $data['values'];
        }else{
            $tp = null;
            $vls = null;
        }

        $stmt = prepared($query,$conn,$tp,$vls);
        if(!$stmt){
            return errorMsg('prepared stmt failed');
        }
    
        switch($queryType){

            case 'SELECT':
                $result = $stmt->get_result();
                return $result->num_rows > 0 
                ? ['success'=>true,'error'=>false,'data'=>$result->fetch_all(MYSQLI_ASSOC),'msg'=>"data found"]
                : successMsg('no record found');
            break;

            case 'INSERT':
                return $stmt->affected_rows > 0 
                ? successMsg("insert success")
                : errorMsg('insert failed');
            break;
            
            case 'UPDATE':
                return $stmt->affected_rows > 0 
                ? successMsg("update success")
                : successMsg('No changes made');
            break;

            case 'DELETE':
                return $stmt->affected_rows > 0 
                ? successMsg("delete success")
                : errorMsg('delete failed');
            break;
        }

    }catch(Exception $error){
        return errorMsg('Error thrown '.$error->getMessage());
    }
}
?>