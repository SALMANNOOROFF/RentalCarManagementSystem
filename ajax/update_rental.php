<?php
// ajax/update_rental.php
header('Content-Type: application/json');
require_once '../db/database.php';

ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : null;
$days = isset($_POST['days']) ? (int)$_POST['days'] : null;
$daily_rate = isset($_POST['daily_rate']) ? (float)$_POST['daily_rate'] : null;
$advance_paid = isset($_POST['advance_paid']) ? (float)$_POST['advance_paid'] : null;
$with_driver = isset($_POST['with_driver']) && $_POST['with_driver'] === '1' ? 1 : 0;
$driver_name = $with_driver ? sanitize($conn, $_POST['driver_name'] ?? '') : null;
$notes = sanitize($conn, $_POST['notes'] ?? '');

if (!$id || !$days || !$daily_rate === null || !$advance_paid === null) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid inputs. ID, days, rate, and advance are required.']);
    exit;
}

$conn->begin_transaction();

try {
    // Fetch current departure_datetime & status
    $stmt = $conn->prepare("SELECT departure_datetime, status FROM rentals WHERE id = ? FOR UPDATE");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $rental = $stmt->get_result()->fetch_assoc();
    
    if (!$rental) {
        throw new Exception('Rental record not found.');
    }
    
    if ($rental['status'] === 'returned') {
        throw new Exception('Cannot update returned agreements. Create a new one or edit active ones.');
    }
    
    // Calculate new values
    $departure_datetime = $rental['departure_datetime'];
    $dep_time = new DateTime($departure_datetime);
    $expected_return = clone $dep_time;
    $expected_return->modify("+" . $days . " days");
    $expected_return_datetime = $expected_return->format('Y-m-d H:i:s');
    
    $total_rent = $days * $daily_rate;
    $remaining_amount = $total_rent - $advance_paid;
    $final_amount = $total_rent; // Base amount before late returns
    
    // Perform update
    $stmt_up = $conn->prepare("UPDATE rentals 
                               SET days = ?, daily_rate = ?, total_rent = ?, advance_paid = ?, remaining_amount = ?, final_amount = ?, expected_return_datetime = ?, with_driver = ?, driver_name = ?, notes = ? 
                               WHERE id = ?");
    $stmt_up->bind_param('idddddsissi', $days, $daily_rate, $total_rent, $advance_paid, $remaining_amount, $final_amount, $expected_return_datetime, $with_driver, $driver_name, $notes, $id);
    $stmt_up->execute();
    
    $conn->commit();
    echo json_encode([
        'status' => 'success',
        'message' => 'Rental agreement details updated successfully.'
    ]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        'status' => 'error',
        'message' => 'Update failed: ' . $e->getMessage()
    ]);
}
?>
