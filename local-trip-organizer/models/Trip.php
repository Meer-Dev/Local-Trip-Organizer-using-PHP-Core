<?php
require_once __DIR__ . '/../classes/Database.php';

/**
 * Trip Model
 * Handles trip CRUD operations and management
 */
class Trip {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Create new trip
     * @param array $data
     * @return int|false Trip ID or false
     */
    public function create($data) {
        $query = "INSERT INTO trips (user_id, title, city, start_date, end_date, budget, description, status) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        
        if ($stmt->execute([
            $data['user_id'],
            $data['title'],
            $data['city'],
            $data['start_date'],
            $data['end_date'],
            $data['budget'] ?? 0,
            $data['description'] ?? null,
            $data['status'] ?? 'planning'
        ])) {
            return $this->db->lastInsertId();
        }
        
        return false;
    }
    
    /**
     * Get trip by ID
     * @param int $id
     * @return array|false
     */
    public function getTripById($id) {
        $query = "SELECT t.*, u.name as user_name, u.email as user_email 
                  FROM trips t 
                  JOIN users u ON t.user_id = u.id 
                  WHERE t.id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Get user trips
     * @param int $user_id
     * @param string $status (optional)
     * @return array
     */
    public function getUserTrips($user_id, $status = null) {
        $query = "SELECT * FROM trips WHERE user_id = ?";
        $params = [$user_id];
        
        if ($status) {
            $query .= " AND status = ?";
            $params[] = $status;
        }
        
        $query .= " ORDER BY start_date DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Update trip
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        $query = "UPDATE trips SET 
                  title = ?, 
                  city = ?, 
                  start_date = ?, 
                  end_date = ?, 
                  budget = ?, 
                  description = ?, 
                  status = ? 
                  WHERE id = ?";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $data['title'],
            $data['city'],
            $data['start_date'],
            $data['end_date'],
            $data['budget'],
            $data['description'],
            $data['status'],
            $id
        ]);
    }
    
    /**
     * Delete trip
     * @param int $id
     * @param int $user_id
     * @return bool
     */
    public function delete($id, $user_id) {
        $query = "DELETE FROM trips WHERE id = ? AND user_id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id, $user_id]);
    }
    
    /**
     * Get trip expenses summary
     * @param int $trip_id
     * @return array
     */
    public function getExpensesSummary($trip_id) {
        $query = "SELECT 
                    category,
                    SUM(amount) as total,
                    COUNT(*) as count
                  FROM expenses 
                  WHERE trip_id = ? 
                  GROUP BY category";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$trip_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get total trip expenses
     * @param int $trip_id
     * @return float
     */
    public function getTotalExpenses($trip_id) {
        $query = "SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE trip_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$trip_id]);
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    /**
     * Get trip itinerary count
     * @param int $trip_id
     * @return int
     */
    public function getItineraryCount($trip_id) {
        $query = "SELECT COUNT(*) as count FROM itineraries WHERE trip_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$trip_id]);
        $result = $stmt->fetch();
        return $result['count'];
    }
    
    /**
     * Check if user owns trip
     * @param int $trip_id
     * @param int $user_id
     * @return bool
     */
    public function isOwner($trip_id, $user_id) {
        $query = "SELECT COUNT(*) as count FROM trips WHERE id = ? AND user_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$trip_id, $user_id]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
    
    /**
     * Get all trips (admin)
     * @return array
     */
    public function getAllTrips() {
        $query = "SELECT t.*, u.name as user_name 
                  FROM trips t 
                  JOIN users u ON t.user_id = u.id 
                  ORDER BY t.created_at DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll();
    }
    
    /**
     * Get upcoming trips
     * @param int $user_id
     * @return array
     */
    public function getUpcomingTrips($user_id) {
        $query = "SELECT * FROM trips 
                  WHERE user_id = ? 
                  AND start_date >= CURDATE() 
                  AND status != 'cancelled'
                  ORDER BY start_date ASC 
                  LIMIT 5";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Search trips
     * @param int $user_id
     * @param string $keyword
     * @return array
     */
    public function searchTrips($user_id, $keyword) {
        $query = "SELECT * FROM trips 
                  WHERE user_id = ? 
                  AND (title LIKE ? OR city LIKE ? OR description LIKE ?)
                  ORDER BY start_date DESC";
        
        $search = "%{$keyword}%";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$user_id, $search, $search, $search]);
        return $stmt->fetchAll();
    }
}
?>
