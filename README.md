# 🚗 RCMS — Rental Car Management System

> A full-featured, single-admin web portal for managing car rentals, customers, invoices, and fleet — built for **Muzammil Rent A Car**.

---

## 📌 Overview

RCMS is a dark-themed, AJAX-first rental car management system that digitizes the entire rental workflow — from customer registration and car assignment to invoice generation and car return with late fee calculation.

| Property | Value |
|---|---|
| **Client** | Muzammil Rent A Car |
| **Stack** | PHP 8.x, MySQL, Bootstrap 5, jQuery + AJAX |
| **Theme** | Dark (Gold/Amber accent) |
| **Access** | Single admin portal — no login/roles required |
| **Deployment** | Localhost (XAMPP) + InfinityFree production |

---

## 🗂️ Project Structure

```
RentalCarManagementSystem/
├── README.md
├── project.md             # Full implementation spec
├── design.md              # Design system & CSS guide
└── rcms/
    ├── index.php                  # Dashboard (KPIs, charts, recent rentals)
    ├── customers.php              # Customer list with search & filters
    ├── rent-a-car.php             # New rental form (main workflow)
    ├── rent-car-form.php          # Rental form helper
    ├── invoice.php                # Printable invoice generator
    ├── instructions.php           # Usage instructions page
    ├── mobile-upload.php          # QR mobile video upload page
    ├── settings.php               # Rate settings & car fleet management
    ├── assets/
    │   ├── css/
    │   │   └── style.css          # Single CSS file — all styles + responsive
    │   ├── js/
    │   │   └── app.js             # All jQuery + AJAX + calculation logic
    │   └── logo.svg               # RCMS logo (car + key icon, gold/dark)
    ├── ajax/
    │   ├── get_customer.php           # Search customer by name/CNIC/phone
    │   ├── get_customers.php          # Customers list with filters
    │   ├── save_customer.php          # Add / edit customer
    │   ├── get_customer_rentals.php   # Rental history for a customer
    │   ├── toggle_customer_status.php # Block / unblock customer
    │   ├── save_rental.php            # Save new rental record
    │   ├── update_rental.php          # Edit existing rental
    │   ├── get_rentals.php            # Rentals list with filters
    │   ├── delete_rental.php          # Delete a rental record
    │   ├── return_car.php             # Process car return + late fee calc
    │   ├── get_stats.php              # Dashboard KPIs & chart data
    │   ├── get_invoice.php            # Fetch rental data for invoice
    │   ├── get_cars.php               # Cars list
    │   ├── save_car.php               # Add / edit car
    │   ├── delete_car.php             # Delete a car
    │   ├── toggle_car_status.php      # Toggle car active/inactive
    │   ├── get_settings_cars.php      # Cars for settings tab
    │   ├── save_settings.php          # Save rate & fee settings
    │   ├── upload_video.php           # Handle video upload from device
    │   ├── qr_upload.php              # Generate QR + handle mobile video upload
    │   └── check_qr_upload.php        # Poll for QR upload status
    ├── db/
    │   └── database.php           # DB connection (mysqli, auto-migrations)
    ├── sql/
    │   └── rcms.sql               # Full DB schema + sample data
    └── uploads/                   # Uploaded rental condition videos
```

---

## 🗄️ Database Schema

The system uses **5 MySQL tables**:

### `customers`
Stores customer details including CNIC, phone, and address.
- Fields: `id`, `name`, `father_name`, `cnic`, `phone`, `address`, `area`, `status` (`active`/`blocked`), `block_reason`, `created_at`

### `cars`
Fleet management — tracks each vehicle and its availability.
- Fields: `id`, `name`, `registration_no`, `chassis_no`, `model_year`, `color`, `daily_rate`, `status` (`available`/`rented`/`inactive`), `created_at`

### `rentals`
Core table — every rental transaction with full financial breakdown.
- Fields: `id`, `serial_no` (e.g. `RC-2026-0001`), `customer_id`, `car_id`, `car_registration_no`, `departure_datetime`, `expected_return_datetime`, `actual_return_datetime`, `days`, `daily_rate`, `total_rent`, `advance_paid`, `remaining_amount`, `late_hours`, `late_fee`, `final_amount`, `with_driver`, `driver_name`, `video_path`, `notes`, `status` (`active`/`returned`/`overdue`), `created_at`

