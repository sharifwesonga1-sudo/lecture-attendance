<?php $pageName = 'Students'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div><h1><i class="bi bi-people me-2"></i>Students</h1><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php?page=dashboard">Dashboard</a></li><li class="breadcrumb-item active">Students</li></ol></nav></div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#importModal"><i class="bi bi-upload me-1"></i>Import CSV</button>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#studentModal" onclick="resetStudentForm()"><i class="bi bi-plus-lg me-1"></i>Add Student</button>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover data-table">
            <thead><tr><th>#</th><th>Student ID</th><th>Name</th><th>Email</th><th>Department</th><th>Year</th><th>PIN</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php $i=1; foreach ($students as $s): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><span class="badge bg-primary-subtle text-primary"><?= clean($s['student_id']) ?></span></td>
                    <td class="fw-semibold"><?= clean($s['first_name'] . ' ' . $s['last_name']) ?></td>
                    <td><?= clean($s['email']) ?></td>
                    <td><?= clean($s['department_name']) ?></td>
                    <td>Year <?= $s['year_of_study'] ?></td>
                    <td><code><?= clean($s['pin_code'] ?? '-') ?></code></td>
                    <td><span class="badge badge-<?= $s['user_status'] ?> badge-status"><?= ucfirst($s['user_status']) ?></span></td>
                    <td>
                        <a href="<?= BASE_URL ?>/index.php?page=students&action=edit&id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-primary btn-icon"><i class="bi bi-pencil"></i></a>
                        <a href="<?= BASE_URL ?>/index.php?page=students&action=delete&id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger btn-icon" onclick="return confirm('Delete this student?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Student Modal -->
<div class="modal fade" id="studentModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content">
    <form method="POST" action="<?= BASE_URL ?>/index.php?page=students&action=save" enctype="multipart/form-data">
        <?= csrfField() ?>
        <input type="hidden" name="id" id="studentId" value="<?= $editStudent['id'] ?? '' ?>">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-person-plus me-2"></i><?= $editStudent ? 'Edit' : 'Add' ?> Student</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Student ID *</label><input type="text" class="form-control" name="student_id" value="<?= clean($editStudent['student_id'] ?? '') ?>" required></div>
                <div class="col-md-6"><label class="form-label">Email *</label><input type="email" class="form-control" name="email" value="<?= clean($editStudent['email'] ?? '') ?>" required></div>
                <div class="col-md-6"><label class="form-label">First Name *</label><input type="text" class="form-control" name="first_name" value="<?= clean($editStudent['first_name'] ?? '') ?>" required></div>
                <div class="col-md-6"><label class="form-label">Last Name *</label><input type="text" class="form-control" name="last_name" value="<?= clean($editStudent['last_name'] ?? '') ?>" required></div>
                <div class="col-md-6"><label class="form-label">Phone</label><input type="text" class="form-control" name="phone" value="<?= clean($editStudent['phone'] ?? '') ?>"></div>
                <div class="col-md-6"><label class="form-label">Gender</label><select class="form-select" name="gender"><option value="">Select</option><option value="Male" <?= ($editStudent['gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option><option value="Female" <?= ($editStudent['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option><option value="Other" <?= ($editStudent['gender'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option></select></div>
                <div class="col-md-6"><label class="form-label">Department *</label><select class="form-select" name="department_id" required><option value="">Select</option><?php foreach ($departments as $d): ?><option value="<?= $d['id'] ?>" <?= ($editStudent['department_id'] ?? '') == $d['id'] ? 'selected' : '' ?>><?= clean($d['name']) ?></option><?php endforeach; ?></select></div>
                <div class="col-md-3"><label class="form-label">Year</label><select class="form-select" name="year_of_study"><?php for($y=1;$y<=5;$y++): ?><option value="<?= $y ?>" <?= ($editStudent['year_of_study'] ?? 1) == $y ? 'selected' : '' ?>>Year <?= $y ?></option><?php endfor; ?></select></div>
                <div class="col-md-3"><label class="form-label">PIN Code</label><input type="text" class="form-control" name="pin_code" value="<?= clean($editStudent['pin_code'] ?? '') ?>" maxlength="6"></div>
                <?php if (!$editStudent): ?><div class="col-md-6"><label class="form-label">Password</label><input type="password" class="form-control" name="password" placeholder="Default: Student@123"></div><?php endif; ?>
                <div class="col-md-6"><label class="form-label">Photo</label><input type="file" class="form-control" name="photo" accept="image/*"></div>
                <div class="col-md-6"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active" <?= ($editStudent['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option><option value="inactive" <?= ($editStudent['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option></select></div>
            </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save</button></div>
    </form>
</div></div></div>

<!-- Import CSV Modal -->
<div class="modal fade" id="importModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
    <form method="POST" action="<?= BASE_URL ?>/index.php?page=students&action=import" enctype="multipart/form-data">
        <?= csrfField() ?>
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-upload me-2"></i>Import Students from CSV</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="alert alert-info small"><i class="bi bi-info-circle me-1"></i>CSV Format: student_id, first_name, last_name, email, department_id, year_of_study</div>
            <div class="mb-3"><label class="form-label">CSV File *</label><input type="file" class="form-control" name="csv_file" accept=".csv" required></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-success"><i class="bi bi-upload me-1"></i>Import</button></div>
    </form>
</div></div></div>

<?php if ($editStudent): ?><script>document.addEventListener('DOMContentLoaded', function() { new bootstrap.Modal(document.getElementById('studentModal')).show(); });</script><?php endif; ?>
<script>function resetStudentForm() { document.getElementById('studentId').value=''; }</script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
