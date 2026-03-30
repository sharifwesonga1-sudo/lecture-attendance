<?php $pageName = 'Attendance Sessions'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div><h1><i class="bi bi-clipboard-check me-2"></i>Attendance Sessions</h1></div>
    <?php if (currentRole() === 'lecturer'): ?>
        <a href="<?= BASE_URL ?>/index.php?page=attendance&action=start" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Start New Session</a>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover data-table">
            <thead><tr><th>Date</th><th>Course</th><th>Time</th><th>Method</th><th>Present</th><th>Absent</th><th>Late</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($sessions as $s): ?>
                <tr>
                    <td><?= date('M d, Y', strtotime($s['session_date'])) ?></td>
                    <td><strong><?= clean($s['course_code']) ?></strong><br><small class="text-muted"><?= clean($s['course_name']) ?></small></td>
                    <td><?= date('H:i', strtotime($s['start_time'])) ?><?= $s['end_time'] ? ' - ' . date('H:i', strtotime($s['end_time'])) : '' ?></td>
                    <td><span class="badge bg-primary-subtle text-primary"><?= ucfirst($s['method']) ?></span></td>
                    <td><span class="badge badge-present badge-status"><?= $s['total_present'] ?></span></td>
                    <td><span class="badge badge-absent badge-status"><?= $s['total_absent'] ?></span></td>
                    <td><span class="badge badge-late badge-status"><?= $s['total_late'] ?></span></td>
                    <td><span class="badge badge-<?= $s['status'] ?> badge-status"><?= ucfirst($s['status']) ?></span></td>
                    <td>
                        <?php if ($s['status'] === 'open'): ?>
                            <a href="<?= BASE_URL ?>/index.php?page=mark-attendance&session_id=<?= $s['id'] ?>" class="btn btn-sm btn-primary" title="Mark"><i class="bi bi-pencil"></i></a>
                            <a href="<?= BASE_URL ?>/index.php?page=attendance&action=close&session_id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Close this session?')" title="Close"><i class="bi bi-lock"></i></a>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>/index.php?page=mark-attendance&session_id=<?= $s['id'] ?>&view=1" class="btn btn-sm btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
