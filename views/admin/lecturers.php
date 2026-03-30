<?php $pageName = 'Lecturers'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div><h1><i class="bi bi-person-workspace me-2"></i>Lecturers</h1><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php?page=dashboard">Dashboard</a></li><li class="breadcrumb-item active">Lecturers</li></ol></nav></div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#lecturerModal" onclick="resetLecForm()"><i class="bi bi-plus-lg me-1"></i>Add Lecturer</button>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover data-table">
            <thead><tr><th>#</th><th>Staff ID</th><th>Name</th><th>Email</th><th>Department</th><th>Title</th><th>Specialization</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php $i=1; foreach ($lecturers as $l): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><span class="badge bg-success-subtle text-success"><?= clean($l['staff_id']) ?></span></td>
                    <td class="fw-semibold"><?= clean($l['title'] . ' ' . $l['first_name'] . ' ' . $l['last_name']) ?></td>
                    <td><?= clean($l['email']) ?></td>
                    <td><?= clean($l['department_name']) ?></td>
                    <td><?= clean($l['title']) ?></td>
                    <td><?= clean($l['specialization'] ?? '-') ?></td>
                    <td><span class="badge badge-<?= $l['user_status'] ?> badge-status"><?= ucfirst($l['user_status']) ?></span></td>
                    <td>
                        <a href="<?= BASE_URL ?>/index.php?page=lecturers&action=edit&id=<?= $l['id'] ?>" class="btn btn-sm btn-outline-primary btn-icon"><i class="bi bi-pencil"></i></a>
                        <a href="<?= BASE_URL ?>/index.php?page=lecturers&action=delete&id=<?= $l['id'] ?>" class="btn btn-sm btn-outline-danger btn-icon" onclick="return confirm('Delete this lecturer?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="lecturerModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content">
    <form method="POST" action="<?= BASE_URL ?>/index.php?page=lecturers&action=save" enctype="multipart/form-data">
        <?= csrfField() ?>
        <input type="hidden" name="id" id="lecId" value="<?= $editLecturer['id'] ?? '' ?>">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-person-workspace me-2"></i><?= $editLecturer ? 'Edit' : 'Add' ?> Lecturer</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Title</label><select class="form-select" name="title"><option value="Mr." <?= ($editLecturer['title'] ?? '') === 'Mr.' ? 'selected' : '' ?>>Mr.</option><option value="Mrs." <?= ($editLecturer['title'] ?? '') === 'Mrs.' ? 'selected' : '' ?>>Mrs.</option><option value="Ms." <?= ($editLecturer['title'] ?? '') === 'Ms.' ? 'selected' : '' ?>>Ms.</option><option value="Dr." <?= ($editLecturer['title'] ?? '') === 'Dr.' ? 'selected' : '' ?>>Dr.</option><option value="Prof." <?= ($editLecturer['title'] ?? '') === 'Prof.' ? 'selected' : '' ?>>Prof.</option></select></div>
                <div class="col-md-4"><label class="form-label">First Name *</label><input type="text" class="form-control" name="first_name" value="<?= clean($editLecturer['first_name'] ?? '') ?>" required></div>
                <div class="col-md-4"><label class="form-label">Last Name *</label><input type="text" class="form-control" name="last_name" value="<?= clean($editLecturer['last_name'] ?? '') ?>" required></div>
                <div class="col-md-6"><label class="form-label">Staff ID *</label><input type="text" class="form-control" name="staff_id" value="<?= clean($editLecturer['staff_id'] ?? '') ?>" required></div>
                <div class="col-md-6"><label class="form-label">Email *</label><input type="email" class="form-control" name="email" value="<?= clean($editLecturer['email'] ?? '') ?>" required></div>
                <div class="col-md-6"><label class="form-label">Phone</label><input type="text" class="form-control" name="phone" value="<?= clean($editLecturer['phone'] ?? '') ?>"></div>
                <div class="col-md-6"><label class="form-label">Department *</label><select class="form-select" name="department_id" required><option value="">Select</option><?php foreach ($departments as $d): ?><option value="<?= $d['id'] ?>" <?= ($editLecturer['department_id'] ?? '') == $d['id'] ? 'selected' : '' ?>><?= clean($d['name']) ?></option><?php endforeach; ?></select></div>
                <div class="col-md-6"><label class="form-label">Specialization</label><input type="text" class="form-control" name="specialization" value="<?= clean($editLecturer['specialization'] ?? '') ?>"></div>
                <div class="col-md-6"><label class="form-label">Qualification</label><input type="text" class="form-control" name="qualification" value="<?= clean($editLecturer['qualification'] ?? '') ?>"></div>
                <?php if (!$editLecturer): ?><div class="col-md-6"><label class="form-label">Password</label><input type="password" class="form-control" name="password" placeholder="Default: Lecturer@123"></div><?php endif; ?>
                <div class="col-md-6"><label class="form-label">Photo</label><input type="file" class="form-control" name="photo" accept="image/*"></div>
                <div class="col-md-6"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active" <?= ($editLecturer['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option><option value="inactive" <?= ($editLecturer['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option></select></div>
            </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save</button></div>
    </form>
</div></div></div>

<?php if ($editLecturer): ?><script>document.addEventListener('DOMContentLoaded', function() { new bootstrap.Modal(document.getElementById('lecturerModal')).show(); });</script><?php endif; ?>
<script>function resetLecForm() { document.getElementById('lecId').value=''; }</script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
