<?php
// ajax/save_settings.php
header('Content-Type: application/json');
require_once '../db/database.php';

ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$settings = [
    'late_fee_type' => sanitize($conn, $_POST['late_fee_type'] ?? 'per_hour'),
    'late_fee_amount' => sanitize($conn, $_POST['late_fee_amount'] ?? '500'),
    'late_grace_minutes' => sanitize($conn, $_POST['late_grace_minutes'] ?? '30'),
    'advance_required' => sanitize($conn, $_POST['advance_required'] ?? 'yes'),
    'currency' => sanitize($conn, $_POST['currency'] ?? 'PKR')
];

$conn->begin_transaction();

try {
    $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    
    foreach ($settings as $key => $val) {
        $stmt->bind_param('ss', $key, $val);
        $stmt->execute();
    }
    
    $conn->commit();
    echo json_encode(['status' => 'success', 'message' => 'Settings saved successfully!']);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => 'Failed to save settings: ' . $e->getMessage()]);
}
?>
