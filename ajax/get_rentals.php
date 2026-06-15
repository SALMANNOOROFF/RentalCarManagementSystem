<?php
// ajax/get_rentals.php
header('Content-Type: application/json');
require_once '../db/database.php';

ini_set('display_errors', 0);

$status_filter = $_GET['status'] ?? 'all';
$date_filter = $_GET['date'] ?? 'all';
$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
if ($page < 1) $page = 1;
if ($limit < 1) $limit = 10;
$offset = ($page - 1) * $limit;

// Build Status Constraint
$status_constraint = "";
if ($status_filter === 'active') {
    $status_constraint = " AND r.status = 'active'";
} elseif ($status_filter === 'returned') {
    $status_constraint = " AND r.status = 'returned'";
}

// Build Date Constraint
$date_constraint = "";
if ($date_filter === 'today') {
    $date_constraint = " AND r.departure_datetime >= CURDATE()";
} elseif ($date_filter === '3days') {
    $date_constraint = " AND r.departure_datetime >= DATE_SUB(NOW(), INTERVAL 3 DAY)";
} elseif ($date_filter === '7days') {
    $date_constraint = " AND r.departure_datetime >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
}

// Build Search Constraint (expanded to driver_name, status)
$search_constraint = "";
if (!empty(trim($search))) {
    $escaped_search = "%" . sanitize($conn, $search) . "%";
    $search_constraint = " AND (r.serial_no LIKE ? OR c.name LIKE ? OR c.phone LIKE ? OR cr.name LIKE ? OR r.car_registration_no LIKE ? OR r.driver_name LIKE ? OR r.status LIKE ?)";
}

try {
    // 1. Get total record count
    $sql_count = "SELECT COUNT(*) as total
                  FROM rentals r
                  JOIN customers c ON r.customer_id = c.id
                  JOIN cars cr ON r.car_id = cr.id
                  WHERE 1=1 {$status_constraint} {$date_constraint} {$search_constraint}";
    
    $stmt_count = $conn->prepare($sql_count);
    if (!empty(trim($search))) {
        $stmt_count->bind_param('sssssss', $escaped_search, $escaped_search, $escaped_search, $escaped_search, $escaped_search, $escaped_search, $escaped_search);
    }
    $stmt_count->execute();
    $total_records = $stmt_count->get_result()->fetch_assoc()['total'] ?? 0;

    // 2. Fetch paginated records
    $sql = "SELECT r.*, c.name as customer_name, c.phone as customer_phone, cr.name as car_name, cr.registration_no as car_reg_no
            FROM rentals r
            JOIN customers c ON r.customer_id = c.id
            JOIN cars cr ON r.car_id = cr.id
            WHERE 1=1 {$status_constraint} {$date_constraint} {$search_constraint}
            ORDER BY r.id DESC
            LIMIT ? OFFSET ?";
            
    $stmt = $conn->prepare($sql);
    
    if (!empty(trim($search))) {
        $stmt->bind_param('sssssssii', $escaped_search, $escaped_search, $escaped_search, $escaped_search, $escaped_search, $escaped_search, $escaped_search, $limit, $offset);
    } else {
        $stmt->bind_param('ii', $limit, $offset);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $rentals = [];
    while ($row = $result->fetch_assoc()) {
        // Detect overdue in real-time
        $display_status = $row['status'];
        if ($row['status'] === 'active' && strtotime($row['expected_return_datetime']) < time()) {
            $display_status = 'overdue';
        }
        
        $rentals[] = [
            'id' => $row['id'],
            'serial_no' => $row['serial_no'],
            'customer_name' => $row['customer_name'],
            'customer_phone' => $row['customer_phone'],
            'car_name' => $row['car_name'] . ' (' . $row['car_reg_no'] . ')',
            'departure_datetime' => date('d-m-Y h:i A', strtotime($row['departure_datetime'])),
            'expected_return_datetime' => date('d-m-Y h:i A', strtotime($row['expected_return_datetime'])),
            'actual_return_datetime' => $row['actual_return_datetime'] ? date('d-m-Y h:i A', strtotime($row['actual_return_datetime'])) : '-',
            'days' => $row['days'],
            'daily_rate' => $row['daily_rate'],
            'total_rent' => $row['total_rent'],
            'advance_paid' => $row['advance_paid'],
            'remaining_amount' => $row['remaining_amount'],
            'late_fee' => $row['late_fee'],
            'final_amount' => $row['final_amount'],
            'with_driver' => $row['with_driver'],
            'driver_name' => $row['driver_name'] ?? '',
            'notes' => $row['notes'] ?? '',
            'status' => $display_status,
            'video_path' => $row['video_path'] ?? ''
        ];
    }
    
    echo json_encode([
        'status' => 'success',
        'rentals' => $rentals,
        'total_records' => $total_records
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to retrieve agreements: ' . $e->getMessage()
    ]);
}
?>
