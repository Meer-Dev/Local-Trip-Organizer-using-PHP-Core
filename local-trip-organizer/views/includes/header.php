<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Local Trip Organizer'; ?> - <?php echo APP_NAME; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/responsive.css?v=<?php echo time(); ?>">
    
    <?php if (isset($include_maps) && $include_maps): ?>
    <!-- Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo GOOGLE_MAPS_API_KEY; ?>&libraries=places"></script>
    <?php endif; ?>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark glass sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="<?php echo APP_URL; ?>/index.php">
                <i class="fas fa-plane-departure me-2"></i>
                <?php echo APP_NAME; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <?php if (isLoggedIn()): ?>
                    <ul class="navbar-nav ms-auto">
                        <?php if (isAdmin()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo APP_URL; ?>/index.php?page=admin_dashboard">
                                    <i class="fas fa-chart-line me-1"></i> Admin Dashboard
                                </a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo APP_URL; ?>/index.php?page=dashboard">
                                    <i class="fas fa-home me-1"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo APP_URL; ?>/index.php?page=create_trip">
                                    <i class="fas fa-plus-circle me-1"></i> New Trip
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo APP_URL; ?>/index.php?page=hotels">
                                    <i class="fas fa-hotel me-1"></i> Hotels
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo APP_URL; ?>/index.php?page=transport">
                                    <i class="fas fa-bus me-1"></i> Transport
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <!-- Notifications Bell -->
                        <?php
                        if (!isAdmin()) {
                            try {
                                require_once __DIR__ . '/../../models/Notification.php';
                                $notifModel = new Notification();
                                $unread_count = $notifModel->getUnreadCount($_SESSION['user_id']);
                                $recent_notifications = $notifModel->getUserNotifications($_SESSION['user_id'], 5);
                            } catch (Exception $e) {
                                // Table doesn't exist yet, set defaults
                                $unread_count = 0;
                                $recent_notifications = [];
                            }
                        }
                        ?>
                        <?php if (!isAdmin()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link position-relative" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-bell"></i>
                                <?php if ($unread_count > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        <?php echo $unread_count > 9 ? '9+' : $unread_count; ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" style="min-width: 320px; max-height: 400px; overflow-y: auto;">
                                <li class="dropdown-header d-flex justify-content-between align-items-center">
                                    <span>Notifications</span>
                                    <?php if ($unread_count > 0): ?>
                                        <a href="<?php echo APP_URL; ?>/index.php?page=notifications" class="badge bg-primary text-decoration-none">
                                            View All
                                        </a>
                                    <?php endif; ?>
                                </li>
                                <?php if (empty($recent_notifications)): ?>
                                    <li class="dropdown-item text-center text-muted py-3">
                                        <i class="fas fa-bell-slash mb-2"></i><br>
                                        No notifications
                                    </li>
                                <?php else: ?>
                                    <?php foreach ($recent_notifications as $notif): ?>
                                        <li>
                                            <a class="dropdown-item <?php echo $notif['is_read'] ? '' : 'bg-light'; ?>" 
                                               href="<?php echo APP_URL; ?>/index.php?page=notifications">
                                                <div class="d-flex">
                                                    <div class="flex-shrink-0">
                                                        <?php
                                                        $icon_map = [
                                                            'trip_reminder' => 'fa-plane text-primary',
                                                            'activity_reminder' => 'fa-calendar-check text-success',
                                                            'expense_alert' => 'fa-exclamation-triangle text-warning',
                                                            'system' => 'fa-info-circle text-info'
                                                        ];
                                                        $icon = $icon_map[$notif['type']] ?? 'fa-bell text-muted';
                                                        ?>
                                                        <i class="fas <?php echo $icon; ?>"></i>
                                                    </div>
                                                    <div class="flex-grow-1 ms-2">
                                                        <div class="fw-semibold small"><?php echo htmlspecialchars(truncate($notif['title'], 40)); ?></div>
                                                        <div class="text-muted" style="font-size: 0.75rem;"><?php echo timeAgo($notif['created_at']); ?></div>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item text-center small text-primary" href="<?php echo APP_URL; ?>/index.php?page=notifications">
                                            View All Notifications
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </li>
                        <?php endif; ?>
                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i>
                                <?php echo $_SESSION['user_name']; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?php echo APP_URL; ?>/index.php?page=profile">
                                    <i class="fas fa-user me-2"></i> Profile
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="<?php echo APP_URL; ?>/index.php?page=logout">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a></li>
                            </ul>
                        </li>
                    </ul>
                <?php else: ?>
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo APP_URL; ?>/index.php?page=login">
                                <i class="fas fa-sign-in-alt me-1"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-light text-black px-3 ms-2" href="<?php echo APP_URL; ?>/index.php?page=register">
                                Get Started
                            </a>
                        </li>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <!-- Flash Messages -->
    <?php
    $flash = getFlash();
    if ($flash):
    ?>
    <div class="container mt-3">
        <div class="alert alert-<?php echo $flash['type'] === 'error' ? 'danger' : $flash['type']; ?> alert-dismissible fade show" role="alert">
            <i class="fas fa-<?php echo $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'error' ? 'exclamation-circle' : 'info-circle'); ?> me-2"></i>
            <?php echo $flash['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Main Content -->
    <main class="main-content">
