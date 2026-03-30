<?php
/**
 * Lecturer Controller - Attendance management and course views
 */
require_once __DIR__ . '/../config/config.php';

class LecturerController {

    private $lecturer;

    public function __construct() {
        requireRole(['lecturer', 'admin']);
        if (currentRole() === 'lecturer') {
            $lecModel = new LecturerModel();
            $this->lecturer = $lecModel->getLecturerByUserId($_SESSION['user_id']);
        }
    }

    public function myCourses() {
        $assignModel = new CourseAssignment();
        $courses = $assignModel->getLecturerCourses($this->lecturer['id']);
        $enrollModel = new Enrollment();

        $courseData = [];
        foreach ($courses as $c) {
            $enrolled = $enrollModel->getEnrollmentsForCourse($c['course_id']);
            $courseData[] = array_merge($c, ['enrolled_count' => count($enrolled)]);
        }

        $pageName = 'My Courses';
        include __DIR__ . '/../views/lecturer/my_courses.php';
    }

    public function attendance() {
        $action = $_GET['action'] ?? 'index';
        $sessionModel = new AttendanceSession();
        $lecturerId = $this->lecturer['id'];

        // Start new session
        if ($action === 'start') {
            if (currentRole() !== 'lecturer') {
                setFlash('danger', 'Only lecturers can start new attendance sessions.');
                header('Location: ' . BASE_URL . '/index.php?page=attendance');
                exit;
            }

            $courseId = (int)($_GET['course_id'] ?? 0);
            $timetableId = $_GET['timetable_id'] ?? null;

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) { setFlash('danger', 'Invalid token.'); header('Location: ' . BASE_URL . '/index.php?page=attendance'); exit; }

                $courseId = (int)$_POST['course_id'];
                $method = clean($_POST['method'] ?? 'manual');
                $lateMinutes = (int)($_POST['late_after_minutes'] ?? getSetting('late_threshold_minutes', 15));

                // Generate PIN/QR token
                $pin = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
                $qrToken = bin2hex(random_bytes(16));

                // Calculate auto-close time
                $autoClose = null;
                if (getSetting('attendance_auto_close', '1') === '1' && $timetableId) {
                    $ttModel = new TimetableModel();
                    $tt = $ttModel->findById($timetableId);
                    if ($tt) {
                        $autoClose = date('Y-m-d') . ' ' . $tt['end_time'];
                    }
                }

                $newSessionId = $sessionModel->insert([
                    'course_id' => $courseId,
                    'lecturer_id' => $lecturerId,
                    'timetable_id' => $timetableId,
                    'session_date' => date('Y-m-d'),
                    'start_time' => date('H:i:s'),
                    'late_after_minutes' => $lateMinutes,
                    'method' => $method,
                    'status' => 'open',
                    'pin_code' => $pin,
                    'qr_token' => $qrToken,
                    'auto_close_at' => $autoClose
                ]);

                // Auto-create attendance records for enrolled students (status: absent)
                $enrollModel = new Enrollment();
                $enrolled = $enrollModel->getEnrollmentsForCourse($courseId);
                $recordModel = new AttendanceRecord();
                foreach ($enrolled as $e) {
                    $recordModel->insert([
                        'session_id' => $newSessionId,
                        'student_id' => $e['student_id'],
                        'status' => 'absent',
                        'method' => 'manual'
                    ]);
                }

                $sessionModel->updateCounts($newSessionId);
                auditLog('session_started', 'attendance_sessions', $newSessionId);
                setFlash('success', 'Attendance session started. PIN: ' . $pin);
                header('Location: ' . BASE_URL . '/index.php?page=mark-attendance&session_id=' . $newSessionId);
                exit;
            }

