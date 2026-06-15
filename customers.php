<?php
// customers.php
require_once 'includes/header.php';
?>

<!-- Customers Management Page Header -->
<div class="row align-items-center g-3 mb-4">
    <div class="col-md-4">
        <h2 class="h4 text-white mb-0">
            <i class="fa-solid fa-users text-accent me-2"></i> Customers Database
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
                <input type="text" id="customer_table_search" class="form-control-rcms ps-5 py-2" placeholder="Search by name, cnic, phone...">
            </div>
            
            <!-- Add Customer Action -->
            <button id="btn_add_customer" class="btn-rcms py-2" data-bs-toggle="modal" data-bs-target="#customerModal">
                <i class="fa-solid fa-user-plus"></i> Add Customer
            </button>
        </div>
    </div>
</div>

<!-- Date Filter Pills -->
<div class="d-flex flex-wrap gap-2 align-items-center mb-4">
    <span class="text-secondary me-2" style="font-size: 12px; font-weight: 600;">FILTER REGISTRATION:</span>
    <button class="filter-pill active" data-filter="all">All Time</button>
    <button class="filter-pill" data-filter="today">Today</button>
    <button class="filter-pill" data-filter="week">This Week</button>
    <button class="filter-pill" data-filter="month">This Month</button>
    <button class="filter-pill" data-filter="year">This Year</button>
</div>

<!-- Customers Table Card -->
<div class="table-card">
    <div class="table-responsive">
        <table class="rcms-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Father's Name</th>
                    <th>CNIC</th>
                    <th>Phone</th>
                    <th>Area</th>
                    <th>Status</th>
                    <th>Total Rentals</th>
                    <th>Last Booking Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="customers_table_body">
                <tr>
                    <td colspan="10" class="text-center py-5 text-muted">Loading customers list...</td>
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

<!-- Add / Edit Customer Modal -->
<div class="modal fade modal-rcms" id="customerModal" tabindex="-1" aria-labelledby="customerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="customerModalLabel">
                    <i class="fa-solid fa-user-plus text-accent me-2"></i> <span id="customer_modal_title">Add New Customer</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="customer_modal_form">
                <div class="modal-body">
                    <!-- Hidden field for editing -->
                    <input type="hidden" id="cust_modal_id" name="id">

                    <div class="mb-3">
                        <label for="cust_modal_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control-rcms" id="cust_modal_name" name="name" placeholder="e.g. Zain uddin" required>
                    </div>

                    <div class="mb-3">
                        <label for="cust_modal_father" class="form-label">Father's Name</label>
                        <input type="text" class="form-control-rcms" id="cust_modal_father" name="father_name" placeholder="e.g. Faryab Apendi">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label for="cust_modal_cnic" class="form-label">CNIC Number</label>
                            <input type="text" class="form-control-rcms" id="cust_modal_cnic" name="cnic" placeholder="e.g. 42101-XXXXXXX-X">
                        </div>
                        <div class="col-6">
                            <label for="cust_modal_phone" class="form-label">Mobile Number</label>
                            <input type="text" class="form-control-rcms" id="cust_modal_phone" name="phone" placeholder="e.g. 0300-XXXXXXX" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="cust_modal_area" class="form-label">Area</label>
                        <input type="text" class="form-control-rcms" id="cust_modal_area" name="area" placeholder="e.g. North Karachi">
                    </div>

                    <div class="mb-0">
                        <label for="cust_modal_address" class="form-label">Residential Address</label>
                        <textarea class="form-control-rcms" id="cust_modal_address" name="address" rows="3" placeholder="Enter complete home address..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-rcms-outline py-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-rcms px-4 py-2">
                        <i class="fa-solid fa-save"></i> Save Customer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Block Customer Reason Modal -->
