<?php
// instructions.php
require_once 'includes/header.php';
?>

<!-- Instructions Manual Page Header -->
<div class="mb-4">
    <h2 class="h4 text-white mb-1">
        <i class="fa-solid fa-book text-accent me-2"></i> System User Manual &amp; Instructions Guide
    </h2>
    <p class="text-secondary mb-0">Learn how to manage customers, configure fleet availability, issue bookings, pair phone video audits, and complete returns with manually adjustable late fees.</p>
</div>

<!-- Steps/Guides Grid -->
<div class="row g-4 mb-4">
    <!-- Navigation Cards on the Left -->
    <div class="col-xl-3 col-lg-4">
        <div class="form-section p-3 position-sticky" style="top: 80px;">
            <div class="form-section-title mb-2">
                <i class="fa-solid fa-compass"></i> Guide Sections
            </div>
            <div class="list-group list-group-flush" id="manual-sections">
                <a href="#guide-customers" class="list-group-item list-group-item-action bg-transparent border-0 text-secondary py-2 px-1 text-decoration-none d-flex align-items-center gap-2" style="font-size: 13px;">
                    <i class="fa-solid fa-users text-accent" style="width: 16px;"></i> 1. Customers Management
                </a>
                <a href="#guide-fleet" class="list-group-item list-group-item-action bg-transparent border-0 text-secondary py-2 px-1 text-decoration-none d-flex align-items-center gap-2" style="font-size: 13px;">
                    <i class="fa-solid fa-car-rear text-accent" style="width: 16px;"></i> 2. Fleet &amp; Vehicles
                </a>
                <a href="#guide-settings" class="list-group-item list-group-item-action bg-transparent border-0 text-secondary py-2 px-1 text-decoration-none d-flex align-items-center gap-2" style="font-size: 13px;">
                    <i class="fa-solid fa-gear text-accent" style="width: 16px;"></i> 3. Policy Settings
                </a>
                <a href="#guide-agreements" class="list-group-item list-group-item-action bg-transparent border-0 text-secondary py-2 px-1 text-decoration-none d-flex align-items-center gap-2" style="font-size: 13px;">
                    <i class="fa-solid fa-file-contract text-accent" style="width: 16px;"></i> 4. Rental Agreements Logs
                </a>
                <a href="#guide-returns" class="list-group-item list-group-item-action bg-transparent border-0 text-secondary py-2 px-1 text-decoration-none d-flex align-items-center gap-2" style="font-size: 13px;">
                    <i class="fa-solid fa-rotate-left text-accent" style="width: 16px;"></i> 5. Car Returns &amp; Custom Fees
                </a>
            </div>
        </div>
    </div>

    <!-- Detailed Documentation Content on the Right -->
    <div class="col-xl-9 col-lg-8">
        <!-- 1. Customers Guide -->
        <div class="form-section scroll-mt" id="guide-customers">
            <div class="form-section-title text-accent">
                <i class="fa-solid fa-users"></i> 1. Customers Management Manual
            </div>
            
            <h5 class="text-white mb-3" style="font-size: 14px;">Profile Registry &amp; Multi-Column Search</h5>
            <p class="text-secondary">
                To capture and manage customer details, navigate to **Customers** in the sidebar:
            </p>
            <ul class="text-secondary mb-4" style="line-height: 1.6;">
                <li><strong>Dynamic Search Bar:</strong> You can search for customers in real-time. The query covers all fields simultaneously, including **Full Name**, **Father's Name**, **CNIC Number**, **Mobile Number**, **Area**, **Address**, and **Status**.</li>
                <li><strong>Clean Pagination:</strong> The registry table is constrained to display exactly 10 customer records per page. Use the premium gold-accented navigation links (**Prev**, page numbers, **Next**) at the bottom to browse the list.</li>
                <li><strong>Row Action Buttons:</strong> Row edit and status toggle buttons are formatted to a strict uniform width of `85px` and height of `28px` to ensure visual layout consistency.</li>
            </ul>

            <h5 class="text-white mb-3" style="font-size: 14px; border-top: 1px solid var(--border-color); padding-top: 15px;">Blocking Flow &amp; Defaulter Warning Banners</h5>
            <p class="text-secondary">
                If a customer has pending balances or violations, you can tag them to protect your fleet:
            </p>
            <ol class="text-secondary mb-3" style="line-height: 1.6;">
                <li>Click the red **Block** button in the actions column.</li>
                <li>In the popup modal, write the specific reason (e.g. <em>"Defaulter: Balances of PKR 12,000/- pending since Jan 2026."</em>) and confirm.</li>
                <li>The customer's status will instantly change to a red **Blocked** badge. You can hover your cursor over the badge to view their block reason.</li>
                <li><strong>Checkout Enforcement:</strong> If you select a blocked customer on the booking form, the system triggers a critical warning alert and disables the checkout submission button.</li>
                <li>Click **Unblock** to clear warnings and restore the customer to active status.</li>
            </ol>
        </div>

        <!-- 2. Fleet & Vehicles Guide -->
        <div class="form-section scroll-mt" id="guide-fleet">
            <div class="form-section-title text-accent">
                <i class="fa-solid fa-car-rear"></i> 2. Fleet &amp; Vehicles Inventory
            </div>
            
            <h5 class="text-white mb-3" style="font-size: 14px;">Adding &amp; Customizing Vehicles</h5>
            <p class="text-secondary">
                Manage the fleet catalog on the **Vehicles Fleet** page:
            </p>
            <ul class="text-secondary mb-4" style="line-height: 1.6;">
                <li><strong>Robust Real-time Filtering:</strong> Filter vehicles instantly by clicking the status headers (**All Vehicles**, **Available Fleet**, **Rented/Out**, or **Inactive (Maintenance)**).</li>
                <li><strong>Universal Search:</strong> Search for any vehicle by registration number, brand name, color, chassis code, or model year using the search bar.</li>
                <li><strong>Gold Paginated View:</strong> The list is capped at 10 items per page with sticky table headers so that column names stay fixed at the top when scrolling through long vehicle entries.</li>
            </ul>

            <h5 class="text-white mb-3" style="font-size: 14px; border-top: 1px solid var(--border-color); padding-top: 15px;">Availability Controls &amp; Maintenance Toggles</h5>
            <p class="text-secondary">
                Toggle states to manage which vehicles are active:
            </p>
            <ul class="text-secondary" style="line-height: 1.6;">
                <li><strong>Deactivate:</strong> Clicking **Deactivate** changes a car's status to **Inactive**. This removes the vehicle from the booking selection dropdown to prevent double bookings during maintenance.</li>
                <li><strong>Activate:</strong> Click **Activate** to return a vehicle to service.</li>
                <li><strong>Rented Locking:</strong> The system automatically locks delete and status toggles for any vehicle currently checked out on an active agreement. The controls unlock automatically once the car is returned.</li>
            </ul>
        </div>

        <!-- 3. Policy Settings Guide -->
        <div class="form-section scroll-mt" id="guide-settings">
            <div class="form-section-title text-accent">
                <i class="fa-solid fa-gear"></i> 3. Policy &amp; Overdue Configurations
            </div>
            
            <p class="text-secondary">
                Control currency settings, late charging rules, and grace periods globally on the **System Settings** page:
            </p>
            <ul class="text-secondary" style="line-height: 1.6;">
                <li><strong>Default Currency Symbol:</strong> Enter your local currency code (e.g. PKR, USD, AED) to update all invoices, receipts, and ledger columns automatically.</li>
                <li><strong>Late Return Billing Model:</strong> Configure late rates based on your policy:
                    <ul>
                        <li><em>Hourly Rate:</em> Charges late returns per hour (e.g. PKR 500 per hour past return deadline).</li>
                        <li><em>Daily Rate:</em> Charges late returns per day (e.g. PKR 5,000 per full calendar day).</li>
                    </ul>
                </li>
                <li><strong>Grace Period Buffer (Minutes):</strong> Time allowance past the expected return (e.g. 30 minutes) before charges begin.</li>
                <li><strong>Require Advance Payment:</strong> Determines whether the advance payment field is marked required when submitting booking forms.</li>
            </ul>
        </div>

        <!-- 4. Rental Agreements Logs Guide -->
        <div class="form-section scroll-mt" id="guide-agreements">
            <div class="form-section-title text-accent">
                <i class="fa-solid fa-file-contract"></i> 4. Rental Agreements Logs &amp; Forms
            </div>
            
            <p class="text-secondary">
                The **Rent A Car** screen displays your agreements ledger.
            </p>
            
            <h5 class="text-white mb-3" style="font-size: 14px;">Standalone Booking Flow (`rent-car-form.php`)</h5>
            <p class="text-secondary">
                Clicking the **+ Rent a Car** button opens a separate full-page standalone booking wizard, removing the old cluttered modal:
            </p>
            <ol class="text-secondary mb-4" style="line-height: 1.6;">
                <li><strong>Customer Database Matcher:</strong> Begin typing in the search bar. Click any suggestion to autofill existing profile details. To register a new customer, click the "+ Add as New Customer" option and fill out the details.</li>
                <li><strong>Vehicle Selection:</strong> Choose an available vehicle from the dropdown. The default rate will load automatically (you can override it if you negotiated a custom price).</li>
                <li><strong>Booking Details:</strong> Select departure time and duration (days). Use the quick buttons (**1 Day**, **2 Days**, **3 Days**, **1 Wk**) to set duration instantly. The system calculates expected return date/time, total rent, and remaining balance automatically.</li>
                <li><strong>Video Inspection Audit:</strong> Select a direct file upload or click **Scan QR (Phone)**. Scanning the QR code with a mobile device opens a mobile-optimized camera page to stream walkthrough inspection clips directly to the agreement record.</li>
                <li><strong>Redirection &amp; Invoice:</strong> Click **Confirm Order** to submit. The printable agreement invoice automatically opens in a new tab, and the form redirects back to the agreements ledger (`rent-a-car.php`) after a 1.5-second delay.</li>
            </ol>

            <h5 class="text-white mb-3" style="font-size: 14px; border-top: 1px solid var(--border-color); padding-top: 15px;">Agreements Table Layout &amp; Pagination</h5>
            <p class="text-secondary">
                To prevent vertical clutter, the ledger is structured with:
            </p>
            <ul class="text-secondary" style="line-height: 1.6;">
                <li><strong>Internal Container Scroll:</strong> Direct page scroll is disabled for the ledger card. The table list scrolls internally (up to `480px` height) with sticky columns.</li>
                <li><strong>Ledger Search &amp; Filters:</strong> Search by serial number, customer details, or registration number. You can filter the ledger status pills (**All Logs**, **Active Agreements**, **Returned/Closed**) and duration (**Today**, **3 Days**, **7 Days**).</li>
                <li><strong>Row Actions:</strong>
                    <ul>
                        <li><strong>Return:</strong> Opens the return calculator modal.</li>
                        <li><strong>Edit:</strong> Modifies active rental terms.</li>
                        <li><strong>View:</strong> Opens a printable PDF invoice in a new tab.</li>
                        <li><strong>Delete:</strong> Deletes the rental agreement, automatically releasing the car.</li>
                    </ul>
                </li>
            </ul>
        </div>

        <!-- 5. Returns & Late Fees Guide -->
        <div class="form-section scroll-mt" id="guide-returns">
            <div class="form-section-title text-accent">
                <i class="fa-solid fa-rotate-left"></i> 5. Car Returns &amp; Custom Late Fees
            </div>
            
            <p class="text-secondary">
                To complete an agreement, click the green **Return** button in the actions column of an active rental row:
            </p>
            <ol class="text-secondary mb-3" style="line-height: 1.6;">
                <li><strong>Calculated Return Fields:</strong> The modal loads the customer details, vehicle name, departure time, and expected return time.</li>
                <li><strong>Actual Return Date &amp; Time:</strong> Defaults to the current time, but can be modified.</li>
                <li><strong>High Capacity Late Charging Support:</strong>
                    The database is built on a high-capacity decimal structure (`DECIMAL(10,2)`). This ensures the system can process returns for long-overdue agreements (e.g. from previous years or months) with large late hours counts without database errors.
                </li>
                <li><strong>Manual Adjustment Override:</strong>
                    <ul>
                        <li>The calculated **Late Fee** field is fully editable. You can manually adjust the fee or set it to `0` to waive it.</li>
                        <li>Editing the late fee triggers real-time calculations that update the **Final Adjusted Rent** and **Balance Due/Pay** values instantly.</li>
                    </ul>
                </li>
                <li>Click **Complete Return**. The vehicle resets to available status in the fleet, and the rental moves to returned status.</li>
            </ol>
        </div>
    </div>
</div>

<style>
.scroll-mt {
    scroll-margin-top: 100px;
}
#manual-sections a.active,
#manual-sections a:hover {
    color: var(--text-primary) !important;
    background-color: var(--bg-hover) !important;
    border-radius: var(--radius-sm);
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('#manual-sections a').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('#manual-sections a').forEach(a => a.classList.remove('active'));
            this.classList.add('active');
            
            const targetId = this.getAttribute('href');
            const targetEl = document.querySelector(targetId);
            if (targetEl) {
                targetEl.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});
</script>

<?php
require_once 'includes/footer.php';
?>
