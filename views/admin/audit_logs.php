<?php $pageName = 'Audit Logs'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header"><h1><i class="bi bi-shield-check me-2"></i>Audit Logs</h1><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0"><li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php?page=dashboard">Dashboard</a></li><li class="breadcrumb-item active">Audit Logs</li></ol></nav></div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover data-table">
            <thead><tr><th>Date/Time</th><th>User</th><th>Action</th><th>Table</th><th>Record ID</th><th>IP Address</th></tr></thead>
            <tbody>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= date('M d, Y H:i:s', strtotime($log['created_at'])) ?></td>
                    <td><?= clean(($log['first_name'] ?? 'System') . ' ' . ($log['last_name'] ?? '')) ?></td>
                    <td><span class="badge bg-primary-subtle text-primary"><?= clean($log['action']) ?></span></td>
                    <td><?= clean($log['table_name'] ?? '-') ?></td>
                    <td><?= $log['record_id'] ?? '-' ?></td>
                    <td><code><?= clean($log['ip_address'] ?? '-') ?></code></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