<div class="modal fade modal-rcms" id="blockCustomerModal" tabindex="-1" aria-labelledby="blockCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="blockCustomerModalLabel">
                    <i class="fa-solid fa-user-slash text-danger me-2"></i> Block Customer profile
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="block_customer_form">
                <div class="modal-body">
                    <input type="hidden" id="block_cust_id" name="id">
                    <input type="hidden" name="status" value="blocked">

                    <div class="mb-2">
                        <strong>Customer:</strong> <span id="block_cust_name_txt" class="text-white">-</span>
                    </div>
                    <p class="text-secondary mb-3" style="font-size: 12px;">Blocking a customer will highlight them in red and stop any future vehicle bookings for them in the system.</p>

                    <div class="mb-0">
                        <label for="block_reason" class="form-label">Reason for Blocking / Defaulter notes</label>
                        <textarea class="form-control-rcms" id="block_reason" name="block_reason" rows="4" placeholder="e.g. Defaulter: Unpaid amount of PKR 15,000/- since Jan 2026. Damage dispute cases." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-rcms-outline py-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-danger-rcms px-4 py-2">
                        <i class="fa-solid fa-ban"></i> Confirm Block
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Customer Rentals Modal -->
<div class="modal fade modal-rcms" id="viewRentalsModal" tabindex="-1" aria-labelledby="viewRentalsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewRentalsModalLabel">
                    <i class="fa-solid fa-list text-accent me-2"></i> Rental History: <span id="rental_history_customer_name" class="text-white">-</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="rcms-table mb-0">
                        <thead>
                            <tr>
                                <th>Serial No</th>
                                <th>Vehicle</th>
                                <th>Departure</th>
                                <th>Return / Status</th>
                                <th>Days</th>
                                <th>Total Rent</th>
                                <th class="text-end">Invoice</th>
                            </tr>
                        </thead>
                        <tbody id="customer_rentals_body">
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No booking history records.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-rcms px-4 py-2" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    let currentFilter = 'all';
    let currentSearch = '';
    let currentPage = 1;
    const limit = 10;

    // Load Customers Function
    window.loadCustomers = function() {
        showLoader();
        const url = `ajax/get_customers.php?filter=${currentFilter}&search=${encodeURIComponent(currentSearch)}&page=${currentPage}&limit=${limit}`;
        fetch(url)
            .then(res => res.json())
            .then(data => {
                hideLoader();
                const tbody = document.getElementById('customers_table_body');
                if (data.status === 'success') {
                    if (data.customers.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="10" class="text-center py-5 text-muted">No customers found matching criteria.</td></tr>';
                        renderPagination(0);
                    } else {
                        let html = '';
                        let count = (currentPage - 1) * limit + 1;
                        data.customers.forEach(c => {
                            let statusBadge = '';
                            let blockActionBtn = '';
                            
                            // Check block status (we will ensure get_customers returns status and block_reason)
                            const isBlocked = (c.status === 'blocked');
                            if (isBlocked) {
                                statusBadge = `<span class="badge-rcms badge-overdue cursor-help" title="Block Reason: ${c.block_reason || 'Not specified'}"><i class="fa-solid fa-circle-minus me-1"></i> Blocked</span>`;
                                blockActionBtn = `
                                    <button class="btn btn-success-rcms btn-unblock-customer py-1 px-2 me-1" style="font-size: 11px; background: var(--success);" data-id="${c.id}">
                                        <i class="fa-solid fa-circle-check"></i> Unblock
                                    </button>
                                `;
                            } else {
                                statusBadge = `<span class="badge-rcms badge-available"><i class="fa-solid fa-circle-check me-1"></i> Active</span>`;
                                blockActionBtn = `
                                    <button class="btn btn-rcms-outline btn-block-customer-trigger py-1 px-2.5 me-1" style="font-size: 11px; color: var(--danger); border-color: var(--danger);" data-id="${c.id}" data-name="${c.name}">
                                        <i class="fa-solid fa-user-slash text-danger"></i> Block
                                    </button>
                                `;
                            }

                            html += `
                                <tr data-id="${c.id}" data-name="${c.name}" data-father="${c.father_name}" data-cnic="${c.cnic}" data-phone="${c.phone}" data-address="${c.address}" data-area="${c.area}" data-status="${c.status}" data-reason="${c.block_reason || ''}">
                                    <td data-label="#">${count++}</td>
                                    <td data-label="Name"><strong>${c.name}</strong></td>
                                    <td data-label="Father's Name">${c.father_name}</td>
                                    <td data-label="CNIC" class="font-monospace">${c.cnic}</td>
                                    <td data-label="Phone" class="font-monospace">${c.phone}</td>
                                    <td data-label="Area">${c.area}</td>
                                    <td data-label="Status">${statusBadge}</td>
                                    <td data-label="Total Rentals"><span class="badge bg-dark text-accent border border-secondary px-2.5 py-1 rounded">${c.total_rentals}</span></td>
                                    <td data-label="Last Booking" class="text-muted font-monospace">${c.last_rental}</td>
                                    <td data-label="Actions" class="text-end">
                                        <button class="btn btn-rcms-outline btn-edit-customer py-1 px-2 me-1" style="font-size: 11px;">
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </button>
                                        ${blockActionBtn}
                                        <button class="btn btn-rcms btn-view-rentals py-1 px-2" style="font-size: 11px; color: #0d1117;" data-id="${c.id}" data-name="${c.name}">
                                            <i class="fa-solid fa-clock-rotate-left"></i> History
                                        </button>
                                    </td>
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
                console.error(err);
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
                loadCustomers();
            }
        });
    }

    // Filter Pills Click Handler
    document.querySelectorAll('.filter-pill').forEach(pill => {
        pill.addEventListener('click', function() {
            document.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currentFilter = this.getAttribute('data-filter');
            currentPage = 1; // Reset to page 1
            loadCustomers();
        });
    });

    // Real-time Search Handler
    let tableSearchTimeout = null;
    document.getElementById('customer_table_search').addEventListener('keyup', function() {
        clearTimeout(tableSearchTimeout);
        currentSearch = this.value.trim();
        tableSearchTimeout = setTimeout(() => {
            currentPage = 1; // Reset to page 1
            loadCustomers();
        }, 300);
    });

    // Trigger edit modal
    $(document).on('click', '.btn-edit-customer', function() {
        const tr = $(this).closest('tr');
        const id = tr.data('id');
        const name = tr.data('name');
        const father = tr.data('father');
        const cnic = tr.data('cnic');
        const phone = tr.data('phone');
        const address = tr.data('address');
        const area = tr.data('area');

        // Populate Modal
        $('#cust_modal_id').val(id);
        $('#cust_modal_name').val(name);
        $('#cust_modal_father').val(father);
        $('#cust_modal_cnic').val(cnic);
        $('#cust_modal_phone').val(phone);
        $('#cust_modal_address').val(address);
        $('#cust_modal_area').val(area);

        // Edit Mode Titles
        $('#customer_modal_title').text('Edit Customer Profile');
        
        // Show Modal
        const modal = new bootstrap.Modal(document.getElementById('customerModal'));
        modal.show();
    });

    // Reset Modal on adding customer
    document.getElementById('btn_add_customer').addEventListener('click', function() {
        document.getElementById('customer_modal_form').reset();
        document.getElementById('cust_modal_id').value = '';
        document.getElementById('customer_modal_title').textContent = 'Add New Customer';
    });

    // Trigger Block Modal Dialog
    $(document).on('click', '.btn-block-customer-trigger', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        
        $('#block_cust_id').val(id);
        $('#block_cust_name_txt').text(name);
        $('#block_reason').val('');
        
        const modal = new bootstrap.Modal(document.getElementById('blockCustomerModal'));
        modal.show();
    });

    // Submit Block Form via AJAX
    $(document).on('submit', '#block_customer_form', function(e) {
        e.preventDefault();
        showLoader();
        $.ajax({
            url: 'ajax/toggle_customer_status.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                hideLoader();
                if (response.status === 'success') {
                    showToast(response.message);
                    const modalEl = document.getElementById('blockCustomerModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                    loadCustomers();
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function() {
                hideLoader();
                showToast('Failed to block customer profile.', 'error');
            }
        });
    });

    // Submit Unblock AJAX Directly
    $(document).on('click', '.btn-unblock-customer', function() {
        const id = $(this).data('id');
        showLoader();
        $.ajax({
            url: 'ajax/toggle_customer_status.php',
            type: 'POST',
            data: { id: id, status: 'active' },
            dataType: 'json',
            success: function(response) {
                hideLoader();
                if (response.status === 'success') {
                    showToast(response.message);
                    loadCustomers();
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function() {
                hideLoader();
                showToast('Failed to unblock customer profile.', 'error');
            }
        });
    });

    // View Rentals History Handler
    $(document).on('click', '.btn-view-rentals', function() {
        const customerId = $(this).data('id');
        const customerName = $(this).data('name');
        
        document.getElementById('rental_history_customer_name').textContent = customerName;
        
        showLoader();
        fetch(`ajax/get_customer_rentals.php?customer_id=${customerId}`)
            .then(res => res.json())
            .then(data => {
                hideLoader();
                const tbody = document.getElementById('customer_rentals_body');
                if (data.status === 'success') {
                    if (data.rentals.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted">No rental history records found for this customer.</td></tr>';
                    } else {
                        let html = '';
                        data.rentals.forEach(r => {
                            let statusBadge = '';
                            if (r.status === 'active') {
                                statusBadge = `<span class="badge-rcms badge-active">Active</span>`;
                            } else {
                                statusBadge = `<span class="badge-rcms badge-returned">Returned</span>`;
                            }
                            
                            html += `
                                <tr>
                                    <td class="text-accent font-monospace">${r.serial_no}</td>
                                    <td>${r.car_name}</td>
                                    <td><small>${r.departure}</small></td>
                                    <td><small>${r.return}</small></td>
                                    <td>${r.days} Day(s)</td>
                                    <td><strong>${r.total_rent}</strong></td>
                                    <td class="text-end">
                                        <a href="invoice.php?serial=${r.serial_no}" target="_blank" class="btn btn-rcms-outline py-0.5 px-2" style="font-size: 10px;">
                                            <i class="fa-solid fa-print"></i>
                                        </a>
                                    </td>
                                </tr>
                            `;
                        });
                        tbody.innerHTML = html;
                    }
                    
                    // Show History Modal
                    const modal = new bootstrap.Modal(document.getElementById('viewRentalsModal'));
                    modal.show();
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(err => {
                hideLoader();
                console.error(err);
            });
    });

    // Initial load
    loadCustomers();
});
</script>

<?php
require_once 'includes/footer.php';
?>
