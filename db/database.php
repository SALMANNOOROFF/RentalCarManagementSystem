<?php
// db/database.php
// Database connection for Rental Car Management System (RCMS)

// Detect if running on InfinityFree production server
$is_production = (isset($_SERVER['HTTP_HOST']) && strpos($_SERVER['HTTP_HOST'], 'great-site.net') !== false);

if ($is_production) {
    // PRODUCTION SETTINGS (InfinityFree)
    // IMPORTANT: Change 'sqlXXX.infinityfree.com' to your actual MySQL Hostname (e.g., sql306.infinityfree.com) from the InfinityFree Client Area.
    $host = 'sqlXXX.infinityfree.com'; 
    $user = 'if0_42178806';
    $password = 'KQfqCE2YOL5EI';
    $dbname = 'if0_42178806_rcms';
    $port = 3306;
} else {
    // LOCAL SETTINGS (XAMPP / Localhost)
    $host = '127.0.0.1';
    $user = 'root';
    $password = '12345678';
    $dbname = 'rcms';
    $port = 3307;
}

$conn = null;

if ($is_production) {
    try {
        $conn = @new mysqli($host, $user, $password, $dbname, $port);
    } catch (Exception $e) {
        // Will be handled in the error check below
    }
} else {
    // Try multiple passwords for local setup compatibility
    $passwords_to_try = [$password, '12345', ''];
    foreach ($passwords_to_try as $pass) {
        try {
            $conn = @new mysqli($host, $user, $pass, $dbname, $port);
            if (!$conn->connect_error) {
                break;
            }
        } catch (Exception $e) {
            // Try the next password
        }
    }
}

if (!$conn || $conn->connect_error) {
    $conn_error = $conn ? $conn->connect_error : 'Failed to establish connection';
    
    // Add custom helper instruction if connection failed on production due to placeholder hostname
    if ($is_production && strpos($host, 'sqlXXX') !== false) {
        $conn_error .= ". IMPORTANT: Please open 'db/database.php' and change the host placeholder 'sqlXXX.infinityfree.com' to your actual MySQL Hostname from the InfinityFree Control Panel (e.g. 'sql306.infinityfree.com').";
    }
    
    // Return JSON error response if this is an AJAX call, otherwise standard die
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $conn_error]);
        exit;
    } else {
        die("Connection failed: " . $conn_error);
    }
}

// Set UTF-8 encoding
$conn->set_charset("utf8mb4");

// Self-healing Auto-Migrations for Phase 2 & Phase 3
// 1. Check & add columns to customers table
$check_cust = $conn->query("SHOW COLUMNS FROM `customers` LIKE 'status'");
if ($check_cust && $check_cust->num_rows === 0) {
    $conn->query("ALTER TABLE `customers` ADD COLUMN `status` ENUM('active','blocked') DEFAULT 'active' AFTER `area`");
    $conn->query("ALTER TABLE `customers` ADD COLUMN `block_reason` TEXT NULL AFTER `status`");
}

// 2. Check & update status enum definition in cars table
$check_car = $conn->query("SHOW COLUMNS FROM `cars` LIKE 'status'");
if ($check_car && $check_car->num_rows > 0) {
    $row = $check_car->fetch_assoc();
    if (strpos($row['Type'], 'inactive') === false) {
        $conn->query("ALTER TABLE `cars` MODIFY COLUMN `status` ENUM('available','rented','inactive') DEFAULT 'available'");
    }
}

// 3. Ensure qr_uploads table exists
$conn->query("CREATE TABLE IF NOT EXISTS `qr_uploads` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `token` VARCHAR(100) UNIQUE,
  `video_path` VARCHAR(255) NULL,
  `status` ENUM('pending','uploaded') DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// 4. Ensure late_hours column in rentals table has sufficient capacity
$check_late_hours = $conn->query("SHOW COLUMNS FROM `rentals` LIKE 'late_hours'");
if ($check_late_hours && $check_late_hours->num_rows > 0) {
    $row = $check_late_hours->fetch_assoc();
    if (strtolower($row['Type']) === 'decimal(5,2)') {
        $conn->query("ALTER TABLE `rentals` MODIFY COLUMN `late_hours` DECIMAL(10,2) DEFAULT 0.00");
    }
}

// Helper function to sanitize user inputs
function sanitize($conn, $data)
{
    return mysqli_real_escape_string($conn, trim($data));
}
?>