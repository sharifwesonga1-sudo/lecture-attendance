<?php $pageName = ($viewOnly ? 'View' : 'Mark') . ' Attendance'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1><i class="bi bi-<?= $viewOnly ? 'eye' : 'pencil-square' ?> me-2"></i><?= $viewOnly ? 'View' : 'Mark' ?> Attendance</h1>
        <p class="text-muted mb-0"><?= clean($course['code'] . ' - ' . $course['name']) ?> | <?= date('M d, Y', strtotime($session['session_date'])) ?></p>
    </div>
    <div class="d-flex gap-2">
        <?php if ($session['status'] === 'open'): ?>
            <div class="badge bg-success-subtle text-success p-2">
                <i class="bi bi-broadcast me-1"></i>Session Active
                <?php if ($session['pin_code']): ?> | PIN: <strong><?= $session['pin_code'] ?></strong><?php endif; ?>
            </div>
            <a href="<?= BASE_URL ?>/index.php?page=attendance&action=close&session_id=<?= $session['id'] ?>" class="btn btn-outline-danger" onclick="return confirm('Close this session?')">
                <i class="bi bi-lock me-1"></i>Close Session
            </a>
        <?php else: ?>
            <span class="badge bg-secondary-subtle text-secondary p-2"><i class="bi bi-lock me-1"></i>Session Closed</span>
        <?php endif; ?>
    </div>
</div>

<!-- Session Info Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6"><div class="card stat-card stat-success p-3"><div class="d-flex align-items-center gap-3"><div class="stat-icon"><i class="bi bi-check-circle"></i></div><div><div class="stat-value"><?= $session['total_present'] ?></div><div class="stat-label">Present</div></div></div></div></div>
    <div class="col-md-3 col-6"><div class="card stat-card stat-danger p-3"><div class="d-flex align-items-center gap-3"><div class="stat-icon"><i class="bi bi-x-circle"></i></div><div><div class="stat-value"><?= $session['total_absent'] ?></div><div class="stat-label">Absent</div></div></div></div></div>
    <div class="col-md-3 col-6"><div class="card stat-card stat-warning p-3"><div class="d-flex align-items-center gap-3"><div class="stat-icon"><i class="bi bi-clock"></i></div><div><div class="stat-value"><?= $session['total_late'] ?></div><div class="stat-label">Late</div></div></div></div></div>
    <div class="col-md-3 col-6"><div class="card stat-card stat-info p-3"><div class="d-flex align-items-center gap-3"><div class="stat-icon"><i class="bi bi-shield-check"></i></div><div><div class="stat-value"><?= $session['total_excused'] ?></div><div class="stat-label">Excused</div></div></div></div></div>
</div>

<?php if ($session['method'] !== 'manual' && $session['status'] === 'open'): ?>
<!-- QR Code Display for scan -->
<div class="card mb-4">
    <div class="card-header"><h6 class="mb-0"><i class="bi bi-qr-code me-2"></i>QR Code & PIN for Student Check-in</h6></div>
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-6 text-center">
                <div class="qr-container" id="sessionQR"></div>
                <p class="text-muted small mt-2">Students can scan this QR code to check in</p>
            </div>
            <div class="col-md-6 text-center">
                <div class="display-3 fw-bold text-primary mb-2"><?= $session['pin_code'] ?></div>
                <p class="text-muted">Session PIN Code</p>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Attendance List -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-people me-2"></i>Student List (<?= count($records) ?> students)</h6>
        <?php if (!$viewOnly && $session['status'] === 'open'): ?>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-outline-success" onclick="markAllAs('present')"><i class="bi bi-check-all"></i> All Present</button>
                <button class="btn btn-sm btn-outline-danger" onclick="markAllAs('absent')"><i class="bi bi-x-lg"></i> All Absent</button>
            </div>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <form method="POST" action="<?= BASE_URL ?>/index.php?page=mark-attendance&session_id=<?= $session['id'] ?>" id="attendanceForm">
            <?= csrfField() ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>#</th><th>Student ID</th><th>Name</th><th>Status</th><th>Check-in Time</th><th>Method</th></tr></thead>
                    <tbody>
                    <?php $i = 1; foreach ($records as $r): ?>
                        <tr data-student-id="<?= $r['student_id'] ?>">
                            <td><?= $i++ ?></td>
                            <td><span class="badge bg-primary-subtle text-primary"><?= clean($r['reg_no']) ?></span></td>
                            <td class="fw-semibold"><?= clean($r['first_name'] . ' ' . $r['last_name']) ?></td>
                            <td>
                                <?php if (!$viewOnly && $session['status'] === 'open'): ?>
                                    <div class="d-flex gap-2">
                                        <?php foreach (['present' => 'P', 'absent' => 'A', 'late' => 'L', 'excused' => 'E'] as $st => $label): ?>
                                            <button type="button" class="attendance-status-btn <?= $r['status'] === $st ? "active-{$st}" : '' ?>"
                                                data-status="<?= $st ?>" title="<?= ucfirst($st) ?>"
                                                onclick="setStatus(this, <?= $r['id'] ?>, '<?= $st ?>')"><?= $label ?></button>
                                        <?php endforeach; ?>
                                        <input type="hidden" name="status[<?= $r['id'] ?>]" value="<?= $r['status'] ?>" id="status_<?= $r['id'] ?>">
                                    </div>
                                <?php else: ?>
                                    <span class="badge badge-<?= $r['status'] ?> badge-status"><?= ucfirst($r['status']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= $r['check_in_time'] ? date('H:i:s', strtotime($r['check_in_time'])) : '-' ?></td>
                            <td><span class="badge bg-secondary-subtle text-secondary"><?= ucfirst($r['method']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if (!$viewOnly && $session['status'] === 'open'): ?>
                <div class="p-3 border-top">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-check-lg me-2"></i>Save Attendance</button>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php
$extraJS = '<script>
function setStatus(btn, recordId, status) {
    // Update hidden input
    document.getElementById("status_" + recordId).value = status;
    // Update button styles
    btn.closest("td").querySelectorAll(".attendance-status-btn").forEach(b => {
        b.classList.remove("active-present","active-absent","active-late","active-excused");
    });
    btn.classList.add("active-" + status);
}

function markAllAs(status) {
    document.querySelectorAll("input[name^=\'status[\']").forEach(input => { input.value = status; });
    document.querySelectorAll(".attendance-status-btn").forEach(btn => {
        btn.classList.remove("active-present","active-absent","active-late","active-excused");
        if (btn.dataset.status === status) btn.classList.add("active-" + status);
    });
}

// Generate QR code
' . ($session['qr_token'] && $session['status'] === 'open' ? 'generateQRCode("' . BASE_URL . '/index.php?page=checkin&session_id=' . $session['id'] . '&qr=' . $session['qr_token'] . '", "sessionQR", 6);' : '') . '
</script>';
include __DIR__ . '/../layouts/footer.php';
?>
