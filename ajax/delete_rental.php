<?php
// ajax/delete_rental.php
header('Content-Type: application/json');
require_once '../db/database.php';

ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : null;

if (!$id) {
    echo json_encode(['status' => 'error', 'message' => 'Rental ID is required.']);
    exit;
}

$conn->begin_transaction();

try {
    // Fetch rental status & car_id
    $stmt = $conn->prepare("SELECT car_id, status FROM rentals WHERE id = ? FOR UPDATE");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $rental = $stmt->get_result()->fetch_assoc();
    
    if (!$rental) {
        throw new Exception('Rental record not found.');
    }
    
    // If deleted rental is active/overdue, we must release the vehicle
    if ($rental['status'] === 'active') {
        $stmt_car = $conn->prepare("UPDATE cars SET status = 'available' WHERE id = ?");
        $stmt_car->bind_param('i', $rental['car_id']);
        $stmt_car->execute();
    }
    
    // Delete the rental booking
    $stmt_del = $conn->prepare("DELETE FROM rentals WHERE id = ?");
    $stmt_del->bind_param('i', $id);
    $stmt_del->execute();
    
    $conn->commit();
    echo json_encode([
        'status' => 'success',
        'message' => 'Rental agreement record deleted successfully.'
    ]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        'status' => 'error',
        'message' => 'Transaction failed: ' . $e->getMessage()
    ]);
}
?>
