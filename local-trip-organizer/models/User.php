<?php
require_once __DIR__ . '/../classes/Database.php';

/**
 * User Model
 * Handles user authentication and profile management
 */
class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Register new user
     * @param array $data
     * @return int|false User ID or false
     */
    public function register($data) {
        $query = "INSERT INTO users (name, email, password, phone) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        
        $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
        
        if ($stmt->execute([
            $data['name'],
            $data['email'],
            $hashed_password,
            $data['phone'] ?? null
        ])) {
            return $this->db->lastInsertId();
        }
        
        return false;
    }
    
    /**
     * Login user
     * @param string $email
     * @param string $password
     * @return array|false User data or false
     */
    public function login($email, $password) {
        $query = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }
    
    /**
     * Get user by ID
     * @param int $id
     * @return array|false
     */
    public function getUserById($id) {
        $query = "SELECT id, name, email, phone, profile_image, is_admin, created_at FROM users WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Get user by email
     * @param string $email
     * @return array|false
     */
    public function getUserByEmail($email) {
        $query = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
    
    /**
     * Update user profile
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateProfile($id, $data) {
        $query = "UPDATE users SET name = ?, phone = ?";
        $params = [$data['name'], $data['phone'] ?? null];
        
        if (isset($data['profile_image'])) {
            $query .= ", profile_image = ?";
            $params[] = $data['profile_image'];
        }
        
        $query .= " WHERE id = ?";
        $params[] = $id;
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute($params);
    }
    
    /**
     * Update password
     * @param int $id
     * @param string $new_password
     * @return bool
     */
    public function updatePassword($id, $new_password) {
        $query = "UPDATE users SET password = ? WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        return $stmt->execute([$hashed_password, $id]);
    }
    
    /**
     * Check if email exists
     * @param string $email
     * @return bool
     */
    public function emailExists($email) {
        $query = "SELECT COUNT(*) as count FROM users WHERE email = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$email]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
    
    /**
     * Get all users (admin)
     * @return array
     */
    public function getAllUsers() {
        $query = "SELECT id, name, email, phone, is_admin, created_at FROM users ORDER BY created_at DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll();
    }
    
    /**
     * Delete user
     * @param int $id
     * @return bool
     */
    public function deleteUser($id) {
        $query = "DELETE FROM users WHERE id = ? AND is_admin = 0";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
    
    /**
     * Get user statistics
     * @param int $user_id
     * @return array
     */
    public function getUserStats($user_id) {
        $query = "SELECT 
                    COUNT(DISTINCT t.id) as total_trips,
                    COUNT(DISTINCT CASE WHEN t.status = 'completed' THEN t.id END) as completed_trips,
                    COUNT(DISTINCT CASE WHEN t.status = 'ongoing' THEN t.id END) as ongoing_trips,
                    COALESCE(SUM(e.amount), 0) as total_expenses
                  FROM users u
                  LEFT JOIN trips t ON u.id = t.user_id
                  LEFT JOIN expenses e ON t.id = e.trip_id
                  WHERE u.id = ?
                  GROUP BY u.id";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    }
}
?>
