<?php
ob_start();
require_once __DIR__ . '/admin-config.php';
ob_clean();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit(json_encode(['ok' => false, 'error' => 'Method not allowed']));
}

$input = null;
if (isset($_POST['payload'])) {
    $input = json_decode((string) $_POST['payload'], true);
} elseif (!empty($_POST['type'])) {
    $input = [
        'type' => $_POST['type'],
        'fields' => $_POST['fields'] ?? $_POST
    ];
} else {
    $rawBody = (string) file_get_contents('php://input');
    if ($rawBody !== '') {
        $input = json_decode($rawBody, true);
    }
}

// Check for oversized payload when PHP discards $_POST and body is empty
if ($input === null && empty($_POST) && empty($_FILES) && isset($_SERVER['CONTENT_LENGTH']) && (int)$_SERVER['CONTENT_LENGTH'] > 0) {
    http_response_code(400);
    exit(json_encode(['ok' => false, 'error' => 'File size exceeds server upload limit. Please select files under 5MB.']));
}

if (!is_array($input)) {
    http_response_code(400);
    exit(json_encode(['ok' => false, 'error' => 'Invalid form submission data.']));
}

$type = (string) ($input['type'] ?? '');
if (!in_array($type, ['contact', 'job', 'internship'], true)) {
    http_response_code(400);
    exit(json_encode(['ok' => false, 'error' => 'Invalid form type.']));
}

$clean = [];
foreach (($input['fields'] ?? []) as $key => $value) {
    if (is_string($key) && is_scalar($value)) {
        $clean[substr($key, 0, 60)] = substr(trim((string) $value), 0, 3000);
    }
}

function generate_file_id(int $length = 12): string {
    if (function_exists('random_bytes')) {
        try {
            return bin2hex(random_bytes($length));
        } catch (Exception $e) {}
    }
    return substr(md5(uniqid((string)mt_rand(), true)), 0, $length * 2);
}

$uploadFields = ['resume' => 'resume_file', 'photo' => 'photo_file'];
foreach ($uploadFields as $uploadName => $fieldName) {
    if (empty($_FILES[$uploadName]) || $_FILES[$uploadName]['error'] === UPLOAD_ERR_NO_FILE) {
        continue;
    }
    $file = $_FILES[$uploadName];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errCode = $file['error'];
        $errMsg = 'Upload failed for ' . htmlspecialchars($file['name']);
        if ($errCode === UPLOAD_ERR_INI_SIZE || $errCode === UPLOAD_ERR_FORM_SIZE) {
            $errMsg = 'The file "' . htmlspecialchars($file['name']) . '" exceeds server size limit. Please upload under 5MB.';
        }
        http_response_code(400);
        exit(json_encode(['ok' => false, 'error' => $errMsg]));
    }
    
    if ($file['size'] > 10 * 1024 * 1024) {
        http_response_code(400);
        exit(json_encode(['ok' => false, 'error' => 'File "' . htmlspecialchars($file['name']) . '" is too large. Max allowed is 10MB.']));
    }
    
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = $uploadName === 'resume' ? ['pdf', 'doc', 'docx'] : ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($extension, $allowed, true)) {
        http_response_code(400);
        exit(json_encode(['ok' => false, 'error' => 'Unsupported format for ' . $uploadName . ' (.' . $extension . '). Allowed: ' . implode(', ', $allowed)]));
    }
    
    $folder = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $uploadName . 's';
    if (!is_dir($folder)) {
        @mkdir($folder, 0755, true);
    }
    
    $savedName = generate_file_id(12) . '.' . $extension;
    $dest = $folder . DIRECTORY_SEPARATOR . $savedName;
    if (!@move_uploaded_file($file['tmp_name'], $dest)) {
        http_response_code(500);
        exit(json_encode(['ok' => false, 'error' => 'Could not save uploaded file. Please check folder permissions.']));
    }
    
    $clean[$fieldName] = 'uploads/' . $uploadName . 's/' . $savedName;
    $clean[$fieldName . '_name'] = $file['name'];
}

$subId = generate_file_id(6);
$saved = save_submission([
    'id' => $subId,
    'type' => $type,
    'submitted_at' => date('c'),
    'fields' => $clean
]);

if (!$saved) {
    http_response_code(500);
    exit(json_encode(['ok' => false, 'error' => 'Failed to save submission records.']));
}

echo json_encode(['ok' => true, 'id' => $subId]);