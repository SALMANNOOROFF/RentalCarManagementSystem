<?php
// ajax/upload_video.php
header('Content-Type: application/json');

ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

if (!isset($_FILES['video']) || $_FILES['video']['error'] !== UPLOAD_ERR_OK) {
    $err_code = $_FILES['video']['error'] ?? -1;
    $msg = 'No video file received or an upload error occurred (Error Code: ' . $err_code . ').';
    if ($err_code === UPLOAD_ERR_INI_SIZE || $err_code === UPLOAD_ERR_FORM_SIZE) {
        $msg = 'The video size exceeds the allowed system upload limit.';
    }
    echo json_encode(['status' => 'error', 'message' => $msg]);
    exit;
}

$file = $_FILES['video'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowed_exts = ['mp4', 'mov', 'avi', 'mpeg', 'webm', '3gp'];

if (!in_array($ext, $allowed_exts)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid file format. Only video files are allowed.']);
    exit;
}

// Ensure uploads directory exists
$upload_dir = '../uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Generate unique filename
$filename = 'car_condition_' . time() . '_' . uniqid() . '.' . $ext;
$dest = $upload_dir . $filename;

if (move_uploaded_file($file['tmp_name'], $dest)) {
    // Return relative path to be stored in the database
    $web_path = 'uploads/' . $filename;
    echo json_encode([
        'status' => 'success',
        'file_path' => $web_path
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to write uploaded file to server storage.']);
}
?>
