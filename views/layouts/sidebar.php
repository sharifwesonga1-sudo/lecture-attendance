<?php
/**
 * Sidebar Navigation - Role-based menu
 */
$currentPage = $_GET['page'] ?? 'dashboard';
$role = currentRole();
?>
<div class="sidebar" id="sidebar">
    <!-- Logo -->
    <div class="sidebar-header">
        <div class="d-flex align-items-center gap-2">
            <div class="logo-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div class="sidebar-brand">
                <span class="brand-text">Smart<strong>Attend</strong></span>
                <small class="d-block text-muted x-small">Attendance System</small>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <div class="sidebar-nav">
        <ul class="nav flex-column">
            <!-- Dashboard (All roles) -->
            <li class="nav-item">
                <a class="nav-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=dashboard">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <?php if ($role === 'admin'): ?>
                <!-- Admin Navigation -->
                <li class="nav-section">MANAGEMENT</li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'departments' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=departments">
                        <i class="bi bi-building"></i>
                        <span>Departments</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'courses' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=courses">
                        <i class="bi bi-book"></i>
                        <span>Courses</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'lecturers' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=lecturers">
                        <i class="bi bi-person-workspace"></i>
                        <span>Lecturers</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'students' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=students">
                        <i class="bi bi-people"></i>
                        <span>Students</span>
                    </a>
                </li>

                <li class="nav-section">ACADEMIC</li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'enrollments' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=enrollments">
                        <i class="bi bi-person-plus"></i>
                        <span>Enrollments</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'assignments' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=assignments">
                        <i class="bi bi-link-45deg"></i>
                        <span>Course Assignments</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'timetable' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=timetable">
                        <i class="bi bi-calendar-week"></i>
                        <span>Timetable</span>
                    </a>
                </li>

                <li class="nav-section">REPORTS</li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'reports' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=reports">
                        <i class="bi bi-graph-up"></i>
                        <span>Reports & Analytics</span>
                    </a>
                </li>

                <li class="nav-section">SYSTEM</li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'settings' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=settings">
                        <i class="bi bi-gear"></i>
                        <span>Settings</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'users' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=users">
                        <i class="bi bi-person-lines-fill"></i>
                        <span>Users</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'audit-logs' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=audit-logs">
                        <i class="bi bi-shield-check"></i>
                        <span>Audit Logs</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'backup' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=backup">
                        <i class="bi bi-database-down"></i>
                        <span>Backup / Restore</span>
                    </a>
                </li>

            <?php elseif ($role === 'lecturer'): ?>
                <!-- Lecturer Navigation -->
                <li class="nav-section">TEACHING</li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'my-courses' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=my-courses">
                        <i class="bi bi-book"></i>
                        <span>My Courses</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'attendance' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=attendance">
                        <i class="bi bi-clipboard-check"></i>
                        <span>Attendance</span>
                    </a>
                </li>

                <li class="nav-section">REPORTS</li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'lecturer-reports' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=lecturer-reports">
                        <i class="bi bi-graph-up"></i>
                        <span>Reports</span>
                    </a>
                </li>

            <?php elseif ($role === 'student'): ?>
                <!-- Student Navigation -->
                <li class="nav-section">ACADEMIC</li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'my-attendance' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=my-attendance">
                        <i class="bi bi-clipboard-data"></i>
                        <span>My Attendance</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'my-timetable' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=my-timetable">
                        <i class="bi bi-calendar-week"></i>
                        <span>My Timetable</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'checkin' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=checkin">
                        <i class="bi bi-qr-code-scan"></i>
                        <span>Check In</span>
                    </a>
                </li>

                <li class="nav-section">REPORTS</li>

                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'my-reports' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=my-reports">
                        <i class="bi bi-file-earmark-bar-graph"></i>
                        <span>My Reports</span>
                    </a>
                </li>
            <?php endif; ?>

            <!-- Common: Notifications -->
            <li class="nav-section">OTHER</li>
            <li class="nav-item">
                <a class="nav-link <?= $currentPage === 'notifications' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=notifications">
                    <i class="bi bi-bell"></i>
                    <span>Notifications</span>
                    <?php if ($unreadNotifs > 0): ?>
                        <span class="badge bg-danger ms-auto"><?= $unreadNotifs ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $currentPage === 'profile' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?page=profile">
                    <i class="bi bi-person-circle"></i>
                    <span>Profile</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <a href="<?= BASE_URL ?>/index.php?page=logout" class="btn btn-outline-danger btn-sm w-100">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
        </a>
    </div>
</div>
