<?php
// ajax/check_qr_upload.php
header('Content-Type: application/json');
require_once '../db/database.php';

ini_set('display_errors', 0);

if (!isset($_GET['token']) || empty(trim($_GET['token']))) {
    echo json_encode(['status' => 'error', 'message' => 'Token is required.']);
    exit;
}

$token = sanitize($conn, $_GET['token']);

try {
    $stmt = $conn->prepare("SELECT video_path, status FROM qr_uploads WHERE token = ?");
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $upload = $stmt->get_result()->fetch_assoc();
    
    if (!$upload) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid token.']);
        exit;
    }
    
    echo json_encode([
        'status' => $upload['status'],
        'video_path' => $upload['video_path']
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database query failure: ' . $e->getMessage()
    ]);
}
?>
