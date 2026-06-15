<?php
// ajax/get_settings_cars.php
header('Content-Type: application/json');
require_once '../db/database.php';

ini_set('display_errors', 0);

try {
    $res = $conn->query("SELECT id, name, registration_no, chassis_no, model_year, color, daily_rate, status FROM cars ORDER BY id DESC");
    $cars = [];
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $cars[] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'registration_no' => $row['registration_no'],
                'chassis_no' => $row['chassis_no'] ?? '-',
                'model_year' => $row['model_year'] ?? '-',
                'color' => $row['color'] ?? '-',
                'daily_rate' => $row['daily_rate'],
                'status' => $row['status']
            ];
        }
    }
    
    echo json_encode([
        'status' => 'success',
        'cars' => $cars
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
