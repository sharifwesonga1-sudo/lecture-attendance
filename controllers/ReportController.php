<?php
/**
 * Report Controller - Admin-level reporting
 */
require_once __DIR__ . '/../config/config.php';

class ReportController {

    public function __construct() {
        requireRole(['admin', 'lecturer']);
    }

    public function index() {
        $pdo = getDBConnection();

        $courseId = $_GET['course_id'] ?? null;
        $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-d');

        $courses = $pdo->query("SELECT * FROM courses WHERE status = 'active' ORDER BY code")->fetchAll();
        $reportData = [];
        $courseInfo = null;

        if ($courseId) {
            $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
            $stmt->execute([$courseId]);
            $courseInfo = $stmt->fetch();

            $stmt = $pdo->prepare("
                SELECT st.student_id as reg_no, u.first_name, u.last_name, st.id as sid,
                    COUNT(ar.id) as total_sessions,
                    SUM(CASE WHEN ar.status = 'present' THEN 1 ELSE 0 END) as present_count,
                    SUM(CASE WHEN ar.status = 'late' THEN 1 ELSE 0 END) as late_count,
                    SUM(CASE WHEN ar.status = 'absent' THEN 1 ELSE 0 END) as absent_count,
                    SUM(CASE WHEN ar.status = 'excused' THEN 1 ELSE 0 END) as excused_count,
                    ROUND(SUM(CASE WHEN ar.status IN ('present','late') THEN 1 ELSE 0 END) / GREATEST(COUNT(ar.id),1) * 100, 1) as percentage
                FROM students st
                JOIN users u ON st.user_id = u.id
                JOIN enrollments e ON e.student_id = st.id AND e.course_id = ?
                LEFT JOIN attendance_records ar ON ar.student_id = st.id
                LEFT JOIN attendance_sessions ass ON ar.session_id = ass.id AND ass.course_id = ?
                    AND ass.session_date BETWEEN ? AND ?
                WHERE e.status = 'active'
                GROUP BY st.id, st.student_id, u.first_name, u.last_name
                ORDER BY u.last_name
            ");
            $stmt->execute([$courseId, $courseId, $dateFrom, $dateTo]);
            $reportData = $stmt->fetchAll();
        }

        $pageName = 'Reports & Analytics';
        include __DIR__ . '/../views/admin/reports.php';
    }

    public function export() {
        $format = $_GET['format'] ?? 'csv';
        $courseId = (int)($_GET['course_id'] ?? 0);

        if (!$courseId) {
            setFlash('danger', 'Please select a course.');
            header('Location: ' . BASE_URL . '/index.php?page=reports');
            exit;
        }

        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$courseId]);
        $courseInfo = $stmt->fetch();

        $stmt = $pdo->prepare("
            SELECT s.student_id as reg_no, u.first_name, u.last_name,
                COUNT(ar.id) as total_sessions,
                SUM(CASE WHEN ar.status = 'present' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN ar.status = 'late' THEN 1 ELSE 0 END) as late,
                SUM(CASE WHEN ar.status = 'absent' THEN 1 ELSE 0 END) as absent,
                ROUND(SUM(CASE WHEN ar.status IN ('present','late') THEN 1 ELSE 0 END) / GREATEST(COUNT(ar.id),1) * 100, 1) as percentage
            FROM students s
            JOIN users u ON s.user_id = u.id
            JOIN enrollments e ON e.student_id = s.id AND e.course_id = ?
            LEFT JOIN attendance_records ar ON ar.student_id = s.id
            LEFT JOIN attendance_sessions ass ON ar.session_id = ass.id AND ass.course_id = ?
            WHERE e.status = 'active'
            GROUP BY s.id ORDER BY u.last_name
        ");
        $stmt->execute([$courseId, $courseId]);
        $data = $stmt->fetchAll();

        if ($format === 'csv') {
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="attendance_' . $courseInfo['code'] . '_' . date('Y-m-d') . '.csv"');
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Student ID', 'First Name', 'Last Name', 'Total Sessions', 'Present', 'Late', 'Absent', 'Percentage']);
            foreach ($data as $row) {
                fputcsv($output, [$row['reg_no'], $row['first_name'], $row['last_name'], $row['total_sessions'], $row['present'], $row['late'], $row['absent'], $row['percentage'] . '%']);
            }
            fclose($output);
            exit;
        }
    }
}
