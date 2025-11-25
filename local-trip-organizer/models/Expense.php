<?php
require_once __DIR__ . '/../classes/Database.php';

/**
 * Expense Model
 * Handles expense tracking and management
 */
class Expense {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Add expense
     * @param array $data
     * @return int|false
     */
    public function add($data) {
        $query = "INSERT INTO expenses 
                  (trip_id, user_id, category, amount, description, expense_date, is_split, receipt_image) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($query);
        
        if ($stmt->execute([
            $data['trip_id'],
            $data['user_id'],
            $data['category'],
            $data['amount'],
            $data['description'] ?? null,
            $data['expense_date'],
            $data['is_split'] ?? 0,
            $data['receipt_image'] ?? null
        ])) {
            return $this->db->lastInsertId();
        }
        
        return false;
    }
    
    /**
     * Get trip expenses
     * @param int $trip_id
     * @return array
     */
    public function getTripExpenses($trip_id) {
        $query = "SELECT e.*, u.name as user_name 
                  FROM expenses e 
                  JOIN users u ON e.user_id = u.id 
                  WHERE e.trip_id = ? 
                  ORDER BY e.expense_date DESC, e.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$trip_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get expense by ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $query = "SELECT * FROM expenses WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Update expense
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        $query = "UPDATE expenses SET 
                  category = ?, 
                  amount = ?, 
                  description = ?, 
                  expense_date = ? 
                  WHERE id = ?";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $data['category'],
            $data['amount'],
            $data['description'],
            $data['expense_date'],
            $id
        ]);
    }
    
    /**
     * Delete expense
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $query = "DELETE FROM expenses WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
    
    /**
     * Get expenses by category
     * @param int $trip_id
     * @return array
     */
    public function getByCategory($trip_id) {
        $query = "SELECT 
                    category,
                    SUM(amount) as total,
                    COUNT(*) as count
                  FROM expenses 
                  WHERE trip_id = ? 
                  GROUP BY category 
                  ORDER BY total DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$trip_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get total expenses
     * @param int $trip_id
     * @return float
     */
    public function getTotal($trip_id) {
        $query = "SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE trip_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$trip_id]);
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    /**
     * Get expenses by date range
     * @param int $trip_id
     * @param string $start_date
     * @param string $end_date
     * @return array
     */
    public function getByDateRange($trip_id, $start_date, $end_date) {
        $query = "SELECT * FROM expenses 
                  WHERE trip_id = ? 
                  AND expense_date BETWEEN ? AND ? 
                  ORDER BY expense_date DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$trip_id, $start_date, $end_date]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get user expenses for trip
     * @param int $trip_id
     * @param int $user_id
     * @return array
     */
    public function getUserExpenses($trip_id, $user_id) {
        $query = "SELECT * FROM expenses 
                  WHERE trip_id = ? AND user_id = ? 
                  ORDER BY expense_date DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$trip_id, $user_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get expense statistics
     * @param int $trip_id
     * @return array
     */
    public function getStatistics($trip_id) {
        $query = "SELECT 
                    COUNT(*) as total_count,
                    SUM(amount) as total_amount,
                    AVG(amount) as avg_amount,
                    MAX(amount) as max_amount,
                    MIN(amount) as min_amount
                  FROM expenses 
                  WHERE trip_id = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$trip_id]);
        return $stmt->fetch();
    }
}
?>
