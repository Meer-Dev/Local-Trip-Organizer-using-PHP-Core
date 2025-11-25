<?php
require_once __DIR__ . '/../classes/Database.php';

/**
 * Recommendation Model
 * Handles city-based recommendations
 */
class Recommendation {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Get recommendations by city
     * @param string $city
     * @param string $category (optional)
     * @return array
     */
    public function getByCity($city, $category = null) {
        $query = "SELECT * FROM recommendations WHERE city = ? AND is_active = 1";
        $params = [$city];
        
        if ($category) {
            $query .= " AND category = ?";
            $params[] = $category;
        }
        
        $query .= " ORDER BY rating DESC, place_name ASC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Get all recommendations
     * @return array
     */
    public function getAll() {
        $query = "SELECT * FROM recommendations ORDER BY city ASC, rating DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll();
    }
    
    /**
     * Get recommendation by ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $query = "SELECT * FROM recommendations WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Add recommendation
     * @param array $data
     * @return int|false
     */
    public function add($data) {
        $query = "INSERT INTO recommendations 
                  (city, place_name, category, description, address, latitude, longitude, rating, image_url) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($query);
        
        if ($stmt->execute([
            $data['city'],
            $data['place_name'],
            $data['category'],
            $data['description'] ?? null,
            $data['address'] ?? null,
            $data['latitude'] ?? null,
            $data['longitude'] ?? null,
            $data['rating'] ?? 0,
            $data['image_url'] ?? null
        ])) {
            return $this->db->lastInsertId();
        }
        
        return false;
    }
    
    /**
     * Update recommendation
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        $query = "UPDATE recommendations SET 
                  city = ?, 
                  place_name = ?, 
                  category = ?, 
                  description = ?, 
                  address = ?, 
                  latitude = ?, 
                  longitude = ?, 
                  rating = ?, 
                  image_url = ? 
                  WHERE id = ?";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $data['city'],
            $data['place_name'],
            $data['category'],
            $data['description'],
            $data['address'],
            $data['latitude'],
            $data['longitude'],
            $data['rating'],
            $data['image_url'],
            $id
        ]);
    }
    
    /**
     * Delete recommendation
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $query = "DELETE FROM recommendations WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
    
    /**
     * Toggle active status
     * @param int $id
     * @return bool
     */
    public function toggleActive($id) {
        $query = "UPDATE recommendations SET is_active = NOT is_active WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
    
    /**
     * Get popular cities
     * @return array
     */
    public function getPopularCities() {
        $query = "SELECT city, COUNT(*) as count 
                  FROM recommendations 
                  WHERE is_active = 1 
                  GROUP BY city 
                  ORDER BY count DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll();
    }
    
    /**
     * Search recommendations
     * @param string $keyword
     * @return array
     */
    public function search($keyword) {
        $query = "SELECT * FROM recommendations 
                  WHERE (place_name LIKE ? OR city LIKE ? OR description LIKE ?) 
                  AND is_active = 1 
                  ORDER BY rating DESC";
        
        $search = "%{$keyword}%";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$search, $search, $search]);
        return $stmt->fetchAll();
    }
}
?>
