<?php
/**
 * Authentication Controller
 */
require_once __DIR__ . '/../config/config.php';

class AuthController {

    public function login() {
        if (isLoggedIn()) {
            header('Location: ' . BASE_URL . '/index.php?page=dashboard');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Verify CSRF
            if (!verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
                setFlash('danger', 'Invalid security token. Please try again.');
                header('Location: ' . BASE_URL . '/index.php?page=login');
                exit;
            }

            $email = clean($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if (!$user) {
                setFlash('danger', 'Invalid email or password.');
                header('Location: ' . BASE_URL . '/index.php?page=login');
                exit;
            }

            // Check if account is locked
            if ($userModel->isLocked($user)) {
                $lockMinutes = ceil((strtotime($user['locked_until']) - time()) / 60);
                setFlash('danger', "Account is locked. Try again in {$lockMinutes} minutes.");
                header('Location: ' . BASE_URL . '/index.php?page=login');
                exit;
            }

            // Check if inactive
            if ($user['status'] === 'inactive') {
                setFlash('danger', 'Your account has been deactivated. Contact admin.');
                header('Location: ' . BASE_URL . '/index.php?page=login');
                exit;
            }

            // Verify password
            if (!password_verify($password, $user['password'])) {
                $userModel->incrementLoginAttempts($user['id']);
                $attempts = $user['login_attempts'] + 1;
                $maxAttempts = (int)getSetting('max_login_attempts', MAX_LOGIN_ATTEMPTS);

                if ($attempts >= $maxAttempts) {
                    $lockDuration = (int)getSetting('lockout_duration_minutes', LOCKOUT_DURATION);
                    $userModel->lockAccount($user['id'], $lockDuration);
                    setFlash('danger', "Too many failed attempts. Account locked for {$lockDuration} minutes.");
                    auditLog('account_locked', 'users', $user['id']);
                } else {
                    $remaining = $maxAttempts - $attempts;
                    setFlash('danger', "Invalid password. {$remaining} attempts remaining.");
                }
                header('Location: ' . BASE_URL . '/index.php?page=login');
                exit;
            }

            // Successful login
            $userModel->resetLoginAttempts($user['id']);
            $userModel->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);

            // Get role name
            $pdo = getDBConnection();
            $roleStmt = $pdo->prepare("SELECT name FROM roles WHERE id = ?");
            $roleStmt->execute([$user['role_id']]);
            $role = $roleStmt->fetch();

            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = [
                'id' => $user['id'],
                'email' => $user['email'],
                'first_name' => $user['first_name'],
                'last_name' => $user['last_name'],
                'photo' => $user['photo'],
                'role_id' => $user['role_id']
            ];
            $_SESSION['role'] = $role['name'];

            // Regenerate session ID for security
            session_regenerate_id(true);

            // Regenerate CSRF token
            unset($_SESSION[CSRF_TOKEN_NAME]);
            generateCSRFToken();

            auditLog('login', 'users', $user['id']);
            setFlash('success', 'Welcome back, ' . $user['first_name'] . '!');
            header('Location: ' . BASE_URL . '/index.php?page=dashboard');
            exit;
        }

        // Show login form
        include __DIR__ . '/../views/auth/login.php';
    }

    public function logout() {
        if (isLoggedIn()) {
            auditLog('logout', 'users', $_SESSION['user_id']);
        }
        session_unset();
        session_destroy();
        session_start();
        setFlash('success', 'You have been logged out successfully.');
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;
    }

    public function forgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
                setFlash('danger', 'Invalid security token.');
                header('Location: ' . BASE_URL . '/index.php?page=forgot-password');
                exit;
            }

            $email = clean($_POST['email'] ?? '');
            $userModel = new User();
            $user = $userModel->findByEmail($email);

            // Always show success to prevent email enumeration
            setFlash('success', 'If an account exists with that email, a password reset link has been sent.');

            if ($user) {
                $token = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

                $pdo = getDBConnection();
                $stmt = $pdo->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)");
                $stmt->execute([$user['id'], $token, $expires]);

                auditLog('password_reset_requested', 'users', $user['id']);

                // In production, email the link. For dev, store in session for demo.
                $_SESSION['reset_token_demo'] = $token;
                $_SESSION['reset_email_demo'] = $email;
            }

            header('Location: ' . BASE_URL . '/index.php?page=forgot-password');
            exit;
        }

        include __DIR__ . '/../views/auth/forgot_password.php';
    }

    public function resetPassword() {
        $token = $_GET['token'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
                setFlash('danger', 'Invalid security token.');
                header('Location: ' . BASE_URL . '/index.php?page=login');
                exit;
            }

            $token = $_POST['token'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            if (strlen($password) < PASSWORD_MIN_LENGTH) {
                setFlash('danger', 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters.');
                header('Location: ' . BASE_URL . '/index.php?page=reset-password&token=' . $token);
                exit;
            }

            if ($password !== $confirm) {
                setFlash('danger', 'Passwords do not match.');
                header('Location: ' . BASE_URL . '/index.php?page=reset-password&token=' . $token);
                exit;
            }

            $pdo = getDBConnection();
            $stmt = $pdo->prepare("SELECT * FROM password_resets WHERE token = ? AND used = 0 AND expires_at > NOW()");
            $stmt->execute([$token]);
            $reset = $stmt->fetch();

            if (!$reset) {
                setFlash('danger', 'Invalid or expired reset token.');
                header('Location: ' . BASE_URL . '/index.php?page=forgot-password');
                exit;
            }

            // Update password
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $userModel = new User();
            $userModel->update($reset['user_id'], ['password' => $hash]);

            // Mark token as used
            $pdo->prepare("UPDATE password_resets SET used = 1 WHERE id = ?")->execute([$reset['id']]);

            auditLog('password_reset', 'users', $reset['user_id']);
            setFlash('success', 'Password has been reset successfully. Please login.');
            header('Location: ' . BASE_URL . '/index.php?page=login');
            exit;
        }

        include __DIR__ . '/../views/auth/reset_password.php';
    }
}
