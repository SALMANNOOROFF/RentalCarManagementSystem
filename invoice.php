<?php
// invoice.php
require_once 'db/database.php';

ini_set('display_errors', 0);

$serial = isset($_GET['serial']) ? sanitize($conn, $_GET['serial']) : null;
$rental = null;
$settings = [];

if (!$serial) {
    die("<div style='padding:50px; text-align:center; font-family:sans-serif;'><h3>Error: Serial number is required to generate invoice.</h3><a href='index.php'>Go Back to Dashboard</a></div>");
}

try {
    // Fetch rental and customer details
    $stmt = $conn->prepare("SELECT r.*, c.name as customer_name, c.father_name as customer_father, c.cnic as customer_cnic, c.phone as customer_phone, c.address as customer_address, c.area as customer_area, cr.name as car_name, cr.registration_no as car_registration_no, cr.chassis_no as car_chassis_no, cr.model_year as car_model_year, cr.color as car_color
                            FROM rentals r
                            JOIN customers c ON r.customer_id = c.id
                            JOIN cars cr ON r.car_id = cr.id
                            WHERE r.serial_no = ?");
    $stmt->bind_param('s', $serial);
    $stmt->execute();
    $rental = $stmt->get_result()->fetch_assoc();
    
    if (!$rental) {
        die("<div style='padding:50px; text-align:center; font-family:sans-serif;'><h3>Error: Rental record with serial " . htmlspecialchars($serial) . " was not found.</h3><a href='index.php'>Go Back to Dashboard</a></div>");
    }

    // Fetch settings for company info / terms
    $res_settings = $conn->query("SELECT setting_key, setting_value FROM settings");
    if ($res_settings) {
        while ($row = $res_settings->fetch_assoc()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
    }
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

$currency = $settings['currency'] ?? 'PKR';
$late_fee_type = $settings['late_fee_type'] ?? 'per_hour';
$late_fee_amount = $settings['late_fee_amount'] ?? '500';

// Format Date / Days values
$dep_time = strtotime($rental['departure_datetime']);
$exp_time = strtotime($rental['expected_return_datetime']);

$dep_day = date('l', $dep_time);
$dep_formatted_time = date('h:i A', $dep_time);
$dep_formatted_date = date('d-m-Y', $dep_time);

$exp_formatted_date = date('d-m-Y h:i A', $exp_time);

$actual_return_formatted = '-';
if ($rental['actual_return_datetime']) {
    $actual_return_formatted = date('d-m-Y h:i A', strtotime($rental['actual_return_datetime']));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice — <?= htmlspecialchars($rental['serial_no']) ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f3f4f6;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            color: #333;
        }

        .invoice-page {
            background: white;
            max-width: 800px;
            margin: 20px auto;
            padding: 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 8px;
            box-sizing: border-box;
        }

        .no-print-bar {
            max-width: 800px;
            margin: 20px auto 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background-color: #161b22;
            border: 1px solid #30363d;
            border-radius: 8px;
            color: white;
        }

        .btn-print {
            background-color: #f0a500;
            color: #0d1117;
            border: none;
            padding: 8px 18px;
            border-radius: 4px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .btn-print:hover {
            background-color: #d4920a;
        }

        .btn-back {
            color: #8b949e;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
        }

        .btn-back:hover {
            color: white;
        }

        /* Invoice styles */
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .company-branding {
            text-align: left;
        }

        .company-name {
            font-size: 26px;
            font-weight: 800;
            color: #111;
            margin: 0 0 5px 0;
            letter-spacing: 0.5px;
        }

        .company-tag {
            font-size: 11px;
            color: #666;
            margin: 0;
            font-weight: 600;
        }

        .invoice-title-sec {
            text-align: right;
        }

        .invoice-title {
            font-size: 22px;
            font-weight: 800;
            color: #f0a500;
            margin: 0 0 5px 0;
        }

        .serial-badge {
            font-family: monospace;
            font-size: 14px;
            font-weight: 700;
            background-color: #f3f4f6;
            padding: 4px 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .meta-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 25px;
        }

        .meta-section-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: #f0a500;
            border-bottom: 1px solid #ddd;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }

        .meta-row {
            display: flex;
            padding: 4px 0;
            border-bottom: 1px dashed #eee;
        }

        .meta-label {
            font-weight: 600;
            color: #555;
            width: 140px;
            flex-shrink: 0;
        }

        .meta-val {
            color: #111;
            flex-grow: 1;
        }

        .invoice-totals {
            background-color: #fcfcfc;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 16px;
            margin: 25px 0;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .total-row:last-child {
            border-bottom: none;
        }

        .total-row.grand-total {
            font-size: 16px;
            font-weight: 800;
            color: #c47f00;
            border-top: 2px solid #333;
            margin-top: 8px;
            padding-top: 10px;
        }

        .terms-section {
            margin-top: 30px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }

        .terms-title {
            font-size: 12px;
            font-weight: 700;
            margin: 0 0 10px 0;
            text-transform: uppercase;
            color: #333;
        }

        .urdu-text {
            font-family: 'Urdu', 'Noto Nastaliq Urdu', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            direction: rtl;
            text-align: right;
            line-height: 1.8;
            font-size: 12.5px;
            color: #222;
        }

        .terms-list {
            padding-left: 20px;
            margin: 0;
        }

        .terms-list li {
            margin-bottom: 12px;
            line-height: 1.5;
        }

        .guarantor-section {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
            margin-top: 30px;
            background-color: #fafafa;
        }

        .guarantor-title {
            font-weight: 700;
            margin: 0 0 10px 0;
            text-transform: uppercase;
            font-size: 11px;
            color: #555;
        }

        .sign-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 30px;
            margin-top: 50px;
            text-align: center;
        }

        .sign-line {
            border-top: 1px solid #333;
            padding-top: 6px;
            font-size: 11px;
            font-weight: 600;
            color: #666;
        }

        /* Print Media queries */
        @media print {
            body {
                background-color: white !important;
                color: black !important;
            }
            .invoice-page {
                box-shadow: none !important;
                margin: 0 !important;
                padding: 10px !important;
                max-width: 100% !important;
            }
            .no-print-bar {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <!-- Top control bar (hidden on print) -->
    <div class="no-print-bar">
        <a href="index.php" class="btn-back">
            <i class="fa-solid fa-arrow-left-long"></i> Back to System
        </a>
        <button class="btn-print" onclick="window.print();">
            <i class="fa-solid fa-print"></i> Print Invoice
        </button>
    </div>

    <!-- Main invoice container sheet -->
    <div class="invoice-page">
        <!-- Invoice header layout -->
        <div class="invoice-header">
            <div class="company-branding">
                <h1 class="company-name">MUZAMMIL RENT A CAR</h1>
                <p class="company-tag"><i class="fa-solid fa-location-dot"></i> Central North Karachi, Pakistan | <i class="fa-solid fa-phone"></i> 03XX-XXXXXXX</p>
            </div>
            
            <div class="invoice-title-sec">
                <h2 class="invoice-title">RENTAL AGREEMENT</h2>
                <span class="serial-badge"><?= htmlspecialchars($rental['serial_no']) ?></span>
            </div>
        </div>

        <!-- Meta customer and vehicle details -->
        <div class="meta-container">
            <!-- Customer Section -->
            <div>
                <div class="meta-section-title">Customer Details</div>
                
                <div class="meta-row">
                    <span class="meta-label">Customer Name:</span>
                    <span class="meta-val" style="font-weight: 700;"><?= htmlspecialchars($rental['customer_name']) ?></span>
                </div>
                
                <div class="meta-row">
                    <span class="meta-label">Father's Name:</span>
                    <span class="meta-val"><?= htmlspecialchars($rental['customer_father'] ?: '-') ?></span>
                </div>
                
                <div class="meta-row">
                    <span class="meta-label">CNIC Number:</span>
                    <span class="meta-val font-monospace"><?= htmlspecialchars($rental['customer_cnic'] ?: '-') ?></span>
                </div>
                
                <div class="meta-row">
                    <span class="meta-label">Mobile Number:</span>
                    <span class="meta-val font-monospace"><?= htmlspecialchars($rental['customer_phone'] ?: '-') ?></span>
                </div>

                <div class="meta-row">
                    <span class="meta-label">Area / Sector:</span>
                    <span class="meta-val"><?= htmlspecialchars($rental['customer_area'] ?: '-') ?></span>
                </div>

                <div class="meta-row" style="border-bottom: none;">
                    <span class="meta-label">Home Address:</span>
                    <span class="meta-val"><?= htmlspecialchars($rental['customer_address'] ?: '-') ?></span>
                </div>
            </div>

            <!-- Vehicle & Rental Section -->
            <div>
                <div class="meta-section-title">Vehicle &amp; Booking</div>
                
                <div class="meta-row">
                    <span class="meta-label">Vehicle Model:</span>
                    <span class="meta-val" style="font-weight: 700;"><?= htmlspecialchars($rental['car_name']) ?></span>
                </div>
                
                <div class="meta-row">
                    <span class="meta-label">Registration No:</span>
                    <span class="meta-val font-monospace"><?= htmlspecialchars($rental['car_registration_no'] ?: '-') ?></span>
                </div>
                
                <div class="meta-row">
                    <span class="meta-label">Chassis Number:</span>
                    <span class="meta-val font-monospace"><?= htmlspecialchars($rental['car_chassis_no'] ?: '-') ?></span>
                </div>

                <div class="meta-row">
                    <span class="meta-label">Departure Day / Date:</span>
                    <span class="meta-val"><?= $dep_day ?>, <?= $dep_formatted_date ?></span>
                </div>
                
                <div class="meta-row">
                    <span class="meta-label">Departure Time:</span>
                    <span class="meta-val"><?= $dep_formatted_time ?></span>
                </div>

                <div class="meta-row">
                    <span class="meta-label">Expected Return:</span>
                    <span class="meta-val"><?= $exp_formatted_date ?></span>
                </div>

                <div class="meta-row" style="border-bottom: none;">
                    <span class="meta-label">Driver Details:</span>
                    <span class="meta-val">
                        <?php if ($rental['with_driver']): ?>
                            <i class="fa-solid fa-user-tie text-accent"></i> Chauffeur Drive (Driver: <?= htmlspecialchars($rental['driver_name']) ?>)
                        <?php else: ?>
                            <i class="fa-solid fa-user text-muted"></i> Self Drive (No Driver)
                        <?php endif; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Cost breakdown -->
        <div class="invoice-totals">
            <div class="total-row">
                <span class="meta-label">Rental Duration:</span>
                <strong style="color: #111;"><?= $rental['days'] ?> Day(s)</strong>
            </div>
            <div class="total-row">
                <span class="meta-label">Daily Rental Rate:</span>
                <span><?= htmlspecialchars($currency) ?> <?= number_format($rental['daily_rate'], 2) ?></span>
            </div>
            <div class="total-row">
                <span class="meta-label">Base Total Rent:</span>
                <span><?= htmlspecialchars($currency) ?> <?= number_format($rental['total_rent'], 2) ?></span>
            </div>
            <div class="total-row">
                <span class="meta-label">Advance Paid:</span>
                <span style="color: #2ea043; font-weight: 600;">- <?= htmlspecialchars($currency) ?> <?= number_format($rental['advance_paid'], 2) ?></span>
            </div>
            <?php if ($rental['late_fee'] > 0): ?>
                <div class="total-row">
                    <span class="meta-label">Late Return Charge:</span>
                    <span style="color: #f85149; font-weight: 600;">+ <?= htmlspecialchars($currency) ?> <?= number_format($rental['late_fee'], 2) ?> (<?= $rental['late_hours'] ?> hour(s) late)</span>
                </div>
            <?php endif; ?>
            <div class="total-row grand-total">
                <span>Final Adjusted Amount:</span>
                <span><?= htmlspecialchars($currency) ?> <?= number_format($rental['final_amount'], 2) ?></span>
            </div>
            <div class="total-row" style="border-top: 1px solid #ddd; margin-top: 6px; padding-top: 8px;">
                <span class="meta-label">Balance Remaining to Pay:</span>
                <strong style="font-size:14px; color: #f0a500;"><?= htmlspecialchars($currency) ?> <?= number_format($rental['remaining_amount'], 2) ?></strong>
            </div>
        </div>

        <!-- Terms and Conditions Section (Both Urdu & English) -->
        <div class="terms-section">
            <h4 class="terms-title"><i class="fa-solid fa-gavel"></i> Terms &amp; Conditions (شرائط و ضوابط)</h4>
            <ol class="terms-list">
                <!-- Term 1 -->
                <li>
                    <div>I have inspected the car properly before taking it and will be fully responsible for any damage during use.</div>
                    <div class="urdu-text">گاڑی حاصل کرنے سے قبل میں نے اس کا اچھی طرح معائنہ کر لیا ہے اور استعمال کے دوران کسی بھی نقصان کی تمام تر ذمہ داری مجھ پر ہو گی۔</div>
                </li>
                <!-- Term 2 -->
                <li>
                    <div>In case of any damage to the car, I will pay all repair costs at the rent-a-car's chosen workshop and will not move the car until fixed.</div>
                    <div class="urdu-text">گاڑی کو کسی بھی قسم کا نقصان پہنچنے کی صورت میں، میں رینٹ اے کار کی منتخب کردہ ورکشاپ پر مرمت کے تمام اخراجات ادا کروں گا اور مرمت ہونے تک گاڑی کو وہاں سے نہیں ہٹاؤں گا۔</div>
                </li>
                <!-- Term 3 -->
                <li>
                    <div>If the car is stolen, I will pay its full market value.</div>
                    <div class="urdu-text">اگر گاڑی چوری ہو گئی تو میں اس کی مکمل مارکیٹ ویلیو (قیمتِ خرید) ادا کرنے کا پابند ہوں گا۔</div>
                </li>
                <!-- Term 4 -->
                <li>
                    <div>I promise not to use this car for any illegal purpose and will not sublet it to anyone else.</div>
                    <div class="urdu-text">میں وعدہ کرتا ہوں کہ گاڑی کو کسی غیر قانونی مقصد کے لیے استعمال نہیں کروں گا اور نہ ہی اسے کسی دوسرے شخص کے حوالے (سب لیٹ) کروں گا۔</div>
                </li>
                <!-- Term 5 -->
                <li>
                    <div>I will not use the car for any illegal activity. In case of accident I will be fully responsible and report to police.</div>
                    <div class="urdu-text">گاڑی کسی بھی غیر قانونی سرگرمی میں استعمال نہیں ہو گی۔ حادثے کی صورت میں تمام تر ذمہ داری مجھ پر ہو گی اور میں خود پولیس کو رپورٹ کروں گا۔</div>
                </li>
                <!-- Term 6 -->
                <li>
                    <div>If I do not return the car on time, I will pay late fee rate parameters specified by settings.</div>
                    <div class="urdu-text">اگر میں گاڑی وقت پر واپس نہیں کروں گا تو میں کمپنی کے قوانین کے مطابق فی گھنٹہ/یومیہ اضافی جرمانہ ادا کرنے کا پابند ہوں گا۔</div>
                </li>
                <!-- Term 7 -->
                <li>
                    <div>Without permission I will not take the car outside Karachi. I have read and agreed to all terms. (Note: Car must be returned by 12:00 PM)</div>
                    <div class="urdu-text">رینٹ اے کار کی اجازت کے بغیر گاڑی کراچی کی حد سے باہر نہیں لے کر جاؤں گا۔ میں نے تمام شرائط پڑھ لی ہیں اور ان سے متفق ہوں۔ (نوٹ: گاڑی لازمی طور پر دوپہر 12:00 بجے تک واپس کرنی ہو گی)</div>
                </li>
            </ol>
        </div>

        <!-- Guarantor Section -->
        <div class="guarantor-section">
            <h4 class="guarantor-title">Guarantor Verification (ضامن کا سیکشن)</h4>
            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 200px;">Name: __________________________</div>
                <div style="flex: 1; min-width: 200px;">Father's Name: __________________________</div>
            </div>
            <div style="margin-top: 12px;">Address: ____________________________________________________________________________</div>
        </div>

        <!-- Signature lines -->
        <div class="sign-grid">
            <div class="sign-line">Guarantor Signature 1</div>
            <div class="sign-line">Guarantor Signature 2</div>
            <div class="sign-line">Customer Signature</div>
        </div>
    </div>

    <!-- Automatically trigger browser print dialog on load -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            // Give 500ms delay to make sure styles render correctly
            setTimeout(() => {
                window.print();
            }, 600);
        });
    </script>
</body>
</html>
