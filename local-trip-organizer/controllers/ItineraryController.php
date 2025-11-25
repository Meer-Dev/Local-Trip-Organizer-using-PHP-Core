<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../models/Itinerary.php';
require_once __DIR__ . '/../models/Trip.php';

/**
 * Itinerary Controller
 * Handles itinerary planning and activity management
 */
class ItineraryController {
    private $itineraryModel;
    private $tripModel;
    
    public function __construct() {
        $this->itineraryModel = new Itinerary();
        $this->tripModel = new Trip();
    }
    
    /**
     * Show itinerary planner
     */
    public function showPlanner() {
        requireLogin();
        
        $trip_id = intval($_GET['trip_id'] ?? 0);
        
        if (!$trip_id || !$this->tripModel->isOwner($trip_id, $_SESSION['user_id'])) {
            setFlash('error', 'Trip not found or access denied');
            redirect('index.php?page=dashboard');
        }
        
        $trip = $this->tripModel->getTripById($trip_id);
        $itinerary = $this->itineraryModel->getGroupedByDays($trip_id);
        
        require_once __DIR__ . '/../views/trips/itinerary.php';
    }
    
    /**
     * Add itinerary item
     */
    public function add() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            return;
        }
        
        $trip_id = intval($_POST['trip_id']);
        
        if (!$this->tripModel->isOwner($trip_id, $_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }
        
        $data = [
            'trip_id' => $trip_id,
            'day_number' => intval($_POST['day_number']),
            'activity_date' => sanitize($_POST['activity_date']),
            'place_name' => sanitize($_POST['place_name']),
            'place_address' => sanitize($_POST['place_address'] ?? ''),
            'latitude' => floatval($_POST['latitude'] ?? 0) ?: null,
            'longitude' => floatval($_POST['longitude'] ?? 0) ?: null,
            'start_time' => sanitize($_POST['start_time'] ?? ''),
            'end_time' => sanitize($_POST['end_time'] ?? ''),
            'description' => sanitize($_POST['description'] ?? ''),
            'category' => sanitize($_POST['category'] ?? 'attraction'),
            'order_index' => intval($_POST['order_index'] ?? 0)
        ];
        
        $id = $this->itineraryModel->add($data);
        
        if ($id) {
            echo json_encode(['success' => true, 'message' => 'Activity added', 'id' => $id]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add activity']);
        }
    }
    
    /**
     * Update itinerary item
     */
    public function update() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            return;
        }
        
        $id = intval($_POST['id']);
        $item = $this->itineraryModel->getById($id);
        
        if (!$item || !$this->tripModel->isOwner($item['trip_id'], $_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }
        
        $data = [
            'day_number' => intval($_POST['day_number']),
            'activity_date' => sanitize($_POST['activity_date']),
            'place_name' => sanitize($_POST['place_name']),
            'place_address' => sanitize($_POST['place_address']),
            'latitude' => floatval($_POST['latitude']) ?: null,
            'longitude' => floatval($_POST['longitude']) ?: null,
            'start_time' => sanitize($_POST['start_time']),
            'end_time' => sanitize($_POST['end_time']),
            'description' => sanitize($_POST['description']),
            'category' => sanitize($_POST['category']),
            'order_index' => intval($_POST['order_index'])
        ];
        
        if ($this->itineraryModel->update($id, $data)) {
            echo json_encode(['success' => true, 'message' => 'Activity updated']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update activity']);
        }
    }
    
    /**
     * Delete itinerary item
     */
    public function delete() {
        requireLogin();
        
        $id = intval($_GET['id'] ?? 0);
        $item = $this->itineraryModel->getById($id);
        
        if (!$item || !$this->tripModel->isOwner($item['trip_id'], $_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }
        
        if ($this->itineraryModel->delete($id)) {
            echo json_encode(['success' => true, 'message' => 'Activity deleted']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete activity']);
        }
    }
}
?>
