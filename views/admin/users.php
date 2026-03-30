<?php $pageName = 'Users'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header"><h1><i class="bi bi-people me-2"></i>All Users</h1><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php?page=dashboard">Dashboard</a></li><li class="breadcrumb-item active">Users</li></ol></nav></div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover data-table">
            <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Phone</th><th>Status</th><th>Last Login</th></tr></thead>
            <tbody>
            <?php $i=1; foreach ($users as $u): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td class="fw-semibold"><?= clean($u['first_name'] . ' ' . $u['last_name']) ?></td>
                    <td><?= clean($u['email']) ?></td>
                    <td><span class="badge bg-<?= $u['role_name'] === 'admin' ? 'danger' : ($u['role_name'] === 'lecturer' ? 'warning' : 'info') ?>-subtle text-<?= $u['role_name'] === 'admin' ? 'danger' : ($u['role_name'] === 'lecturer' ? 'warning' : 'info') ?>"><?= ucfirst($u['role_name']) ?></span></td>
                    <td><?= clean($u['phone'] ?? '-') ?></td>
                    <td><span class="badge badge-<?= $u['status'] ?> badge-status"><?= ucfirst($u['status']) ?></span></td>
                    <td><?= $u['last_login'] ? date('M d, Y H:i', strtotime($u['last_login'])) : 'Never' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
