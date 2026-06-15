<?php
// ajax/delete_car.php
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
    // Check if the car is currently rented
    $stmt = $conn->prepare("SELECT status FROM cars WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $car = $stmt->get_result()->fetch_assoc();
    
    if (!$car) {
        echo json_encode(['status' => 'error', 'message' => 'Car record not found.']);
        exit;
    }
    
    if ($car['status'] === 'rented') {
        echo json_encode(['status' => 'error', 'message' => 'Cannot delete a car that is currently rented.']);
        exit;
    }
    
    // Perform delete
    $stmt_del = $conn->prepare("DELETE FROM cars WHERE id = ?");
    $stmt_del->bind_param('i', $id);
    $stmt_del->execute();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Car record deleted successfully.'
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