### `settings`
Key-value store for configurable business rules.
| Key | Default | Description |
|---|---|---|
| `late_fee_type` | `per_hour` | How late fees are charged |
| `late_fee_amount` | `500` | PKR amount per unit |
| `late_grace_minutes` | `30` | Grace period before fee kicks in |
| `advance_required` | `yes` | Whether advance payment is required |
| `currency` | `PKR` | Display currency |

### `qr_uploads`
Temporary tracking table for QR-based mobile video uploads.
- Fields: `id`, `token`, `video_path`, `status` (`pending`/`uploaded`), `created_at`

---

## 📄 Pages & Features

### 🏠 Dashboard (`index.php`)
- **6 KPI cards**: Total Cars, Available, Currently Rented, Total Customers, Monthly Revenue, Overdue Rentals
- **Charts** (Chart.js): Rentals per week (bar) + Car utilization (pie)
- **Frequent Customers** table (top 5 by rental count)
- **Recent Rentals** table (last 10) with direct invoice links
- All data loaded via AJAX — zero page reloads

### 👥 Customers (`customers.php`)
- Real-time AJAX search by name / phone / CNIC
- Date filter pills: **Today | This Week | This Month | This Year | All**
- Add / Edit customer via modal
- View full rental history per customer
- Block / Unblock customer with reason

### 🔑 Rent A Car (`rent-a-car.php`)
The most complex page — digital version of the paper rental form.
1. **Customer Selection** — live search; auto-fills all details; inline "Add New Customer" if not found
2. **Vehicle Selection** — dropdown of available cars only; auto-fills registration & daily rate
3. **Rental Details** — departure datetime, days selector with quick buttons (1/2/3 days, 1 week), live-calculated total rent / advance / remaining
4. **Driver option** — toggle; driver name field appears if enabled
5. **Video Attachment** — upload from device (with preview) or scan QR to upload from phone

### ⚙️ Settings (`settings.php`)
- **Tab 1 — Rate Settings**: currency, late fee type, late fee amount, grace period, advance requirement
- **Tab 2 — Cars Management**: full CRUD for the vehicle fleet; status auto-managed by rentals

### 🧾 Invoice (`invoice.php`)
- Auto-generated after rental is saved (opens in new tab)
- Includes: company header, customer details, car details, full financial breakdown
- **7 Terms & Conditions** (English + Urdu from paper form)
- Guarantor section + signature lines
- Print-ready (`window.print()`) — white background even in dark mode

### 🔄 Car Return Flow
- Accessible from dashboard or customers page
- Return modal shows: customer, car, departure time, expected return
- Actual return time defaults to NOW() — editable
- Auto-calculates late hours, late fee (respecting grace period), and final amount
- On confirm → rental marked `returned`, car status back to `available`

---

## ⚙️ Key Technical Details

### AJAX-First Architecture
- **No full page reloads** anywhere in the app
- All form submissions use jQuery `.ajax()` with loading spinners
- Success/error feedback via Bootstrap 5 toast notifications
- All financial calculations happen **client-side in real-time**, with server-side validation on save

### Live Calculation Logic (`app.js`)
```javascript
// Rent calculation
total = days × daily_rate
remaining = total − advance_paid
expected_return = departure_datetime + days

// Late fee calculation (on return)
diff_minutes = actual_return − expected_return
if (diff_minutes > grace_minutes):
    late_hours = ceil((diff_minutes − grace_minutes) / 60)
    late_fee = late_hours × fee_per_hour
```

### QR Mobile Video Upload Flow
1. Click **"Upload from Phone (QR)"**
2. Server generates a unique token → saves to `qr_uploads` with `status=pending`
3. QR code shown pointing to `mobile-upload.php?token=XXXX`
4. Phone scans QR → mobile-friendly upload page opens
5. User records/selects video → uploads to server
6. Desktop polls `ajax/check_qr_upload.php` every 3 seconds
7. When upload detected → video preview appears automatically on desktop

### Auto Serial Numbers
Rentals are assigned serial numbers in the format **`RC-YYYY-XXXX`** (e.g. `RC-2026-0001`), auto-incremented per year.

### Database Auto-Migrations (`db/database.php`)
The DB connection file includes self-healing migrations that run on every request:
- Adds `status` / `block_reason` columns to `customers` if missing
- Extends `cars.status` enum to include `inactive`
- Creates `qr_uploads` table if it doesn't exist
- Widens `rentals.late_hours` column if needed

---

## 🚀 Setup & Installation

