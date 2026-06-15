<?php
// ajax/save_customer.php
header('Content-Type: application/json');
require_once '../db/database.php';

ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$id = isset($_POST['id']) && !empty($_POST['id']) ? (int)$_POST['id'] : null;
$name = sanitize($conn, $_POST['name'] ?? '');
$father_name = sanitize($conn, $_POST['father_name'] ?? '');
$cnic = sanitize($conn, $_POST['cnic'] ?? '');
$phone = sanitize($conn, $_POST['phone'] ?? '');
$address = sanitize($conn, $_POST['address'] ?? '');
$area = sanitize($conn, $_POST['area'] ?? '');

if (empty($name)) {
    echo json_encode(['status' => 'error', 'message' => 'Customer name is required.']);
    exit;
}

try {
    if ($id) {
        // Update Customer
        $stmt = $conn->prepare("UPDATE customers SET name = ?, father_name = ?, cnic = ?, phone = ?, address = ?, area = ? WHERE id = ?");
        $stmt->bind_param('ssssssi', $name, $father_name, $cnic, $phone, $address, $area, $id);
        $stmt->execute();
        
        echo json_encode([
            'status' => 'success',
            'message' => 'Customer details updated successfully!'
        ]);
    } else {
        // Insert Customer
        $stmt = $conn->prepare("INSERT INTO customers (name, father_name, cnic, phone, address, area) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssssss', $name, $father_name, $cnic, $phone, $address, $area);
        $stmt->execute();
        $new_id = $conn->insert_id;
        
        echo json_encode([
            'status' => 'success',
            'message' => 'Customer added successfully!',
            'customer_id' => $new_id
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
