<?php $pageName = 'Reports'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header"><h1><i class="bi bi-graph-up me-2"></i>Attendance Reports</h1></div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="row g-3 align-items-end">
            <input type="hidden" name="page" value="lecturer-reports">
            <div class="col-md-6"><label class="form-label">Select Course</label>
                <select class="form-select" name="course_id" onchange="this.form.submit()">
                    <option value="">-- Select Course --</option>
                    <?php foreach ($courses as $c): ?>
                        <option value="<?= $c['course_id'] ?>" <?= ($courseId ?? '') == $c['course_id'] ? 'selected' : '' ?>><?= clean($c['course_code'] . ' - ' . $c['course_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3"><button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Generate</button></div>
            <?php if ($courseId): ?>
                <div class="col-md-3">
                    <button type="button" class="btn btn-outline-success w-100" onclick="exportToCSV('reportTable','attendance_report')"><i class="bi bi-file-earmark-excel me-1"></i>Export CSV</button>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php if ($courseId && $courseInfo): ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><?= clean($courseInfo['code'] . ' - ' . $courseInfo['name']) ?></h6>
        <button class="btn btn-sm btn-outline-secondary" onclick="printPage()"><i class="bi bi-printer me-1"></i>Print</button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="reportTable">
                <thead><tr><th>#</th><th>Student ID</th><th>Name</th><th>Sessions</th><th>Attended</th><th>Absent</th><th>Percentage</th><th>Status</th></tr></thead>
                <tbody>
                <?php $i = 1; foreach ($records as $r): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><span class="badge bg-primary-subtle text-primary"><?= clean($r['reg_no']) ?></span></td>
                        <td class="fw-semibold"><?= clean($r['first_name'] . ' ' . $r['last_name']) ?></td>
                        <td><?= $r['total_sessions'] ?? 0 ?></td>
                        <td><span class="badge badge-present badge-status"><?= $r['attended'] ?? 0 ?></span></td>
                        <td><span class="badge badge-absent badge-status"><?= $r['absent_count'] ?? 0 ?></span></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="attendance-progress flex-grow-1" style="width: 80px;">
                                    <div class="progress-bar bg-<?= ($r['percentage'] ?? 0) >= 75 ? 'success' : 'danger' ?>" style="width: <?= $r['percentage'] ?? 0 ?>%"></div>
                                </div>
                                <strong class="small"><?= $r['percentage'] ?? 0 ?>%</strong>
                            </div>
                        </td>
                        <td>
                            <?php $pct = $r['percentage'] ?? 0; ?>
                            <span class="badge badge-<?= $pct >= 75 ? 'present' : ($pct >= 50 ? 'late' : 'absent') ?> badge-status"><?= $pct >= 75 ? 'Good' : ($pct >= 50 ? 'Warning' : 'Critical') ?></span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
