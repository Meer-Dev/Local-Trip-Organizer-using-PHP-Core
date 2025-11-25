<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../models/Trip.php';
require_once __DIR__ . '/../models/Itinerary.php';
require_once __DIR__ . '/../models/Expense.php';

/**
 * Trip Controller
 * Handles trip management operations
 */
class TripController {
    private $tripModel;
    private $itineraryModel;
    private $expenseModel;
    
    public function __construct() {
        $this->tripModel = new Trip();
        $this->itineraryModel = new Itinerary();
        $this->expenseModel = new Expense();
    }
    
    /**
     * Show create trip page
     */
    public function showCreate() {
        requireLogin();
        require_once __DIR__ . '/../views/trips/create_trip.php';
    }
    
    /**
     * Create new trip
     */
    public function create() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=create_trip');
        }
        
        $title = sanitize($_POST['title']);
        $city = sanitize($_POST['city']);
        $start_date = sanitize($_POST['start_date']);
        $end_date = sanitize($_POST['end_date']);
        $budget = floatval($_POST['budget'] ?? 0);
        $description = sanitize($_POST['description'] ?? '');
        
        // Validation
        if (empty($title) || empty($city) || empty($start_date) || empty($end_date)) {
            setFlash('error', 'Please fill in all required fields');
            redirect('index.php?page=create_trip');
        }
        
        if (strtotime($end_date) < strtotime($start_date)) {
            setFlash('error', 'End date must be after start date');
            redirect('index.php?page=create_trip');
        }
        
        $data = [
            'user_id' => $_SESSION['user_id'],
            'title' => $title,
            'city' => $city,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'budget' => $budget,
            'description' => $description,
            'status' => 'planning'
        ];
        
        $trip_id = $this->tripModel->create($data);
        
        if ($trip_id) {
            setFlash('success', 'Trip created successfully!');
            redirect('index.php?page=view_trip&id=' . $trip_id);
        } else {
            setFlash('error', 'Failed to create trip');
            redirect('index.php?page=create_trip');
        }
    }
    
    /**
     * View trip details
     */
    public function view() {
        requireLogin();
        
        $trip_id = intval($_GET['id'] ?? 0);
        
        if (!$trip_id) {
            setFlash('error', 'Invalid trip');
            redirect('index.php?page=dashboard');
        }
        
        $trip = $this->tripModel->getTripById($trip_id);
        
        if (!$trip || !$this->tripModel->isOwner($trip_id, $_SESSION['user_id'])) {
            setFlash('error', 'Trip not found or access denied');
            redirect('index.php?page=dashboard');
        }
        
        $itinerary = $this->itineraryModel->getGroupedByDays($trip_id);
        $expenses = $this->expenseModel->getTripExpenses($trip_id);
        $expense_summary = $this->expenseModel->getByCategory($trip_id);
        $total_expenses = $this->expenseModel->getTotal($trip_id);
        
        require_once __DIR__ . '/../views/trips/view_trip.php';
    }
    
    /**
     * Show edit trip page
     */
    public function showEdit() {
        requireLogin();
        
        $trip_id = intval($_GET['id'] ?? 0);
        
        if (!$trip_id || !$this->tripModel->isOwner($trip_id, $_SESSION['user_id'])) {
            setFlash('error', 'Trip not found or access denied');
            redirect('index.php?page=dashboard');
        }
        
        $trip = $this->tripModel->getTripById($trip_id);
        require_once __DIR__ . '/../views/trips/edit_trip.php';
    }
    
    /**
     * Update trip
     */
    public function update() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=dashboard');
        }
        
        $trip_id = intval($_POST['trip_id']);
        
        if (!$this->tripModel->isOwner($trip_id, $_SESSION['user_id'])) {
            setFlash('error', 'Access denied');
            redirect('index.php?page=dashboard');
        }
        
        $data = [
            'title' => sanitize($_POST['title']),
            'city' => sanitize($_POST['city']),
            'start_date' => sanitize($_POST['start_date']),
            'end_date' => sanitize($_POST['end_date']),
            'budget' => floatval($_POST['budget']),
            'description' => sanitize($_POST['description']),
            'status' => sanitize($_POST['status'])
        ];
        
        if ($this->tripModel->update($trip_id, $data)) {
            setFlash('success', 'Trip updated successfully');
        } else {
            setFlash('error', 'Failed to update trip');
        }
        
        redirect('index.php?page=view_trip&id=' . $trip_id);
    }
    
    /**
     * Delete trip
     */
    public function delete() {
        requireLogin();
        
        $trip_id = intval($_GET['id'] ?? 0);
        
        if (!$trip_id || !$this->tripModel->isOwner($trip_id, $_SESSION['user_id'])) {
            setFlash('error', 'Trip not found or access denied');
            redirect('index.php?page=dashboard');
        }
        
        if ($this->tripModel->delete($trip_id, $_SESSION['user_id'])) {
            setFlash('success', 'Trip deleted successfully');
        } else {
            setFlash('error', 'Failed to delete trip');
        }
        
        redirect('index.php?page=dashboard');
    }
}
?>
