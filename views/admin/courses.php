<?php $pageName = 'Courses'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div><h1><i class="bi bi-book me-2"></i>Courses</h1><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php?page=dashboard">Dashboard</a></li><li class="breadcrumb-item active">Courses</li></ol></nav></div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#courseModal" onclick="resetCourseForm()"><i class="bi bi-plus-lg me-1"></i>Add Course</button>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover data-table">
            <thead><tr><th>#</th><th>Code</th><th>Name</th><th>Credits</th><th>Department</th><th>Semester</th><th>Year</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php $i=1; foreach ($courses as $c): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><span class="badge bg-primary-subtle text-primary"><?= clean($c['code']) ?></span></td>
                    <td class="fw-semibold"><?= clean($c['name']) ?></td>
                    <td><?= $c['credit_units'] ?></td>
                    <td><?= clean($c['department_name']) ?></td>
                    <td>Sem <?= $c['semester'] ?></td>
                    <td>Year <?= $c['year_of_study'] ?></td>
                    <td><span class="badge badge-<?= $c['status'] ?> badge-status"><?= ucfirst($c['status']) ?></span></td>
                    <td>
                        <a href="<?= BASE_URL ?>/index.php?page=courses&action=edit&id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary btn-icon"><i class="bi bi-pencil"></i></a>
                        <a href="<?= BASE_URL ?>/index.php?page=courses&action=delete&id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger btn-icon" onclick="return confirm('Delete this course?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="courseModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
    <form method="POST" action="<?= BASE_URL ?>/index.php?page=courses&action=save">
        <?= csrfField() ?>
        <input type="hidden" name="id" id="courseId" value="<?= $editCourse['id'] ?? '' ?>">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-book me-2"></i><?= $editCourse ? 'Edit' : 'Add' ?> Course</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Course Code *</label><input type="text" class="form-control" name="code" value="<?= clean($editCourse['code'] ?? '') ?>" required></div>
                <div class="col-md-6"><label class="form-label">Credit Units</label><input type="number" class="form-control" name="credit_units" value="<?= $editCourse['credit_units'] ?? 3 ?>" min="1" max="10"></div>
                <div class="col-12"><label class="form-label">Course Name *</label><input type="text" class="form-control" name="name" value="<?= clean($editCourse['name'] ?? '') ?>" required></div>
                <div class="col-md-12"><label class="form-label">Department *</label><select class="form-select" name="department_id" required>
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $d): ?><option value="<?= $d['id'] ?>" <?= ($editCourse['department_id'] ?? '') == $d['id'] ? 'selected' : '' ?>><?= clean($d['name']) ?></option><?php endforeach; ?>
                </select></div>
                <div class="col-md-6"><label class="form-label">Semester</label><select class="form-select" name="semester"><option value="1" <?= ($editCourse['semester'] ?? '') === '1' ? 'selected' : '' ?>>Semester 1</option><option value="2" <?= ($editCourse['semester'] ?? '') === '2' ? 'selected' : '' ?>>Semester 2</option></select></div>
                <div class="col-md-6"><label class="form-label">Year of Study</label><select class="form-select" name="year_of_study"><?php for($y=1;$y<=5;$y++): ?><option value="<?= $y ?>" <?= ($editCourse['year_of_study'] ?? 1) == $y ? 'selected' : '' ?>>Year <?= $y ?></option><?php endfor; ?></select></div>
                <div class="col-md-6"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active" <?= ($editCourse['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option><option value="inactive" <?= ($editCourse['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option></select></div>
            </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save</button></div>
    </form>
</div></div></div>

<?php if ($editCourse): ?><script>document.addEventListener('DOMContentLoaded', function() { new bootstrap.Modal(document.getElementById('courseModal')).show(); });</script><?php endif; ?>
<script>function resetCourseForm() { document.getElementById('courseId').value=''; }</script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
