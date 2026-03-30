<?php $pageName = 'Notifications'; include __DIR__ . '/layouts/header.php'; ?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div><h1><i class="bi bi-bell me-2"></i>Notifications</h1></div>
    <?php if (!empty($notifications)): ?>
        <a href="<?= BASE_URL ?>/index.php?page=notifications&action=mark-all-read" class="btn btn-outline-primary"><i class="bi bi-check-all me-1"></i>Mark All Read</a>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($notifications)): ?>
            <div class="empty-state py-5"><i class="bi bi-bell-slash d-block display-4 mb-3"></i><p>No notifications</p></div>
        <?php else: foreach ($notifications as $n): ?>
            <div class="d-flex align-items-start gap-3 p-3 border-bottom <?= $n['is_read'] ? '' : 'bg-primary-subtle bg-opacity-10' ?>">
                <div class="notif-icon bg-<?= $n['type'] === 'warning' ? 'warning' : ($n['type'] === 'success' ? 'success' : 'primary') ?>-subtle text-<?= $n['type'] === 'warning' ? 'warning' : ($n['type'] === 'success' ? 'success' : 'primary') ?>">
                    <i class="bi bi-<?= $n['type'] === 'warning' ? 'exclamation-triangle' : ($n['type'] === 'success' ? 'check-circle' : 'info-circle') ?>"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-semibold"><?= clean($n['title']) ?></div>
                    <div class="text-muted small"><?= clean($n['message']) ?></div>
                    <div class="text-muted x-small mt-1"><i class="bi bi-clock"></i> <?= date('M d, Y H:i', strtotime($n['created_at'])) ?></div>
                </div>
                <div class="d-flex gap-1">
                    <?php if (!$n['is_read']): ?>
                        <a href="<?= BASE_URL ?>/index.php?page=notifications&action=mark-read&id=<?= $n['id'] ?>" class="btn btn-sm btn-outline-primary btn-icon" title="Mark Read"><i class="bi bi-check"></i></a>
                    <?php endif; ?>
                    <a href="<?= BASE_URL ?>/index.php?page=notifications&action=delete&id=<?= $n['id'] ?>" class="btn btn-sm btn-outline-danger btn-icon" title="Delete"><i class="bi bi-trash"></i></a>
                </div>
            </div>
        <?php endforeach; endif; ?>
    </div>
</div>

<?php include __DIR__ . '/layouts/footer.php'; ?>
