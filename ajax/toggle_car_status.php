<?php
// ajax/toggle_car_status.php
header('Content-Type: application/json');
require_once '../db/database.php';

ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : null;

if (!$id) {
    echo json_encode(['status' => 'error', 'message' => 'Car ID is required.']);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT status FROM cars WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $car = $stmt->get_result()->fetch_assoc();
    
    if (!$car) {
        echo json_encode(['status' => 'error', 'message' => 'Vehicle record not found.']);
        exit;
    }
    
    if ($car['status'] === 'rented') {
        echo json_encode(['status' => 'error', 'message' => 'Cannot change status. This vehicle is currently rented.']);
        exit;
    }
    
    $new_status = ($car['status'] === 'inactive') ? 'available' : 'inactive';
    
    $stmt_up = $conn->prepare("UPDATE cars SET status = ? WHERE id = ?");
    $stmt_up->bind_param('si', $new_status, $id);
    $stmt_up->execute();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Vehicle status changed to ' . $new_status . '.',
        'new_status' => $new_status
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
