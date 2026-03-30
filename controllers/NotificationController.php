<?php
/**
 * Notification Controller
 */
require_once __DIR__ . '/../config/config.php';

class NotificationController {

    public function __construct() {
        requireLogin();
    }

    public function index() {
        $action = $_GET['action'] ?? 'index';
        $model = new Notification();

        if ($action === 'mark-all-read') {
            $model->markAllRead($_SESSION['user_id']);
            setFlash('success', 'All notifications marked as read.');
            header('Location: ' . BASE_URL . '/index.php?page=notifications');
            exit;
        }

        if ($action === 'mark-read' && isset($_GET['id'])) {
            $model->markAsRead($_GET['id']);
            $notif = $model->findById($_GET['id']);
            if ($notif && $notif['link']) {
                header('Location: ' . BASE_URL . '/' . $notif['link']);
            } else {
                header('Location: ' . BASE_URL . '/index.php?page=notifications');
            }
            exit;
        }

        if ($action === 'delete' && isset($_GET['id'])) {
            $model->delete($_GET['id']);
            setFlash('success', 'Notification deleted.');
            header('Location: ' . BASE_URL . '/index.php?page=notifications');
            exit;
        }

        $notifications = $model->getUserNotifications($_SESSION['user_id'], 50);
        $pageName = 'Notifications';
        include __DIR__ . '/../views/notifications.php';
    }
}
