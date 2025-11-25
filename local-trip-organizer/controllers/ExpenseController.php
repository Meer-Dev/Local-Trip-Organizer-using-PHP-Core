<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../models/Expense.php';
require_once __DIR__ . '/../models/Trip.php';
require_once __DIR__ . '/../models/ExpenseSplit.php';

/**
 * Expense Controller
 * Handles expense tracking and management
 */
class ExpenseController {
    private $expenseModel;
    private $tripModel;
    private $splitModel;
    
    public function __construct() {
        $this->expenseModel = new Expense();
        $this->tripModel = new Trip();
        $this->splitModel = new ExpenseSplit();
    }
    
    /**
     * Show expenses page
     */
    public function showExpenses() {
        requireLogin();
        
        $trip_id = intval($_GET['trip_id'] ?? 0);
        
        if (!$trip_id || !$this->tripModel->isOwner($trip_id, $_SESSION['user_id'])) {
            setFlash('error', 'Trip not found or access denied');
            redirect('index.php?page=dashboard');
        }
        
        $trip = $this->tripModel->getTripById($trip_id);
        $expenses = $this->expenseModel->getTripExpenses($trip_id);
        $expense_summary = $this->expenseModel->getByCategory($trip_id);
        $total_expenses = $this->expenseModel->getTotal($trip_id);
        $members = $this->splitModel->getTripMembers($trip_id);
        $split_summary = $this->splitModel->getTripSplitSummary($trip_id);
        
        require_once __DIR__ . '/../views/expenses/expenses.php';
    }
    
    /**
     * Add expense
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
            'user_id' => $_SESSION['user_id'],
            'category' => sanitize($_POST['category']),
            'amount' => floatval($_POST['amount']),
            'description' => sanitize($_POST['description'] ?? ''),
            'expense_date' => sanitize($_POST['expense_date']),
            'is_split' => 0
        ];
        
        // Handle receipt upload
        if (isset($_FILES['receipt']) && $_FILES['receipt']['error'] === UPLOAD_ERR_OK) {
            $receipt_path = uploadFile($_FILES['receipt'], 'receipts');
            if ($receipt_path) {
                $data['receipt_image'] = $receipt_path;
            }
        }
        
        $expense_id = $this->expenseModel->add($data);
        
        if ($expense_id) {
            // Handle expense splitting if requested
            if (isset($_POST['split_expense']) && $_POST['split_expense'] == '1') {
                $member_ids = $_POST['member_ids'] ?? [];
                if (!empty($member_ids)) {
                    $this->splitModel->splitExpense($expense_id, $member_ids, $data['amount']);
                }
            }
            
            echo json_encode(['success' => true, 'message' => 'Expense added', 'id' => $expense_id]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add expense']);
        }
    }
    
    /**
     * Update expense
     */
    public function update() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            return;
        }
        
        $id = intval($_POST['id']);
        $expense = $this->expenseModel->getById($id);
        
        if (!$expense || !$this->tripModel->isOwner($expense['trip_id'], $_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }
        
        $data = [
            'category' => sanitize($_POST['category']),
            'amount' => floatval($_POST['amount']),
            'description' => sanitize($_POST['description']),
            'expense_date' => sanitize($_POST['expense_date'])
        ];
        
        if ($this->expenseModel->update($id, $data)) {
            echo json_encode(['success' => true, 'message' => 'Expense updated']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update expense']);
        }
    }
    
    /**
     * Delete expense
     */
    public function delete() {
        requireLogin();
        
        $id = intval($_GET['id'] ?? 0);
        $expense = $this->expenseModel->getById($id);
        
        if (!$expense || !$this->tripModel->isOwner($expense['trip_id'], $_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Access denied']);
            return;
        }
        
        if ($this->expenseModel->delete($id)) {
            echo json_encode(['success' => true, 'message' => 'Expense deleted']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete expense']);
        }
    }
    
    /**
     * Add trip member
     */
    public function addMember() {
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
            'name' => sanitize($_POST['name']),
            'email' => sanitize($_POST['email'] ?? ''),
            'phone' => sanitize($_POST['phone'] ?? ''),
            'is_owner' => 0
        ];
        
        $member_id = $this->splitModel->addMember($data);
        
        if ($member_id) {
            echo json_encode(['success' => true, 'message' => 'Member added', 'id' => $member_id]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add member']);
        }
    }
}
?>
