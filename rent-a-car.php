<?php
// rent-a-car.php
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

<!-- Agreements Header Panel -->
<div class="row align-items-center g-3 mb-4">
    <div class="col-md-4">
        <h2 class="h4 text-white mb-0">
            <i class="fa-solid fa-file-contract text-accent me-2"></i> Rental Agreements
        </h2>
    </div>
    
    <!-- Action buttons & Search inputs -->
    <div class="col-md-8 text-md-end">
        <div class="d-flex flex-wrap gap-2 justify-content-md-end align-items-center">
            <!-- Search bar -->
            <div class="position-relative" style="min-width: 250px;">
                <span class="position-absolute top-50 start-0 translate-middle-y ps-3 text-muted">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" id="rental_table_search" class="form-control-rcms ps-5 py-2" placeholder="Search serial, customer, registration...">
            </div>
            
            <!-- Issue Rental Trigger (Link to standalone page) -->
            <a href="rent-car-form.php" class="btn-rcms py-2 text-decoration-none" style="color: #0d1117;">
                <i class="fa-solid fa-plus"></i> Rent a Car
            </a>
        </div>
    </div>
</div>

<!-- Filters Panel -->
<div class="row g-3 mb-4">
    <!-- Status Filter Pills -->
    <div class="col-lg-6">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="text-secondary" style="font-size: 11px; font-weight: 600; text-transform: uppercase;">STATUS:</span>
            <button class="filter-pill status-pill active" data-filter="all">All Logs</button>
            <button class="filter-pill status-pill" data-filter="active">Active Agreements</button>
            <button class="filter-pill status-pill" data-filter="returned">Returned / Closed</button>
        </div>
    </div>
    
    <!-- Date Filter Pills -->
    <div class="col-lg-6 text-lg-end">
        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-lg-end">
            <span class="text-secondary" style="font-size: 11px; font-weight: 600; text-transform: uppercase;">DURATION:</span>
            <button class="filter-pill date-pill active" data-filter="all">All Time</button>
            <button class="filter-pill date-pill" data-filter="today">Today</button>
            <button class="filter-pill date-pill" data-filter="3days">Last 3 Days</button>
            <button class="filter-pill date-pill" data-filter="7days">Last 7 Days</button>
        </div>
    </div>
</div>

<!-- Rentals Logs Ledger Table -->
<div class="table-card">
    <div class="table-responsive">
        <table class="rcms-table">
            <thead>
                <tr>
                    <th>Serial No</th>
                    <th>Customer Name</th>
                    <th>Vehicle Model</th>
                    <th>Departure Datetime</th>
                    <th>Expected Return</th>
                    <th>Actual Return</th>
                    <th>Total Base Rent</th>
                    <th>Advance Paid</th>
                    <th>Balance Remaining</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="rentals_table_body">
                <tr>
                    <td colspan="11" class="text-center py-5 text-muted">Loading rental logs...</td>
                </tr>
            </tbody>
        </table>
    </div>
    <!-- Pagination controls -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 px-4 py-3 border-top border-secondary no-print">
        <div class="text-secondary" style="font-size: 13px;" id="pagination_info">
            Showing 0 to 0 of 0 entries
        </div>
        <nav>
            <ul class="pagination pagination-rcms mb-0" id="pagination_controls">
                <!-- Paginate links will go here -->
            </ul>
        </nav>
    </div>
</div>



