<?php
/**
 * Admin Controller - CRUD operations for all admin-managed entities
 */
require_once __DIR__ . '/../config/config.php';

class AdminController {

    public function __construct() {
        requireRole('admin');
    }

    // ============== DEPARTMENTS ==============
    public function departments() {
        $action = $_GET['action'] ?? 'index';
        $model = new Department();

        if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) { setFlash('danger', 'Invalid token.'); header('Location: ' . BASE_URL . '/index.php?page=departments'); exit; }
            $data = [
                'name' => trim($_POST['name']),
                'code' => strtoupper(trim($_POST['code'])),
                'head_of_dept' => trim($_POST['head_of_dept'] ?? ''),
                'status' => trim($_POST['status'] ?? 'active')
            ];
            $id = $_POST['id'] ?? '';
            if ($id) { $model->update($id, $data); auditLog('department_updated', 'departments', $id); setFlash('success', 'Department updated.'); }
            else { $newId = $model->insert($data); auditLog('department_created', 'departments', $newId); setFlash('success', 'Department created.'); }
            header('Location: ' . BASE_URL . '/index.php?page=departments'); exit;
        }

        if ($action === 'delete' && isset($_GET['id'])) {
            $model->delete($_GET['id']); auditLog('department_deleted', 'departments', $_GET['id']);
            setFlash('success', 'Department deleted.'); header('Location: ' . BASE_URL . '/index.php?page=departments'); exit;
        }

        $departments = $model->findAll('name ASC');
        $editDept = ($action === 'edit' && isset($_GET['id'])) ? $model->findById($_GET['id']) : null;
        include __DIR__ . '/../views/admin/departments.php';
    }

    // ============== COURSES ==============
    public function courses() {
        $action = $_GET['action'] ?? 'index';
        $model = new Course();
        $deptModel = new Department();

        if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) { setFlash('danger', 'Invalid token.'); header('Location: ' . BASE_URL . '/index.php?page=courses'); exit; }
            $data = [
                'code' => strtoupper(trim($_POST['code'])),
                'name' => trim($_POST['name']),
                'credit_units' => (int)$_POST['credit_units'],
                'department_id' => (int)$_POST['department_id'],
                'semester' => trim($_POST['semester']),
                'year_of_study' => (int)$_POST['year_of_study'],
                'status' => trim($_POST['status'] ?? 'active')
            ];
            $id = $_POST['id'] ?? '';
            if ($id) { $model->update($id, $data); auditLog('course_updated', 'courses', $id); setFlash('success', 'Course updated.'); }
            else { $newId = $model->insert($data); auditLog('course_created', 'courses', $newId); setFlash('success', 'Course created.'); }
            header('Location: ' . BASE_URL . '/index.php?page=courses'); exit;
        }

        if ($action === 'delete' && isset($_GET['id'])) {
            $model->delete($_GET['id']); auditLog('course_deleted', 'courses', $_GET['id']);
            setFlash('success', 'Course deleted.'); header('Location: ' . BASE_URL . '/index.php?page=courses'); exit;
        }

        $courses = $model->getCoursesWithDepartment();
        $departments = $deptModel->findAll('name ASC');
        $editCourse = ($action === 'edit' && isset($_GET['id'])) ? $model->findById($_GET['id']) : null;
        include __DIR__ . '/../views/admin/courses.php';
    }

    // ============== STUDENTS ==============
    public function students() {
        $action = $_GET['action'] ?? 'index';
        $model = new StudentModel();
        $userModel = new User();
        $deptModel = new Department();

        if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) { setFlash('danger', 'Invalid token.'); header('Location: ' . BASE_URL . '/index.php?page=students'); exit; }

            $id = $_POST['id'] ?? '';

            if ($id) {
                // Update existing
                $student = $model->findById($id);
                $userModel->update($student['user_id'], [
                    'first_name' => trim($_POST['first_name']),
                    'last_name' => trim($_POST['last_name']),
                    'email' => trim($_POST['email']),
                    'phone' => trim($_POST['phone'] ?? ''),
                    'status' => trim($_POST['status'] ?? 'active')
                ]);
                $model->update($id, [
                    'student_id' => trim($_POST['student_id']),
                    'department_id' => (int)$_POST['department_id'],
                    'year_of_study' => (int)$_POST['year_of_study'],
                    'gender' => trim($_POST['gender'] ?? ''),
                    'pin_code' => trim($_POST['pin_code'] ?? '')
                ]);

                // Handle photo
                $this->handlePhotoUpload($student['user_id']);

                auditLog('student_updated', 'students', $id);
                setFlash('success', 'Student updated.');
            } else {
                // Create new
                $password = password_hash($_POST['password'] ?? 'Student@123', PASSWORD_BCRYPT);
                $userId = $userModel->insert([
                    'email' => trim($_POST['email']),
                    'password' => $password,
                    'role_id' => 3,
                    'first_name' => trim($_POST['first_name']),
                    'last_name' => trim($_POST['last_name']),
                    'phone' => trim($_POST['phone'] ?? ''),
                    'status' => 'active'
                ]);
                $pin = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
                $studentId = $model->insert([
                    'user_id' => $userId,
                    'student_id' => trim($_POST['student_id']),
                    'department_id' => (int)$_POST['department_id'],
                    'year_of_study' => (int)$_POST['year_of_study'],
                    'gender' => trim($_POST['gender'] ?? ''),
                    'pin_code' => trim($_POST['pin_code'] ?? $pin),
                    'enrollment_date' => date('Y-m-d')
                ]);

                $this->handlePhotoUpload($userId);

                auditLog('student_created', 'students', $studentId);
                setFlash('success', 'Student created. Default password: Student@123');
            }
            header('Location: ' . BASE_URL . '/index.php?page=students'); exit;
        }

        if ($action === 'delete' && isset($_GET['id'])) {
            $student = $model->findById($_GET['id']);
            if ($student) { $userModel->delete($student['user_id']); }
            auditLog('student_deleted', 'students', $_GET['id']);
            setFlash('success', 'Student deleted.'); header('Location: ' . BASE_URL . '/index.php?page=students'); exit;
        }

        // CSV Import
        if ($action === 'import' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->importStudentsCSV(); return;
        }

        $students = $model->getStudentsWithUser();
        $departments = $deptModel->findAll('name ASC');
        $editStudent = null;
        if ($action === 'edit' && isset($_GET['id'])) {
            $s = $model->findById($_GET['id']);
            if ($s) {
                $u = $userModel->findById($s['user_id']);
                $editStudent = array_merge($s, $u);
            }
        }
        include __DIR__ . '/../views/admin/students.php';
    }

    // ============== LECTURERS ==============
    public function lecturers() {
        $action = $_GET['action'] ?? 'index';
        $model = new LecturerModel();
        $userModel = new User();
        $deptModel = new Department();

        if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) { setFlash('danger', 'Invalid token.'); header('Location: ' . BASE_URL . '/index.php?page=lecturers'); exit; }

            $id = $_POST['id'] ?? '';

            if ($id) {
                $lecturer = $model->findById($id);
                $userModel->update($lecturer['user_id'], [
                    'first_name' => trim($_POST['first_name']),
                    'last_name' => trim($_POST['last_name']),
                    'email' => trim($_POST['email']),
                    'phone' => trim($_POST['phone'] ?? ''),
                    'status' => trim($_POST['status'] ?? 'active')
                ]);
                $model->update($id, [
                    'staff_id' => trim($_POST['staff_id']),
                    'department_id' => (int)$_POST['department_id'],
                    'title' => trim($_POST['title'] ?? 'Mr.'),
                    'specialization' => trim($_POST['specialization'] ?? ''),
                    'qualification' => trim($_POST['qualification'] ?? '')
                ]);
                $this->handlePhotoUpload($lecturer['user_id']);
                auditLog('lecturer_updated', 'lecturers', $id);
                setFlash('success', 'Lecturer updated.');
            } else {
                $password = password_hash($_POST['password'] ?? 'Lecturer@123', PASSWORD_BCRYPT);
                $userId = $userModel->insert([
                    'email' => trim($_POST['email']),
                    'password' => $password,
                    'role_id' => 2,
                    'first_name' => trim($_POST['first_name']),
                    'last_name' => trim($_POST['last_name']),
                    'phone' => trim($_POST['phone'] ?? ''),
                    'status' => 'active'
                ]);
                $lecId = $model->insert([
                    'user_id' => $userId,
                    'staff_id' => trim($_POST['staff_id']),
                    'department_id' => (int)$_POST['department_id'],
                    'title' => trim($_POST['title'] ?? 'Mr.'),
                    'specialization' => trim($_POST['specialization'] ?? ''),
                    'qualification' => trim($_POST['qualification'] ?? ''),
                    'date_joined' => date('Y-m-d')
                ]);
                $this->handlePhotoUpload($userId);
                auditLog('lecturer_created', 'lecturers', $lecId);
                setFlash('success', 'Lecturer created. Default password: Lecturer@123');
            }
            header('Location: ' . BASE_URL . '/index.php?page=lecturers'); exit;
        }

        if ($action === 'delete' && isset($_GET['id'])) {
            $lecturer = $model->findById($_GET['id']);
            if ($lecturer) { $userModel->delete($lecturer['user_id']); }
            auditLog('lecturer_deleted', 'lecturers', $_GET['id']);
            setFlash('success', 'Lecturer deleted.'); header('Location: ' . BASE_URL . '/index.php?page=lecturers'); exit;
        }

        $lecturers = $model->getLecturersWithUser();
        $departments = $deptModel->findAll('name ASC');
        $editLecturer = null;
        if ($action === 'edit' && isset($_GET['id'])) {
            $l = $model->findById($_GET['id']);
            if ($l) { $u = $userModel->findById($l['user_id']); $editLecturer = array_merge($l, $u); }
        }
        include __DIR__ . '/../views/admin/lecturers.php';
    }

    // ============== ENROLLMENTS ==============
    public function enrollments() {
        $action = $_GET['action'] ?? 'index';
        $model = new Enrollment();
        $courseModel = new Course();
        $studentModel = new StudentModel();

        if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) { setFlash('danger', 'Invalid token.'); header('Location: ' . BASE_URL . '/index.php?page=enrollments'); exit; }
            $data = ['student_id' => (int)$_POST['student_id'], 'course_id' => (int)$_POST['course_id'],
                     'academic_year' => clean($_POST['academic_year'] ?? getSetting('academic_year')),
                     'semester' => clean($_POST['semester'] ?? '1'), 'status' => 'active'];
            // Check duplicate
            $existing = $model->query("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ? AND academic_year = ?",
                [$data['student_id'], $data['course_id'], $data['academic_year']]);
            if (!empty($existing)) { setFlash('warning', 'Student already enrolled.'); }
            else { $model->insert($data); auditLog('enrollment_created', 'enrollments'); setFlash('success', 'Student enrolled successfully.'); }
            header('Location: ' . BASE_URL . '/index.php?page=enrollments'); exit;
        }

        if ($action === 'delete' && isset($_GET['id'])) {
            $model->delete($_GET['id']); setFlash('success', 'Enrollment removed.');
            header('Location: ' . BASE_URL . '/index.php?page=enrollments'); exit;
        }

        $pdo = getDBConnection();
        $enrollments = $pdo->query("
            SELECT e.*, s.student_id as reg_no, u.first_name, u.last_name,
            c.code as course_code, c.name as course_name
            FROM enrollments e
            JOIN students s ON e.student_id = s.id
            JOIN users u ON s.user_id = u.id
            JOIN courses c ON e.course_id = c.id
            ORDER BY e.created_at DESC
        ")->fetchAll();

        $courses = $courseModel->findAll('code ASC');
        $students = $studentModel->getStudentsWithUser();
        include __DIR__ . '/../views/admin/enrollments.php';
    }

    // ============== COURSE ASSIGNMENTS ==============
    public function assignments() {
        $action = $_GET['action'] ?? 'index';
        $model = new CourseAssignment();
        $courseModel = new Course();
        $lecModel = new LecturerModel();

        if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) { setFlash('danger', 'Invalid token.'); header('Location: ' . BASE_URL . '/index.php?page=assignments'); exit; }
            $data = ['course_id' => (int)$_POST['course_id'], 'lecturer_id' => (int)$_POST['lecturer_id'],
                     'academic_year' => clean($_POST['academic_year'] ?? getSetting('academic_year'))];
            $existing = $model->query("SELECT id FROM course_assignments WHERE course_id = ? AND lecturer_id = ?", [$data['course_id'], $data['lecturer_id']]);
            if (!empty($existing)) { setFlash('warning', 'Assignment already exists.'); }
            else { $model->insert($data); setFlash('success', 'Course assigned successfully.'); }
            header('Location: ' . BASE_URL . '/index.php?page=assignments'); exit;
        }

        if ($action === 'delete' && isset($_GET['id'])) {
            $model->delete($_GET['id']); setFlash('success', 'Assignment removed.');
            header('Location: ' . BASE_URL . '/index.php?page=assignments'); exit;
        }

        $pdo = getDBConnection();
        $assignments = $pdo->query("
            SELECT ca.*, c.code as course_code, c.name as course_name,
            u.first_name, u.last_name, l.title, l.staff_id
            FROM course_assignments ca
            JOIN courses c ON ca.course_id = c.id
            JOIN lecturers l ON ca.lecturer_id = l.id
            JOIN users u ON l.user_id = u.id
            ORDER BY c.code
        ")->fetchAll();

        $courses = $courseModel->findAll('code ASC');
        $lecturers = $lecModel->getLecturersWithUser();
        include __DIR__ . '/../views/admin/assignments.php';
    }

    // ============== TIMETABLE ==============
    public function timetable() {
        $action = $_GET['action'] ?? 'index';
        $model = new TimetableModel();
        $courseModel = new Course();
        $lecModel = new LecturerModel();

        if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) { setFlash('danger', 'Invalid token.'); header('Location: ' . BASE_URL . '/index.php?page=timetable'); exit; }
            $data = ['course_id' => (int)$_POST['course_id'], 'lecturer_id' => (int)$_POST['lecturer_id'],
                     'day_of_week' => clean($_POST['day_of_week']), 'start_time' => clean($_POST['start_time']),
                     'end_time' => clean($_POST['end_time']), 'room' => clean($_POST['room'] ?? ''),
                     'semester' => clean($_POST['semester'] ?? '1'), 'academic_year' => clean($_POST['academic_year'] ?? getSetting('academic_year'))];
            $id = $_POST['id'] ?? '';

            // Check conflict
            $conflicts = $model->checkConflict($data['day_of_week'], $data['start_time'], $data['end_time'], $data['room'], $id ?: null);
            if (!empty($conflicts) && $data['room']) {
                setFlash('danger', 'Room conflict detected! ' . $data['room'] . ' is already booked at this time.');
                header('Location: ' . BASE_URL . '/index.php?page=timetable'); exit;
            }

            if ($id) { $model->update($id, $data); setFlash('success', 'Timetable updated.'); }
            else { $model->insert($data); setFlash('success', 'Timetable entry created.'); }
            header('Location: ' . BASE_URL . '/index.php?page=timetable'); exit;
        }

        if ($action === 'delete' && isset($_GET['id'])) {
            $model->delete($_GET['id']); setFlash('success', 'Timetable entry deleted.');
            header('Location: ' . BASE_URL . '/index.php?page=timetable'); exit;
        }

        $timetable = $model->getTimetableWithDetails();
        $courses = $courseModel->findAll('code ASC');
        $lecturers = $lecModel->getLecturersWithUser();
        $editEntry = ($action === 'edit' && isset($_GET['id'])) ? $model->findById($_GET['id']) : null;
        include __DIR__ . '/../views/admin/timetable.php';
    }

    // ============== SETTINGS ==============
    public function settings() {
        $model = new Setting();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) { setFlash('danger', 'Invalid token.'); header('Location: ' . BASE_URL . '/index.php?page=settings'); exit; }
            $fields = ['site_name', 'late_threshold_minutes', 'max_login_attempts', 'lockout_duration_minutes',
                       'attendance_auto_close', 'low_attendance_threshold', 'academic_year', 'current_semester',
                       'allow_student_registration', 'smtp_host', 'smtp_port', 'smtp_user', 'smtp_pass'];
            foreach ($fields as $f) {
                if (isset($_POST[$f])) { $model->updateByKey($f, clean($_POST[$f])); }
            }
            auditLog('settings_updated', 'settings');
            setFlash('success', 'Settings updated successfully.');
            header('Location: ' . BASE_URL . '/index.php?page=settings'); exit;
        }

        $settings = [];
        foreach ($model->findAll('setting_key ASC') as $s) { $settings[$s['setting_key']] = $s['setting_value']; }
        include __DIR__ . '/../views/admin/settings.php';
    }

    // ============== BACKUP ==============
    public function backup() {
        $action = $_GET['action'] ?? 'index';

        if ($action === 'download') {
            $this->downloadBackup();
            return;
        }

        include __DIR__ . '/../views/admin/backup.php';
    }

    // ============== AUDIT LOGS ==============
    public function auditLogs() {
        $model = new AuditLog();
        $logs = $model->getLogsWithUser(200);
        include __DIR__ . '/../views/admin/audit_logs.php';
    }

    // ============== USERS ==============
    public function users() {
        $model = new User();
        $users = $model->query("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id ORDER BY u.created_at DESC");
        include __DIR__ . '/../views/admin/users.php';
    }

    // ============== HELPERS ==============
    private function handlePhotoUpload($userId) {
        if (!empty($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['photo'];
            if (!in_array($file['type'], ALLOWED_IMAGE_TYPES)) { return; }
            if ($file['size'] > MAX_FILE_SIZE) { return; }

            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'user_' . $userId . '_' . time() . '.' . $ext;
            $uploadDir = BASE_PATH . '/uploads/photos/';
            if (!is_dir($uploadDir)) { mkdir($uploadDir, 0755, true); }

            if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                $userModel = new User();
                $userModel->update($userId, ['photo' => $filename]);
            }
        }
    }

    private function importStudentsCSV() {
        if (!verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) { setFlash('danger', 'Invalid token.'); header('Location: ' . BASE_URL . '/index.php?page=students'); exit; }

        if (empty($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            setFlash('danger', 'Please upload a CSV file.'); header('Location: ' . BASE_URL . '/index.php?page=students'); exit;
        }

        $file = fopen($_FILES['csv_file']['tmp_name'], 'r');
        $header = fgetcsv($file); // Skip header row
        $count = 0; $errors = 0;
        $userModel = new User();
        $studentModel = new StudentModel();

        while (($row = fgetcsv($file)) !== false) {
            try {
                if (count($row) < 5) { $errors++; continue; }
                // Expected: student_id, first_name, last_name, email, department_id
                $email = clean($row[3]);
                if ($userModel->findByEmail($email)) { $errors++; continue; }

                $password = password_hash('Student@123', PASSWORD_BCRYPT);
                $userId = $userModel->insert([
                    'email' => $email, 'password' => $password, 'role_id' => 3,
                    'first_name' => clean($row[1]), 'last_name' => clean($row[2]), 'status' => 'active'
                ]);
                $pin = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
                $studentModel->insert([
                    'user_id' => $userId, 'student_id' => clean($row[0]),
                    'department_id' => (int)$row[4], 'year_of_study' => (int)($row[5] ?? 1),
                    'pin_code' => $pin, 'enrollment_date' => date('Y-m-d')
                ]);
                $count++;
            } catch (Exception $e) { $errors++; }
        }
        fclose($file);

        auditLog('students_imported', 'students', null, null, ['count' => $count]);
        setFlash('success', "Imported {$count} students. {$errors} errors.");
        header('Location: ' . BASE_URL . '/index.php?page=students'); exit;
    }

    private function downloadBackup() {
        $filename = 'backup_' . date('Y-m-d_His') . '.sql';
        $mysqldump = 'C:\\xampp\\mysql\\bin\\mysqldump.exe';

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        if (file_exists($mysqldump)) {
            passthru("{$mysqldump} --user=" . DB_USER . " --password=" . DB_PASS . " --host=" . DB_HOST . " " . DB_NAME);
        } else {
            // Manual backup fallback
            $pdo = getDBConnection();
            $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
            echo "-- Smart Attendance Backup\n-- Date: " . date('Y-m-d H:i:s') . "\n\n";
            foreach ($tables as $table) {
                $create = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch();
                echo "DROP TABLE IF EXISTS `{$table}`;\n" . $create['Create Table'] . ";\n\n";
                $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll();
                foreach ($rows as $row) {
                    $values = array_map(function($v) use ($pdo) { return $v === null ? 'NULL' : $pdo->quote($v); }, $row);
                    echo "INSERT INTO `{$table}` VALUES(" . implode(',', $values) . ");\n";
                }
                echo "\n";
            }
        }
        exit;
    }
}
