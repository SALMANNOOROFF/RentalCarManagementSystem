/* app.js */
/* Rental Car Management System (RCMS) - Muzammil Rent A Car */
/* All AJAX, Chart.js integrations, and real-time calculation logic */

// ----------------------------------------------------
// 1. GLOBAL UTILITIES & NOTIFICATIONS (DEFINED IMMEDIATELY)
// ----------------------------------------------------

// Show Toast Notification
window.showToast = function(message, type = 'success') {
    const id = 'toast_' + Date.now();
    const toastHTML = `
        <div id="${id}" class="toast-rcms ${type}" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-body-content">
                <span style="margin-right: 8px;">${type === 'success' ? '✅' : type === 'error' ? '❌' : '⚠️'}</span>
                <strong>${message}</strong>
            </div>
        </div>
    `;
    
    // Append to container (create if not exists)
    if ($('.toast-container').length === 0) {
        $('body').append('<div class="toast-container"></div>');
    }
    $('.toast-container').append(toastHTML);
    
    // Auto remove toast after 3.5 seconds
    setTimeout(function() {
        $(`#${id}`).fadeOut(300, function() {
            $(this).remove();
        });
    }, 3500);
};

// Show/Hide Fullscreen Loader
window.showLoader = function() {
    if ($('.ajax-loader').length === 0) {
        $('body').append(`
            <div class="ajax-loader">
                <div class="spinner-gold"></div>
            </div>
        `);
    }
};

window.hideLoader = function() {
    $('.ajax-loader').remove();
};

