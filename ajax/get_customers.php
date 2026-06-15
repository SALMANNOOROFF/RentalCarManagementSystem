<?php
// ajax/get_customers.php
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

// Build date range constraint based on filter
$date_constraint = "";
if ($filter === 'today') {
    $date_constraint = " AND c.created_at >= CURDATE()";
} elseif ($filter === 'week') {
    $date_constraint = " AND c.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
} elseif ($filter === 'month') {
    $date_constraint = " AND c.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
} elseif ($filter === 'year') {
    $date_constraint = " AND c.created_at >= DATE_SUB(NOW(), INTERVAL 365 DAY)";
}

// Build search constraint (expanded to father_name, address, and status)
$search_constraint = "";
if (!empty(trim($search))) {
    $escaped_search = "%" . sanitize($conn, $search) . "%";
    $search_constraint = " AND (c.name LIKE ? OR c.phone LIKE ? OR c.cnic LIKE ? OR c.area LIKE ? OR c.father_name LIKE ? OR c.address LIKE ? OR c.status LIKE ?)";
}

try {
    // 1. Get total record count matching filters and search
    $sql_count = "SELECT COUNT(DISTINCT c.id) as total
                  FROM customers c
                  LEFT JOIN rentals r ON c.id = r.customer_id
                  WHERE 1=1 {$date_constraint} {$search_constraint}";
    
    $stmt_count = $conn->prepare($sql_count);
    if (!empty(trim($search))) {
        $stmt_count->bind_param('sssssss', $escaped_search, $escaped_search, $escaped_search, $escaped_search, $escaped_search, $escaped_search, $escaped_search);
    }
    $stmt_count->execute();
    $total_records = $stmt_count->get_result()->fetch_assoc()['total'] ?? 0;
    
    // 2. Fetch paginated records
    $sql = "SELECT c.id, c.name, c.father_name, c.cnic, c.phone, c.address, c.area, c.status, c.block_reason, c.created_at,
                   COUNT(r.id) as total_rentals, MAX(r.departure_datetime) as last_rental
            FROM customers c
            LEFT JOIN rentals r ON c.id = r.customer_id
            WHERE 1=1 {$date_constraint} {$search_constraint}
            GROUP BY c.id
            ORDER BY c.id DESC
            LIMIT ? OFFSET ?";
            
    $stmt = $conn->prepare($sql);
    
    if (!empty(trim($search))) {
        $stmt->bind_param('sssssssii', $escaped_search, $escaped_search, $escaped_search, $escaped_search, $escaped_search, $escaped_search, $escaped_search, $limit, $offset);
    } else {
        $stmt->bind_param('ii', $limit, $offset);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $customers = [];
    while ($row = $result->fetch_assoc()) {
        $customers[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'father_name' => $row['father_name'] ?? '-',
            'cnic' => $row['cnic'] ?? '-',
            'phone' => $row['phone'] ?? '-',
            'address' => $row['address'] ?? '-',
            'area' => $row['area'] ?? '-',
            'status' => $row['status'] ?? 'active',
            'block_reason' => $row['block_reason'] ?? '',
            'total_rentals' => (int)$row['total_rentals'],
            'last_rental' => $row['last_rental'] ? date('d-m-Y h:i A', strtotime($row['last_rental'])) : '-'
        ];
    }
    
    echo json_encode([
        'status' => 'success',
        'customers' => $customers,
        'total_records' => $total_records
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Error fetching customers: ' . $e->getMessage()
    ]);
}
?>
