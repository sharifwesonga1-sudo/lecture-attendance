<?php
/**
 * Header Layout - Includes Bootstrap 5, Chart.js, DataTables, and custom CSS
 */
$notifModel = new Notification();
$unreadNotifs = $notifModel->getUnreadCount($_SESSION['user_id'] ?? 0);
$currentUser = currentUser();
$currentRole = currentRole();
$pageName = $pageName ?? 'Dashboard';
$theme = $_COOKIE['theme'] ?? 'light';
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="<?= $theme ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Smart Lecture Attendance Management System - Track and manage student attendance efficiently">
    <title><?= clean($pageName) ?> | <?= APP_NAME ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Wrapper -->
    <div class="d-flex" id="wrapper">

        <?php include __DIR__ . '/sidebar.php'; ?>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg top-navbar px-3 py-2">
                <div class="container-fluid">
                    <!-- Sidebar Toggle -->
                    <button class="btn btn-link text-decoration-none sidebar-toggle me-3" id="sidebarToggle">
                        <i class="bi bi-list fs-4"></i>
                    </button>

                    <span class="navbar-brand-text d-lg-none fw-semibold"><?= APP_NAME ?></span>

                    <div class="d-flex align-items-center ms-auto gap-3">
                        <!-- Theme Toggle -->
                        <button class="btn btn-link nav-icon-btn" id="themeToggle" title="Toggle theme">
                            <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                        </button>

                        <!-- Notifications -->
                        <div class="dropdown">
                            <button class="btn btn-link nav-icon-btn position-relative" data-bs-toggle="dropdown" title="Notifications">
                                <i class="bi bi-bell-fill"></i>
                                <?php if ($unreadNotifs > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notification-badge">
                                        <?= $unreadNotifs > 99 ? '99+' : $unreadNotifs ?>
                                    </span>
                                <?php endif; ?>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end notification-dropdown p-0" style="width: 320px;">
                                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-bold">Notifications</h6>
                                    <a href="<?= BASE_URL ?>/index.php?page=notifications&action=mark-all-read" class="text-decoration-none small">Mark all read</a>
                                </div>
                                <div class="notification-list" style="max-height: 300px; overflow-y: auto;">
                                    <?php
                                    $notifications = $notifModel->getUserNotifications($_SESSION['user_id'] ?? 0, 5);
                                    if (empty($notifications)):
                                    ?>
                                        <div class="p-3 text-center text-muted">No notifications</div>
                                    <?php else: ?>
                                        <?php foreach ($notifications as $notif): ?>
                                            <a href="<?= $notif['link'] ? BASE_URL . '/' . $notif['link'] : '#' ?>"
                                               class="dropdown-item notification-item p-3 <?= !$notif['is_read'] ? 'unread' : '' ?>">
                                                <div class="d-flex gap-2">
                                                    <div class="notif-icon bg-<?= $notif['type'] ?>-subtle text-<?= $notif['type'] ?>">
                                                        <i class="bi bi-<?= $notif['type'] === 'success' ? 'check-circle' : ($notif['type'] === 'warning' ? 'exclamation-triangle' : ($notif['type'] === 'danger' ? 'x-circle' : 'info-circle')) ?>"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <div class="fw-semibold small"><?= clean($notif['title']) ?></div>
                                                        <div class="text-muted x-small"><?= clean(substr($notif['message'], 0, 60)) ?>...</div>
                                                        <div class="text-muted x-small mt-1">
                                                            <i class="bi bi-clock"></i> <?= date('M d, H:i', strtotime($notif['created_at'])) ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <div class="p-2 border-top text-center">
                                    <a href="<?= BASE_URL ?>/index.php?page=notifications" class="text-decoration-none small">View All Notifications</a>
                                </div>
                            </div>
                        </div>

                        <!-- User Menu -->
                        <div class="dropdown">
                            <button class="btn btn-link text-decoration-none d-flex align-items-center gap-2 user-menu-btn" data-bs-toggle="dropdown">
                                <div class="user-avatar">
                                    <?php if ($currentUser && $currentUser['photo']): ?>
                                        <img src="<?= BASE_URL ?>/uploads/photos/<?= $currentUser['photo'] ?>" alt="Avatar" class="rounded-circle" width="36" height="36">
                                    <?php else: ?>
                                        <div class="avatar-placeholder">
                                            <?= strtoupper(substr($currentUser['first_name'] ?? 'U', 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="d-none d-md-block text-start">
                                    <div class="fw-semibold small user-name"><?= clean(($currentUser['first_name'] ?? '') . ' ' . ($currentUser['last_name'] ?? '')) ?></div>
                                    <div class="text-muted x-small text-capitalize"><?= clean($currentRole ?? '') ?></div>
                                </div>
                                <i class="bi bi-chevron-down small"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/index.php?page=profile"><i class="bi bi-person me-2"></i>My Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>/index.php?page=logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Flash Messages -->
            <?php $flash = getFlash(); if ($flash): ?>
                <div class="container-fluid px-4 pt-3">
                    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="bi bi-<?= $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'danger' ? 'exclamation-triangle' : 'info-circle') ?> me-2"></i>
                        <?= $flash['message'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Main Content -->
            <div class="container-fluid px-4 py-4">
