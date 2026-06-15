<?php
// rent-car-form.php
require_once 'includes/header.php';

// Set timezone to Pakistan (Karachi) as client is Muzammil Rent A Car
date_default_timezone_set('Asia/Karachi');
$now_datetime = date('Y-m-d\TH:i');

// Fetch available cars
$available_cars = [];
$res_cars = $conn->query("SELECT id, name, registration_no, daily_rate FROM cars WHERE status = 'available' ORDER BY name ASC");
if ($res_cars) {
    while ($row = $res_cars->fetch_assoc()) {
        $available_cars[] = $row;
    }
}
?>

<!-- Form Header Panel -->
<div class="row align-items-center g-3 mb-4">
    <div class="col-8">
        <h2 class="h4 text-white mb-0">
            <i class="fa-solid fa-car-side text-accent me-2"></i> Book A Vehicle
        </h2>
    </div>
    <div class="col-4 text-end">
        <a href="rent-a-car.php" class="btn btn-rcms-outline py-2">
            <i class="fa-solid fa-arrow-left-long"></i> Back to Ledger
        </a>
    </div>
</div>

<!-- Standalone Booking Form Card -->
<div class="table-card p-4">
    <form id="rental_form">
        <!-- customer_id hidden input -->
        <input type="hidden" id="customer_id" name="customer_id">
        
        <div class="row g-4">
            <!-- Left Column: Customer & Vehicle -->
            <div class="col-lg-6">
                <!-- SECTION 1: Customer Selection -->
                <div class="form-section mb-4">
                    <div class="form-section-title">
                        <i class="fa-solid fa-user-tag"></i> 1. Customer Selection
                    </div>
                    <div class="mb-3 position-relative">
                        <label for="customer_search" class="form-label">Search Customer Database</label>
                        <div class="input-group">
                            <span class="input-group-text bg-tertiary border-secondary text-secondary">
                                <i class="fa-solid fa-user-large"></i>
                            </span>
                            <input type="text" class="form-control-rcms" id="customer_search" placeholder="Type customer name, phone, or CNIC...">
                            <button type="button" class="btn btn-rcms-outline border-secondary" id="reset_customer_search" title="Clear / New Customer">
                                <i class="fa-solid fa-arrows-rotate"></i>
                            </button>
                        </div>
                        <div id="customer_suggestions" class="autocomplete-suggestions" style="display: none;"></div>
                    </div>

                    <hr style="border-color: var(--border-color); margin: 20px 0;">
                    
                    <div id="blocked_customer_alert" class="alert alert-danger mb-3" style="display: none; border-left: 4px solid var(--danger); background: var(--danger-bg); color: var(--text-primary); font-size: 13px;"></div>
                    
                    <div class="mb-3">
                        <label for="customer_name" class="form-label">Customer Name</label>
                        <input type="text" class="form-control-rcms" id="customer_name" name="customer_name" placeholder="e.g. Zain uddin" required>
                    </div>

                    <div class="mb-3">
                        <label for="customer_father" class="form-label">Father's Name</label>
                        <input type="text" class="form-control-rcms" id="customer_father" name="customer_father" placeholder="e.g. Faryab Apendi">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label for="customer_cnic" class="form-label">CNIC Number</label>
                            <input type="text" class="form-control-rcms" id="customer_cnic" name="customer_cnic" placeholder="e.g. 42101-5785748-7">
                        </div>
                        <div class="col-6">
                            <label for="customer_phone" class="form-label">Mobile Number</label>
                            <input type="text" class="form-control-rcms" id="customer_phone" name="customer_phone" placeholder="e.g. 0300-1234567" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="customer_area" class="form-label">Area</label>
                        <input type="text" class="form-control-rcms" id="customer_area" name="customer_area" placeholder="e.g. Central North Karachi">
                    </div>

                    <div class="mb-0">
                        <label for="customer_address" class="form-label">Address</label>
                        <textarea class="form-control-rcms" id="customer_address" name="customer_address" rows="2" placeholder="Complete residential address..."></textarea>
                    </div>
                </div>

                <!-- SECTION 2: Vehicle Selection -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fa-solid fa-car-side"></i> 2. Vehicle Selection
                    </div>
                    <div class="mb-3">
                        <label for="car_select" class="form-label">Select Available Vehicle</label>
                        <select class="form-control-rcms" id="car_select" name="car_id" required>
                            <option value="">-- Choose Car --</option>
                            <?php foreach ($available_cars as $car): ?>
                                <option value="<?= $car['id'] ?>" data-rate="<?= $car['daily_rate'] ?>">
                                    <?= htmlspecialchars($car['name']) ?> (<?= htmlspecialchars($car['registration_no']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label for="daily_rate" class="form-label">Daily Rental Rate (<?= htmlspecialchars($currency) ?>)</label>
                        <input type="number" class="form-control-rcms" id="daily_rate" name="daily_rate" value="0" step="0.01" min="0" required>
                        <small class="text-muted mt-1 d-block">You can override default rate if needed.</small>
                    </div>
                </div>
            </div>

            <!-- Right Column: Booking Details & Video Audit -->
            <div class="col-lg-6">
                <!-- SECTION 3: Rental Details -->
                <div class="form-section mb-4">
                    <div class="form-section-title">
                        <i class="fa-solid fa-calendar-days"></i> 3. Rental Booking Details
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="departure_datetime" class="form-label">Departure Date &amp; Time</label>
                            <input type="datetime-local" class="form-control-rcms" id="departure_datetime" name="departure_datetime" value="<?= $now_datetime ?>" required>
                        </div>
                        <div class="col-sm-6">
                            <label for="days" class="form-label">Duration (Days)</label>
                            <input type="number" class="form-control-rcms" id="days" name="days" value="1" min="1" required>
                        </div>
                    </div>
                    
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="text-secondary d-flex align-items-center" style="font-size: 11px; font-weight: 600;">QUICK:</span>
                        <button type="button" class="day-quick-btn active" data-days="1">1 Day</button>
                        <button type="button" class="day-quick-btn" data-days="2">2 Days</button>
                        <button type="button" class="day-quick-btn" data-days="3">3 Days</button>
                        <button type="button" class="day-quick-btn" data-days="7">1 Wk</button>
                    </div>

                    <div class="mb-3">
                        <label for="expected_return" class="form-label">Expected Return Date &amp; Time</label>
                        <input type="datetime-local" class="form-control-rcms" id="expected_return" readonly>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label for="total_rent" class="form-label">Total Rent (Calculated)</label>
                            <input type="text" class="form-control-rcms" id="total_rent" name="total_rent" readonly>
                        </div>
                        <div class="col-6">
                            <label for="advance_paid" class="form-label">Advance Payment</label>
                            <input type="number" class="form-control-rcms" id="advance_paid" name="advance_paid" value="0" step="0.01" min="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="remaining_amount" class="form-label">Remaining Balance (Calculated)</label>
                        <input type="text" class="form-control-rcms" id="remaining_amount" name="remaining_amount" readonly>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label for="with_driver" class="form-label">With Driver?</label>
                            <select class="form-control-rcms" id="with_driver" name="with_driver">
                                <option value="0">No (Self Drive)</option>
                                <option value="1">Yes (Rent a Driver)</option>
                            </select>
                        </div>
                        <div class="col-6" id="driver_name_wrapper" style="display: none;">
                            <label for="driver_name" class="form-label">Driver's Full Name</label>
                            <input type="text" class="form-control-rcms" id="driver_name" name="driver_name" placeholder="e.g. Muhammad Shahbaz">
                        </div>
                    </div>

                    <div class="mb-0">
                        <label for="notes" class="form-label">Special Notes / Remarks</label>
                        <textarea class="form-control-rcms" id="notes" name="notes" rows="2" placeholder="Add scratches or custom remarks..."></textarea>
                    </div>
                </div>

                <!-- SECTION 4: Condition Video -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fa-solid fa-video"></i> 4. Video Inspection Audit
                    </div>
                    <input type="hidden" id="uploaded_video_path" name="video_path">
                    <div class="video-upload-section">
                        <div class="upload-btn-group">
                            <label class="btn-rcms-outline py-2 cursor-pointer mb-0">
                                <i class="fa-solid fa-upload"></i> Device File
                                <input type="file" id="local_video_input" style="display: none;" accept="video/*">
                            </label>
                            <button type="button" class="btn-rcms py-2" id="btn_qr_upload" style="color: #0d1117;">
                                <i class="fa-solid fa-qrcode"></i> Scan QR (Phone)
                            </button>
                        </div>

                        <div class="qr-container-wrapper style-qr" style="display: none; margin-top: 12px;">
                            <input type="hidden" id="qr_upload_token">
                            <div class="qr-container">
                                <img id="qr_code_image" src="" alt="Scan QR">
                            </div>
                            <div class="qr-status mt-2" id="qr_status_badge">⏳ Waiting for scan...</div>
                        </div>

                        <div class="video-preview mt-2">
                            <video id="video_preview_element" controls></video>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="rent-a-car.php" class="btn btn-rcms-outline py-2.5 px-4">Cancel</a>
            <button type="submit" class="btn-rcms px-5 py-2.5" style="color: #0d1117;">
                <i class="fa-solid fa-circle-check"></i> Confirm Order
            </button>
        </div>
    </form>
</div>

<!-- Inline script for calculations setup on this page -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Perform initial calculations
    if (typeof calculateRent === 'function') {
        calculateRent();
    }
    
    // Bind change/input listeners for live calculations
    document.getElementById('days').addEventListener('input', calculateRent);
    document.getElementById('daily_rate').addEventListener('input', calculateRent);
    document.getElementById('advance_paid').addEventListener('input', calculateRent);
    document.getElementById('departure_datetime').addEventListener('change', calculateRent);
});
</script>

<?php
require_once 'includes/footer.php';
?>
