<?php
// ajax/return_car.php
header('Content-Type: application/json');
require_once '../db/database.php';

ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$rental_id = isset($_POST['rental_id']) ? (int)$_POST['rental_id'] : null;
$actual_return_datetime = sanitize($conn, $_POST['actual_return_datetime'] ?? '');
$late_hours = isset($_POST['late_hours']) ? (float)$_POST['late_hours'] : 0.00;
$late_fee = isset($_POST['late_fee']) ? (float)$_POST['late_fee'] : 0.00;
$final_amount = isset($_POST['final_amount']) ? (float)$_POST['final_amount'] : 0.00;
$balance_due = isset($_POST['balance_due']) ? (float)$_POST['balance_due'] : 0.00;

if (!$rental_id || empty($actual_return_datetime)) {
    echo json_encode(['status' => 'error', 'message' => 'Rental ID and return datetime are required.']);
    exit;
}

$conn->begin_transaction();

try {
    // 1. Fetch rental record details for car reference
    $stmt = $conn->prepare("SELECT car_id, status FROM rentals WHERE id = ? FOR UPDATE");
    $stmt->bind_param('i', $rental_id);
    $stmt->execute();
    $rental = $stmt->get_result()->fetch_assoc();
    
    if (!$rental) {
        throw new Exception('Rental record not found.');
    }
    if ($rental['status'] === 'returned') {
        throw new Exception('This vehicle has already been marked as returned.');
    }
    
    $car_id = $rental['car_id'];

    // 2. Update rental status & amounts
    // Note: remaining_amount represents final_amount - advance_paid after transaction is closed
    $stmt_update = $conn->prepare("UPDATE rentals SET actual_return_datetime = ?, late_hours = ?, late_fee = ?, final_amount = ?, remaining_amount = ?, status = 'returned' WHERE id = ?");
    $stmt_update->bind_param('sddddi', $actual_return_datetime, $late_hours, $late_fee, $final_amount, $balance_due, $rental_id);
    $stmt_update->execute();

    // 3. Set associated Car back to available
    $stmt_car = $conn->prepare("UPDATE cars SET status = 'available' WHERE id = ?");
    $stmt_car->bind_param('i', $car_id);
    $stmt_car->execute();

    // Commit Transaction
    $conn->commit();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Car returned successfully.'
    ]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        'status' => 'error',
        'message' => 'Transaction failed: ' . $e->getMessage()
    ]);
}
?>
