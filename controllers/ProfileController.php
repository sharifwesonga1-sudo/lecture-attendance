<?php
/**
 * Profile Controller
 */
require_once __DIR__ . '/../config/config.php';

class ProfileController {

    public function __construct() {
        requireLogin();
    }

    public function index() {
        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
                setFlash('danger', 'Invalid token.');
                header('Location: ' . BASE_URL . '/index.php?page=profile');
                exit;
            }

            $action = $_POST['action'] ?? 'update';

            if ($action === 'update') {
                $userModel->update($user['id'], [
                    'first_name' => clean($_POST['first_name']),
                    'last_name' => clean($_POST['last_name']),
                    'phone' => clean($_POST['phone'] ?? '')
                ]);

                // Handle photo
                if (!empty($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                    $file = $_FILES['photo'];
                    if (in_array($file['type'], ALLOWED_IMAGE_TYPES) && $file['size'] <= MAX_FILE_SIZE) {
                        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                        $filename = 'user_' . $user['id'] . '_' . time() . '.' . $ext;
                        $uploadDir = BASE_PATH . '/uploads/photos/';
                        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                            $userModel->update($user['id'], ['photo' => $filename]);
                        }
                    }
                }

                // Update session
                $_SESSION['user']['first_name'] = clean($_POST['first_name']);
                $_SESSION['user']['last_name'] = clean($_POST['last_name']);

                auditLog('profile_updated', 'users', $user['id']);
                setFlash('success', 'Profile updated successfully.');
            }

            if ($action === 'password') {
                $current = $_POST['current_password'] ?? '';
                $newPass = $_POST['new_password'] ?? '';
                $confirm = $_POST['confirm_password'] ?? '';

                if (!password_verify($current, $user['password'])) {
                    setFlash('danger', 'Current password is incorrect.');
                } elseif (strlen($newPass) < PASSWORD_MIN_LENGTH) {
                    setFlash('danger', 'New password must be at least ' . PASSWORD_MIN_LENGTH . ' characters.');
                } elseif ($newPass !== $confirm) {
                    setFlash('danger', 'New passwords do not match.');
                } else {
                    $userModel->update($user['id'], ['password' => password_hash($newPass, PASSWORD_BCRYPT)]);
                    auditLog('password_changed', 'users', $user['id']);
                    setFlash('success', 'Password changed successfully.');
                }
            }

            header('Location: ' . BASE_URL . '/index.php?page=profile');
            exit;
        }

        // Get role-specific profile
        $profile = null;
        $role = currentRole();
        if ($role === 'student') {
            $sm = new StudentModel();
            $profile = $sm->getStudentByUserId($user['id']);
        } elseif ($role === 'lecturer') {
            $lm = new LecturerModel();
            $profile = $lm->getLecturerByUserId($user['id']);
        }

        $pageName = 'Profile';
        include __DIR__ . '/../views/profile.php';
    }
}
