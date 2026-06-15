<?php
// includes/header.php
require_once __DIR__ . '/../db/database.php';

// Fetch settings to display currency/active requirements across pages
$settings = [];
$res_settings = $conn->query("SELECT setting_key, setting_value FROM settings");
if ($res_settings) {
    while ($row = $res_settings->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}
$currency = $settings['currency'] ?? 'PKR';

// Define active page helper function
function isActivePage($pageName) {
    $current = basename($_SERVER['PHP_SELF']);
    return ($current === $pageName) ? 'active' : '';
}

// Fetch overdue count dynamically for sidebar notification badge
$now_str = date('Y-m-d H:i:s');
$overdue_count = 0;
$stmt_od = $conn->prepare("SELECT COUNT(*) as total FROM rentals WHERE status = 'active' AND expected_return_datetime < ?");
if ($stmt_od) {
    $stmt_od->bind_param('s', $now_str);
    $stmt_od->execute();
    $overdue_count = $stmt_od->get_result()->fetch_assoc()['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RCMS — Rental Car Management System</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/logo.svg" type="image/svg+xml">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom Style Sheet -->
    <link href="assets/css/style.css" rel="stylesheet">
    <!-- Chart.js CDN (required for dashboard statistics) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-logo">
                <a href="index.php">
                    <img src="assets/logo.svg" alt="RCMS Logo" width="180">
                </a>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-section-title">Core Operations</div>
                
                <a href="index.php" class="nav-link-item <?= isActivePage('index.php') ?>">
                    <i class="fa-solid fa-chart-pie nav-icon"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="rent-a-car.php" class="nav-link-item <?= isActivePage('rent-a-car.php') ?>">
                    <i class="fa-solid fa-car nav-icon"></i>
                    <span>Rent A Car</span>
                </a>
                
                <div class="nav-section-title">Management</div>
                
                <a href="customers.php" class="nav-link-item <?= isActivePage('customers.php') ?>">
                    <i class="fa-solid fa-users nav-icon"></i>
                    <span>Customers</span>
                </a>

                <a href="cars.php" class="nav-link-item <?= isActivePage('cars.php') ?>">
                    <i class="fa-solid fa-car-rear nav-icon"></i>
                    <span>Vehicles Fleet</span>
                </a>
                
                <a href="settings.php" class="nav-link-item <?= isActivePage('settings.php') ?>">
                    <i class="fa-solid fa-gear nav-icon"></i>
                    <span>System Settings</span>
                </a>

                <div class="nav-section-title">Help &amp; Support</div>

                <a href="instructions.php" class="nav-link-item <?= isActivePage('instructions.php') ?>">
                    <i class="fa-solid fa-book nav-icon text-accent"></i>
                    <span>User Manual / Guide</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <div class="main-content">
            <!-- Top Header Navbar -->
            <header class="topbar">
                <div class="topbar-title">
                    <button class="sidebar-toggle no-print" aria-label="Toggle Navigation">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h1 class="h3 mb-0">Muzammil Rent A Car</h1>
                </div>
                
                <div class="topbar-info d-none d-sm-flex align-items-center gap-3">
                    <span class="badge bg-secondary text-white border border-secondary px-3 py-2 rounded-pill font-monospace">
                        <i class="fa-regular fa-clock me-1 text-accent"></i> <span id="live_date_time"><?= date('d M, Y') ?></span>
                    </span>
                    <span class="badge bg-dark text-accent border border-warning px-3 py-2 rounded-pill font-monospace">
                        <i class="fa-solid fa-shield-halved me-1"></i> Admin Portal
                    </span>
                </div>
            </header>

            <!-- Live Clock JavaScript -->
            <script>
            (function() {
                function updateLiveClock() {
                    const now = new Date();
                    const optionsDate = { day: '2-digit', month: 'short', year: 'numeric' };
                    const dateStr = now.toLocaleDateString('en-GB', optionsDate);
                    
                    const parts = dateStr.split(' ');
                    const formattedDate = (parts.length === 3) ? `${parts[0]} ${parts[1]}, ${parts[2]}` : dateStr;
                    
                    const optionsTime = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
                    const timeStr = now.toLocaleTimeString('en-US', optionsTime);
                    
                    const clockEl = document.getElementById('live_date_time');
                    if (clockEl) {
                        clockEl.textContent = `${formattedDate} — ${timeStr}`;
                    }
                }
                setInterval(updateLiveClock, 1000);
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', updateLiveClock);
                } else {
                    updateLiveClock();
                }
            })();
            </script>
            
            <!-- Page Content Inner Wrapper -->
            <div class="content-wrapper">
