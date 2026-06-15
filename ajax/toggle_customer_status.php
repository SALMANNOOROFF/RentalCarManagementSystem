<?php
// ajax/toggle_customer_status.php
header('Content-Type: application/json');
require_once '../db/database.php';

ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : null;
$status = sanitize($conn, $_POST['status'] ?? '');
$block_reason = isset($_POST['block_reason']) ? sanitize($conn, $_POST['block_reason']) : '';

if (!$id || !in_array($status, ['active', 'blocked'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid inputs. ID and target status are required.']);
    exit;
}

if ($status === 'blocked' && empty(trim($block_reason))) {
    echo json_encode(['status' => 'error', 'message' => 'A reason must be provided to block a customer.']);
    exit;
}

try {
    // If activating, clear reason
    if ($status === 'active') {
        $block_reason = null;
    }
    
    $stmt = $conn->prepare("UPDATE customers SET status = ?, block_reason = ? WHERE id = ?");
    $stmt->bind_param('ssi', $status, $block_reason, $id);
    $stmt->execute();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Customer status changed to ' . $status . ' successfully.'
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