$(document).ready(function() {

    // Sidebar Toggle for Tablet/Mobile
    $(document).on('click', '.sidebar-toggle', function() {
        $('.sidebar').toggleClass('open');
    });

    // Close sidebar when clicking outside on small screens
    $(document).on('click', function(e) {
        if ($(window).width() <= 992) {
            if (!$(e.target).closest('.sidebar').length && !$(e.target).closest('.sidebar-toggle').length) {
                $('.sidebar').removeClass('open');
            }
        }
    });

    // ----------------------------------------------------
    // 2. REAL-TIME CALCULATIONS (NEW RENTAL & RETURNS)
    // ----------------------------------------------------

    // Format Date to YYYY-MM-DDTHH:MM for datetime-local input
    function formatDatetimeLocal(date) {
        const tzOffset = date.getTimezoneOffset() * 60000; // offset in milliseconds
        const localISOTime = (new Date(date - tzOffset)).toISOString().slice(0, 16);
        return localISOTime;
    }

    // New Rental expected return & cost calculation
    window.calculateRent = function() {
        const days = parseInt($('#days').val()) || 1;
        const rate = parseFloat($('#daily_rate').val()) || 0;
        const advance = parseFloat($('#advance_paid').val()) || 0;
        
        const total = days * rate;
        const remaining = total - advance;
        
        $('#total_rent').val(total.toFixed(2));
        $('#remaining_amount').val(remaining.toFixed(2));
        
        updateExpectedReturn();
    };

    window.updateExpectedReturn = function() {
        const departure = $('#departure_datetime').val();
        const days = parseInt($('#days').val()) || 1;
        
        if (departure) {
            const dep = new Date(departure);
            dep.setDate(dep.getDate() + days);
            $('#expected_return').val(formatDatetimeLocal(dep));
        }
    };

    // Quick Day Buttons event listener
    $(document).on('click', '.day-quick-btn', function() {
        $('.day-quick-btn').removeClass('active');
        $(this).addClass('active');
        
        const daysValue = $(this).data('days');
        $('#days').val(daysValue);
        calculateRent();
    });

    // Calculate Late Fees on Return Modal
    window.calculateLateReturn = function(isManualOverride = false) {
        const expectedStr = $('#return_expected_datetime').val();
        const actualStr = $('#return_actual_datetime').val();
        
        if (!expectedStr || !actualStr) return;
        
        const expected = new Date(expectedStr);
        const actual = new Date(actualStr);
        
        // Difference in minutes
        const diffMs = actual - expected;
        const diffMins = Math.floor(diffMs / 60000);
        
        const graceMinutes = parseInt($('#setting_grace_minutes').val()) || 30;
        const lateFeeAmount = parseFloat($('#setting_late_fee_amount').val()) || 500;
        const lateFeeType = $('#setting_late_fee_type').val() || 'per_hour';
        const totalRent = parseFloat($('#return_total_rent').val()) || 0;
        const advancePaid = parseFloat($('#return_advance_paid').val()) || 0;
        
        let lateHours = 0;
        let lateFee = 0;
        
        if (diffMins > graceMinutes) {
            if (lateFeeType === 'per_hour') {
                // Calculate hours (rounded up)
                lateHours = Math.ceil(diffMins / 60);
                lateFee = lateHours * lateFeeAmount;
            } else { // per_day
                // Calculate days (rounded up)
                const lateDays = Math.ceil(diffMins / 1440);
                lateHours = lateDays * 24;
                lateFee = lateDays * lateFeeAmount;
            }
        }
        
        $('#return_late_hours').val(lateHours.toFixed(1));
        
        if (isManualOverride) {
            lateFee = parseFloat($('#return_late_fee').val()) || 0;
        } else {
            $('#return_late_fee').val(lateFee.toFixed(2));
        }
        
        // Final Amount = Total Rent + Late Fee
        // Balance due to pay = Final Amount - Advance Paid
        const finalAmount = totalRent + lateFee;
        const remainingToPay = finalAmount - advancePaid;
        
        $('#return_final_amount').val(finalAmount.toFixed(2));
        $('#return_balance_due').val(remainingToPay.toFixed(2));
    };

    // Trigger recalculation on return datetime changes
    $(document).on('change', '#return_actual_datetime', function() {
        calculateLateReturn(false);
    });

    // Trigger recalculation on manual late fee edits
    $(document).on('input change', '#return_late_fee', function() {
        calculateLateReturn(true);
    });

    // ----------------------------------------------------
    // 3. AUTOCOMPLETE / CUSTOMER LIVE SEARCH (NEW RENTAL)
    // ----------------------------------------------------
    let searchTimeout = null;
    $(document).on('keyup', '#customer_search', function() {
        const query = $(this).val().trim();
        clearTimeout(searchTimeout);
        
        if (query.length < 2) {
            $('#customer_suggestions').hide();
            return;
        }
        
        searchTimeout = setTimeout(function() {
            $.ajax({
                url: 'ajax/get_customer.php',
                type: 'GET',
                data: { query: query },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success' && response.customers.length > 0) {
                        let html = '';
                        response.customers.forEach(function(cust) {
                            const blockLabel = cust.status === 'blocked' ? ' <span class="badge bg-danger ms-2" style="font-size:10px;">Blocked</span>' : '';
                            html += `
                                <div class="autocomplete-suggestion" data-id="${cust.id}" data-name="${cust.name}" data-father="${cust.father_name}" data-cnic="${cust.cnic}" data-phone="${cust.phone}" data-address="${cust.address}" data-area="${cust.area}" data-status="${cust.status}" data-reason="${cust.block_reason || ''}">
                                    <strong>${cust.name}</strong> - ${cust.phone} (CNIC: ${cust.cnic})${blockLabel}
                                </div>
                            `;
                        });
                        // Add an option to create new
                        html += `
                            <div class="autocomplete-suggestion add-new-cust-action text-accent" style="font-weight: 600;">
                                + Add "${query}" as New Customer
                            </div>
                        `;
                        $('#customer_suggestions').html(html).show();
                    } else {
                        $('#customer_suggestions').html(`
                            <div class="autocomplete-suggestion add-new-cust-action text-accent" style="font-weight: 600;">
                                No customer found. Click here to add "${query}" as New Customer
                            </div>
                        `).show();
                    }
                }
            });
        }, 300);
    });

    // Suggestion select
    $(document).on('click', '.autocomplete-suggestion', function() {
        if ($(this).hasClass('add-new-cust-action')) {
            // Setup for new customer entry
            $('#customer_id').val('');
            $('#customer_name').val($('#customer_search').val()).prop('readonly', false);
            $('#customer_father').val('').prop('readonly', false);
            $('#customer_cnic').val('').prop('readonly', false);
            $('#customer_phone').val('').prop('readonly', false);
            $('#customer_address').val('').prop('readonly', false);
            $('#customer_area').val('').prop('readonly', false);
            
            // Clear block warnings
            $('#blocked_customer_alert').hide().text('');
            $('#rental_form button[type="submit"]').prop('disabled', false);
            
            showToast('Enter new customer details below.', 'warning');
        } else {
            const status = $(this).data('status');
            const reason = $(this).data('reason');
            
            // Auto-fill existing customer details and lock
            $('#customer_id').val($(this).data('id'));
            $('#customer_name').val($(this).data('name')).prop('readonly', true);
            $('#customer_father').val($(this).data('father')).prop('readonly', true);
            $('#customer_cnic').val($(this).data('cnic')).prop('readonly', true);
            $('#customer_phone').val($(this).data('phone')).prop('readonly', true);
            $('#customer_address').val($(this).data('address')).prop('readonly', true);
            $('#customer_area').val($(this).data('area')).prop('readonly', true);
            
            if (status === 'blocked') {
                $('#blocked_customer_alert').html(`
                    <i class="fa-solid fa-circle-exclamation me-2"></i>
                    <strong>CRITICAL WARNING:</strong> This customer is currently <strong>BLOCKED</strong>.<br>
                    <strong>Reason/Defaulter Notes:</strong> ${reason || 'Not specified.'}
                `).fadeIn(200);
                $('#rental_form button[type="submit"]').prop('disabled', true);
                showToast('Warning: Blocked customer selected!', 'error');
            } else {
                $('#blocked_customer_alert').hide().text('');
                $('#rental_form button[type="submit"]').prop('disabled', false);
                showToast('Customer selected successfully.');
            }
        }
        $('#customer_suggestions').hide();
    });

    // Reset customer search
    $(document).on('click', '#reset_customer_search', function() {
        $('#customer_search').val('');
        $('#customer_id').val('');
        $('#customer_name').val('').prop('readonly', false);
        $('#customer_father').val('').prop('readonly', false);
        $('#customer_cnic').val('').prop('readonly', false);
        $('#customer_phone').val('').prop('readonly', false);
        $('#customer_address').val('').prop('readonly', false);
        $('#customer_area').val('').prop('readonly', false);
        $('#customer_suggestions').hide();
        
        // Clear block warnings
        $('#blocked_customer_alert').hide().text('');
        $('#rental_form button[type="submit"]').prop('disabled', false);
        
        showToast('Customer selection cleared.', 'warning');
    });

    // Close autocomplete when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#customer_search').length && !$(e.target).closest('#customer_suggestions').length) {
            $('#customer_suggestions').hide();
        }
    });

    // Car select rates update
    $(document).on('change', '#car_select', function() {
        const rate = $(this).find(':selected').data('rate');
        if (rate) {
            $('#daily_rate').val(rate);
            calculateRent();
        }
    });

    // Driver details toggle
    $(document).on('change', '#with_driver', function() {
        if ($(this).val() === '1') {
            $('#driver_name_wrapper').fadeIn(200);
            $('#driver_name').prop('required', true);
        } else {
            $('#driver_name_wrapper').fadeOut(200);
            $('#driver_name').prop('required', false).val('');
        }
    });

    // ----------------------------------------------------
    // 4. VIDEO UPLOADS (LOCAL FILE & QR PHONE PAIRING)
    // ----------------------------------------------------

    // Local Video upload
    $(document).on('change', '#local_video_input', function() {
        const file = this.files[0];
        if (!file) return;

        if (file.size > 100 * 1024 * 1024) { // 100MB max limit
            showToast('Video size exceeds 100MB limit.', 'error');
            return;
        }

        const formData = new FormData();
        formData.append('video', file);

        showLoader();
        $.ajax({
            url: 'ajax/upload_video.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(response) {
                hideLoader();
                if (response.status === 'success') {
                    $('#uploaded_video_path').val(response.file_path);
                    $('#video_preview_element').attr('src', response.file_path);
                    $('.video-preview').fadeIn(200);
                    showToast('Video uploaded and preview ready!');
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function() {
                hideLoader();
                showToast('Video upload failed.', 'error');
            }
        });
    });

    // QR Code Phone Upload trigger
    let qrPollingInterval = null;
    $(document).on('click', '#btn_qr_upload', function() {
        showLoader();
        $.ajax({
            url: 'ajax/qr_upload.php',
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                hideLoader();
                if (response.status === 'success') {
                    // Update QR display
                    const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=${encodeURIComponent(response.upload_url)}`;
                    $('#qr_code_image').attr('src', qrUrl);
                    $('#qr_upload_token').val(response.token);
                    $('#qr_status_badge').html('⏳ Waiting for mobile scan...');
                    $('.qr-container-wrapper').fadeIn(200);
                    
                    // Clear previous intervals if any
                    clearInterval(qrPollingInterval);
                    
                    // Start polling check_qr_upload.php every 3 seconds
                    qrPollingInterval = setInterval(function() {
                        const token = $('#qr_upload_token').val();
                        $.ajax({
                            url: 'ajax/check_qr_upload.php',
                            type: 'GET',
                            data: { token: token },
                            dataType: 'json',
                            success: function(pollResponse) {
                                if (pollResponse.status === 'uploaded') {
                                    clearInterval(qrPollingInterval);
                                    $('#uploaded_video_path').val(pollResponse.video_path);
                                    $('#video_preview_element').attr('src', pollResponse.video_path);
                                    $('.video-preview').fadeIn(200);
                                    $('#qr_status_badge').html('✅ Video Received!').addClass('uploaded');
                                    showToast('Video successfully uploaded from phone!');
                                }
                            }
                        });
                    }, 3000);
                } else {
                    showToast('Failed to generate upload QR code.', 'error');
                }
            },
            error: function() {
                hideLoader();
                showToast('Server error initializing QR code.', 'error');
            }
        });
    });

    // ----------------------------------------------------
    // 5. AJAX FORM SUBMISSIONS
    // ----------------------------------------------------

    // New Rental Submission
    $(document).on('submit', '#rental_form', function(e) {
        e.preventDefault();
        showLoader();
        
        $.ajax({
            url: 'ajax/save_rental.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                hideLoader();
                if (response.status === 'success') {
                    clearInterval(qrPollingInterval);
                    showToast('Rental transaction recorded successfully!');
                    
                    // Reset form
                    $('#rental_form')[0].reset();
                    $('#customer_id').val('');
                    $('#uploaded_video_path').val('');
                    $('.video-preview').hide();
                    $('.qr-container-wrapper').hide();
                    
                    // Open invoice in new tab
                    window.open('invoice.php?serial=' + response.serial_no, '_blank');
                    
                    // Redirect to the rentals ledger page
                    setTimeout(function() {
                        window.location.href = 'rent-a-car.php';
                    }, 1500);
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function() {
                hideLoader();
                showToast('Error saving rental record.', 'error');
            }
        });
    });

    // Customer Add/Edit Form
    $(document).on('submit', '#customer_modal_form', function(e) {
        e.preventDefault();
        showLoader();
        
        $.ajax({
            url: 'ajax/save_customer.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                hideLoader();
                if (response.status === 'success') {
                    showToast(response.message);
                    
                    // Hide Modal
                    const modalEl = document.getElementById('customerModal');
                    if (modalEl) {
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();
                    }
                    
                    // Reload customer list table via AJAX
                    if (typeof window.loadCustomers === 'function') {
                        window.loadCustomers();
                    } else {
                        location.reload();
                    }
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function() {
                hideLoader();
                showToast('Failed to save customer data.', 'error');
            }
        });
    });

    // Car Add/Edit Form
    $(document).on('submit', '#car_modal_form', function(e) {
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
                    
                    // Hide Modal
                    const modalEl = document.getElementById('carModal');
                    if (modalEl) {
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();
                    }
                    
                    // Refresh cars view
                    if (typeof window.loadSettingsCars === 'function') {
                        window.loadSettingsCars();
                    } else {
                        location.reload();
                    }
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function() {
                hideLoader();
                showToast('Failed to save car record.', 'error');
            }
        });
    });

    // Rate & Late Fee Settings form
    $(document).on('submit', '#settings_rates_form', function(e) {
        e.preventDefault();
        showLoader();
        
        $.ajax({
            url: 'ajax/save_settings.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                hideLoader();
                if (response.status === 'success') {
                    showToast('Settings saved successfully!');
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function() {
                hideLoader();
                showToast('Failed to update settings.', 'error');
            }
        });
    });

    // Return Car Confirm Form Submission
    $(document).on('submit', '#return_modal_form', function(e) {
        e.preventDefault();
        showLoader();
        
        $.ajax({
            url: 'ajax/return_car.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                hideLoader();
                if (response.status === 'success') {
                    showToast('Car return processed successfully!');
                    
                    // Hide Return Modal
                    const modalEl = document.getElementById('returnCarModal');
                    if (modalEl) {
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();
                    }
                    
                    // Reload stats or table data depending on context
                    if (typeof window.loadDashboardStats === 'function') {
                        window.loadDashboardStats();
                    } else {
                        location.reload();
                    }
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function() {
                hideLoader();
                showToast('Error processing car return.', 'error');
            }
        });
    });

    // Delete Car Click Event
    $(document).on('click', '.btn-delete-car', function() {
        const id = $(this).data('id');
        if (confirm('Are you sure you want to delete this car?')) {
            showLoader();
            $.ajax({
                url: 'ajax/delete_car.php',
                type: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    hideLoader();
                    if (response.status === 'success') {
                        showToast('Car deleted successfully.');
                        if (typeof window.loadSettingsCars === 'function') {
                            window.loadSettingsCars();
                        } else {
                            location.reload();
                        }
                    } else {
                        showToast(response.message, 'error');
                    }
                },
                error: function() {
                    hideLoader();
                    showToast('Failed to delete car.', 'error');
                }
            });
        }
    });

    // ----------------------------------------------------
    // 6. CAR RETURN TRIGGER POPUP BINDINGS
    // ----------------------------------------------------
    $(document).on('click', '.btn-trigger-return', function() {
        const id = $(this).data('rental-id');
        showLoader();
        
        // Fetch details of this active rental
        $.ajax({
            url: 'ajax/get_invoice.php',
            type: 'GET',
            data: { id: id },
            dataType: 'json',
            success: function(response) {
                hideLoader();
                if (response.status === 'success') {
                    const r = response.rental;
                    
                    // Populate return modal inputs
                    $('#return_rental_id').val(r.id);
                    $('#return_customer_name').text(r.customer_name);
                    $('#return_car_name').text(r.car_name + ' (' + r.car_registration_no + ')');
                    $('#return_departure_datetime').text(r.departure_datetime);
                    $('#return_expected_datetime_text').text(r.expected_return_datetime);
                    
                    // Setup hidden fields for calculation
                    $('#return_expected_datetime').val(r.expected_return_datetime);
                    $('#return_total_rent').val(r.total_rent);
                    $('#return_advance_paid').val(r.advance_paid);
                    
                    // Fetch grace/fees from dashboard settings inputs
                    $('#setting_grace_minutes').val(response.settings.late_grace_minutes);
                    $('#setting_late_fee_amount').val(response.settings.late_fee_amount);
                    $('#setting_late_fee_type').val(response.settings.late_fee_type);
                    
                    // Set return time defaults to now
                    const now = new Date();
                    $('#return_actual_datetime').val(formatDatetimeLocal(now));
                    
                    // Perform initial calculations
                    calculateLateReturn();
                    
                    // Open Return Modal
                    const modal = new bootstrap.Modal(document.getElementById('returnCarModal'));
                    modal.show();
                } else {
                    showToast('Failed to fetch rental record details.', 'error');
                }
            },
            error: function() {
                hideLoader();
                showToast('Network error fetching rental details.', 'error');
            }
        });
    });

    // Delete Rental Booking Handler
    $(document).on('click', '.btn-delete-rental', function() {
        const id = $(this).data('id');
        if (confirm('Are you sure you want to delete this rental agreement? This will also release the associated vehicle back to available status.')) {
            showLoader();
            $.ajax({
                url: 'ajax/delete_rental.php',
                type: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    hideLoader();
                    if (response.status === 'success') {
                        showToast(response.message);
                        if (typeof window.loadRentalsList === 'function') {
                            window.loadRentalsList();
                        } else {
                            location.reload();
                        }
                    } else {
                        showToast(response.message, 'error');
                    }
                },
                error: function() {
                    hideLoader();
                    showToast('Failed to delete rental agreement.', 'error');
                }
            });
        }
    });

    // Edit Rental Booking Modal trigger
    $(document).on('click', '.btn-edit-rental', function() {
        const id = $(this).data('id');
        showLoader();
        $.ajax({
            url: 'ajax/get_invoice.php',
            type: 'GET',
            data: { id: id },
            dataType: 'json',
            success: function(response) {
                hideLoader();
                if (response.status === 'success') {
                    const r = response.rental;
                    $('#edit_rental_id').val(r.id);
                    $('#edit_cust_name_txt').text(r.customer_name);
                    $('#edit_car_name_txt').text(r.car_name + ' (' + r.car_registration_no + ')');
                    
                    $('#edit_days').val(r.days);
                    $('#edit_daily_rate').val(r.daily_rate);
                    $('#edit_advance_paid').val(r.advance_paid);
                    
                    if (r.with_driver == 1) {
                        $('#edit_with_driver').val('1');
                        $('#edit_driver_name_wrapper').show();
                        $('#edit_driver_name').val(r.driver_name).prop('required', true);
                    } else {
                        $('#edit_with_driver').val('0');
                        $('#edit_driver_name_wrapper').hide();
                        $('#edit_driver_name').val('').prop('required', false);
                    }
                    
                    $('#edit_notes').val(r.notes);
                    
                    const modal = new bootstrap.Modal(document.getElementById('editRentalModal'));
                    modal.show();
                } else {
                    showToast('Failed to load rental details.', 'error');
                }
            },
            error: function() {
                hideLoader();
                showToast('Failed to connect to server.', 'error');
            }
        });
    });

    // Driver toggle inside Edit modal
    $(document).on('change', '#edit_with_driver', function() {
        if ($(this).val() === '1') {
            $('#edit_driver_name_wrapper').fadeIn(200);
            $('#edit_driver_name').prop('required', true);
        } else {
            $('#edit_driver_name_wrapper').fadeOut(200);
            $('#edit_driver_name').prop('required', false).val('');
        }
    });

    // Submit Edit Rental Form
    $(document).on('submit', '#edit_rental_form', function(e) {
        e.preventDefault();
        showLoader();
        $.ajax({
            url: 'ajax/update_rental.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                hideLoader();
                if (response.status === 'success') {
                    showToast(response.message);
                    const modalEl = document.getElementById('editRentalModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                    
                    if (typeof window.loadRentalsList === 'function') {
                        window.loadRentalsList();
                    } else {
                        location.reload();
                    }
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function() {
                hideLoader();
                showToast('Failed to update rental details.', 'error');
            }
        });
    });
});
