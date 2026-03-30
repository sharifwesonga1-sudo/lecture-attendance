<?php $pageName = 'Departments'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div><h1><i class="bi bi-building me-2"></i>Departments</h1><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php?page=dashboard">Dashboard</a></li><li class="breadcrumb-item active">Departments</li></ol></nav></div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#deptModal" onclick="resetForm()"><i class="bi bi-plus-lg me-1"></i>Add Department</button>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover data-table" id="deptTable">
            <thead><tr><th>#</th><th>Code</th><th>Name</th><th>Head of Department</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php $i=1; foreach ($departments as $d): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><span class="badge bg-primary-subtle text-primary"><?= clean($d['code']) ?></span></td>
                    <td class="fw-semibold"><?= clean($d['name']) ?></td>
                    <td><?= clean($d['head_of_dept'] ?: '-') ?></td>
                    <td><span class="badge badge-<?= $d['status'] ?> badge-status"><?= ucfirst($d['status']) ?></span></td>
                    <td>
                        <a href="<?= BASE_URL ?>/index.php?page=departments&action=edit&id=<?= $d['id'] ?>" class="btn btn-sm btn-outline-primary btn-icon" title="Edit"><i class="bi bi-pencil"></i></a>
                        <a href="<?= BASE_URL ?>/index.php?page=departments&action=delete&id=<?= $d['id'] ?>" class="btn btn-sm btn-outline-danger btn-icon" title="Delete" onclick="return confirm('Delete this department?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="deptModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
    <form method="POST" action="<?= BASE_URL ?>/index.php?page=departments&action=save">
        <?= csrfField() ?>
        <input type="hidden" name="id" id="deptId" value="<?= $editDept['id'] ?? '' ?>">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-building me-2"></i><span id="modalTitle"><?= $editDept ? 'Edit' : 'Add' ?> Department</span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-3"><label class="form-label">Department Code *</label><input type="text" class="form-control" name="code" value="<?= clean($editDept['code'] ?? '') ?>" required maxlength="20"></div>
            <div class="mb-3"><label class="form-label">Department Name *</label><input type="text" class="form-control" name="name" value="<?= clean($editDept['name'] ?? '') ?>" required></div>
            <div class="mb-3"><label class="form-label">Head of Department</label><input type="text" class="form-control" name="head_of_dept" value="<?= clean($editDept['head_of_dept'] ?? '') ?>"></div>
            <div class="mb-3"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active" <?= ($editDept['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option><option value="inactive" <?= ($editDept['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option></select></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save</button></div>
    </form>
</div></div></div>

<?php if ($editDept): ?>
<script>document.addEventListener('DOMContentLoaded', function() { new bootstrap.Modal(document.getElementById('deptModal')).show(); });</script>
<?php endif; ?>

<script>function resetForm() { document.getElementById('deptId').value=''; document.getElementById('modalTitle').textContent='Add Department'; }</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