<!-- Modal 2: Edit Rental Form Modal (For active rentals only) -->
<div class="modal fade modal-rcms" id="editRentalModal" tabindex="-1" aria-labelledby="editRentalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editRentalModalLabel">
                    <i class="fa-solid fa-pen-to-square text-accent me-2"></i> Edit Active Rental Agreement
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="edit_rental_form">
                <div class="modal-body">
                    <input type="hidden" id="edit_rental_id" name="id">
                    
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <span class="form-label">Customer</span>
                            <strong id="edit_cust_name_txt" class="text-white">-</strong>
                        </div>
                        <div class="col-6">
                            <span class="form-label">Vehicle</span>
                            <strong id="edit_car_name_txt" class="text-white">-</strong>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label for="edit_days" class="form-label">Duration (Days)</label>
                            <input type="number" class="form-control-rcms" id="edit_days" name="days" min="1" required>
                        </div>
                        <div class="col-6">
                            <label for="edit_daily_rate" class="form-label">Daily Rate (<?= htmlspecialchars($currency) ?>)</label>
                            <input type="number" class="form-control-rcms" id="edit_daily_rate" name="daily_rate" step="0.01" min="0" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_advance_paid" class="form-label">Advance Paid (<?= htmlspecialchars($currency) ?>)</label>
                        <input type="number" class="form-control-rcms" id="edit_advance_paid" name="advance_paid" step="0.01" min="0" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label for="edit_with_driver" class="form-label">Driver Setting</label>
                            <select class="form-control-rcms" id="edit_with_driver" name="with_driver">
                                <option value="0">No (Self Drive)</option>
                                <option value="1">Yes (With Driver)</option>
                            </select>
                        </div>
                        <div class="col-6" id="edit_driver_name_wrapper" style="display: none;">
                            <label for="edit_driver_name" class="form-label">Driver's Name</label>
                            <input type="text" class="form-control-rcms" id="edit_driver_name" name="driver_name">
                        </div>
                    </div>

                    <div class="mb-0">
                        <label for="edit_notes" class="form-label">Special Notes / Remarks</label>
                        <textarea class="form-control-rcms" id="edit_notes" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-rcms-outline py-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-rcms px-4 py-2" style="color: #0d1117;">
                        <i class="fa-solid fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 3: Video Player Modal -->
