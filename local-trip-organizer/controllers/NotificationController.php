<?php
require_once __DIR__ . '/../models/Notification.php';

class NotificationController {
    private $notificationModel;

    public function __construct() {
        $this->notificationModel = new Notification();
    }

    /**
     * Show notifications page
     */
    public function index() {
        requireLogin();
        
        $notifications = $this->notificationModel->getUserNotifications($_SESSION['user_id'], 50);
        $unread_count = $this->notificationModel->getUnreadCount($_SESSION['user_id']);
        
        require_once __DIR__ . '/../views/user/notifications.php';
    }

    /**
     * Mark notification as read
     */
    public function markRead() {
        requireLogin();
        
        $id = $_GET['id'] ?? 0;
        if ($id) {
            $this->notificationModel->markAsRead($id, $_SESSION['user_id']);
        }
        
        redirect('index.php?page=notifications');
    }

    /**
     * Mark all notifications as read
     */
    public function markAllRead() {
        requireLogin();
        
        $this->notificationModel->markAllAsRead($_SESSION['user_id']);
        setFlash('success', 'All notifications marked as read');
        
        redirect('index.php?page=notifications');
    }

    /**
     * Delete notification
     */
    public function delete() {
        requireLogin();
        
        $id = $_GET['id'] ?? 0;
        if ($id) {
            $this->notificationModel->delete($id, $_SESSION['user_id']);
            setFlash('success', 'Notification deleted');
        }
        
        redirect('index.php?page=notifications');
    }
}
