<?php $pageName = 'My Courses'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header"><h1><i class="bi bi-book me-2"></i>My Courses</h1></div>

<div class="row g-3">
    <?php if (empty($courseData)): ?>
        <div class="col-12"><div class="card"><div class="card-body empty-state"><i class="bi bi-book d-block"></i><p>No courses assigned yet.</p></div></div></div>
    <?php else: foreach ($courseData as $c): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-primary-subtle text-primary px-3 py-2"><?= clean($c['course_code']) ?></span>
                        <span class="badge bg-success-subtle text-success"><?= $c['enrolled_count'] ?> students</span>
                    </div>
                    <h6 class="fw-bold mb-1"><?= clean($c['course_name']) ?></h6>
                    <p class="text-muted small mb-3"><?= clean($c['department_name']) ?> | <?= $c['credit_units'] ?> credits</p>
                    <div class="d-flex gap-2">
                        <a href="<?= BASE_URL ?>/index.php?page=attendance&action=start&course_id=<?= $c['course_id'] ?>" class="btn btn-sm btn-success flex-grow-1"><i class="bi bi-play-fill me-1"></i>Start Attendance</a>
                        <a href="<?= BASE_URL ?>/index.php?page=lecturer-reports&course_id=<?= $c['course_id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-graph-up"></i></a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; endif; ?>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
