<?php
// ajax/qr_upload.php
header('Content-Type: application/json');
require_once '../db/database.php';

ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

try {
    // Generate a unique token
    $token = bin2hex(random_bytes(16));
    
    // Save to qr_uploads table
    $stmt = $conn->prepare("INSERT INTO qr_uploads (token, status) VALUES (?, 'pending')");
    $stmt->bind_param('s', $token);
    $stmt->execute();
    
    // Generate dynamic mobile upload page URL
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'];
    
    // Find the relative directory path
    $current_dir = $_SERVER['REQUEST_URI'];
    // Remove the ajax/qr_upload.php suffix
    $base_dir = str_ireplace('ajax/qr_upload.php', '', $current_dir);
    // Standardize trailing slashes
    $base_dir = rtrim($base_dir, '/') . '/';
    
    $upload_url = $protocol . $host . $base_dir . 'mobile-upload.php?token=' . $token;
    
    echo json_encode([
        'status' => 'success',
        'token' => $token,
        'upload_url' => $upload_url
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error generating token: ' . $e->getMessage()
    ]);
}
?>
