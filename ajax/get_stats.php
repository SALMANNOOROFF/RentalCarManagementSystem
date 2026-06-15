<?php
// ajax/get_stats.php
header('Content-Type: application/json');
require_once '../db/database.php';

// Disable error display for cleaner JSON output, but log them
ini_set('display_errors', 0);

try {
    // 1. KPI Stats
    
    // Total Cars
    $res = $conn->query("SELECT COUNT(*) as total FROM cars");
    $total_cars = $res ? $res->fetch_assoc()['total'] : 0;

    // Available Cars
    $res = $conn->query("SELECT COUNT(*) as total FROM cars WHERE status = 'available'");
    $available_cars = $res ? $res->fetch_assoc()['total'] : 0;

    // Rented Cars
    $res = $conn->query("SELECT COUNT(*) as total FROM cars WHERE status = 'rented'");
    $rented_cars = $res ? $res->fetch_assoc()['total'] : 0;

    // Total Customers
    $res = $conn->query("SELECT COUNT(*) as total FROM customers");
    $total_customers = $res ? $res->fetch_assoc()['total'] : 0;

    // Revenue This Month (SUM of final_amount where returned this month)
    $first_day_of_month = date('Y-m-01 00:00:00');
    $last_day_of_month = date('Y-m-t 23:59:59');
    $stmt = $conn->prepare("SELECT SUM(final_amount) as revenue FROM rentals WHERE status = 'returned' AND actual_return_datetime >= ? AND actual_return_datetime <= ?");
    $stmt->bind_param('ss', $first_day_of_month, $last_day_of_month);
    $stmt->execute();
    $res = $stmt->get_result();
    $revenue_this_month = $res ? ($res->fetch_assoc()['revenue'] ?? 0.00) : 0.00;

    // Overdue Rentals (status = active AND expected_return_datetime < NOW())
    $now_str = date('Y-m-d H:i:s');
    $stmt_overdue = $conn->prepare("SELECT COUNT(*) as total FROM rentals WHERE status = 'active' AND expected_return_datetime < ?");
    $stmt_overdue->bind_param('s', $now_str);
    $stmt_overdue->execute();
    $res_overdue = $stmt_overdue->get_result();
    $overdue_rentals = $res_overdue ? $res_overdue->fetch_assoc()['total'] : 0;

    // 2. Charts Data
    
    // Week by week rentals for last 4 weeks
    $weeks_data = [];
    $weeks_labels = [];
    for ($i = 3; $i >= 0; $i--) {
        $start_week = date('Y-m-d 00:00:00', strtotime("-$i week Monday"));
        $end_week = date('Y-m-d 23:59:59', strtotime("-$i week Sunday"));
        
        $stmt_w = $conn->prepare("SELECT COUNT(*) as total FROM rentals WHERE departure_datetime >= ? AND departure_datetime <= ?");
        $stmt_w->bind_param('ss', $start_week, $end_week);
        $stmt_w->execute();
        $res_w = $stmt_w->get_result()->fetch_assoc();
        
        $weeks_data[] = (int)$res_w['total'];
        $weeks_labels[] = 'Week ' . (4 - $i);
    }

    // 3. Top 5 Frequent Customers
    $top_customers = [];
    $sql_top = "SELECT c.name, c.phone, COUNT(r.id) as total_rentals, MAX(r.departure_datetime) as last_rental
                FROM customers c
                JOIN rentals r ON c.id = r.customer_id
                GROUP BY c.id
                ORDER BY total_rentals DESC, last_rental DESC
                LIMIT 5";
    $res_top = $conn->query($sql_top);
    if ($res_top) {
        while ($row = $res_top->fetch_assoc()) {
            $top_customers[] = [
                'name' => $row['name'],
                'phone' => $row['phone'],
                'total_rentals' => (int)$row['total_rentals'],
                'last_rental' => date('d-m-Y h:i A', strtotime($row['last_rental']))
            ];
        }
    }

    // 4. Recent 10 Rentals
    $recent_rentals = [];
    $sql_recent = "SELECT r.id, r.serial_no, c.name as customer_name, cr.name as car_name, r.car_registration_no, r.departure_datetime, r.expected_return_datetime, r.status
                   FROM rentals r
                   JOIN customers c ON r.customer_id = c.id
                   JOIN cars cr ON r.car_id = cr.id
                   ORDER BY r.id DESC
                   LIMIT 10";
    $res_recent = $conn->query($sql_recent);
    if ($res_recent) {
        while ($row = $res_recent->fetch_assoc()) {
            // Check if active rental is overdue in real-time
            $display_status = $row['status'];
            if ($row['status'] === 'active' && strtotime($row['expected_return_datetime']) < time()) {
                $display_status = 'overdue';
            }
            
            $recent_rentals[] = [
                'id' => $row['id'],
                'serial_no' => $row['serial_no'],
                'customer_name' => $row['customer_name'],
                'car_name' => $row['car_name'] . ' (' . $row['car_registration_no'] . ')',
                'departure' => date('d-m-Y h:i A', strtotime($row['departure_datetime'])),
                'status' => $display_status
            ];
        }
    }

    echo json_encode([
        'status' => 'success',
        'kpis' => [
            'total_cars' => $total_cars,
            'available_cars' => $available_cars,
            'rented_cars' => $rented_cars,
            'total_customers' => $total_customers,
            'revenue_this_month' => number_format($revenue_this_month, 2),
            'overdue_rentals' => $overdue_rentals
        ],
        'charts' => [
            'weeks_labels' => $weeks_labels,
            'weeks_data' => $weeks_data,
            'utilization' => [
                'available' => $available_cars,
                'rented' => $rented_cars
            ]
        ],
        'top_customers' => $top_customers,
        'recent_rentals' => $recent_rentals
    ]);

} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Internal server error while fetching stats: ' . $e->getMessage()
    ]);
}
?>
