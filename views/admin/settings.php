<?php $pageName = 'Settings'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header"><h1><i class="bi bi-gear me-2"></i>System Settings</h1><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php?page=dashboard">Dashboard</a></li><li class="breadcrumb-item active">Settings</li></ol></nav></div>

<form method="POST" action="<?= BASE_URL ?>/index.php?page=settings">
    <?= csrfField() ?>
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header"><h6 class="mb-0"><i class="bi bi-sliders me-2"></i>General Settings</h6></div>
                <div class="card-body">
                    <div class="mb-3"><label class="form-label">System Name</label><input type="text" class="form-control" name="site_name" value="<?= clean($settings['site_name'] ?? '') ?>"></div>
                    <div class="mb-3"><label class="form-label">Academic Year</label><input type="text" class="form-control" name="academic_year" value="<?= clean($settings['academic_year'] ?? '') ?>"></div>
                    <div class="mb-3"><label class="form-label">Current Semester</label><select class="form-select" name="current_semester"><option value="1" <?= ($settings['current_semester'] ?? '') === '1' ? 'selected' : '' ?>>Semester 1</option><option value="2" <?= ($settings['current_semester'] ?? '') === '2' ? 'selected' : '' ?>>Semester 2</option></select></div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header"><h6 class="mb-0"><i class="bi bi-shield-check me-2"></i>Security Settings</h6></div>
                <div class="card-body">
                    <div class="mb-3"><label class="form-label">Max Login Attempts</label><input type="number" class="form-control" name="max_login_attempts" value="<?= clean($settings['max_login_attempts'] ?? '5') ?>" min="3" max="10"></div>
                    <div class="mb-3"><label class="form-label">Lockout Duration (minutes)</label><input type="number" class="form-control" name="lockout_duration_minutes" value="<?= clean($settings['lockout_duration_minutes'] ?? '30') ?>" min="5"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header"><h6 class="mb-0"><i class="bi bi-clipboard-check me-2"></i>Attendance Settings</h6></div>
                <div class="card-body">
                    <div class="mb-3"><label class="form-label">Late Threshold (minutes)</label><input type="number" class="form-control" name="late_threshold_minutes" value="<?= clean($settings['late_threshold_minutes'] ?? '15') ?>" min="5"></div>
                    <div class="mb-3"><label class="form-label">Low Attendance Threshold (%)</label><input type="number" class="form-control" name="low_attendance_threshold" value="<?= clean($settings['low_attendance_threshold'] ?? '75') ?>" min="0" max="100"></div>
                    <div class="mb-3"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="attendance_auto_close" value="1" <?= ($settings['attendance_auto_close'] ?? '1') === '1' ? 'checked' : '' ?> id="autoClose"><label class="form-check-label" for="autoClose">Auto-close attendance after class ends</label></div></div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header"><h6 class="mb-0"><i class="bi bi-envelope me-2"></i>Email Settings (SMTP)</h6></div>
                <div class="card-body">
                    <div class="mb-3"><label class="form-label">SMTP Host</label><input type="text" class="form-control" name="smtp_host" value="<?= clean($settings['smtp_host'] ?? '') ?>" placeholder="smtp.gmail.com"></div>
                    <div class="mb-3"><label class="form-label">SMTP Port</label><input type="text" class="form-control" name="smtp_port" value="<?= clean($settings['smtp_port'] ?? '587') ?>"></div>
                    <div class="mb-3"><label class="form-label">SMTP Username</label><input type="text" class="form-control" name="smtp_user" value="<?= clean($settings['smtp_user'] ?? '') ?>"></div>
                    <div class="mb-3"><label class="form-label">SMTP Password</label><input type="password" class="form-control" name="smtp_pass" value="<?= clean($settings['smtp_pass'] ?? '') ?>"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-4"><button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-check-lg me-2"></i>Save Settings</button></div>
</form>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
