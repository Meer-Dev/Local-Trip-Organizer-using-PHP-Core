<?php
require_once __DIR__ . '/../classes/Database.php';

/**
 * ExpenseSplit Model
 * Handles expense splitting among trip members
 */
class ExpenseSplit {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Add trip member
     * @param array $data
     * @return int|false
     */
    public function addMember($data) {
        $query = "INSERT INTO trip_members (trip_id, name, email, phone, is_owner) 
                  VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($query);
        
        if ($stmt->execute([
            $data['trip_id'],
            $data['name'],
            $data['email'] ?? null,
            $data['phone'] ?? null,
            $data['is_owner'] ?? 0
        ])) {
            return $this->db->lastInsertId();
        }
        
        return false;
    }
    
    /**
     * Get trip members
     * @param int $trip_id
     * @return array
     */
    public function getTripMembers($trip_id) {
        $query = "SELECT * FROM trip_members WHERE trip_id = ? ORDER BY is_owner DESC, name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$trip_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Delete member
     * @param int $id
     * @return bool
     */
    public function deleteMember($id) {
        $query = "DELETE FROM trip_members WHERE id = ? AND is_owner = 0";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
    
    /**
     * Split expense
     * @param int $expense_id
     * @param array $member_ids
     * @param float $total_amount
     * @return bool
     */
    public function splitExpense($expense_id, $member_ids, $total_amount) {
        $split_amount = $total_amount / count($member_ids);
        
        $query = "INSERT INTO expense_splits (expense_id, member_id, split_amount) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($query);
        
        $this->db->beginTransaction();
        
        try {
            foreach ($member_ids as $member_id) {
                $stmt->execute([$expense_id, $member_id, $split_amount]);
            }
            
            // Mark expense as split
            $update_query = "UPDATE expenses SET is_split = 1 WHERE id = ?";
            $update_stmt = $this->db->prepare($update_query);
            $update_stmt->execute([$expense_id]);
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
    
    /**
     * Get expense splits
     * @param int $expense_id
     * @return array
     */
    public function getExpenseSplits($expense_id) {
        $query = "SELECT es.*, tm.name as member_name, tm.email 
                  FROM expense_splits es 
                  JOIN trip_members tm ON es.member_id = tm.id 
                  WHERE es.expense_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$expense_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Mark split as paid
     * @param int $split_id
     * @return bool
     */
    public function markAsPaid($split_id) {
        $query = "UPDATE expense_splits SET is_paid = 1, paid_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$split_id]);
    }
    
    /**
     * Get member balance
     * @param int $member_id
     * @return array
     */
    public function getMemberBalance($member_id) {
        $query = "SELECT 
                    SUM(split_amount) as total_owed,
                    SUM(CASE WHEN is_paid = 1 THEN split_amount ELSE 0 END) as total_paid,
                    SUM(CASE WHEN is_paid = 0 THEN split_amount ELSE 0 END) as balance
                  FROM expense_splits 
                  WHERE member_id = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$member_id]);
        return $stmt->fetch();
    }
    
    /**
     * Get trip split summary
     * @param int $trip_id
     * @return array
     */
    public function getTripSplitSummary($trip_id) {
        $query = "SELECT 
                    tm.id,
                    tm.name,
                    tm.email,
                    COALESCE(SUM(es.split_amount), 0) as total_owed,
                    COALESCE(SUM(CASE WHEN es.is_paid = 1 THEN es.split_amount ELSE 0 END), 0) as total_paid,
                    COALESCE(SUM(CASE WHEN es.is_paid = 0 THEN es.split_amount ELSE 0 END), 0) as balance
                  FROM trip_members tm
                  LEFT JOIN expense_splits es ON tm.id = es.member_id
                  WHERE tm.trip_id = ?
                  GROUP BY tm.id, tm.name, tm.email";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$trip_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Delete expense splits
     * @param int $expense_id
     * @return bool
     */
    public function deleteExpenseSplits($expense_id) {
        $query = "DELETE FROM expense_splits WHERE expense_id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$expense_id]);
    }
}
?>
