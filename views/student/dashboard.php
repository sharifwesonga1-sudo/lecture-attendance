<?php $pageName = 'Student Dashboard'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1><i class="bi bi-speedometer2 me-2"></i>Student Dashboard</h1>
        <p class="text-muted mb-0">Welcome, <?= clean(currentUser()['first_name'] . ' ' . currentUser()['last_name']) ?> (<?= clean($student['student_id']) ?>)</p>
    </div>
    <div class="d-flex gap-2">
        <?php if (!empty($activeSessions)): ?>
            <a href="<?= BASE_URL ?>/index.php?page=checkin" class="btn btn-success"><i class="bi bi-qr-code-scan me-1"></i>Check In Now</a>
        <?php endif; ?>
        <span class="badge bg-primary-subtle text-primary px-3 py-2"><i class="bi bi-calendar me-1"></i><?= date('l, M d, Y') ?></span>
    </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card stat-primary p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-book-fill"></i></div>
                <div><div class="stat-value"><?= $stats['total_courses'] ?></div><div class="stat-label">Enrolled Courses</div></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card stat-<?= $stats['overall_attendance'] >= 75 ? 'success' : 'danger' ?> p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-percent"></i></div>
                <div><div class="stat-value"><?= $stats['overall_attendance'] ?>%</div><div class="stat-label">Overall Attendance</div></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card stat-warning p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-calendar-day"></i></div>
                <div><div class="stat-value"><?= $stats['today_classes'] ?></div><div class="stat-label">Today's Classes</div></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card stat-info p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-clipboard-check"></i></div>
                <div><div class="stat-value"><?= $stats['active_sessions'] ?></div><div class="stat-label">Active Sessions</div></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Attendance per Course -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-clipboard-data me-2"></i>Attendance by Course</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Course</th><th>Attendance %</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                        <?php if (empty($courseAttendance)): ?>
                            <tr><td colspan="4" class="text-center py-4 text-muted">No enrollments found</td></tr>
                        <?php else: foreach ($courseAttendance as $ca): ?>
                            <tr>
                                <td><strong><?= clean($ca['course_code']) ?></strong><br><small class="text-muted"><?= clean($ca['course_name']) ?></small></td>
                                <td style="width: 40%;">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="attendance-progress flex-grow-1">
                                            <div class="progress-bar bg-<?= $ca['percentage'] >= 75 ? 'success' : ($ca['percentage'] >= 50 ? 'warning' : 'danger') ?>"
                                                 role="progressbar" style="width: <?= $ca['percentage'] ?>%"></div>
                                        </div>
                                        <strong class="small"><?= $ca['percentage'] ?>%</strong>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($ca['percentage'] >= 75): ?>
                                        <span class="badge badge-present badge-status">Good</span>
                                    <?php elseif ($ca['percentage'] >= 50): ?>
                                        <span class="badge badge-late badge-status">Warning</span>
                                    <?php else: ?>
                                        <span class="badge badge-absent badge-status">Critical</span>
                                    <?php endif; ?>
                                </td>
                                <td><a href="<?= BASE_URL ?>/index.php?page=my-attendance&course_id=<?= $ca['course_id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Chart -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Attendance Overview</h6></div>
            <div class="card-body"><div class="chart-container"><canvas id="studentAttChart"></canvas></div></div>
        </div>
    </div>
</div>

<!-- Active Sessions for Check-in -->
<?php if (!empty($activeSessions)): ?>
<div class="card mb-4">
    <div class="card-header bg-success-subtle">
        <h6 class="mb-0 text-success"><i class="bi bi-broadcast me-2"></i>Active Attendance Sessions — Check In Now!</h6>
    </div>
    <div class="card-body p-0">
        <?php foreach ($activeSessions as $as): ?>
            <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                <div class="notif-icon bg-success-subtle text-success"><i class="bi bi-broadcast"></i></div>
                <div class="flex-grow-1">
                    <div class="fw-semibold"><?= clean($as['course_code'] . ' - ' . $as['course_name']) ?></div>
                    <div class="text-muted small">Method: <?= ucfirst($as['method']) ?> | Started: <?= date('H:i', strtotime($as['start_time'])) ?></div>
                </div>
                <a href="<?= BASE_URL ?>/index.php?page=checkin&session_id=<?= $as['id'] ?>" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Check In</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<?php
$extraJS = '<script>
document.addEventListener("DOMContentLoaded", function() {
    const courseData = ' . json_encode($courseAttendance) . ';
    if (courseData.length > 0) {
        createAttendanceChart("studentAttChart",
            courseData.map(d => d.course_code),
            [{
                data: courseData.map(d => d.percentage),
                backgroundColor: courseData.map(d => d.percentage >= 75 ? "#10b981" : d.percentage >= 50 ? "#f59e0b" : "#ef4444"),
                borderWidth: 0, borderRadius: 6
            }], "bar"
        );
    }
});
</script>';
include __DIR__ . '/../layouts/footer.php';
?>
