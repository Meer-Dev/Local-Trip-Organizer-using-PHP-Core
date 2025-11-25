<?php
require_once __DIR__ . '/../classes/Database.php';

/**
 * Itinerary Model
 * Handles itinerary and activity management
 */
class Itinerary {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Add itinerary item
     * @param array $data
     * @return int|false
     */
    public function add($data) {
        $query = "INSERT INTO itineraries 
                  (trip_id, day_number, activity_date, place_name, place_address, 
                   latitude, longitude, start_time, end_time, description, category, order_index) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($query);
        
        if ($stmt->execute([
            $data['trip_id'],
            $data['day_number'],
            $data['activity_date'],
            $data['place_name'],
            $data['place_address'] ?? null,
            $data['latitude'] ?? null,
            $data['longitude'] ?? null,
            $data['start_time'] ?? null,
            $data['end_time'] ?? null,
            $data['description'] ?? null,
            $data['category'] ?? 'attraction',
            $data['order_index'] ?? 0
        ])) {
            return $this->db->lastInsertId();
        }
        
        return false;
    }
    
    /**
     * Get trip itinerary
     * @param int $trip_id
     * @return array
     */
    public function getTripItinerary($trip_id) {
        $query = "SELECT * FROM itineraries 
                  WHERE trip_id = ? 
                  ORDER BY day_number ASC, order_index ASC, start_time ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$trip_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get itinerary by day
     * @param int $trip_id
     * @param int $day_number
     * @return array
     */
    public function getByDay($trip_id, $day_number) {
        $query = "SELECT * FROM itineraries 
                  WHERE trip_id = ? AND day_number = ? 
                  ORDER BY order_index ASC, start_time ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$trip_id, $day_number]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get itinerary item by ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $query = "SELECT * FROM itineraries WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Update itinerary item
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        $query = "UPDATE itineraries SET 
                  day_number = ?, 
                  activity_date = ?, 
                  place_name = ?, 
                  place_address = ?, 
                  latitude = ?, 
                  longitude = ?, 
                  start_time = ?, 
                  end_time = ?, 
                  description = ?, 
                  category = ?, 
                  order_index = ? 
                  WHERE id = ?";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $data['day_number'],
            $data['activity_date'],
            $data['place_name'],
            $data['place_address'],
            $data['latitude'],
            $data['longitude'],
            $data['start_time'],
            $data['end_time'],
            $data['description'],
            $data['category'],
            $data['order_index'],
            $id
        ]);
    }
    
    /**
     * Delete itinerary item
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $query = "DELETE FROM itineraries WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
    
    /**
     * Update order
     * @param int $id
     * @param int $order_index
     * @return bool
     */
    public function updateOrder($id, $order_index) {
        $query = "UPDATE itineraries SET order_index = ? WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$order_index, $id]);
    }
    
    /**
     * Set reminder
     * @param int $id
     * @param bool $status
     * @return bool
     */
    public function setReminder($id, $status) {
        $query = "UPDATE itineraries SET reminder_set = ? WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$status ? 1 : 0, $id]);
    }
    
    /**
     * Get itinerary grouped by days
     * @param int $trip_id
     * @return array
     */
    public function getGroupedByDays($trip_id) {
        $query = "SELECT * FROM itineraries 
                  WHERE trip_id = ? 
                  ORDER BY day_number ASC, order_index ASC, start_time ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$trip_id]);
        $items = $stmt->fetchAll();
        
        $grouped = [];
        foreach ($items as $item) {
            $day = $item['day_number'];
            if (!isset($grouped[$day])) {
                $grouped[$day] = [];
            }
            $grouped[$day][] = $item;
        }
        
        return $grouped;
    }
    
    /**
     * Get locations for map
     * @param int $trip_id
     * @return array
     */
    public function getLocationsForMap($trip_id) {
        $query = "SELECT id, place_name, latitude, longitude, category 
                  FROM itineraries 
                  WHERE trip_id = ? 
                  AND latitude IS NOT NULL 
                  AND longitude IS NOT NULL 
                  ORDER BY day_number ASC, order_index ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$trip_id]);
        return $stmt->fetchAll();
    }
}
?>
