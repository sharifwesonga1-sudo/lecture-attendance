<?php
/**
 * Smart Lecture Attendance Management System
 * Front Controller / Router
 */

require_once __DIR__ . '/config/config.php';

// Get the requested page
$page = isset($_GET['page']) ? clean($_GET['page']) : 'login';
$action = isset($_GET['action']) ? clean($_GET['action']) : 'index';

// Auto-close expired attendance sessions
try {
    $pdo = getDBConnection();
    $pdo->exec("UPDATE attendance_sessions SET status = 'closed' WHERE status = 'open' AND auto_close_at IS NOT NULL AND auto_close_at <= NOW()");
} catch (Exception $e) {
    // Silent fail
}

// Route map
$routes = [
    // Auth routes
    'login'           => ['controller' => 'AuthController', 'method' => 'login'],
    'logout'          => ['controller' => 'AuthController', 'method' => 'logout'],
    'forgot-password' => ['controller' => 'AuthController', 'method' => 'forgotPassword'],
    'reset-password'  => ['controller' => 'AuthController', 'method' => 'resetPassword'],

    // Dashboard
    'dashboard' => ['controller' => 'DashboardController', 'method' => 'index'],

    // Admin routes
    'departments'      => ['controller' => 'AdminController', 'method' => 'departments'],
    'courses'          => ['controller' => 'AdminController', 'method' => 'courses'],
    'students'         => ['controller' => 'AdminController', 'method' => 'students'],
    'lecturers'        => ['controller' => 'AdminController', 'method' => 'lecturers'],
    'enrollments'      => ['controller' => 'AdminController', 'method' => 'enrollments'],
    'assignments'      => ['controller' => 'AdminController', 'method' => 'assignments'],
    'timetable'        => ['controller' => 'AdminController', 'method' => 'timetable'],
    'settings'         => ['controller' => 'AdminController', 'method' => 'settings'],
    'backup'           => ['controller' => 'AdminController', 'method' => 'backup'],
    'audit-logs'       => ['controller' => 'AdminController', 'method' => 'auditLogs'],
    'users'            => ['controller' => 'AdminController', 'method' => 'users'],

    // Lecturer routes
    'my-courses'       => ['controller' => 'LecturerController', 'method' => 'myCourses'],
    'attendance'       => ['controller' => 'LecturerController', 'method' => 'attendance'],
    'mark-attendance'  => ['controller' => 'LecturerController', 'method' => 'markAttendance'],
    'lecturer-reports' => ['controller' => 'LecturerController', 'method' => 'reports'],

    // Student routes
    'my-attendance'    => ['controller' => 'StudentController', 'method' => 'myAttendance'],
    'my-timetable'     => ['controller' => 'StudentController', 'method' => 'myTimetable'],
    'checkin'          => ['controller' => 'StudentController', 'method' => 'checkin'],
    'my-reports'       => ['controller' => 'StudentController', 'method' => 'reports'],

    // Reports
    'reports'          => ['controller' => 'ReportController', 'method' => 'index'],
    'export-report'    => ['controller' => 'ReportController', 'method' => 'export'],
    'export'           => ['controller' => 'ReportController', 'method' => 'export'],

    // Notifications
    'notifications'    => ['controller' => 'NotificationController', 'method' => 'index'],

    // Profile
    'profile'          => ['controller' => 'ProfileController', 'method' => 'index'],

    // API endpoints (AJAX)
    'api' => ['controller' => 'ApiController', 'method' => 'handle'],
];

// Resolve the route
if (isset($routes[$page])) {
    $controllerName = $routes[$page]['controller'];
    $methodName = $routes[$page]['method'];

    $controllerFile = __DIR__ . '/controllers/' . $controllerName . '.php';

    if (file_exists($controllerFile)) {
        require_once __DIR__ . '/models/Model.php';
        require_once $controllerFile;

        $controller = new $controllerName();

        if (method_exists($controller, $methodName)) {
            $controller->$methodName();
        } else {
            http_response_code(404);
            include __DIR__ . '/views/404.php';
        }
    } else {
        http_response_code(404);
        include __DIR__ . '/views/404.php';
    }
} else {
    // Default: redirect to login
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/index.php?page=login');
    } else {
        header('Location: ' . BASE_URL . '/index.php?page=dashboard');
    }
    exit;
}