<div class="modal fade modal-rcms" id="videoPlayerModal" tabindex="-1" aria-labelledby="videoPlayerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="videoPlayerModalLabel">
                    <i class="fa-solid fa-video text-accent me-2"></i> <span id="video_modal_serial"></span> — Condition Video
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0" style="background:#000; border-radius:0 0 12px 12px;">
                <video id="modal_video_player" controls style="width:100%; max-height:70vh; display:block; border-radius:0 0 12px 12px;">
                    Your browser does not support the video tag.
                </video>
                <div id="video_no_file" style="display:none; padding: 40px; text-align:center; color:#aaa;">
                    <i class="fa-solid fa-triangle-exclamation fa-2x mb-3" style="color: var(--accent-primary);"></i><br>
                    Video file could not be loaded. It may have been deleted or moved.
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid var(--border-color);">
                <a id="video_download_link" href="#" download class="btn btn-rcms-outline py-2">
                    <i class="fa-solid fa-download"></i> Download Video
                </a>
                <button type="button" class="btn btn-rcms-outline py-2" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    let currentStatusFilter = 'all';
    let currentDateFilter = 'all';
    let currentSearch = '';
    let currentPage = 1;
    const limit = 10;

    // Load Rentals ledger function
    window.loadRentalsList = function() {
        showLoader();
        const url = `ajax/get_rentals.php?status=${currentStatusFilter}&date=${currentDateFilter}&search=${encodeURIComponent(currentSearch)}&page=${currentPage}&limit=${limit}`;
        fetch(url)
            .then(res => res.json())
            .then(data => {
                hideLoader();
                const tbody = document.getElementById('rentals_table_body');
                if (data.status === 'success') {
                    if (data.rentals.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="11" class="text-center py-5 text-muted">No rental records found matching current criteria.</td></tr>';
                        renderPagination(0);
                    } else {
                        let html = '';
                        data.rentals.forEach(r => {
                            let statusBadge = '';
                            let actionButtons = '';
                            
                            if (r.status === 'active') {
                                statusBadge = `<span class="badge-rcms badge-active">Active</span>`;
                                actionButtons = `
                                    <button class="btn-success-rcms btn-trigger-return me-1 py-1 px-2" data-rental-id="${r.id}" style="font-size: 11px;" title="Process Return">
                                        <i class="fa-solid fa-rotate-left"></i> Return
                                    </button>
                                    <button class="btn btn-rcms-outline btn-edit-rental me-1 py-1 px-2" data-id="${r.id}" style="font-size: 11px;" title="Edit details">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </button>
                                `;
                            } else if (r.status === 'overdue') {
                                statusBadge = `<span class="badge-rcms badge-overdue">Overdue</span>`;
                                actionButtons = `
                                    <button class="btn-success-rcms btn-trigger-return me-1 py-1 px-2" data-rental-id="${r.id}" style="font-size: 11px;" title="Process Return">
                                        <i class="fa-solid fa-rotate-left"></i> Return
                                    </button>
                                    <button class="btn btn-rcms-outline btn-edit-rental me-1 py-1 px-2" data-id="${r.id}" style="font-size: 11px;" title="Edit details">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </button>
                                `;
                            } else {
                                statusBadge = `<span class="badge-rcms badge-returned">Returned</span>`;
                                actionButtons = `
                                    <button class="btn btn-rcms-outline py-1 px-2 me-1" style="font-size: 11px; opacity:0.5; cursor:not-allowed;" disabled>
                                        <i class="fa-solid fa-ban text-muted"></i> Return
                                    </button>
                                    <button class="btn btn-rcms-outline py-1 px-2 me-1" style="font-size: 11px; opacity:0.5; cursor:not-allowed;" disabled>
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </button>
                                `;
                            }

                            // Video Playback Button (only if a video was recorded)
                            if (r.video_path) {
                                actionButtons += `
                                    <button class="btn-video-rcms btn-play-video me-1 py-1 px-2" data-video="${r.video_path}" data-serial="${r.serial_no}" style="font-size: 11px;" title="Watch condition video">
                                        <i class="fa-solid fa-circle-play"></i> Video
                                    </button>
                                `;
                            }

                            // Universal Invoice & Delete Actions
                            actionButtons += `
                                <a href="invoice.php?serial=${r.serial_no}" target="_blank" class="btn btn-rcms-outline py-1 px-2 me-1" style="font-size: 11px;" title="View printable Invoice">
                                    <i class="fa-solid fa-eye"></i> View
                                </a>
                                <button class="btn btn-danger-rcms btn-delete-rental py-1 px-2" data-id="${r.id}" style="font-size: 11px;" title="Delete Agreement">
                                    <i class="fa-solid fa-trash-can"></i> Delete
                                </button>
                            `;

                            html += `
                                <tr data-id="${r.id}">
                                    <td data-label="Serial No" class="text-accent font-monospace" style="font-weight:700;">${r.serial_no}</td>
                                    <td data-label="Customer">
                                        <strong>${r.customer_name}</strong><br>
                                        <small class="text-muted font-monospace">${r.customer_phone}</small>
                                    </td>
                                    <td data-label="Vehicle">${r.car_name}</td>
                                    <td data-label="Departure" class="text-muted font-monospace" style="font-size:12px;">${r.departure_datetime}</td>
                                    <td data-label="Expected Return" class="text-muted font-monospace" style="font-size:12px;">${r.expected_return_datetime}</td>
                                    <td data-label="Actual Return" class="text-muted font-monospace" style="font-size:12px;">${r.actual_return_datetime}</td>
                                    <td data-label="Total Rent" class="font-monospace">${parseFloat(r.total_rent).toFixed(2)}</td>
                                    <td data-label="Advance" class="font-monospace text-success">${parseFloat(r.advance_paid).toFixed(2)}</td>
                                    <td data-label="Balance" class="font-monospace text-accent" style="font-weight:700;">${parseFloat(r.remaining_amount).toFixed(2)}</td>
                                    <td data-label="Status">${statusBadge}</td>
                                    <td data-label="Actions" class="text-end">${actionButtons}</td>
                                </tr>
                            `;
                        });
                        tbody.innerHTML = html;
                        renderPagination(data.total_records);
                    }
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(err => {
                hideLoader();
                console.error('Failed to load rentals ledger:', err);
            });
    };

    // Pagination Renderer
    function renderPagination(totalRecords) {
        const totalPages = Math.ceil(totalRecords / limit);
        const controls = document.getElementById('pagination_controls');
        const info = document.getElementById('pagination_info');
        
        if (!controls) return;
        
        if (totalRecords === 0) {
            controls.innerHTML = '';
            if (info) info.textContent = 'Showing 0 to 0 of 0 entries';
            return;
        }
        
        const startEntry = (currentPage - 1) * limit + 1;
        const endEntry = Math.min(currentPage * limit, totalRecords);
        if (info) {
            info.textContent = `Showing ${startEntry} to ${endEntry} of ${totalRecords} entries`;
        }
        
        let html = '';
        
        // Prev button
        const prevDisabled = currentPage === 1 ? 'disabled' : '';
        html += `
            <li class="page-item ${prevDisabled}">
                <a class="page-link" href="#" data-page="${currentPage - 1}">&laquo; Prev</a>
            </li>
        `;
        
        // Page numbers
        for (let i = 1; i <= totalPages; i++) {
            const activeClass = i === currentPage ? 'active' : '';
            html += `
                <li class="page-item ${activeClass}">
                    <a class="page-link" href="#" data-page="${i}">${i}</a>
                </li>
            `;
        }
        
        // Next button
        const nextDisabled = currentPage === totalPages ? 'disabled' : '';
        html += `
            <li class="page-item ${nextDisabled}">
                <a class="page-link" href="#" data-page="${currentPage + 1}">Next &raquo;</a>
            </li>
        `;
        
        controls.innerHTML = html;
        
        $(controls).find('.page-link').off('click').on('click', function(e) {
            e.preventDefault();
            const targetPage = parseInt($(this).data('page'));
            if (targetPage >= 1 && targetPage <= totalPages && targetPage !== currentPage) {
                currentPage = targetPage;
                loadRentalsList();
            }
        });
    }

    // Filter pills clicks
    document.querySelectorAll('.status-pill').forEach(pill => {
        pill.addEventListener('click', function() {
            document.querySelectorAll('.status-pill').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currentStatusFilter = this.getAttribute('data-filter');
            currentPage = 1; // Reset to page 1
            loadRentalsList();
        });
    });

    document.querySelectorAll('.date-pill').forEach(pill => {
        pill.addEventListener('click', function() {
            document.querySelectorAll('.date-pill').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currentDateFilter = this.getAttribute('data-filter');
            currentPage = 1; // Reset to page 1
            loadRentalsList();
        });
    });

    // Real-time Search
    let searchTimeout = null;
    document.getElementById('rental_table_search').addEventListener('keyup', function() {
        clearTimeout(searchTimeout);
        currentSearch = this.value.trim();
        searchTimeout = setTimeout(() => {
            currentPage = 1; // Reset to page 1
            loadRentalsList();
        }, 300);
    });



    // Video Playback Modal handler (delegated - works on dynamically rendered rows)
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-play-video');
        if (!btn) return;

        const videoPath = btn.getAttribute('data-video');
        const serialNo  = btn.getAttribute('data-serial');

        const modalVideoPlayer = document.getElementById('modal_video_player');
        const noFileMsg        = document.getElementById('video_no_file');
        const serialSpan       = document.getElementById('video_modal_serial');
        const downloadLink     = document.getElementById('video_download_link');

        // Set serial number in modal header
        if (serialSpan) serialSpan.textContent = serialNo;

        // Build the full URL to the video (relative from the RCMS root)
        const videoUrl = videoPath; // e.g. "uploads/car_condition_xxxx.mp4"

        if (modalVideoPlayer) {
            modalVideoPlayer.src = videoUrl;
            modalVideoPlayer.style.display = 'block';
            if (noFileMsg) noFileMsg.style.display = 'none';

            // Handle if video fails to load
            modalVideoPlayer.onerror = function() {
                modalVideoPlayer.style.display = 'none';
                if (noFileMsg) noFileMsg.style.display = 'block';
            };
        }

        if (downloadLink) {
            downloadLink.href = videoUrl;
            downloadLink.setAttribute('download', 'condition_' + serialNo + '.' + videoPath.split('.').pop());
        }

        // Open the modal
        const videoModal = new bootstrap.Modal(document.getElementById('videoPlayerModal'));
        videoModal.show();
    });

    // Auto-pause & clear video when modal is hidden to free memory
    document.getElementById('videoPlayerModal').addEventListener('hidden.bs.modal', function() {
        const player = document.getElementById('modal_video_player');
        if (player) {
            player.pause();
            player.src = '';
        }
    });

    // Initial query
    loadRentalsList();
});
</script>

<?php
require_once 'includes/footer.php';
?>
