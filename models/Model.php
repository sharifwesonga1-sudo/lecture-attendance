<?php
/**
 * Base Model - Database abstraction layer using PDO prepared statements
 */
class Model {
    protected $pdo;
    protected $table;

    public function __construct() {
        $this->pdo = getDBConnection();
    }

    public function findAll($orderBy = 'id DESC', $limit = null) {
        $sql = "SELECT * FROM {$this->table} ORDER BY {$orderBy}";
        if ($limit) $sql .= " LIMIT " . (int)$limit;
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findBy($column, $value) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE {$column} = ?");
        $stmt->execute([$value]);
        return $stmt->fetchAll();
    }

    public function findOneBy($column, $value) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE {$column} = ? LIMIT 1");
        $stmt->execute([$value]);
        return $stmt->fetch();
    }

    public function count($where = '1=1', $params = []) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE {$where}");
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result['total'];
    }

    public function insert($data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array_values($data));
        return $this->pdo->lastInsertId();
    }

    public function update($id, $data) {
        $set = implode(' = ?, ', array_keys($data)) . ' = ?';
        $sql = "UPDATE {$this->table} SET {$set} WHERE id = ?";
        $values = array_values($data);
        $values[] = $id;
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($values);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function execute($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }
}

// ==========================================
// Specific Models
// ==========================================

class User extends Model {
    protected $table = 'users';

    public function findByEmail($email) {
        return $this->findOneBy('email', $email);
    }

    public function incrementLoginAttempts($id) {
        $this->execute("UPDATE users SET login_attempts = login_attempts + 1 WHERE id = ?", [$id]);
    }

    public function resetLoginAttempts($id) {
        $this->execute("UPDATE users SET login_attempts = 0, locked_until = NULL WHERE id = ?", [$id]);
    }

    public function lockAccount($id, $minutes) {
        $lockUntil = date('Y-m-d H:i:s', strtotime("+{$minutes} minutes"));
        $this->execute("UPDATE users SET status = 'locked', locked_until = ? WHERE id = ?", [$lockUntil, $id]);
    }

    public function isLocked($user) {
        if ($user['status'] === 'locked' && $user['locked_until']) {
            if (strtotime($user['locked_until']) > time()) {
                return true;
            }
            // Auto-unlock
            $this->execute("UPDATE users SET status = 'active', login_attempts = 0, locked_until = NULL WHERE id = ?", [$user['id']]);
        }
        return false;
    }

    public function getUserWithRole($id) {
        return $this->query("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.id = ?", [$id]);
    }
}

class Department extends Model {
    protected $table = 'departments';
}

class Course extends Model {
    protected $table = 'courses';

    public function getCoursesWithDepartment() {
        return $this->query("SELECT c.*, d.name as department_name FROM courses c JOIN departments d ON c.department_id = d.id ORDER BY c.code");
    }
}

class StudentModel extends Model {
    protected $table = 'students';

    public function getStudentsWithUser() {
        return $this->query("
            SELECT s.*, u.first_name, u.last_name, u.email, u.phone, u.photo, u.status as user_status,
            d.name as department_name
            FROM students s
            JOIN users u ON s.user_id = u.id
            JOIN departments d ON s.department_id = d.id
            ORDER BY u.last_name, u.first_name
        ");
    }

    public function getStudentByUserId($userId) {
        $result = $this->query("SELECT s.*, u.first_name, u.last_name, u.email, u.phone, u.photo FROM students s JOIN users u ON s.user_id = u.id WHERE s.user_id = ?", [$userId]);
        return $result ? $result[0] : null;
    }
}

class LecturerModel extends Model {
    protected $table = 'lecturers';

    public function getLecturersWithUser() {
        return $this->query("
            SELECT l.*, u.first_name, u.last_name, u.email, u.phone, u.photo, u.status as user_status,
            d.name as department_name
            FROM lecturers l
            JOIN users u ON l.user_id = u.id
            JOIN departments d ON l.department_id = d.id
            ORDER BY u.last_name, u.first_name
        ");
    }

    public function getLecturerByUserId($userId) {
        $result = $this->query("SELECT l.*, u.first_name, u.last_name, u.email FROM lecturers l JOIN users u ON l.user_id = u.id WHERE l.user_id = ?", [$userId]);
        return $result ? $result[0] : null;
    }
}

class Enrollment extends Model {
    protected $table = 'enrollments';

