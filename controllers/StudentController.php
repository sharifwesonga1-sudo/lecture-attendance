<?php
/**
 * Student Controller - Attendance viewing, check-in, timetable, and reports
 */
require_once __DIR__ . '/../config/config.php';

class StudentController {

    private $student;

    public function __construct() {
        requireRole(['student', 'admin']);
        if (currentRole() === 'student') {
            $studentModel = new StudentModel();
            $this->student = $studentModel->getStudentByUserId($_SESSION['user_id']);
        }
    }

    public function myAttendance() {
        $studentId = $this->student['id'];
        $courseId = $_GET['course_id'] ?? null;

        $recordModel = new AttendanceRecord();
        $enrollModel = new Enrollment();

        $enrollments = $enrollModel->getStudentEnrollments($studentId);
        $records = $recordModel->getStudentAttendance($studentId, $courseId);

        // Get attendance percentages
        $courseAttendance = [];
        foreach ($enrollments as $e) {
            $pct = $recordModel->getAttendancePercentage($studentId, $e['course_id']);
            $courseAttendance[$e['course_id']] = $pct;
        }

        $pageName = 'My Attendance';
        include __DIR__ . '/../views/student/my_attendance.php';
    }

    public function myTimetable() {
        $studentId = $this->student['id'];
        $ttModel = new TimetableModel();
        $timetable = $ttModel->getStudentTimetable($studentId);

        $pageName = 'My Timetable';
        include __DIR__ . '/../views/student/my_timetable.php';
    }

    public function checkin() {
        $studentId = $this->student['id'];
        $sessionId = $_GET['session_id'] ?? null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
                setFlash('danger', 'Invalid token.');
                header('Location: ' . BASE_URL . '/index.php?page=checkin');
                exit;
            }

            $sessionId = (int)$_POST['session_id'];
            $method = clean($_POST['method'] ?? 'pin');
            $sessionModel = new AttendanceSession();
            $session = $sessionModel->findById($sessionId);

            if (!$session || $session['status'] !== 'open') {
                setFlash('danger', 'Session is not active.');
                header('Location: ' . BASE_URL . '/index.php?page=checkin');
                exit;
            }

            // Verify student is enrolled
            $pdo = getDBConnection();
            $enrolled = $pdo->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ? AND status = 'active'");
            $enrolled->execute([$studentId, $session['course_id']]);
            if (!$enrolled->fetch()) {
                setFlash('danger', 'You are not enrolled in this course.');
                header('Location: ' . BASE_URL . '/index.php?page=checkin');
                exit;
            }

            // Check for existing record
            $recordModel = new AttendanceRecord();
            $existing = $pdo->prepare("SELECT * FROM attendance_records WHERE session_id = ? AND student_id = ?");
            $existing->execute([$sessionId, $studentId]);
            $record = $existing->fetch();

            if ($record && in_array($record['status'], ['present', 'late'])) {
                setFlash('warning', 'You have already checked in for this session.');
                header('Location: ' . BASE_URL . '/index.php?page=checkin');
                exit;
            }

            // Verify PIN if method is PIN
            if ($method === 'pin') {
                $pin = clean($_POST['pin'] ?? '');
                if ($pin !== $this->student['pin_code']) {
                    setFlash('danger', 'Invalid PIN code.');
                    header('Location: ' . BASE_URL . '/index.php?page=checkin&session_id=' . $sessionId);
                    exit;
                }
            }

            // Verify QR token if method is QR
            if ($method === 'qr') {
                $qrToken = clean($_POST['qr_token'] ?? '');
                if ($qrToken !== $session['qr_token']) {
                    setFlash('danger', 'Invalid QR code.');
                    header('Location: ' . BASE_URL . '/index.php?page=checkin&session_id=' . $sessionId);
                    exit;
                }
            }

            // Determine if late
            $lateMinutes = $session['late_after_minutes'];
            $sessionStart = strtotime($session['session_date'] . ' ' . $session['start_time']);
            $isLate = (time() - $sessionStart) > ($lateMinutes * 60);
            $status = $isLate ? 'late' : 'present';

            if ($record) {
                $recordModel->update($record['id'], [
                    'status' => $status,
                    'check_in_time' => date('Y-m-d H:i:s'),
                    'method' => $method,
                    'marked_by' => $_SESSION['user_id']
                ]);
            } else {
                $recordModel->insert([
                    'session_id' => $sessionId,
                    'student_id' => $studentId,
                    'status' => $status,
                    'check_in_time' => date('Y-m-d H:i:s'),
                    'method' => $method,
                    'marked_by' => $_SESSION['user_id']
                ]);
            }

            $sessionModel->updateCounts($sessionId);
            setFlash('success', 'Check-in successful! Status: ' . ucfirst($status));
            header('Location: ' . BASE_URL . '/index.php?page=checkin');
            exit;
        }

        // Get active sessions for this student
        $pdo = getDBConnection();
        $activeSessions = $pdo->prepare("
            SELECT ass.*, c.code as course_code, c.name as course_name
            FROM attendance_sessions ass
            JOIN courses c ON ass.course_id = c.id
            JOIN enrollments e ON e.course_id = ass.course_id
            WHERE e.student_id = ? AND e.status = 'active' AND ass.status = 'open'
            ORDER BY ass.session_date DESC, ass.start_time DESC
        ");
        $activeSessions->execute([$studentId]);
        $activeSessions = $activeSessions->fetchAll();

        $selectedSession = null;
        if ($sessionId) {
            $sessionModel = new AttendanceSession();
            $selectedSession = $sessionModel->findById($sessionId);
        }

        $pageName = 'Check In';
        include __DIR__ . '/../views/student/checkin.php';
    }

    public function reports() {
        $studentId = $this->student['id'];
        $enrollModel = new Enrollment();
        $recordModel = new AttendanceRecord();

        $enrollments = $enrollModel->getStudentEnrollments($studentId);

        $reportData = [];
        foreach ($enrollments as $e) {
            $pct = $recordModel->getAttendancePercentage($studentId, $e['course_id']);
            $details = $recordModel->getStudentAttendance($studentId, $e['course_id']);
            $reportData[] = [
                'course_code' => $e['course_code'],
                'course_name' => $e['course_name'],
                'percentage' => $pct,
                'total_sessions' => count($details),
                'present' => count(array_filter($details, fn($d) => $d['status'] === 'present')),
                'late' => count(array_filter($details, fn($d) => $d['status'] === 'late')),
                'absent' => count(array_filter($details, fn($d) => $d['status'] === 'absent')),
                'excused' => count(array_filter($details, fn($d) => $d['status'] === 'excused')),
            ];
        }

        $pageName = 'My Reports';
        include __DIR__ . '/../views/student/reports.php';
    }
}
