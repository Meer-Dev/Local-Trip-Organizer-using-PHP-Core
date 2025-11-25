<?php
/**
 * API Endpoint Handler
 * Handles AJAX requests for dynamic operations
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/helpers.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$endpoint = $_GET['endpoint'] ?? '';

switch ($endpoint) {
    // Itinerary API
    case 'add_itinerary':
        require_once __DIR__ . '/../controllers/ItineraryController.php';
        $controller = new ItineraryController();
        $controller->add();
        break;
    
    case 'update_itinerary':
        require_once __DIR__ . '/../controllers/ItineraryController.php';
        $controller = new ItineraryController();
        $controller->update();
        break;
    
    case 'delete_itinerary':
        require_once __DIR__ . '/../controllers/ItineraryController.php';
        $controller = new ItineraryController();
        $controller->delete();
        break;
    
    // Expense API
    case 'add_expense':
        require_once __DIR__ . '/../controllers/ExpenseController.php';
        $controller = new ExpenseController();
        $controller->add();
        break;
    
    case 'update_expense':
        require_once __DIR__ . '/../controllers/ExpenseController.php';
        $controller = new ExpenseController();
        $controller->update();
        break;
    
    case 'delete_expense':
        require_once __DIR__ . '/../controllers/ExpenseController.php';
        $controller = new ExpenseController();
        $controller->delete();
        break;
    
    case 'add_member':
        require_once __DIR__ . '/../controllers/ExpenseController.php';
        $controller = new ExpenseController();
        $controller->addMember();
        break;
    
    // Recommendations API
    case 'get_recommendations':
        require_once __DIR__ . '/../models/Recommendation.php';
        $recommendationModel = new Recommendation();
        $city = sanitize($_GET['city'] ?? '');
        $category = sanitize($_GET['category'] ?? '');
        
        if ($city) {
            $recommendations = $recommendationModel->getByCity($city, $category ?: null);
            echo json_encode(['success' => true, 'data' => $recommendations]);
        } else {
            echo json_encode(['success' => false, 'message' => 'City required']);
        }
        break;
    
    // Search API
    case 'search_trips':
        require_once __DIR__ . '/../models/Trip.php';
        $tripModel = new Trip();
        $keyword = sanitize($_GET['q'] ?? '');
        
        if ($keyword) {
            $results = $tripModel->searchTrips($_SESSION['user_id'], $keyword);
            echo json_encode(['success' => true, 'data' => $results]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Search keyword required']);
        }
        break;
    
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid endpoint']);
        break;
}
?>