    public function getEnrollmentsForCourse($courseId) {
        return $this->query("
            SELECT e.*, s.student_id as reg_no, u.first_name, u.last_name, u.email
            FROM enrollments e
            JOIN students s ON e.student_id = s.id
            JOIN users u ON s.user_id = u.id
            WHERE e.course_id = ? AND e.status = 'active'
            ORDER BY u.last_name
        ", [$courseId]);
    }

    public function getStudentEnrollments($studentId) {
        return $this->query("
            SELECT e.*, c.code as course_code, c.name as course_name, c.credit_units
            FROM enrollments e
            JOIN courses c ON e.course_id = c.id
            WHERE e.student_id = ? AND e.status = 'active'
        ", [$studentId]);
    }
}

class CourseAssignment extends Model {
    protected $table = 'course_assignments';

    public function getLecturerCourses($lecturerId) {
        return $this->query("
            SELECT ca.*, c.code as course_code, c.name as course_name, c.credit_units,
            d.name as department_name
            FROM course_assignments ca
            JOIN courses c ON ca.course_id = c.id
            JOIN departments d ON c.department_id = d.id
            WHERE ca.lecturer_id = ?
            ORDER BY c.code
        ", [$lecturerId]);
    }
}

class TimetableModel extends Model {
    protected $table = 'timetable';

    public function getTimetableWithDetails() {
        return $this->query("
            SELECT t.*, c.code as course_code, c.name as course_name,
            u.first_name, u.last_name, l.title as lecturer_title
            FROM timetable t
            JOIN courses c ON t.course_id = c.id
            JOIN lecturers l ON t.lecturer_id = l.id
            JOIN users u ON l.user_id = u.id
            WHERE t.status = 'active'
            ORDER BY FIELD(t.day_of_week, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), t.start_time
        ");
    }

    public function checkConflict($day, $start, $end, $room, $excludeId = null) {
        $sql = "SELECT * FROM timetable WHERE day_of_week = ? AND room = ? AND status = 'active'
                AND ((start_time < ? AND end_time > ?) OR (start_time < ? AND end_time > ?) OR (start_time >= ? AND end_time <= ?))";
        $params = [$day, $room, $end, $start, $end, $start, $start, $end];
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        return $this->query($sql, $params);
    }

    public function getLecturerTodayClasses($lecturerId) {
        $today = date('l'); // Monday, Tuesday, etc.
        return $this->query("
            SELECT t.*, c.code as course_code, c.name as course_name
            FROM timetable t
            JOIN courses c ON t.course_id = c.id
            WHERE t.lecturer_id = ? AND t.day_of_week = ? AND t.status = 'active'
            ORDER BY t.start_time
        ", [$lecturerId, $today]);
    }

    public function getStudentTimetable($studentId) {
        return $this->query("
            SELECT t.*, c.code as course_code, c.name as course_name,
            u.first_name as lec_fname, u.last_name as lec_lname, l.title as lec_title
            FROM timetable t
            JOIN courses c ON t.course_id = c.id
            JOIN lecturers l ON t.lecturer_id = l.id
            JOIN users u ON l.user_id = u.id
            JOIN enrollments e ON e.course_id = c.id
            WHERE e.student_id = ? AND e.status = 'active' AND t.status = 'active'
            ORDER BY FIELD(t.day_of_week, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), t.start_time
        ", [$studentId]);
    }
}

class AttendanceSession extends Model {
    protected $table = 'attendance_sessions';

    public function getSessionsWithDetails($courseId = null, $lecturerId = null) {
        $sql = "SELECT s.*, c.code as course_code, c.name as course_name,
                u.first_name, u.last_name
                FROM attendance_sessions s
                JOIN courses c ON s.course_id = c.id
                JOIN lecturers l ON s.lecturer_id = l.id
                JOIN users u ON l.user_id = u.id WHERE 1=1";
        $params = [];
        if ($courseId) { $sql .= " AND s.course_id = ?"; $params[] = $courseId; }
        if ($lecturerId) { $sql .= " AND s.lecturer_id = ?"; $params[] = $lecturerId; }
        $sql .= " ORDER BY s.session_date DESC, s.start_time DESC";
        return $this->query($sql, $params);
    }

    public function updateCounts($sessionId) {
        $this->execute("UPDATE attendance_sessions SET
            total_present = (SELECT COUNT(*) FROM attendance_records WHERE session_id = ? AND status = 'present'),
            total_absent = (SELECT COUNT(*) FROM attendance_records WHERE session_id = ? AND status = 'absent'),
            total_late = (SELECT COUNT(*) FROM attendance_records WHERE session_id = ? AND status = 'late'),
            total_excused = (SELECT COUNT(*) FROM attendance_records WHERE session_id = ? AND status = 'excused')
            WHERE id = ?",
            [$sessionId, $sessionId, $sessionId, $sessionId, $sessionId]
        );
    }
}

class AttendanceRecord extends Model {
    protected $table = 'attendance_records';

    public function getSessionRecords($sessionId) {
        return $this->query("
            SELECT ar.*, s.student_id as reg_no, u.first_name, u.last_name
            FROM attendance_records ar
            JOIN students s ON ar.student_id = s.id
            JOIN users u ON s.user_id = u.id
            WHERE ar.session_id = ?
            ORDER BY u.last_name, u.first_name
        ", [$sessionId]);
    }

    public function getStudentAttendance($studentId, $courseId = null) {
        $sql = "SELECT ar.*, ass.session_date, ass.start_time, c.code as course_code, c.name as course_name
                FROM attendance_records ar
                JOIN attendance_sessions ass ON ar.session_id = ass.id
                JOIN courses c ON ass.course_id = c.id
                WHERE ar.student_id = ?";
        $params = [$studentId];
        if ($courseId) { $sql .= " AND ass.course_id = ?"; $params[] = $courseId; }
        $sql .= " ORDER BY ass.session_date DESC";
        return $this->query($sql, $params);
    }

    public function getAttendancePercentage($studentId, $courseId) {
        $result = $this->query("
            SELECT
                COUNT(*) as total,
                SUM(CASE WHEN ar.status IN ('present','late') THEN 1 ELSE 0 END) as attended
            FROM attendance_records ar
            JOIN attendance_sessions ass ON ar.session_id = ass.id
            WHERE ar.student_id = ? AND ass.course_id = ?
        ", [$studentId, $courseId]);
        if ($result && $result[0]['total'] > 0) {
            return round(($result[0]['attended'] / $result[0]['total']) * 100, 1);
        }
        return 0;
    }

    public function checkDuplicate($sessionId, $studentId) {
        return $this->findOneBy('session_id', $sessionId) ?
            $this->query("SELECT * FROM attendance_records WHERE session_id = ? AND student_id = ?", [$sessionId, $studentId]) : [];
    }
}

class Notification extends Model {
    protected $table = 'notifications';

    public function getUnreadCount($userId) {
        return $this->count('user_id = ? AND is_read = 0', [$userId]);
    }

    public function getUserNotifications($userId, $limit = 20) {
        return $this->query("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?", [$userId, $limit]);
    }

    public function markAsRead($id) {
        return $this->update($id, ['is_read' => 1]);
    }

    public function markAllRead($userId) {
        return $this->execute("UPDATE notifications SET is_read = 1 WHERE user_id = ?", [$userId]);
    }
}

class AuditLog extends Model {
    protected $table = 'audit_logs';

    public function getLogsWithUser($limit = 100) {
        return $this->query("
            SELECT al.*, u.first_name, u.last_name, u.email
            FROM audit_logs al
            LEFT JOIN users u ON al.user_id = u.id
            ORDER BY al.created_at DESC
            LIMIT ?
        ", [$limit]);
    }
}

class Setting extends Model {
    protected $table = 'settings';

    public function getByKey($key) {
        return $this->findOneBy('setting_key', $key);
    }

    public function updateByKey($key, $value) {
        return $this->execute("UPDATE settings SET setting_value = ? WHERE setting_key = ?", [$value, $key]);
    }
}
