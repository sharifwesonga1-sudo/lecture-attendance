<?php $pageName = '404 - Not Found'; include __DIR__ . '/layouts/header.php'; ?>
<div class="container py-5 text-center">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="display-1 fw-bold text-primary">404</h1>
            <h3 class="mb-4">Oops! Page Not Found</h3>
            <p class="text-muted mb-5">The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>
            <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary px-4">
                <i class="bi bi-house-door me-2"></i>Back to Dashboard
            </a>
        </div>
    </div>
</div>
<?php include __DIR__ . '/layouts/footer.php'; ?>
