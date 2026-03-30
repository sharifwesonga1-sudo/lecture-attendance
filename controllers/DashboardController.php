<?php
/**
 * Dashboard Controller - Routes to role-specific dashboards
 */
require_once __DIR__ . '/../config/config.php';

class DashboardController {

    public function index() {
        requireLogin();
        $role = currentRole();

        switch ($role) {
            case 'admin':
                $this->adminDashboard();
                break;
            case 'lecturer':
                $this->lecturerDashboard();
                break;
            case 'student':
                $this->studentDashboard();
                break;
            default:
                setFlash('danger', 'Unknown role.');
                header('Location: ' . BASE_URL . '/index.php?page=login');
                exit;
        }
    }

    private function adminDashboard() {
        $pdo = getDBConnection();

        // Stats
        $stats = [
            'total_students' => $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn(),
            'total_lecturers' => $pdo->query("SELECT COUNT(*) FROM lecturers")->fetchColumn(),
            'total_courses' => $pdo->query("SELECT COUNT(*) FROM courses WHERE status='active'")->fetchColumn(),
            'total_departments' => $pdo->query("SELECT COUNT(*) FROM departments WHERE status='active'")->fetchColumn(),
            'active_sessions' => $pdo->query("SELECT COUNT(*) FROM attendance_sessions WHERE status='open'")->fetchColumn(),
            'total_sessions' => $pdo->query("SELECT COUNT(*) FROM attendance_sessions")->fetchColumn(),
        ];

        // Recent attendance sessions
        $recentSessions = $pdo->query("
            SELECT s.*, c.code as course_code, c.name as course_name, u.first_name, u.last_name
            FROM attendance_sessions s
            JOIN courses c ON s.course_id = c.id
            JOIN lecturers l ON s.lecturer_id = l.id
            JOIN users u ON l.user_id = u.id
            ORDER BY s.created_at DESC LIMIT 10
        ")->fetchAll();

        // Attendance trend for chart (last 7 days)
        $attendanceTrend = $pdo->query("
            SELECT DATE(session_date) as date,
                SUM(total_present) as present_count,
                SUM(total_absent) as absent_count,
                SUM(total_late) as late_count
            FROM attendance_sessions
            WHERE session_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            GROUP BY DATE(session_date)
            ORDER BY date
        ")->fetchAll();

        // Department distribution for chart
        $deptDistribution = $pdo->query("
            SELECT d.name, COUNT(s.id) as student_count
            FROM departments d
            LEFT JOIN students s ON s.department_id = d.id
            GROUP BY d.id, d.name
        ")->fetchAll();

        // Recent logs
        $recentLogs = $pdo->query("
            SELECT al.*, u.first_name, u.last_name
            FROM audit_logs al
            LEFT JOIN users u ON al.user_id = u.id
            ORDER BY al.created_at DESC LIMIT 5
        ")->fetchAll();

        $notifModel = new Notification();
        $unreadNotifs = $notifModel->getUnreadCount($_SESSION['user_id']);

        include __DIR__ . '/../views/admin/dashboard.php';
    }

    private function lecturerDashboard() {
        $pdo = getDBConnection();
        $lecturerModel = new LecturerModel();
        $lecturer = $lecturerModel->getLecturerByUserId($_SESSION['user_id']);

        if (!$lecturer) {
            setFlash('danger', 'Lecturer profile not found.');
            header('Location: ' . BASE_URL . '/index.php?page=login');
            exit;
        }

        $lecturerId = $lecturer['id'];

        // Today's classes
        $timetableModel = new TimetableModel();
        $todayClasses = $timetableModel->getLecturerTodayClasses($lecturerId);

        // My courses
        $assignmentModel = new CourseAssignment();
        $myCourses = $assignmentModel->getLecturerCourses($lecturerId);

        // Stats
        $stats = [
            'total_courses' => count($myCourses),
            'today_classes' => count($todayClasses),
            'active_sessions' => $pdo->prepare("SELECT COUNT(*) FROM attendance_sessions WHERE lecturer_id = ? AND status='open'"),
            'total_sessions' => 0,
        ];
        $stats['active_sessions']->execute([$lecturerId]);
        $stats['active_sessions'] = $stats['active_sessions']->fetchColumn();

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM attendance_sessions WHERE lecturer_id = ?");
        $stmt->execute([$lecturerId]);
        $stats['total_sessions'] = $stmt->fetchColumn();

        // Recent sessions
        $sessionModel = new AttendanceSession();
        $recentSessions = $sessionModel->getSessionsWithDetails(null, $lecturerId);
        $recentSessions = array_slice($recentSessions, 0, 10);

        // Attendance trend for my courses
        $stmt = $pdo->prepare("
            SELECT DATE(session_date) as date,
                SUM(total_present) as present_count,
                SUM(total_absent) as absent_count,
                SUM(total_late) as late_count
            FROM attendance_sessions
            WHERE lecturer_id = ? AND session_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            GROUP BY DATE(session_date)
            ORDER BY date
        ");
        $stmt->execute([$lecturerId]);
        $attendanceTrend = $stmt->fetchAll();

        $notifModel = new Notification();
        $unreadNotifs = $notifModel->getUnreadCount($_SESSION['user_id']);

        include __DIR__ . '/../views/lecturer/dashboard.php';
    }

    private function studentDashboard() {
        $pdo = getDBConnection();
        $studentModel = new StudentModel();
        $student = $studentModel->getStudentByUserId($_SESSION['user_id']);

        if (!$student) {
            setFlash('danger', 'Student profile not found.');
            header('Location: ' . BASE_URL . '/index.php?page=login');
            exit;
        }

        $studentId = $student['id'];

        // My enrollments
        $enrollModel = new Enrollment();
        $myEnrollments = $enrollModel->getStudentEnrollments($studentId);

        // Attendance percentage per course
        $recordModel = new AttendanceRecord();
        $courseAttendance = [];
        foreach ($myEnrollments as $enr) {
            $pct = $recordModel->getAttendancePercentage($studentId, $enr['course_id']);
            $courseAttendance[] = [
                'course_code' => $enr['course_code'],
                'course_name' => $enr['course_name'],
                'percentage' => $pct,
                'course_id' => $enr['course_id']
            ];
        }

        // Overall attendance
        $overallResult = $pdo->prepare("
            SELECT COUNT(*) as total,
                SUM(CASE WHEN ar.status IN ('present','late') THEN 1 ELSE 0 END) as attended
            FROM attendance_records ar
            WHERE ar.student_id = ?
        ");
        $overallResult->execute([$studentId]);
        $overall = $overallResult->fetch();
        $overallPercentage = ($overall['total'] > 0) ? round(($overall['attended'] / $overall['total']) * 100, 1) : 0;

        // Today's classes
        $timetableModel = new TimetableModel();
        $todayClasses = $timetableModel->getStudentTimetable($studentId);
        $today = date('l');
        $todayClasses = array_filter($todayClasses, function($c) use ($today) { return $c['day_of_week'] === $today; });

        // Active sessions (for check-in)
        $activeSessions = $pdo->prepare("
            SELECT ass.*, c.code as course_code, c.name as course_name
            FROM attendance_sessions ass
            JOIN courses c ON ass.course_id = c.id
            JOIN enrollments e ON e.course_id = ass.course_id
            WHERE e.student_id = ? AND e.status = 'active' AND ass.status = 'open'
        ");
        $activeSessions->execute([$studentId]);
        $activeSessions = $activeSessions->fetchAll();

        $stats = [
            'total_courses' => count($myEnrollments),
            'overall_attendance' => $overallPercentage,
            'today_classes' => count($todayClasses),
            'active_sessions' => count($activeSessions),
        ];

        $notifModel = new Notification();
        $unreadNotifs = $notifModel->getUnreadCount($_SESSION['user_id']);

        include __DIR__ . '/../views/student/dashboard.php';
    }
}
