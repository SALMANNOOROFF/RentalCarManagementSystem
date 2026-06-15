<?php
// cars.php
require_once 'includes/header.php';
?>

<!-- Cars Management Page Header -->
<div class="row align-items-center g-3 mb-4">
    <div class="col-md-4">
        <h2 class="h4 text-white mb-0">
            <i class="fa-solid fa-car-rear text-accent me-2"></i> Fleet Management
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
                <input type="text" id="car_table_search" class="form-control-rcms ps-5 py-2" placeholder="Search by name, reg no...">
            </div>
            
            <!-- Add Vehicle Action -->
            <button id="btn_add_car" class="btn-rcms py-2" data-bs-toggle="modal" data-bs-target="#carModal" style="color: #0d1117;">
                <i class="fa-solid fa-plus"></i> Add Vehicle
            </button>
        </div>
    </div>
</div>

<!-- Status Filter Pills -->
<div class="d-flex flex-wrap gap-2 align-items-center mb-4">
    <span class="text-secondary me-2" style="font-size: 12px; font-weight: 600;">FILTER BY STATUS:</span>
    <button class="filter-pill active" data-filter="all">All Vehicles</button>
    <button class="filter-pill" data-filter="available">Available</button>
    <button class="filter-pill" data-filter="rented">Currently Rented</button>
    <button class="filter-pill" data-filter="inactive">Inactive / Blocked</button>
</div>

<!-- Cars Table Card -->
<div class="table-card">
    <div class="table-responsive">
        <table class="rcms-table">
            <thead>
                <tr>
                    <th>Vehicle Name</th>
                    <th>Registration No</th>
                    <th>Chassis No</th>
                    <th>Model Year</th>
                    <th>Color</th>
                    <th>Daily Rate (<?= htmlspecialchars($currency) ?>)</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="cars_table_body">
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">Loading fleet inventory...</td>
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

