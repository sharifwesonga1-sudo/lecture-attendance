<?php $pageName = 'My Reports'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div><h1><i class="bi bi-file-earmark-bar-graph me-2"></i>My Reports</h1></div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-success" onclick="exportToCSV('myReportTable','my_attendance_report')"><i class="bi bi-file-earmark-excel me-1"></i>Export CSV</button>
        <button class="btn btn-outline-secondary" onclick="printPage()"><i class="bi bi-printer me-1"></i>Print</button>
    </div>
</div>

<!-- Chart -->
<div class="card mb-4">
    <div class="card-header"><h6 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Attendance Overview</h6></div>
    <div class="card-body"><div class="chart-container"><canvas id="myReportChart"></canvas></div></div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="myReportTable">
                <thead><tr><th>Course Code</th><th>Course Name</th><th>Total Sessions</th><th>Present</th><th>Late</th><th>Absent</th><th>Excused</th><th>Attendance %</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($reportData as $r): ?>
                    <tr>
                        <td><span class="badge bg-primary-subtle text-primary"><?= clean($r['course_code']) ?></span></td>
                        <td class="fw-semibold"><?= clean($r['course_name']) ?></td>
                        <td><?= $r['total_sessions'] ?></td>
                        <td><span class="badge badge-present badge-status"><?= $r['present'] ?></span></td>
                        <td><span class="badge badge-late badge-status"><?= $r['late'] ?></span></td>
                        <td><span class="badge badge-absent badge-status"><?= $r['absent'] ?></span></td>
                        <td><span class="badge badge-excused badge-status"><?= $r['excused'] ?></span></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="attendance-progress flex-grow-1" style="width: 60px;">
                                    <div class="progress-bar bg-<?= $r['percentage'] >= 75 ? 'success' : ($r['percentage'] >= 50 ? 'warning' : 'danger') ?>" style="width: <?= $r['percentage'] ?>%"></div>
                                </div>
                                <strong class="small"><?= $r['percentage'] ?>%</strong>
                            </div>
                        </td>
                        <td><span class="badge badge-<?= $r['percentage'] >= 75 ? 'present' : ($r['percentage'] >= 50 ? 'late' : 'absent') ?> badge-status"><?= $r['percentage'] >= 75 ? 'Good' : ($r['percentage'] >= 50 ? 'Warning' : 'Critical') ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$extraJS = '<script>
document.addEventListener("DOMContentLoaded", function() {
    const data = ' . json_encode($reportData) . ';
    if (data.length > 0) {
        createAttendanceChart("myReportChart",
            data.map(d => d.course_code),
            [
                { label: "Present", data: data.map(d => d.present), backgroundColor: "rgba(16,185,129,0.8)", borderRadius: 6 },
                { label: "Late", data: data.map(d => d.late), backgroundColor: "rgba(245,158,11,0.8)", borderRadius: 6 },
                { label: "Absent", data: data.map(d => d.absent), backgroundColor: "rgba(239,68,68,0.8)", borderRadius: 6 },
                { label: "Excused", data: data.map(d => d.excused), backgroundColor: "rgba(6,182,212,0.8)", borderRadius: 6 }
            ], "bar"
        );
    }
});
</script>';
include __DIR__ . '/../layouts/footer.php';
?>
