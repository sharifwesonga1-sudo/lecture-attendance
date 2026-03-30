<?php $pageName = 'Course Assignments'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div><h1><i class="bi bi-link-45deg me-2"></i>Course Assignments</h1><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php?page=dashboard">Dashboard</a></li><li class="breadcrumb-item active">Assignments</li></ol></nav></div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assignModal"><i class="bi bi-plus-lg me-1"></i>Assign Course</button>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover data-table">
            <thead><tr><th>#</th><th>Course</th><th>Lecturer</th><th>Staff ID</th><th>Academic Year</th><th>Actions</th></tr></thead>
            <tbody>
            <?php $i=1; foreach ($assignments as $a): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><strong><?= clean($a['course_code']) ?></strong> - <?= clean($a['course_name']) ?></td>
                    <td><?= clean($a['title'] . ' ' . $a['first_name'] . ' ' . $a['last_name']) ?></td>
                    <td><span class="badge bg-success-subtle text-success"><?= clean($a['staff_id']) ?></span></td>
                    <td><?= clean($a['academic_year'] ?? '-') ?></td>
                    <td><a href="<?= BASE_URL ?>/index.php?page=assignments&action=delete&id=<?= $a['id'] ?>" class="btn btn-sm btn-outline-danger btn-icon" onclick="return confirm('Remove this assignment?')"><i class="bi bi-trash"></i></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="assignModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
    <form method="POST" action="<?= BASE_URL ?>/index.php?page=assignments&action=save">
        <?= csrfField() ?>
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-link-45deg me-2"></i>Assign Course to Lecturer</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-3"><label class="form-label">Course *</label><select class="form-select" name="course_id" required><option value="">Select Course</option><?php foreach ($courses as $c): ?><option value="<?= $c['id'] ?>"><?= clean($c['code'] . ' - ' . $c['name']) ?></option><?php endforeach; ?></select></div>
            <div class="mb-3"><label class="form-label">Lecturer *</label><select class="form-select" name="lecturer_id" required><option value="">Select Lecturer</option><?php foreach ($lecturers as $l): ?><option value="<?= $l['id'] ?>"><?= clean($l['title'] . ' ' . $l['first_name'] . ' ' . $l['last_name'] . ' (' . $l['staff_id'] . ')') ?></option><?php endforeach; ?></select></div>
            <div class="mb-3"><label class="form-label">Academic Year</label><input type="text" class="form-control" name="academic_year" value="<?= getSetting('academic_year', '2025/2026') ?>"></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Assign</button></div>
    </form>
</div></div></div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