<!-- Add / Edit Car Modal -->
<div class="modal fade modal-rcms" id="carModal" tabindex="-1" aria-labelledby="carModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="carModalLabel">
                    <i class="fa-solid fa-car text-accent me-2"></i> <span id="car_modal_title">Add New Vehicle</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="car_modal_form">
                <div class="modal-body">
                    <!-- Hidden field for editing -->
                    <input type="hidden" id="car_modal_id" name="id">

                    <div class="mb-3">
                        <label for="car_name" class="form-label">Vehicle Name</label>
                        <input type="text" class="form-control-rcms" id="car_name" name="name" placeholder="e.g. Suzuki Wagon R" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label for="car_reg" class="form-label">Registration Number</label>
                            <input type="text" class="form-control-rcms" id="car_reg" name="registration_no" placeholder="e.g. BX5-119" required>
                        </div>
                        <div class="col-6">
                            <label for="car_chassis" class="form-label">Chassis Number</label>
                            <input type="text" class="form-control-rcms" id="car_chassis" name="chassis_no" placeholder="e.g. 42101-5785748-7">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label for="car_year" class="form-label">Model Year</label>
                            <input type="text" class="form-control-rcms" id="car_year" name="model_year" placeholder="e.g. 2021">
                        </div>
                        <div class="col-6">
                            <label for="car_color" class="form-label">Color</label>
                            <input type="text" class="form-control-rcms" id="car_color" name="color" placeholder="e.g. White">
                        </div>
                    </div>

                    <div class="mb-0">
                        <label for="car_rate" class="form-label">Default Daily Rental Rate (<?= htmlspecialchars($currency) ?>)</label>
                        <input type="number" class="form-control-rcms" id="car_rate" name="daily_rate" placeholder="e.g. 4500" step="0.01" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-rcms-outline py-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-rcms px-4 py-2" style="color: #0d1117;">
                        <i class="fa-solid fa-save"></i> Save Vehicle
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    let currentFilter = 'all';
    let currentSearch = '';
    let currentPage = 1;
    const limit = 10;

    // Load Cars function
    window.loadCarsList = function() {
        showLoader();
        const url = `ajax/get_cars.php?filter=${currentFilter}&search=${encodeURIComponent(currentSearch)}&page=${currentPage}&limit=${limit}`;
        fetch(url)
            .then(res => res.json())
            .then(data => {
                hideLoader();
                const tbody = document.getElementById('cars_table_body');
                if (data.status === 'success') {
                    if (data.cars.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="8" class="text-center py-5 text-muted">No fleet vehicles found matching criteria.</td></tr>';
                        renderPagination(0);
                    } else {
                        let html = '';
                        data.cars.forEach(car => {
                            let statusBadge = '';
                            let toggleButton = '';
                            let deleteButton = '';

                            if (car.status === 'available') {
                                statusBadge = `<span class="badge-rcms badge-available">Available</span>`;
                                toggleButton = `
                                    <button class="btn btn-rcms-outline btn-toggle-status py-1 px-2 me-1" style="font-size: 11px;" data-id="${car.id}" title="Deactivate Vehicle">
                                        <i class="fa-solid fa-ban text-danger"></i> Deactivate
                                    </button>
                                `;
                                deleteButton = `
                                    <button class="btn btn-danger-rcms btn-delete-car py-1 px-2" style="font-size: 11px;" data-id="${car.id}">
                                        <i class="fa-solid fa-trash-can"></i> Delete
                                    </button>
                                `;
                            } else if (car.status === 'rented') {
                                statusBadge = `<span class="badge-rcms badge-rented">Rented</span>`;
                                toggleButton = `
                                    <button class="btn btn-rcms-outline py-1 px-2 me-1" style="font-size: 11px; opacity:0.5; cursor:not-allowed;" title="Cannot deactivate rented vehicles" disabled>
                                        <i class="fa-solid fa-ban text-muted"></i> Deactivate
                                    </button>
                                `;
                                deleteButton = `
                                    <button class="btn btn-danger-rcms py-1 px-2" style="font-size: 11px; opacity:0.5; cursor:not-allowed;" title="Cannot delete rented vehicles" disabled>
                                        <i class="fa-solid fa-trash-can"></i> Delete
                                    </button>
                                `;
                            } else { // inactive
                                statusBadge = `<span class="badge-rcms badge-overdue">Inactive</span>`;
                                toggleButton = `
                                    <button class="btn btn-success-rcms btn-toggle-status py-1 px-2 me-1" style="font-size: 11px; background: var(--success);" data-id="${car.id}" title="Activate Vehicle">
                                        <i class="fa-solid fa-circle-check"></i> Activate
                                    </button>
                                `;
                                deleteButton = `
                                    <button class="btn btn-danger-rcms btn-delete-car py-1 px-2" style="font-size: 11px;" data-id="${car.id}">
                                        <i class="fa-solid fa-trash-can"></i> Delete
                                    </button>
                                `;
                            }

                            html += `
                                <tr data-id="${car.id}" data-name="${car.name}" data-reg="${car.registration_no}" data-chassis="${car.chassis_no}" data-year="${car.model_year}" data-color="${car.color}" data-rate="${car.daily_rate}">
                                    <td data-label="Vehicle Name"><strong>${car.name}</strong></td>
                                    <td data-label="Registration No" class="font-monospace">${car.registration_no}</td>
                                    <td data-label="Chassis No" class="font-monospace">${car.chassis_no}</td>
                                    <td data-label="Model Year">${car.model_year}</td>
                                    <td data-label="Color">${car.color}</td>
                                    <td data-label="Daily Rate" class="text-accent font-monospace">${parseFloat(car.daily_rate).toFixed(2)}</td>
                                    <td data-label="Status">${statusBadge}</td>
                                    <td data-label="Actions" class="text-end">
                                        <button class="btn btn-rcms-outline btn-edit-car py-1 px-2 me-1" style="font-size: 11px;">
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </button>
                                        ${toggleButton}
                                        ${deleteButton}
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
                loadCarsList();
            }
        });
    }

    // Filter pills
    document.querySelectorAll('.filter-pill').forEach(pill => {
        pill.addEventListener('click', function() {
            document.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currentFilter = this.getAttribute('data-filter');
            currentPage = 1; // Reset to page 1
            loadCarsList();
        });
    });

    // Real-time search
    let tableSearchTimeout = null;
    document.getElementById('car_table_search').addEventListener('keyup', function() {
        clearTimeout(tableSearchTimeout);
        currentSearch = this.value.trim();
        tableSearchTimeout = setTimeout(() => {
            currentPage = 1; // Reset to page 1
            loadCarsList();
        }, 300);
    });

    // Edit Modal prefill
    $(document).on('click', '.btn-edit-car', function() {
        const tr = $(this).closest('tr');
        const id = tr.data('id');
        const name = tr.data('name');
        const reg = tr.data('reg');
        const chassis = tr.data('chassis');
        const year = tr.data('year');
        const color = tr.data('color');
        const rate = tr.data('rate');

        $('#car_modal_id').val(id);
        $('#car_name').val(name);
        $('#car_reg').val(reg);
        $('#car_chassis').val(chassis);
        $('#car_year').val(year);
        $('#car_color').val(color);
        $('#car_rate').val(rate);

        $('#car_modal_title').text('Edit Vehicle Details');
        
        const modal = new bootstrap.Modal(document.getElementById('carModal'));
        modal.show();
    });

    // Reset Modal on adding
    document.getElementById('btn_add_car').addEventListener('click', function() {
        document.getElementById('car_modal_form').reset();
        document.getElementById('car_modal_id').value = '';
        document.getElementById('car_modal_title').textContent = 'Add New Vehicle';
    });

    // Toggle Status
    $(document).on('click', '.btn-toggle-status', function() {
        const id = $(this).data('id');
        showLoader();
        $.ajax({
            url: 'ajax/toggle_car_status.php',
            type: 'POST',
            data: { id: id },
            dataType: 'json',
            success: function(response) {
                hideLoader();
                if (response.status === 'success') {
                    showToast(response.message);
                    loadCarsList();
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function() {
                hideLoader();
                showToast('Failed to change vehicle availability status.', 'error');
            }
        });
    });

    // Override local AJAX save hook for cars
    $(document).off('submit', '#car_modal_form').on('submit', '#car_modal_form', function(e) {
        e.preventDefault();
        showLoader();
        $.ajax({
            url: 'ajax/save_car.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                hideLoader();
                if (response.status === 'success') {
                    showToast(response.message);
                    const modalEl = document.getElementById('carModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                    loadCarsList();
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function() {
                hideLoader();
                showToast('Failed to save vehicle details.', 'error');
            }
        });
    });

    // Initial load
    loadCarsList();
});
</script>

<?php
require_once 'includes/footer.php';
?>