### Prerequisites
- **XAMPP** (PHP 8.x + MySQL 8.x) or equivalent
- Web browser (Chrome/Firefox recommended)

### Local Setup (XAMPP)

1. **Clone / copy** the project into your XAMPP `htdocs` directory:
   ```
   C:\xampp\htdocs\rcms\
   ```

2. **Import the database**:
   - Open [phpMyAdmin](http://localhost/phpmyadmin)
   - Create a new database named `rcms`
   - Import `rcms/sql/rcms.sql`

3. **Configure the database connection** in [`rcms/db/database.php`](rcms/db/database.php):
   ```php
   // LOCAL SETTINGS (default)
   $host     = '127.0.0.1';
   $user     = 'root';
   $password = ''; // your MySQL root password
   $dbname   = 'rcms';
   $port     = 3306; // default MySQL port; XAMPP may use 3307
   ```

4. **Start XAMPP** (Apache + MySQL) and navigate to:
   ```
   http://localhost/rcms/
   ```

> **Note:** The local setup tries multiple common passwords (`12345678`, `12345`, `''`) automatically if the first attempt fails.

---

## ☁️ Production Deployment (InfinityFree)

1. Upload all files from `rcms/` to your InfinityFree `htdocs` folder via FTP
2. Import `rcms.sql` via the InfinityFree phpMyAdmin panel
3. Update the production credentials in `db/database.php`:
   ```php
   $host     = 'sql306.infinityfree.com'; // ← your actual hostname from control panel
   $user     = 'if0_42178806';
   $password = 'YOUR_PASSWORD';
   $dbname   = 'if0_42178806_rcms';
   ```
4. The system auto-detects `great-site.net` in the hostname to switch between local and production configs

> ⚠️ **Important:** Never commit real database credentials to version control. Consider using a `.env` file or environment variables for production.

---

## 🎨 Design System

The entire UI is built with a single CSS file (`assets/css/style.css`) using CSS custom properties.

### Color Palette
| Token | Value | Usage |
|---|---|---|
| `--bg-primary` | `#0d1117` | Main dark background |
| `--bg-secondary` | `#161b22` | Sidebar, cards, modals |
| `--bg-tertiary` | `#1c2128` | Table rows, inputs |
| `--accent-primary` | `#f0a500` | Buttons, active states (Gold) |
| `--success` | `#2ea043` | Available / returned |
| `--danger` | `#f85149` | Overdue / blocked |
| `--warning` | `#e3b341` | Currently rented |
| `--info` | `#58a6ff` | Active rentals |

### Typography
- **Font**: [Inter](https://fonts.google.com/specimen/Inter) (Google Fonts)
- Base size: `14px`

### Layout
- Fixed 260px sidebar + full-height scrollable main content
- Sticky top navbar
- Fully responsive via Bootstrap 5 grid

---

## 📋 Feature Checklist

- [x] All pages share a single `style.css` and `app.js`
- [x] No full page reloads anywhere
- [x] All calculations live in JS (real-time)
- [x] Invoice is print-ready (white background on print)
- [x] Mobile responsive (Bootstrap 5 grid)
- [x] QR video upload workflow
- [x] Device video upload with preview
- [x] Customer auto-save from rental form (new customer flow)
- [x] Car status auto-updates on rent and return
- [x] Late fee auto-calculates on return
- [x] Serial number auto-generated (`RC-YYYY-XXXX`)
- [x] 7 Terms & Conditions in invoice
- [x] Guarantor section in invoice
- [x] Logo in invoice header
- [x] Customer block/unblock system
- [x] Car inactive status support
- [x] DB auto-migration on startup

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.x (procedural + mysqli) |
| Database | MySQL 8.x |
| Frontend | HTML5, Vanilla CSS, Bootstrap 5 |
| JavaScript | jQuery 3.x, AJAX |
| Charts | Chart.js |
| QR Codes | phpqrcode (or similar PHP library) |
| Icons | Bootstrap Icons |
| Fonts | Google Fonts — Inter |

---

## 📞 Support & Notes

- This is a **single-admin** system — no multi-user or role-based access control
- Video uploads are stored in the `uploads/` directory — ensure it is **writable** (`chmod 755` on Linux)
- The `qr_uploads` table accumulates pending tokens over time; consider adding a periodic cleanup cron job in production
- All monetary values are stored in **PKR** by default; the currency symbol is configurable in Settings

---

*Built with ❤️ for Muzammil Rent A Car*
