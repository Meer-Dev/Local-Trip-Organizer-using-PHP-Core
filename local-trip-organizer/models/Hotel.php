<?php
require_once __DIR__ . '/../classes/Database.php';

/**
 * Hotel Model
 * Manages hotel recommendations
 */
class Hotel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Get all hotels
     */
    public function getAll() {
        $query = "SELECT * FROM hotels WHERE is_active = 1 ORDER BY city, rating DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll();
    }
    
    /**
     * Get hotels by city
     */
    public function getByCity($city) {
        $query = "SELECT * FROM hotels WHERE city = ? AND is_active = 1 ORDER BY rating DESC, category";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$city]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get hotels by category
     */
    public function getByCategory($category) {
        $query = "SELECT * FROM hotels WHERE category = ? AND is_active = 1 ORDER BY city, rating DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$category]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get hotel by ID
     */
    public function getById($id) {
        $query = "SELECT * FROM hotels WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Search hotels
     */
    public function search($city = '', $category = '') {
        $query = "SELECT * FROM hotels WHERE is_active = 1";
        $params = [];
        
        if ($city) {
            $query .= " AND city = ?";
            $params[] = $city;
        }
        
        if ($category) {
            $query .= " AND category = ?";
            $params[] = $category;
        }
        
        $query .= " ORDER BY rating DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Get unique cities with hotels
     */
    public function getCities() {
        $query = "SELECT DISTINCT city FROM hotels WHERE is_active = 1 ORDER BY city";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    /**
     * Add new hotel (Admin)
     */
    public function create($data) {
        $query = "INSERT INTO hotels (city, name, category, address, phone, email, price_range, 
                  rating, amenities, description, latitude, longitude, image_url, website) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $data['city'],
            $data['name'],
            $data['category'],
            $data['address'] ?? null,
            $data['phone'] ?? null,
            $data['email'] ?? null,
            $data['price_range'] ?? null,
            $data['rating'] ?? 0.0,
            $data['amenities'] ?? null,
            $data['description'] ?? null,
            $data['latitude'] ?? null,
            $data['longitude'] ?? null,
            $data['image_url'] ?? null,
            $data['website'] ?? null
        ]);
    }
    
    /**
     * Update hotel (Admin)
     */
    public function update($id, $data) {
        $query = "UPDATE hotels SET city = ?, name = ?, category = ?, address = ?, 
                  phone = ?, email = ?, price_range = ?, rating = ?, amenities = ?, 
                  description = ?, latitude = ?, longitude = ?, image_url = ?, website = ? 
                  WHERE id = ?";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $data['city'],
            $data['name'],
            $data['category'],
            $data['address'] ?? null,
            $data['phone'] ?? null,
            $data['email'] ?? null,
            $data['price_range'] ?? null,
            $data['rating'] ?? 0.0,
            $data['amenities'] ?? null,
            $data['description'] ?? null,
            $data['latitude'] ?? null,
            $data['longitude'] ?? null,
            $data['image_url'] ?? null,
            $data['website'] ?? null,
            $id
        ]);
    }
    
    /**
     * Delete hotel (Admin)
     */
    public function delete($id) {
        $query = "UPDATE hotels SET is_active = 0 WHERE id = ?";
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
                    SUM(CASE WHEN category = 'budget' THEN 1 ELSE 0 END) as budget_count,
                    SUM(CASE WHEN category = 'mid-range' THEN 1 ELSE 0 END) as midrange_count,
                    SUM(CASE WHEN category = 'luxury' THEN 1 ELSE 0 END) as luxury_count
                  FROM hotels WHERE is_active = 1";
        $stmt = $this->db->query($query);
        return $stmt->fetch();
    }
}
?>
