<?php $pageName = 'My Timetable'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header"><h1><i class="bi bi-calendar-week me-2"></i>My Timetable</h1></div>

<div class="card">
    <div class="card-body">
        <?php
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $byDay = [];
        foreach ($timetable as $t) { $byDay[$t['day_of_week']][] = $t; }
        ?>
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr><th style="width: 120px;">Day</th><th>Classes</th></tr>
                </thead>
                <tbody>
                <?php foreach ($days as $day): ?>
                    <tr>
                        <td class="fw-bold align-top <?= $day === date('l') ? 'bg-primary-subtle' : '' ?>">
                            <?= $day ?>
                            <?php if ($day === date('l')): ?><br><span class="badge bg-primary">Today</span><?php endif; ?>
                        </td>
                        <td>
                            <?php if (isset($byDay[$day])): ?>
                                <?php foreach ($byDay[$day] as $cls): ?>
                                    <div class="timetable-cell class-block mb-2">
                                        <div class="fw-semibold"><?= clean($cls['course_code']) ?> - <?= clean($cls['course_name']) ?></div>
                                        <div class="text-muted x-small">
                                            <i class="bi bi-clock me-1"></i><?= date('H:i', strtotime($cls['start_time'])) ?> - <?= date('H:i', strtotime($cls['end_time'])) ?>
                                            <span class="ms-2"><i class="bi bi-geo-alt me-1"></i><?= clean($cls['room'] ?? 'TBA') ?></span>
                                            <span class="ms-2"><i class="bi bi-person me-1"></i><?= clean(($cls['lec_title'] ?? '') . ' ' . $cls['lec_fname'] . ' ' . $cls['lec_lname']) ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="text-muted small">No classes</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
