<?php $pageName = 'Admin Dashboard'; include __DIR__ . '/../layouts/header.php'; ?>

<!-- Page Header -->
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1><i class="bi bi-speedometer2 me-2"></i>Admin Dashboard</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0"><li class="breadcrumb-item active">Dashboard</li></ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <span class="badge bg-primary-subtle text-primary px-3 py-2"><i class="bi bi-calendar me-1"></i><?= date('l, M d, Y') ?></span>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card stat-primary p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="stat-value"><?= $stats['total_students'] ?></div>
                    <div class="stat-label">Students</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card stat-success p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-person-workspace"></i></div>
                <div>
                    <div class="stat-value"><?= $stats['total_lecturers'] ?></div>
                    <div class="stat-label">Lecturers</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card stat-warning p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-book-fill"></i></div>
                <div>
                    <div class="stat-value"><?= $stats['total_courses'] ?></div>
                    <div class="stat-label">Courses</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card stat-info p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-building"></i></div>
                <div>
                    <div class="stat-value"><?= $stats['total_departments'] ?></div>
                    <div class="stat-label">Departments</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card stat-accent p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-clipboard-check-fill"></i></div>
                <div>
                    <div class="stat-value"><?= $stats['active_sessions'] ?></div>
                    <div class="stat-label">Active Sessions</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card stat-card stat-danger p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-bar-chart-fill"></i></div>
                <div>
                    <div class="stat-value"><?= $stats['total_sessions'] ?></div>
                    <div class="stat-label">Total Sessions</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-graph-up me-2"></i>Attendance Trend (Last 7 Days)</h6>
            </div>
            <div class="card-body">
                <div class="chart-container"><canvas id="attendanceTrendChart"></canvas></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Students by Department</h6></div>
            <div class="card-body">
                <div class="chart-container"><canvas id="deptChart"></canvas></div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Sessions & Logs -->
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>Recent Attendance Sessions</h6>
                <a href="<?= BASE_URL ?>/index.php?page=reports" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Course</th><th>Lecturer</th><th>Date</th><th>Present</th><th>Absent</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php if (empty($recentSessions)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">No sessions yet</td></tr>
                        <?php else: foreach ($recentSessions as $s): ?>
                            <tr>
                                <td><strong><?= clean($s['course_code']) ?></strong><br><small class="text-muted"><?= clean($s['course_name']) ?></small></td>
                                <td><?= clean($s['first_name'] . ' ' . $s['last_name']) ?></td>
                                <td><?= date('M d, Y', strtotime($s['session_date'])) ?><br><small class="text-muted"><?= date('H:i', strtotime($s['start_time'])) ?></small></td>
                                <td><span class="badge badge-present badge-status"><?= $s['total_present'] ?></span></td>
                                <td><span class="badge badge-absent badge-status"><?= $s['total_absent'] ?></span></td>
                                <td><span class="badge badge-<?= $s['status'] ?> badge-status"><?= ucfirst($s['status']) ?></span></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-shield-check me-2"></i>Recent Activity</h6>
                <a href="<?= BASE_URL ?>/index.php?page=audit-logs" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentLogs)): ?>
                    <div class="text-center text-muted py-4">No activity yet</div>
                <?php else: foreach ($recentLogs as $log): ?>
                    <div class="d-flex align-items-start gap-3 p-3 border-bottom">
                        <div class="notif-icon bg-primary-subtle text-primary"><i class="bi bi-activity"></i></div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold small"><?= clean($log['action']) ?></div>
                            <div class="text-muted x-small"><?= clean(($log['first_name'] ?? 'System') . ' ' . ($log['last_name'] ?? '')) ?></div>
                            <div class="text-muted x-small"><i class="bi bi-clock"></i> <?= date('M d, H:i', strtotime($log['created_at'])) ?></div>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$extraJS = '<script>
document.addEventListener("DOMContentLoaded", function() {
    // Attendance Trend Chart
    const trendData = ' . json_encode($attendanceTrend) . ';
    if (trendData.length > 0) {
        createAttendanceChart("attendanceTrendChart",
            trendData.map(d => d.date),
            [
                { label: "Present", data: trendData.map(d => d.present_count), backgroundColor: "rgba(16, 185, 129, 0.8)", borderRadius: 6 },
                { label: "Absent", data: trendData.map(d => d.absent_count), backgroundColor: "rgba(239, 68, 68, 0.8)", borderRadius: 6 },
                { label: "Late", data: trendData.map(d => d.late_count), backgroundColor: "rgba(245, 158, 11, 0.8)", borderRadius: 6 }
            ], "bar"
        );
    }

    // Department Distribution Chart
    const deptData = ' . json_encode($deptDistribution) . ';
    if (deptData.length > 0) {
        createAttendanceChart("deptChart",
            deptData.map(d => d.name),
            [{
                data: deptData.map(d => d.student_count),
                backgroundColor: ["#4f46e5","#0ea5e9","#10b981","#f59e0b","#ef4444","#8b5cf6"],
                borderWidth: 0
            }], "doughnut"
        );
    }
});
</script>';

include __DIR__ . '/../layouts/footer.php';
?>