            // Show start form
            $assignModel = new CourseAssignment();
            $courses = $assignModel->getLecturerCourses($lecturerId);
            $pageName = 'Start Attendance';
            include __DIR__ . '/../views/lecturer/start_attendance.php';
            return;
        }

        // Close session
        if ($action === 'close' && isset($_GET['session_id'])) {
            $sessionId = (int)$_GET['session_id'];
            $sessionModel->update($sessionId, ['status' => 'closed', 'end_time' => date('H:i:s')]);
            $sessionModel->updateCounts($sessionId);

            // Check low attendance and create notifications
            $this->checkLowAttendance($sessionId);

            auditLog('session_closed', 'attendance_sessions', $sessionId);
            setFlash('success', 'Attendance session closed.');
            header('Location: ' . BASE_URL . '/index.php?page=attendance');
            exit;
        }

        // List sessions
        $sessions = $sessionModel->getSessionsWithDetails(null, $lecturerId);
        $pageName = 'Attendance Sessions';
        include __DIR__ . '/../views/lecturer/attendance.php';
    }

    public function markAttendance() {
        $sessionId = (int)($_GET['session_id'] ?? 0);
        $viewOnly = isset($_GET['view']);
        $sessionModel = new AttendanceSession();
        $recordModel = new AttendanceRecord();

        $session = $sessionModel->findById($sessionId);
        if (!$session) {
            setFlash('danger', 'Session not found.');
            header('Location: ' . BASE_URL . '/index.php?page=attendance');
            exit;
        }

        // Handle marking
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$viewOnly && $session['status'] === 'open') {
            if (!verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) { setFlash('danger', 'Invalid token.'); header('Location: ' . BASE_URL . '/index.php?page=mark-attendance&session_id=' . $sessionId); exit; }

            $statuses = $_POST['status'] ?? [];
            foreach ($statuses as $recordId => $status) {
                $recordModel->update($recordId, [
                    'status' => clean($status),
                    'check_in_time' => in_array($status, ['present', 'late']) ? date('Y-m-d H:i:s') : null,
                    'marked_by' => $_SESSION['user_id'],
                    'method' => 'manual'
                ]);
            }
            $sessionModel->updateCounts($sessionId);
            setFlash('success', 'Attendance saved successfully.');
            header('Location: ' . BASE_URL . '/index.php?page=mark-attendance&session_id=' . $sessionId);
            exit;
        }

        $records = $recordModel->getSessionRecords($sessionId);

        // Get course info
        $courseModel = new Course();
        $course = $courseModel->findById($session['course_id']);

        $pageName = ($viewOnly ? 'View' : 'Mark') . ' Attendance';
        include __DIR__ . '/../views/lecturer/mark_attendance.php';
    }

    public function reports() {
        $lecturerId = $this->lecturer['id'];
        $assignModel = new CourseAssignment();
        $courses = $assignModel->getLecturerCourses($lecturerId);

        $courseId = $_GET['course_id'] ?? null;
        $records = [];
        $courseInfo = null;

        if ($courseId) {
            $courseModel = new Course();
            $courseInfo = $courseModel->findById($courseId);

            $pdo = getDBConnection();
            $stmt = $pdo->prepare("
                SELECT st.student_id as reg_no, u.first_name, u.last_name, st.id as sid,
                    COUNT(ar.id) as total_sessions,
                    SUM(CASE WHEN ar.status IN ('present','late') THEN 1 ELSE 0 END) as attended,
                    SUM(CASE WHEN ar.status = 'absent' THEN 1 ELSE 0 END) as absent_count,
                    ROUND(SUM(CASE WHEN ar.status IN ('present','late') THEN 1 ELSE 0 END) / GREATEST(COUNT(ar.id),1) * 100, 1) as percentage
                FROM students st
                JOIN users u ON st.user_id = u.id
                JOIN enrollments e ON e.student_id = st.id AND e.course_id = ?
                LEFT JOIN attendance_records ar ON ar.student_id = st.id
                LEFT JOIN attendance_sessions ass ON ar.session_id = ass.id AND ass.course_id = ?
                WHERE e.status = 'active'
                GROUP BY st.id, st.student_id, u.first_name, u.last_name
                ORDER BY u.last_name
            ");
            $stmt->execute([$courseId, $courseId]);
            $records = $stmt->fetchAll();
        }

        $pageName = 'Lecturer Reports';
        include __DIR__ . '/../views/lecturer/reports.php';
    }

    private function checkLowAttendance($sessionId) {
        $pdo = getDBConnection();
        $threshold = (int)getSetting('low_attendance_threshold', 75);

        $session = (new AttendanceSession())->findById($sessionId);
        $records = $pdo->prepare("
            SELECT ar.student_id, st.user_id
            FROM attendance_records ar
            JOIN students st ON ar.student_id = st.id
            WHERE ar.session_id = ? AND ar.status = 'absent'
        ");
        $records->execute([$sessionId]);

        $notifModel = new Notification();
        foreach ($records->fetchAll() as $r) {
            $recordModel = new AttendanceRecord();
            $pct = $recordModel->getAttendancePercentage($r['student_id'], $session['course_id']);
            if ($pct < $threshold && $pct > 0) {
                $notifModel->insert([
                    'user_id' => $r['user_id'],
                    'title' => 'Low Attendance Warning',
                    'message' => "Your attendance is at {$pct}% which is below the required {$threshold}%.",
                    'type' => 'warning',
                    'link' => 'index.php?page=my-attendance'
                ]);
            }
        }
    }
}
