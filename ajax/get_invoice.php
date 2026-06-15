<?php
// ajax/get_invoice.php
header('Content-Type: application/json');
require_once '../db/database.php';

ini_set('display_errors', 0);

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$serial = isset($_GET['serial']) ? sanitize($conn, $_GET['serial']) : null;

if (!$id && !$serial) {
    echo json_encode(['status' => 'error', 'message' => 'Rental ID or Serial number is required.']);
    exit;
}

try {
    // 1. Fetch Rental details
    if ($id) {
        $stmt = $conn->prepare("SELECT r.*, c.name as customer_name, c.father_name as customer_father, c.cnic as customer_cnic, c.phone as customer_phone, c.address as customer_address, c.area as customer_area, cr.name as car_name, cr.registration_no as car_registration_no, cr.chassis_no as car_chassis_no, cr.model_year as car_model_year, cr.color as car_color
                                FROM rentals r
                                JOIN customers c ON r.customer_id = c.id
                                JOIN cars cr ON r.car_id = cr.id
                                WHERE r.id = ?");
        $stmt->bind_param('i', $id);
    } else {
        $stmt = $conn->prepare("SELECT r.*, c.name as customer_name, c.father_name as customer_father, c.cnic as customer_cnic, c.phone as customer_phone, c.address as customer_address, c.area as customer_area, cr.name as car_name, cr.registration_no as car_registration_no, cr.chassis_no as car_chassis_no, cr.model_year as car_model_year, cr.color as car_color
                                FROM rentals r
                                JOIN customers c ON r.customer_id = c.id
                                JOIN cars cr ON r.car_id = cr.id
                                WHERE r.serial_no = ?");
        $stmt->bind_param('s', $serial);
    }
    
    $stmt->execute();
    $rental = $stmt->get_result()->fetch_assoc();
    
    if (!$rental) {
        echo json_encode(['status' => 'error', 'message' => 'Rental record not found.']);
        exit;
    }
    
    // Format dates nicely
    $rental['departure_formatted'] = date('d-m-Y h:i A', strtotime($rental['departure_datetime']));
    $rental['expected_return_formatted'] = date('d-m-Y h:i A', strtotime($rental['expected_return_datetime']));
    $rental['actual_return_formatted'] = $rental['actual_return_datetime'] ? date('d-m-Y h:i A', strtotime($rental['actual_return_datetime'])) : '-';

    // 2. Fetch Settings
    $res = $conn->query("SELECT setting_key, setting_value FROM settings");
    $settings = [];
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
    }

    echo json_encode([
        'status' => 'success',
        'rental' => $rental,
        'settings' => $settings
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database failure: ' . $e->getMessage()
    ]);
}
?>
