<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Trip.php';
require_once __DIR__ . '/../models/Recommendation.php';

/**
 * Admin Controller
 * Handles admin panel operations
 */
class AdminController {
    private $userModel;
    private $tripModel;
    private $recommendationModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->tripModel = new Trip();
        $this->recommendationModel = new Recommendation();
    }
    
    /**
     * Show admin dashboard
     */
    public function showDashboard() {
        requireAdmin();
        
        // Get statistics
        $total_users = count($this->userModel->getAllUsers());
        $all_trips = $this->tripModel->getAllTrips();
        $total_trips = count($all_trips);
        
        // Calculate statistics
        $stats = [
            'total_users' => $total_users,
            'total_trips' => $total_trips,
            'active_trips' => count(array_filter($all_trips, function($trip) {
                return $trip['status'] == 'ongoing';
            })),
            'completed_trips' => count(array_filter($all_trips, function($trip) {
                return $trip['status'] == 'completed';
            }))
        ];
        
        // Get popular cities
        $cities = [];
        foreach ($all_trips as $trip) {
            $city = $trip['city'];
            if (!isset($cities[$city])) {
                $cities[$city] = 0;
            }
            $cities[$city]++;
        }
        arsort($cities);
        $popular_cities = array_slice($cities, 0, 10, true);
        
        // Recent trips
        $recent_trips = array_slice($all_trips, 0, 10);
        
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }
    
    /**
     * Show users management
     */
    public function showUsers() {
        requireAdmin();
        
        $users = $this->userModel->getAllUsers();
        require_once __DIR__ . '/../views/admin/users.php';
    }
    
    /**
     * Show trips management
     */
    public function showTrips() {
        requireAdmin();
        
        $trips = $this->tripModel->getAllTrips();
        require_once __DIR__ . '/../views/admin/trips.php';
    }
    
    /**
     * Show recommendations management
     */
    public function showRecommendations() {
        requireAdmin();
        
        $recommendations = $this->recommendationModel->getAll();
        require_once __DIR__ . '/../views/admin/recommendations.php';
    }
    
    /**
     * Add recommendation
     */
    public function addRecommendation() {
        requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=admin_recommendations');
        }
        
        $data = [
            'city' => sanitize($_POST['city']),
            'place_name' => sanitize($_POST['place_name']),
            'category' => sanitize($_POST['category']),
            'description' => sanitize($_POST['description'] ?? ''),
            'address' => sanitize($_POST['address'] ?? ''),
            'latitude' => floatval($_POST['latitude'] ?? 0) ?: null,
            'longitude' => floatval($_POST['longitude'] ?? 0) ?: null,
            'rating' => floatval($_POST['rating'] ?? 0)
        ];
        
        if ($this->recommendationModel->add($data)) {
            setFlash('success', 'Recommendation added successfully');
        } else {
            setFlash('error', 'Failed to add recommendation');
        }
        
        redirect('index.php?page=admin_recommendations');
    }
    
    /**
     * Delete recommendation
     */
    public function deleteRecommendation() {
        requireAdmin();
        
        $id = intval($_GET['id'] ?? 0);
        
        if ($this->recommendationModel->delete($id)) {
            setFlash('success', 'Recommendation deleted successfully');
        } else {
            setFlash('error', 'Failed to delete recommendation');
        }
        
        redirect('index.php?page=admin_recommendations');
    }
    
    /**
     * Delete user
     */
    public function deleteUser() {
        requireAdmin();
        
        $id = intval($_GET['id'] ?? 0);
        
        if ($this->userModel->deleteUser($id)) {
            setFlash('success', 'User deleted successfully');
        } else {
            setFlash('error', 'Failed to delete user');
        }
        
        redirect('index.php?page=admin_users');
    }
}
?>
