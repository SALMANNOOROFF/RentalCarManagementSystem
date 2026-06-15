<?php
// ajax/get_customer.php
header('Content-Type: application/json');
require_once '../db/database.php';

ini_set('display_errors', 0);

if (!isset($_GET['query']) || empty(trim($_GET['query']))) {
    echo json_encode(['status' => 'success', 'customers' => []]);
    exit;
}

$query = "%" . sanitize($conn, $_GET['query']) . "%";

try {
    $stmt = $conn->prepare("SELECT id, name, father_name, cnic, phone, address, area, status, block_reason FROM customers WHERE name LIKE ? OR phone LIKE ? OR cnic LIKE ? LIMIT 8");
    $stmt->bind_param('sss', $query, $query, $query);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $customers = [];
    while ($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
    
    echo json_encode([
        'status' => 'success',
        'customers' => $customers
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Query error: ' . $e->getMessage()
    ]);
}
?>
