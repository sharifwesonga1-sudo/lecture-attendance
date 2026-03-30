<?php
/**
 * API Controller - AJAX endpoints
 */
require_once __DIR__ . '/../config/config.php';

class ApiController {

    public function handle() {
        $action = $_GET['action'] ?? '';

        switch ($action) {
            case 'mark-attendance':
                $this->markAttendance();
                break;
            case 'pin-checkin':
                $this->pinCheckin();
                break;
            case 'theme':
                $this->setTheme();
                break;
            case 'notifications-count':
                $this->notificationsCount();
                break;
            default:
                $this->jsonResponse(['error' => 'Unknown action'], 400);
        }
    }

    private function markAttendance() {
        requireLogin();
        $sessionId = (int)($_POST['session_id'] ?? 0);
        $studentId = (int)($_POST['student_id'] ?? 0);
        $status = clean($_POST['status'] ?? 'absent');

        if (!$sessionId || !$studentId || !in_array($status, ['present', 'absent', 'late', 'excused'])) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid parameters']);
            return;
        }

        $recordModel = new AttendanceRecord();
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM attendance_records WHERE session_id = ? AND student_id = ?");
        $stmt->execute([$sessionId, $studentId]);
        $record = $stmt->fetch();

        if ($record) {
            $recordModel->update($record['id'], [
                'status' => $status,
                'check_in_time' => in_array($status, ['present', 'late']) ? date('Y-m-d H:i:s') : null,
                'marked_by' => $_SESSION['user_id'],
                'method' => 'manual'
            ]);
        }

        $sessionModel = new AttendanceSession();
        $sessionModel->updateCounts($sessionId);

        $this->jsonResponse(['success' => true, 'message' => 'Attendance updated']);
    }

    private function pinCheckin() {
        requireLogin();
        requireRole('student');

        $sessionId = (int)($_POST['session_id'] ?? 0);
        $pin = clean($_POST['pin'] ?? '');

        $studentModel = new StudentModel();
        $student = $studentModel->getStudentByUserId($_SESSION['user_id']);

        if (!$student || $student['pin_code'] !== $pin) {
            $this->jsonResponse(['success' => false, 'message' => 'Invalid PIN']);
            return;
        }

        $sessionModel = new AttendanceSession();
        $session = $sessionModel->findById($sessionId);

        if (!$session || $session['status'] !== 'open') {
            $this->jsonResponse(['success' => false, 'message' => 'Session is not active']);
            return;
        }

        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM attendance_records WHERE session_id = ? AND student_id = ?");
        $stmt->execute([$sessionId, $student['id']]);
        $record = $stmt->fetch();

        if ($record && in_array($record['status'], ['present', 'late'])) {
            $this->jsonResponse(['success' => false, 'message' => 'Already checked in']);
            return;
        }

        $isLate = (time() - strtotime($session['session_date'] . ' ' . $session['start_time'])) > ($session['late_after_minutes'] * 60);
        $status = $isLate ? 'late' : 'present';

        $recordModel = new AttendanceRecord();
        if ($record) {
            $recordModel->update($record['id'], ['status' => $status, 'check_in_time' => date('Y-m-d H:i:s'), 'method' => 'pin', 'marked_by' => $_SESSION['user_id']]);
        }

        $sessionModel->updateCounts($sessionId);
        $this->jsonResponse(['success' => true, 'message' => 'Check-in successful! Status: ' . ucfirst($status)]);
    }

    private function setTheme() {
        $data = json_decode(file_get_contents('php://input'), true);
        $theme = $data['theme'] ?? 'light';
        setcookie('theme', $theme, time() + 31536000, '/');
        $this->jsonResponse(['success' => true]);
    }

    private function notificationsCount() {
        requireLogin();
        $model = new Notification();
        $count = $model->getUnreadCount($_SESSION['user_id']);
        $this->jsonResponse(['count' => $count]);
    }

    private function jsonResponse($data, $code = 200) {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
