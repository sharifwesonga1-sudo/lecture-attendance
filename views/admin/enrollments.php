<?php $pageName = 'Enrollments'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div><h1><i class="bi bi-person-plus me-2"></i>Enrollments</h1><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php?page=dashboard">Dashboard</a></li><li class="breadcrumb-item active">Enrollments</li></ol></nav></div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#enrollModal"><i class="bi bi-plus-lg me-1"></i>Enroll Student</button>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover data-table">
            <thead><tr><th>#</th><th>Student</th><th>Course</th><th>Academic Year</th><th>Semester</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php $i=1; foreach ($enrollments as $e): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><span class="badge bg-primary-subtle text-primary me-1"><?= clean($e['reg_no']) ?></span><?= clean($e['first_name'] . ' ' . $e['last_name']) ?></td>
                    <td><strong><?= clean($e['course_code']) ?></strong> - <?= clean($e['course_name']) ?></td>
                    <td><?= clean($e['academic_year'] ?? '-') ?></td>
                    <td>Sem <?= $e['semester'] ?></td>
                    <td><span class="badge badge-<?= $e['status'] ?> badge-status"><?= ucfirst($e['status']) ?></span></td>
                    <td><a href="<?= BASE_URL ?>/index.php?page=enrollments&action=delete&id=<?= $e['id'] ?>" class="btn btn-sm btn-outline-danger btn-icon" onclick="return confirm('Remove this enrollment?')"><i class="bi bi-trash"></i></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="enrollModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
    <form method="POST" action="<?= BASE_URL ?>/index.php?page=enrollments&action=save">
        <?= csrfField() ?>
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Enroll Student in Course</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-3"><label class="form-label">Student *</label><select class="form-select" name="student_id" required><option value="">Select Student</option><?php foreach ($students as $s): ?><option value="<?= $s['id'] ?>"><?= clean($s['student_id'] . ' - ' . $s['first_name'] . ' ' . $s['last_name']) ?></option><?php endforeach; ?></select></div>
            <div class="mb-3"><label class="form-label">Course *</label><select class="form-select" name="course_id" required><option value="">Select Course</option><?php foreach ($courses as $c): ?><option value="<?= $c['id'] ?>"><?= clean($c['code'] . ' - ' . $c['name']) ?></option><?php endforeach; ?></select></div>
            <div class="mb-3"><label class="form-label">Academic Year</label><input type="text" class="form-control" name="academic_year" value="<?= getSetting('academic_year', '2025/2026') ?>"></div>
            <div class="mb-3"><label class="form-label">Semester</label><select class="form-select" name="semester"><option value="1">Semester 1</option><option value="2">Semester 2</option></select></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Enroll</button></div>
    </form>
</div></div></div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
