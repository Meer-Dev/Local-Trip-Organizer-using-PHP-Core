<?php
$page_title = 'Notifications';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../models/Notification.php';

requireLogin();

$notificationModel = new Notification();

// Handle actions
if (isset($_GET['action'])) {
    if ($_GET['action'] === 'mark_read' && isset($_GET['id'])) {
        $notificationModel->markAsRead($_GET['id'], $_SESSION['user_id']);
        redirect('index.php?page=notifications');
    } elseif ($_GET['action'] === 'mark_all_read') {
        $notificationModel->markAllAsRead($_SESSION['user_id']);
        setFlash('success', 'All notifications marked as read');
        redirect('index.php?page=notifications');
    } elseif ($_GET['action'] === 'delete' && isset($_GET['id'])) {
        $notificationModel->delete($_GET['id'], $_SESSION['user_id']);
        setFlash('success', 'Notification deleted');
        redirect('index.php?page=notifications');
    }
}

$notifications = $notificationModel->getUserNotifications($_SESSION['user_id'], 50);
$unread_count = $notificationModel->getUnreadCount($_SESSION['user_id']);
?>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="fw-bold">
                <i class="fas fa-bell text-primary me-2"></i>
                Notifications
            </h2>
            <p class="text-muted">Stay updated with your trips and activities</p>
        </div>
        <div class="col-md-4 text-end">
            <?php if ($unread_count > 0): ?>
                <a href="?page=notifications&action=mark_all_read" class="btn btn-outline-primary">
                    <i class="fas fa-check-double me-1"></i> Mark All as Read
                </a>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if (empty($notifications)): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No notifications yet</h5>
                <p class="text-muted">We'll notify you about your trips and activities here</p>
            </div>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="list-group list-group-flush">
                <?php foreach ($notifications as $notification): ?>
                    <div class="list-group-item <?php echo $notification['is_read'] ? '' : 'bg-light'; ?>">
                        <div class="d-flex w-100 justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center mb-2">
                                    <?php
                                    $icon_class = [
                                        'trip_reminder' => 'fa-plane text-primary',
                                        'activity_reminder' => 'fa-calendar-check text-success',
                                        'expense_alert' => 'fa-exclamation-triangle text-warning',
                                        'system' => 'fa-info-circle text-info',
                                        'share' => 'fa-share-alt text-secondary'
                                    ];
                                    $icon = $icon_class[$notification['type']] ?? 'fa-bell text-muted';
                                    ?>
                                    <i class="fas <?php echo $icon; ?> me-2"></i>
                                    <h6 class="mb-0 <?php echo $notification['is_read'] ? 'text-muted' : 'fw-bold'; ?>">
                                        <?php echo htmlspecialchars($notification['title']); ?>
                                    </h6>
                                    <?php if (!$notification['is_read']): ?>
                                        <span class="badge bg-primary ms-2">New</span>
                                    <?php endif; ?>
                                </div>
                                <p class="mb-2 text-muted small">
                                    <?php echo htmlspecialchars($notification['message']); ?>
                                </p>
                                <div class="d-flex gap-2 align-items-center">
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        <?php echo timeAgo($notification['created_at']); ?>
                                    </small>
                                    <?php if ($notification['link']): ?>
                                        <a href="<?php echo htmlspecialchars($notification['link']); ?>" class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>
                                    <?php endif; ?>
                                    <?php if (!$notification['is_read']): ?>
                                        <a href="?page=notifications&action=mark_read&id=<?php echo $notification['id']; ?>" class="btn btn-sm btn-outline-secondary">
                                            Mark as Read
                                        </a>
                                    <?php endif; ?>
                                    <a href="?page=notifications&action=delete&id=<?php echo $notification['id']; ?>" 
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Delete this notification?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
