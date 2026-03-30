<?php $pageName = 'Backup & Restore'; include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header"><h1><i class="bi bi-database-down me-2"></i>Backup & Restore</h1></div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-download me-2"></i>Download Backup</h6></div>
            <div class="card-body text-center py-5">
                <i class="bi bi-database-fill-down display-1 text-primary mb-3 d-block"></i>
                <p class="text-muted mb-4">Download a complete SQL backup of your database.</p>
                <a href="<?= BASE_URL ?>/index.php?page=backup&action=download" class="btn btn-primary btn-lg"><i class="bi bi-download me-2"></i>Download Backup</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-upload me-2"></i>Restore Database</h6></div>
            <div class="card-body text-center py-5">
                <i class="bi bi-database-fill-up display-1 text-warning mb-3 d-block"></i>
                <p class="text-muted mb-4">To restore, import the SQL file through phpMyAdmin.</p>
                <a href="http://localhost/phpmyadmin" target="_blank" class="btn btn-warning btn-lg"><i class="bi bi-box-arrow-up-right me-2"></i>Open phpMyAdmin</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
