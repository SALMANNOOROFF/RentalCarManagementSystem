            </div> <!-- End .content-wrapper -->
        </div> <!-- End .main-content -->
    </div> <!-- End .wrapper -->

    <!-- Car Return Calculator Modal (Globally available on all pages via footer) -->
    <div class="modal fade modal-rcms" id="returnCarModal" tabindex="-1" aria-labelledby="returnCarModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="returnCarModalLabel">
                        <i class="fa-solid fa-square-check text-accent me-2"></i> Process Car Return
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="return_modal_form">
                    <div class="modal-body">
                        <!-- Hidden calculation parameters -->
                        <input type="hidden" id="return_rental_id" name="rental_id">
                        <input type="hidden" id="return_expected_datetime">
                        <input type="hidden" id="return_total_rent">
                        <input type="hidden" id="return_advance_paid">
                        
                        <!-- Configuration triggers from settings -->
                        <input type="hidden" id="setting_grace_minutes">
                        <input type="hidden" id="setting_late_fee_amount">
                        <input type="hidden" id="setting_late_fee_type">

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <span class="form-label">Customer</span>
                                <strong id="return_customer_name" class="text-white">-</strong>
                            </div>
                            <div class="col-6">
                                <span class="form-label">Vehicle</span>
                                <strong id="return_car_name" class="text-white">-</strong>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <span class="form-label">Departure Time</span>
                                <small id="return_departure_datetime" class="text-muted">-</small>
                            </div>
                            <div class="col-6">
                                <span class="form-label">Expected Return</span>
                                <small id="return_expected_datetime_text" class="text-muted">-</small>
                            </div>
                        </div>
                        
                        <hr style="border-color: var(--border-color);">

                        <div class="mb-3">
                            <label for="return_actual_datetime" class="form-label">Actual Return Date &amp; Time</label>
                            <input type="datetime-local" class="form-control-rcms" id="return_actual_datetime" name="actual_return_datetime" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label for="return_late_hours" class="form-label">Hours / Days Late</label>
                                <input type="text" class="form-control-rcms" id="return_late_hours" name="late_hours" readonly>
                            </div>
                            <div class="col-6">
                                <label for="return_late_fee" class="form-label">Late Fee (<?= $currency ?>)</label>
                                <input type="number" step="0.01" min="0" class="form-control-rcms" id="return_late_fee" name="late_fee">
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-6">
                                <label for="return_final_amount" class="form-label">Final Adjusted Rent</label>
                                <input type="text" class="form-control-rcms" id="return_final_amount" name="final_amount" readonly>
                            </div>
                            <div class="col-6">
                                <label for="return_balance_due" class="form-label">Balance Due / Pay</label>
                                <input type="text" class="form-control-rcms" id="return_balance_due" name="balance_due" readonly style="border-color: var(--accent-primary); font-size: 15px;">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-rcms-outline py-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-rcms px-4 py-2">
                            <i class="fa-solid fa-circle-check"></i> Complete Return
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS (Popper + Bootstrap) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Central Application Script -->
    <script src="assets/js/app.js"></script>
</body>
</html>
