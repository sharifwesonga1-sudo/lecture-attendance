<?php
$flash = getFlash();
$theme = $_COOKIE['theme'] ?? 'light';
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="<?= $theme ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-logo">
                <i class="bi bi-key-fill"></i>
            </div>
            <h1 class="login-title">Forgot Password</h1>
            <p class="login-subtitle">Enter your email to receive a reset link</p>

            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show" role="alert">
                    <?= $flash['message'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['reset_token_demo'])): ?>
                <div class="alert alert-info small">
                    <strong>Demo Mode:</strong> Reset link:<br>
                    <a href="<?= BASE_URL ?>/index.php?page=reset-password&token=<?= $_SESSION['reset_token_demo'] ?>" class="text-break">
                        Click here to reset password
                    </a>
                </div>
                <?php unset($_SESSION['reset_token_demo']); ?>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>/index.php?page=forgot-password">
                <?= csrfField() ?>
                <div class="login-input-group">
                    <i class="bi bi-envelope"></i>
                    <input type="email" class="form-control" name="email" placeholder="Email address" required autofocus>
                </div>
                <button type="submit" class="btn btn-primary btn-login w-100 mb-3">
                    <i class="bi bi-send me-1"></i> Send Reset Link
                </button>
            </form>

            <div class="text-center">
                <a href="<?= BASE_URL ?>/index.php?page=login" class="small text-decoration-none" style="color: var(--primary);">
                    <i class="bi bi-arrow-left me-1"></i> Back to Login
                </a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
