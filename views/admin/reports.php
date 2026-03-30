<?php $pageName = 'Reports'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header"><h1><i class="bi bi-graph-up me-2"></i>Reports & Analytics</h1></div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="row g-3 align-items-end">
            <input type="hidden" name="page" value="reports">
            <div class="col-md-4"><label class="form-label">Course</label>
                <select class="form-select" name="course_id">
                    <option value="">-- All Courses --</option>
                    <?php foreach ($courses as $c): ?><option value="<?= $c['id'] ?>" <?= ($courseId ?? '') == $c['id'] ? 'selected' : '' ?>><?= clean($c['code'] . ' - ' . $c['name']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3"><label class="form-label">From</label><input type="date" class="form-control" name="date_from" value="<?= $dateFrom ?>"></div>
            <div class="col-md-3"><label class="form-label">To</label><input type="date" class="form-control" name="date_to" value="<?= $dateTo ?>"></div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Generate</button></div>
        </form>
    </div>
</div>

<?php if ($courseId && $courseInfo): ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= clean($courseInfo['code'] . ' - ' . $courseInfo['name']) ?></h5>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/index.php?page=export-report&course_id=<?= $courseId ?>&format=csv" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel me-1"></i>Export CSV</a>
        <button class="btn btn-outline-secondary" onclick="printPage()"><i class="bi bi-printer me-1"></i>Print</button>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover data-table mb-0">
                <thead><tr><th>#</th><th>Student ID</th><th>Name</th><th>Total</th><th>Present</th><th>Late</th><th>Absent</th><th>Excused</th><th>%</th><th>Status</th></tr></thead>
                <tbody>
                <?php $i = 1; foreach ($reportData as $r): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><span class="badge bg-primary-subtle text-primary"><?= clean($r['reg_no']) ?></span></td>
                        <td class="fw-semibold"><?= clean($r['first_name'] . ' ' . $r['last_name']) ?></td>
                        <td><?= $r['total_sessions'] ?? 0 ?></td>
                        <td><span class="badge badge-present badge-status"><?= $r['present_count'] ?? 0 ?></span></td>
                        <td><span class="badge badge-late badge-status"><?= $r['late_count'] ?? 0 ?></span></td>
                        <td><span class="badge badge-absent badge-status"><?= $r['absent_count'] ?? 0 ?></span></td>
                        <td><span class="badge badge-excused badge-status"><?= $r['excused_count'] ?? 0 ?></span></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="attendance-progress" style="width: 60px;">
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
