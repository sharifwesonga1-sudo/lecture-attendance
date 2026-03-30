<?php $pageName = 'My Attendance'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header"><h1><i class="bi bi-clipboard-data me-2"></i>My Attendance</h1></div>

<!-- Course Attendance Summary -->
<div class="row g-3 mb-4">
    <?php foreach ($enrollments as $e): $pct = $courseAttendance[$e['course_id']] ?? 0; ?>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-primary-subtle text-primary"><?= clean($e['course_code']) ?></span>
                        <span class="fw-bold text-<?= $pct >= 75 ? 'success' : ($pct >= 50 ? 'warning' : 'danger') ?>"><?= $pct ?>%</span>
                    </div>
                    <h6 class="fw-semibold mb-2"><?= clean($e['course_name']) ?></h6>
                    <div class="attendance-progress mb-2">
                        <div class="progress-bar bg-<?= $pct >= 75 ? 'success' : ($pct >= 50 ? 'warning' : 'danger') ?>" style="width: <?= $pct ?>%"></div>
                    </div>
                    <a href="<?= BASE_URL ?>/index.php?page=my-attendance&course_id=<?= $e['course_id'] ?>" class="btn btn-sm btn-outline-primary w-100 mt-2"><i class="bi bi-eye me-1"></i>View Details</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Detailed Records -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-list-check me-2"></i>Attendance Records
            <?php if (isset($_GET['course_id'])): ?>
                <a href="<?= BASE_URL ?>/index.php?page=my-attendance" class="btn btn-sm btn-outline-secondary ms-2"><i class="bi bi-x"></i> Clear filter</a>
            <?php endif; ?>
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover data-table mb-0">
                <thead><tr><th>Date</th><th>Course</th><th>Status</th><th>Check-in</th><th>Method</th></tr></thead>
                <tbody>
                <?php if (empty($records)): ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">No attendance records found</td></tr>
                <?php else: foreach ($records as $r): ?>
                    <tr>
                        <td><?= date('M d, Y', strtotime($r['session_date'])) ?></td>
                        <td><strong><?= clean($r['course_code']) ?></strong></td>
                        <td><span class="badge badge-<?= $r['status'] ?> badge-status"><?= ucfirst($r['status']) ?></span></td>
                        <td><?= $r['check_in_time'] ? date('H:i:s', strtotime($r['check_in_time'])) : '-' ?></td>
                        <td><span class="badge bg-secondary-subtle text-secondary"><?= ucfirst($r['method']) ?></span></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
