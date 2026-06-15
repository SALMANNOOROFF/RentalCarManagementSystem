<?php
// settings.php
require_once 'includes/header.php';

// Pre-fetch settings for initial form rendering (though updates happen via AJAX)
$settings = [];
$res_settings = $conn->query("SELECT setting_key, setting_value FROM settings");
if ($res_settings) {
    while ($row = $res_settings->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}

$late_fee_type = $settings['late_fee_type'] ?? 'per_hour';
$late_fee_amount = $settings['late_fee_amount'] ?? '500';
$late_grace_minutes = $settings['late_grace_minutes'] ?? '30';
$advance_required = $settings['advance_required'] ?? 'yes';
$currency_val = $settings['currency'] ?? 'PKR';
?>

<!-- Settings Configuration Page Header -->
<div class="mb-4">
    <h2 class="h4 text-white mb-1">
        <i class="fa-solid fa-sliders text-accent me-2"></i> System Settings
    </h2>
    <p class="text-secondary mb-0">Configure default rental currencies, late fee calculation models, and policy thresholds.</p>
</div>

<div class="row">
    <div class="col-lg-6">
        <form id="settings_rates_form">
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fa-solid fa-coins"></i> General &amp; Overdue Configurations
                </div>

                <div class="mb-3">
                    <label for="setting_currency" class="form-label">Default Currency Symbol</label>
                    <input type="text" class="form-control-rcms" id="setting_currency" name="currency" value="<?= htmlspecialchars($currency_val) ?>" placeholder="e.g. PKR" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Late Return Charging Mode</label>
                    <div class="d-flex gap-4 mt-2">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="late_fee_type" id="late_type_hour" value="per_hour" <?= ($late_fee_type === 'per_hour') ? 'checked' : '' ?>>
                            <label class="form-check-label text-white cursor-pointer" for="late_type_hour">
                                Hourly Rate
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="late_fee_type" id="late_type_day" value="per_day" <?= ($late_fee_type === 'per_day') ? 'checked' : '' ?>>
                            <label class="form-check-label text-white cursor-pointer" for="late_type_day">
                                Daily Rate (Rounded Day)
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="setting_amount" class="form-label">Late Fee Rate (per hour/day)</label>
                    <input type="number" class="form-control-rcms" id="setting_amount" name="late_fee_amount" value="<?= htmlspecialchars($late_fee_amount) ?>" min="0" required>
                </div>

                <div class="mb-3">
                    <label for="setting_grace" class="form-label">Grace Period Buffer Time (Minutes)</label>
                    <input type="number" class="form-control-rcms" id="setting_grace" name="late_grace_minutes" value="<?= htmlspecialchars($late_grace_minutes) ?>" min="0" required>
                    <small class="text-muted mt-1 d-block">No fees will accrue if returned within this many minutes of expected time.</small>
                </div>

                <div class="mb-4">
                    <label class="form-label">Require Advance Payment by Default?</label>
                    <div class="d-flex gap-4 mt-2">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="advance_required" id="adv_yes" value="yes" <?= ($advance_required === 'yes') ? 'checked' : '' ?>>
                            <label class="form-check-label text-white cursor-pointer" for="adv_yes">
                                Yes, mandatory
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="advance_required" id="adv_no" value="no" <?= ($advance_required === 'no') ? 'checked' : '' ?>>
                            <label class="form-check-label text-white cursor-pointer" for="adv_no">
                                No, optional
                            </label>
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn-rcms px-4 py-2.5" style="color: #0d1117;">
                        <i class="fa-solid fa-floppy-disk"></i> Save Settings
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>
