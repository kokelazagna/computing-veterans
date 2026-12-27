<?php
function validateServiceData($data) {
    $errors = [];
    
    if (empty($data['title']) || strlen($data['title']) < 3) $errors[] = 'Title min 3 chars';
    if (empty($data['description'])) $errors[] = 'Description required';
    // Accept both old format (fas fa-star) and new format (fa-solid fa-star, fa-regular fa-star)
    if (!empty($data['icon']) && !preg_match('/^(fa[srlb]|fa-(solid|regular|light|brands)) fa-/', $data['icon'])) {
        $errors[] = 'Valid FontAwesome icon (e.g., fas fa-star or fa-solid fa-star)';
    }
    // If image is provided as uploaded filename, accept; if it looks like URL, validate
    if (!empty($data['image'])) {
        $img = $data['image'];
        $looksLikeUrl = str_starts_with($img, 'http://') || str_starts_with($img, 'https://');
        if ($looksLikeUrl && !filter_var($img, FILTER_VALIDATE_URL)) {
            $errors[] = 'Valid image URL';
        }
    }
    
    // Nested arrays basic check
    if (!empty($data['benefits'])) {
        foreach ($data['benefits'] as $b) {
            if (empty($b['title'])) $errors[] = 'All benefits need title';
        }
    }
    if (!empty($data['included'])) {
        foreach ($data['included'] as $i) if (empty($i['title'])) $errors[] = 'All included need title';
    }
    if (!empty($data['process'])) {
        foreach ($data['process'] as $p) {
            if (empty($p['title']) || empty($p['step_number'])) $errors[] = 'Process needs step # + title';
        }
    }
    
    return $errors;
}

function validateServiceId($id) {
    return !empty($id) && is_numeric($id) && $id > 0;
}
?>