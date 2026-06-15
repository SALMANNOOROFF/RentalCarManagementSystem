<?php
// ajax/save_car.php
header('Content-Type: application/json');
require_once '../db/database.php';

ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$id = isset($_POST['id']) && !empty($_POST['id']) ? (int)$_POST['id'] : null;
$name = sanitize($conn, $_POST['name'] ?? '');
$registration_no = sanitize($conn, $_POST['registration_no'] ?? '');
$chassis_no = sanitize($conn, $_POST['chassis_no'] ?? '');
$model_year = sanitize($conn, $_POST['model_year'] ?? '');
$color = sanitize($conn, $_POST['color'] ?? '');
$daily_rate = isset($_POST['daily_rate']) ? (float)$_POST['daily_rate'] : 0.00;

if (empty($name) || empty($registration_no)) {
    echo json_encode(['status' => 'error', 'message' => 'Car name and registration number are required.']);
    exit;
}

try {
    if ($id) {
        // Update Car
        $stmt = $conn->prepare("UPDATE cars SET name = ?, registration_no = ?, chassis_no = ?, model_year = ?, color = ?, daily_rate = ? WHERE id = ?");
        $stmt->bind_param('sssssdi', $name, $registration_no, $chassis_no, $model_year, $color, $daily_rate, $id);
        $stmt->execute();
        
        echo json_encode([
            'status' => 'success',
            'message' => 'Car details updated successfully!'
        ]);
    } else {
        // Insert Car (new cars default to status = 'available')
        $stmt = $conn->prepare("INSERT INTO cars (name, registration_no, chassis_no, model_year, color, daily_rate, status) VALUES (?, ?, ?, ?, ?, ?, 'available')");
        $stmt->bind_param('sssssd', $name, $registration_no, $chassis_no, $model_year, $color, $daily_rate);
        $stmt->execute();
        
        echo json_encode([
            'status' => 'success',
            'message' => 'New car added successfully!'
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to save car record: ' . $e->getMessage()
    ]);
}
?>
