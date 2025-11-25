<?php
require_once __DIR__ . '/../classes/Database.php';

/**
 * Transport Model
 * Manages transport options and recommendations
 */
class Transport {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Get all transport options
     */
    public function getAll() {
        $query = "SELECT * FROM transport_options WHERE is_active = 1 ORDER BY city, type, rating DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll();
    }
    
    /**
     * Get transport by city
     */
    public function getByCity($city) {
        $query = "SELECT * FROM transport_options WHERE city = ? AND is_active = 1 ORDER BY type, rating DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$city]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get transport by type
     */
    public function getByType($type) {
        $query = "SELECT * FROM transport_options WHERE type = ? AND is_active = 1 ORDER BY city, rating DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$type]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get transport by ID
     */
    public function getById($id) {
        $query = "SELECT * FROM transport_options WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Search transport options
     */
    public function search($city = '', $type = '') {
        $query = "SELECT * FROM transport_options WHERE is_active = 1";
        $params = [];
        
        if ($city) {
            $query .= " AND city = ?";
            $params[] = $city;
        }
        
        if ($type) {
            $query .= " AND type = ?";
            $params[] = $type;
        }
        
        $query .= " ORDER BY rating DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Get unique cities with transport
     */
    public function getCities() {
        $query = "SELECT DISTINCT city FROM transport_options WHERE is_active = 1 ORDER BY city";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    /**
     * Add new transport option (Admin)
     */
    public function create($data) {
        $query = "INSERT INTO transport_options (city, type, name, route, price_range, 
                  contact, schedule, duration, description, rating) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $data['city'],
            $data['type'],
            $data['name'],
            $data['route'] ?? null,
            $data['price_range'] ?? null,
            $data['contact'] ?? null,
            $data['schedule'] ?? null,
            $data['duration'] ?? null,
            $data['description'] ?? null,
            $data['rating'] ?? 0.0
        ]);
    }
    
    /**
     * Update transport option (Admin)
     */
    public function update($id, $data) {
        $query = "UPDATE transport_options SET city = ?, type = ?, name = ?, route = ?, 
                  price_range = ?, contact = ?, schedule = ?, duration = ?, description = ?, 
                  rating = ? WHERE id = ?";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $data['city'],
            $data['type'],
            $data['name'],
            $data['route'] ?? null,
            $data['price_range'] ?? null,
            $data['contact'] ?? null,
            $data['schedule'] ?? null,
            $data['duration'] ?? null,
            $data['description'] ?? null,
            $data['rating'] ?? 0.0,
            $id
        ]);
    }
    
    /**
     * Delete transport option (Admin)
     */
    public function delete($id) {
        $query = "UPDATE transport_options SET is_active = 0 WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
    
    /**
     * Get statistics
     */
    public function getStats() {
        $query = "SELECT 
                    COUNT(*) as total,
                    COUNT(DISTINCT city) as cities,
                    AVG(rating) as avg_rating,
                    SUM(CASE WHEN type = 'bus' THEN 1 ELSE 0 END) as bus_count,
                    SUM(CASE WHEN type = 'train' THEN 1 ELSE 0 END) as train_count,
                    SUM(CASE WHEN type = 'taxi' THEN 1 ELSE 0 END) as taxi_count,
                    SUM(CASE WHEN type = 'airline' THEN 1 ELSE 0 END) as airline_count,
                    SUM(CASE WHEN type = 'rental' THEN 1 ELSE 0 END) as rental_count
                  FROM transport_options WHERE is_active = 1";
        $stmt = $this->db->query($query);
        return $stmt->fetch();
    }
}
?>
