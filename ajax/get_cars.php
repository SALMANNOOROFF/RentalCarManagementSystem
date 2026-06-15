<?php
// ajax/get_cars.php
header('Content-Type: application/json');
require_once '../db/database.php';

ini_set('display_errors', 0);

$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
if ($page < 1) $page = 1;
if ($limit < 1) $limit = 10;
$offset = ($page - 1) * $limit;

// Build filter constraint
$filter_constraint = "";
if ($filter === 'available') {
    $filter_constraint = " AND status = 'available'";
} elseif ($filter === 'rented') {
    $filter_constraint = " AND status = 'rented'";
} elseif ($filter === 'inactive') {
    $filter_constraint = " AND status = 'inactive'";
}

// Build search constraint (expanded to model_year, color, status)
$search_constraint = "";
if (!empty(trim($search))) {
    $escaped_search = "%" . sanitize($conn, $search) . "%";
    $search_constraint = " AND (name LIKE ? OR registration_no LIKE ? OR chassis_no LIKE ? OR model_year LIKE ? OR color LIKE ? OR status LIKE ?)";
}

try {
    // 1. Get total record count
    $sql_count = "SELECT COUNT(*) as total
                  FROM cars
                  WHERE 1=1 {$filter_constraint} {$search_constraint}";
    
    $stmt_count = $conn->prepare($sql_count);
    if (!empty(trim($search))) {
        $stmt_count->bind_param('ssssss', $escaped_search, $escaped_search, $escaped_search, $escaped_search, $escaped_search, $escaped_search);
    }
    $stmt_count->execute();
    $total_records = $stmt_count->get_result()->fetch_assoc()['total'] ?? 0;

    // 2. Fetch paginated records
    $sql = "SELECT id, name, registration_no, chassis_no, model_year, color, daily_rate, status
            FROM cars
            WHERE 1=1 {$filter_constraint} {$search_constraint}
            ORDER BY id DESC
            LIMIT ? OFFSET ?";
            
    $stmt = $conn->prepare($sql);
    
    if (!empty(trim($search))) {
        $stmt->bind_param('ssssssii', $escaped_search, $escaped_search, $escaped_search, $escaped_search, $escaped_search, $escaped_search, $limit, $offset);
    } else {
        $stmt->bind_param('ii', $limit, $offset);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $cars = [];
    while ($row = $result->fetch_assoc()) {
        $cars[] = $row;
    }
    
    echo json_encode([
        'status' => 'success',
        'cars' => $cars,
        'total_records' => $total_records
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to fetch vehicles: ' . $e->getMessage()
    ]);
}
?>
