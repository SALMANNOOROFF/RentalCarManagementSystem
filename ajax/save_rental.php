<?php
// ajax/save_rental.php
header('Content-Type: application/json');
require_once '../db/database.php';

ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

// Extract inputs
$customer_id = isset($_POST['customer_id']) && !empty($_POST['customer_id']) ? (int)$_POST['customer_id'] : null;
$car_id = isset($_POST['car_id']) && !empty($_POST['car_id']) ? (int)$_POST['car_id'] : null;

// Inline Customer Details if new
$cust_name = sanitize($conn, $_POST['customer_name'] ?? '');
$cust_father = sanitize($conn, $_POST['customer_father'] ?? '');
$cust_cnic = sanitize($conn, $_POST['customer_cnic'] ?? '');
$cust_phone = sanitize($conn, $_POST['customer_phone'] ?? '');
$cust_address = sanitize($conn, $_POST['customer_address'] ?? '');
$cust_area = sanitize($conn, $_POST['customer_area'] ?? '');

// Rental details
$departure_datetime = sanitize($conn, $_POST['departure_datetime'] ?? '');
$days = isset($_POST['days']) ? (int)$_POST['days'] : 1;
$daily_rate = isset($_POST['daily_rate']) ? (float)$_POST['daily_rate'] : 0.00;
$total_rent = isset($_POST['total_rent']) ? (float)$_POST['total_rent'] : 0.00;
$advance_paid = isset($_POST['advance_paid']) ? (float)$_POST['advance_paid'] : 0.00;
$remaining_amount = isset($_POST['remaining_amount']) ? (float)$_POST['remaining_amount'] : 0.00;
$with_driver = isset($_POST['with_driver']) && $_POST['with_driver'] === '1' ? 1 : 0;
$driver_name = $with_driver ? sanitize($conn, $_POST['driver_name'] ?? '') : null;
$video_path = sanitize($conn, $_POST['video_path'] ?? '');
$notes = sanitize($conn, $_POST['notes'] ?? '');

// Basic validations
if (!$car_id) {
    echo json_encode(['status' => 'error', 'message' => 'Please select a vehicle.']);
    exit;
}
if (empty($departure_datetime)) {
    echo json_encode(['status' => 'error', 'message' => 'Departure date and time is required.']);
    exit;
}

// Start Transaction
$conn->begin_transaction();

try {
    // 1. Customer insertion if not selected
    if (!$customer_id) {
        if (empty($cust_name)) {
            throw new Exception('Customer name is required.');
        }
        $stmt_cust = $conn->prepare("INSERT INTO customers (name, father_name, cnic, phone, address, area) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt_cust->bind_param('ssssss', $cust_name, $cust_father, $cust_cnic, $cust_phone, $cust_address, $cust_area);
        $stmt_cust->execute();
        $customer_id = $conn->insert_id;
    }

    // 2. Fetch car details and verify status
    $stmt_car = $conn->prepare("SELECT status, registration_no FROM cars WHERE id = ? FOR UPDATE");
    $stmt_car->bind_param('i', $car_id);
    $stmt_car->execute();
    $car = $stmt_car->get_result()->fetch_assoc();
    
    if (!$car) {
        throw new Exception('Selected car not found.');
    }
    if ($car['status'] !== 'available') {
        throw new Exception('Selected car is already rented or unavailable.');
    }
    $car_registration_no = $car['registration_no'];

    // 3. Generate Serial Number RC-YYYY-XXXX (e.g. RC-2026-0001)
    $year = date('Y', strtotime($departure_datetime));
    $prefix = "RC-" . $year . "-";
    
    $stmt_serial = $conn->prepare("SELECT serial_no FROM rentals WHERE serial_no LIKE ? ORDER BY id DESC LIMIT 1");
    $like_prefix = $prefix . "%";
    $stmt_serial->bind_param('s', $like_prefix);
    $stmt_serial->execute();
    $last_rental = $stmt_serial->get_result()->fetch_assoc();
    
    $next_number = 1;
    if ($last_rental) {
        $last_serial = $last_rental['serial_no'];
        $parts = explode('-', $last_serial);
        if (count($parts) === 3) {
            $next_number = (int)$parts[2] + 1;
        }
    }
    $serial_no = $prefix . str_pad($next_number, 4, '0', STR_PAD_LEFT);

    // 4. Calculate Expected Return
    $dep_time = new DateTime($departure_datetime);
    $expected_return = clone $dep_time;
    $expected_return->modify("+" . $days . " days");
    $expected_return_datetime = $expected_return->format('Y-m-d H:i:s');

    // 5. Insert Rental Record
    // Final amount defaults to total rent initially (before return & late fees)
    $final_amount = $total_rent; 
    
    $stmt_rental = $conn->prepare("INSERT INTO rentals (serial_no, customer_id, car_id, car_registration_no, departure_datetime, expected_return_datetime, days, daily_rate, total_rent, advance_paid, remaining_amount, final_amount, with_driver, driver_name, video_path, notes, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')");
    
    $stmt_rental->bind_param(
        'siisssddddddisss',
        $serial_no,
        $customer_id,
        $car_id,
        $car_registration_no,
        $departure_datetime,
        $expected_return_datetime,
        $days,
        $daily_rate,
        $total_rent,
        $advance_paid,
        $remaining_amount,
        $final_amount,
        $with_driver,
        $driver_name,
        $video_path,
        $notes
    );
    $stmt_rental->execute();

    // 6. Update Car Status
    $stmt_car_update = $conn->prepare("UPDATE cars SET status = 'rented' WHERE id = ?");
    $stmt_car_update->bind_param('i', $car_id);
    $stmt_car_update->execute();

    // Commit Transaction
    $conn->commit();

    echo json_encode([
        'status' => 'success',
        'serial_no' => $serial_no
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        'status' => 'error',
        'message' => 'Transaction failed: ' . $e->getMessage()
    ]);
}
?>
