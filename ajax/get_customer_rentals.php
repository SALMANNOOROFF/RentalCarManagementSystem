<?php
// ajax/get_customer_rentals.php
header('Content-Type: application/json');
require_once '../db/database.php';

ini_set('display_errors', 0);

$customer_id = isset($_GET['customer_id']) ? (int)$_GET['customer_id'] : null;

if (!$customer_id) {
    echo json_encode(['status' => 'error', 'message' => 'Customer ID is required.']);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT r.serial_no, c.name as car_name, r.car_registration_no, r.departure_datetime, r.actual_return_datetime, r.expected_return_datetime, r.days, r.total_rent, r.status
                            FROM rentals r
                            JOIN cars c ON r.car_id = c.id
                            WHERE r.customer_id = ?
                            ORDER BY r.id DESC");
    $stmt->bind_param('i', $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $rentals = [];
    while ($row = $result->fetch_assoc()) {
        $rentals[] = [
            'serial_no' => $row['serial_no'],
            'car_name' => $row['car_name'] . ' (' . $row['car_registration_no'] . ')',
            'departure' => date('d-m-Y h:i A', strtotime($row['departure_datetime'])),
            'return' => $row['actual_return_datetime'] ? date('d-m-Y h:i A', strtotime($row['actual_return_datetime'])) : ($row['status'] === 'active' && strtotime($row['expected_return_datetime']) < time() ? 'Overdue (Expected: ' . date('d-m-Y h:i A', strtotime($row['expected_return_datetime'])) . ')' : 'Rented (Expected: ' . date('d-m-Y h:i A', strtotime($row['expected_return_datetime'])) . ')'),
            'days' => $row['days'],
            'total_rent' => number_format($row['total_rent'], 2),
            'status' => $row['status']
        ];
    }
    
    echo json_encode([
        'status' => 'success',
        'rentals' => $rentals
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
