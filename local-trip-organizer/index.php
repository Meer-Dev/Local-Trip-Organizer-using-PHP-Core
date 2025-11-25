<?php
/**
 * Local Trip Organizer - Main Entry Point
 * Handles routing and request dispatching
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/classes/Database.php';

// Get the requested page
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? '';

// Route handling
switch ($page) {
    // Home and Public Pages
    case 'home':
        if (isLoggedIn()) {
            redirect('index.php?page=dashboard');
        } else {
            require_once __DIR__ . '/views/home.php';
        }
        break;
    
    // Authentication Routes
    case 'login':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        if ($action === 'submit') {
            $controller->login();
        } else {
            $controller->showLogin();
        }
        break;
    
    case 'register':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        if ($action === 'submit') {
            $controller->register();
        } else {
            $controller->showRegister();
        }
        break;
    
    case 'logout':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;
    
    case 'profile':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        if ($action === 'update') {
            $controller->updateProfile();
        } else {
            $controller->showProfile();
        }
        break;
    
    // Hotels & Transport
    case 'hotels':
        require_once __DIR__ . '/views/user/hotels.php';
        break;
    
    case 'transport':
        require_once __DIR__ . '/views/user/transport.php';
        break;
    
    // Notifications
    case 'notifications':
        require_once __DIR__ . '/controllers/NotificationController.php';
        $controller = new NotificationController();
        if ($action === 'mark_read') {
            $controller->markRead();
        } elseif ($action === 'mark_all_read') {
            $controller->markAllRead();
        } elseif ($action === 'delete') {
            $controller->delete();
        } else {
            $controller->index();
        }
        break;
    
    // User Dashboard
    case 'dashboard':
        requireLogin();
        require_once __DIR__ . '/models/Trip.php';
        require_once __DIR__ . '/models/User.php';
        $tripModel = new Trip();
        $userModel = new User();
        $trips = $tripModel->getUserTrips($_SESSION['user_id']);
        $upcoming_trips = $tripModel->getUpcomingTrips($_SESSION['user_id']);
        $stats = $userModel->getUserStats($_SESSION['user_id']);
        require_once __DIR__ . '/views/user/dashboard.php';
        break;
    
    // Trip Management Routes
    case 'create_trip':
        require_once __DIR__ . '/controllers/TripController.php';
        $controller = new TripController();
        if ($action === 'submit') {
            $controller->create();
        } else {
            $controller->showCreate();
        }
        break;
    
    case 'view_trip':
        require_once __DIR__ . '/controllers/TripController.php';
        $controller = new TripController();
        $controller->view();
        break;
    
    case 'edit_trip':
        require_once __DIR__ . '/controllers/TripController.php';
        $controller = new TripController();
        if ($action === 'submit') {
            $controller->update();
        } else {
            $controller->showEdit();
        }
        break;
    
    case 'delete_trip':
        require_once __DIR__ . '/controllers/TripController.php';
        $controller = new TripController();
        $controller->delete();
        break;
    
    // Itinerary Routes
    case 'itinerary':
        require_once __DIR__ . '/controllers/ItineraryController.php';
        $controller = new ItineraryController();
        $controller->showPlanner();
        break;
    
    // Expense Routes
    case 'expenses':
        require_once __DIR__ . '/controllers/ExpenseController.php';
        $controller = new ExpenseController();
        $controller->showExpenses();
        break;
    
    // Admin Routes
    case 'admin_dashboard':
        require_once __DIR__ . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->showDashboard();
        break;
    
    case 'admin_users':
        require_once __DIR__ . '/controllers/AdminController.php';
        $controller = new AdminController();
        if ($action === 'delete') {
            $controller->deleteUser();
        } else {
            $controller->showUsers();
        }
        break;
    
    case 'admin_trips':
        require_once __DIR__ . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->showTrips();
        break;
    
    case 'admin_recommendations':
        require_once __DIR__ . '/controllers/AdminController.php';
        $controller = new AdminController();
        if ($action === 'add') {
            $controller->addRecommendation();
        } elseif ($action === 'delete') {
            $controller->deleteRecommendation();
        } else {
            $controller->showRecommendations();
        }
        break;
    
    // Share Routes
    case 'download_pdf':
        require_once __DIR__ . '/controllers/ShareController.php';
        $controller = new ShareController();
        $controller->downloadPDF();
        break;
    
    case 'share_email':
        require_once __DIR__ . '/controllers/ShareController.php';
        $controller = new ShareController();
        if ($action === 'send') {
            $controller->shareViaEmail();
        }
        break;
    
    // API Routes (AJAX)
    case 'api':
        require_once __DIR__ . '/api/api.php';
        break;
    
    // 404 - Page Not Found
    default:
        http_response_code(404);
        echo "<h1>404 - Page Not Found</h1>";
        break;
}
?>
