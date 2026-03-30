<?php $pageName = 'Lecturer Dashboard'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1><i class="bi bi-speedometer2 me-2"></i>Lecturer Dashboard</h1>
        <p class="text-muted mb-0">Welcome back, <?= clean($lecturer['title'] . ' ' . currentUser()['first_name'] . ' ' . currentUser()['last_name']) ?></p>
    </div>
    <span class="badge bg-primary-subtle text-primary px-3 py-2"><i class="bi bi-calendar me-1"></i><?= date('l, M d, Y') ?></span>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card stat-primary p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-book-fill"></i></div>
                <div><div class="stat-value"><?= $stats['total_courses'] ?></div><div class="stat-label">My Courses</div></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card stat-success p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-calendar-day"></i></div>
                <div><div class="stat-value"><?= $stats['today_classes'] ?></div><div class="stat-label">Today's Classes</div></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card stat-warning p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-clipboard-check"></i></div>
                <div><div class="stat-value"><?= $stats['active_sessions'] ?></div><div class="stat-label">Active Sessions</div></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card stat-info p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-bar-chart"></i></div>
                <div><div class="stat-value"><?= $stats['total_sessions'] ?></div><div class="stat-label">Total Sessions</div></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Today's Classes -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Today's Classes</h6>
                <a href="<?= BASE_URL ?>/index.php?page=attendance" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Start Attendance</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($todayClasses)): ?>
                    <div class="empty-state py-4"><i class="bi bi-calendar-x d-block"></i><p>No classes scheduled today</p></div>
                <?php else: foreach ($todayClasses as $cls): ?>
                    <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                        <div class="notif-icon bg-primary-subtle text-primary"><i class="bi bi-clock"></i></div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold"><?= clean($cls['course_code'] . ' - ' . $cls['course_name']) ?></div>
                            <div class="text-muted small">
                                <i class="bi bi-clock me-1"></i><?= date('H:i', strtotime($cls['start_time'])) ?> - <?= date('H:i', strtotime($cls['end_time'])) ?>
                                <span class="ms-2"><i class="bi bi-geo-alt me-1"></i><?= clean($cls['room'] ?? 'TBA') ?></span>
                            </div>
                        </div>
                        <a href="<?= BASE_URL ?>/index.php?page=attendance&action=start&course_id=<?= $cls['course_id'] ?>&timetable_id=<?= $cls['id'] ?>" class="btn btn-sm btn-success">
                            <i class="bi bi-play-fill"></i> Start
                        </a>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>

    <!-- Attendance Trend -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-graph-up me-2"></i>My Attendance Trend</h6></div>
            <div class="card-body"><div class="chart-container"><canvas id="lecTrendChart"></canvas></div></div>
        </div>
    </div>
</div>

<!-- Recent Sessions -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>Recent Sessions</h6>
        <a href="<?= BASE_URL ?>/index.php?page=attendance" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Course</th><th>Date</th><th>Present</th><th>Absent</th><th>Late</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                <?php if (empty($recentSessions)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">No sessions recorded yet</td></tr>
                <?php else: foreach ($recentSessions as $s): ?>
                    <tr>
                        <td><strong><?= clean($s['course_code']) ?></strong></td>
                        <td><?= date('M d, Y', strtotime($s['session_date'])) ?></td>
                        <td><span class="badge badge-present badge-status"><?= $s['total_present'] ?></span></td>
                        <td><span class="badge badge-absent badge-status"><?= $s['total_absent'] ?></span></td>
                        <td><span class="badge badge-late badge-status"><?= $s['total_late'] ?></span></td>
                        <td><span class="badge badge-<?= $s['status'] ?> badge-status"><?= ucfirst($s['status']) ?></span></td>
                        <td>
                            <?php if ($s['status'] === 'open'): ?>
                                <a href="<?= BASE_URL ?>/index.php?page=mark-attendance&session_id=<?= $s['id'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                            <?php else: ?>
                                <a href="<?= BASE_URL ?>/index.php?page=mark-attendance&session_id=<?= $s['id'] ?>&view=1" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$extraJS = '<script>
document.addEventListener("DOMContentLoaded", function() {
    const trendData = ' . json_encode($attendanceTrend) . ';
    if (trendData.length > 0) {
        createAttendanceChart("lecTrendChart",
            trendData.map(d => d.date),
            [
                { label: "Present", data: trendData.map(d => d.present_count), backgroundColor: "rgba(16, 185, 129, 0.8)", borderRadius: 6 },
                { label: "Absent", data: trendData.map(d => d.absent_count), backgroundColor: "rgba(239, 68, 68, 0.8)", borderRadius: 6 },
                { label: "Late", data: trendData.map(d => d.late_count), backgroundColor: "rgba(245, 158, 11, 0.8)", borderRadius: 6 }
            ], "bar"
        );
    }
});
</script>';
include __DIR__ . '/../layouts/footer.php';
?>
