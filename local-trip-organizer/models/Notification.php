<?php
require_once __DIR__ . '/../classes/Database.php';

/**
 * Notification Model
 * Manages user notifications and reminders
 */
class Notification {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Create a new notification
     */
    public function create($user_id, $type, $title, $message, $trip_id = null, $link = null, $scheduled_for = null) {
        $query = "INSERT INTO notifications (user_id, trip_id, type, title, message, link, scheduled_for) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$user_id, $trip_id, $type, $title, $message, $link, $scheduled_for]);
    }
    
    /**
     * Get user notifications
     */
    public function getUserNotifications($user_id, $limit = 10, $unread_only = false) {
        $query = "SELECT * FROM notifications WHERE user_id = ?";
        
        if ($unread_only) {
            $query .= " AND is_read = 0";
        }
        
        $query .= " ORDER BY created_at DESC LIMIT ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$user_id, $limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get unread count
     */
    public function getUnreadCount($user_id) {
        $query = "SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$user_id]);
        return $stmt->fetchColumn();
    }
    
    /**
     * Mark as read
     */
    public function markAsRead($id, $user_id) {
        $query = "UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id, $user_id]);
    }
    
    /**
     * Mark all as read
     */
    public function markAllAsRead($user_id) {
        $query = "UPDATE notifications SET is_read = 1 WHERE user_id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$user_id]);
    }
    
    /**
     * Delete notification
     */
    public function delete($id, $user_id) {
        $query = "DELETE FROM notifications WHERE id = ? AND user_id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id, $user_id]);
    }
    
    /**
     * Create trip reminder
     */
    public function createTripReminder($user_id, $trip_id, $trip_title, $start_date) {
        $title = "Trip Reminder: " . $trip_title;
        $message = "Your trip starts on " . date('F d, Y', strtotime($start_date)) . ". Make sure you're all set!";
        $link = "index.php?page=view_trip&id=" . $trip_id;
        
        return $this->create($user_id, 'trip_reminder', $title, $message, $trip_id, $link);
    }
    
    /**
     * Create activity reminder
     */
    public function createActivityReminder($user_id, $trip_id, $activity_name, $activity_time) {
        $title = "Activity Reminder: " . $activity_name;
        $message = "Don't forget your activity at " . date('g:i A', strtotime($activity_time));
        $link = "index.php?page=itinerary&trip_id=" . $trip_id;
        
        return $this->create($user_id, 'activity_reminder', $title, $message, $trip_id, $link);
    }
    
    /**
     * Create expense alert
     */
    public function createExpenseAlert($user_id, $trip_id, $trip_title, $budget, $spent) {
        $percentage = ($spent / $budget) * 100;
        $title = "Budget Alert: " . $trip_title;
        $message = "You've spent " . number_format($percentage, 0) . "% of your budget (PKR " . number_format($spent, 0) . " / PKR " . number_format($budget, 0) . ")";
        $link = "index.php?page=expenses&trip_id=" . $trip_id;
        
        return $this->create($user_id, 'expense_alert', $title, $message, $trip_id, $link);
    }
    
    /**
     * Get user preferences
     */
    public function getPreferences($user_id) {
        $query = "SELECT * FROM notification_preferences WHERE user_id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$user_id]);
        $prefs = $stmt->fetch();
        
        // Create default preferences if not exists
        if (!$prefs) {
            $this->createDefaultPreferences($user_id);
            return $this->getPreferences($user_id);
        }
        
        return $prefs;
    }
    
    /**
     * Create default preferences
     */
    private function createDefaultPreferences($user_id) {
        $query = "INSERT INTO notification_preferences (user_id) VALUES (?)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$user_id]);
    }
    
    /**
     * Update preferences
     */
    public function updatePreferences($user_id, $data) {
        $query = "UPDATE notification_preferences SET 
                  trip_reminders = ?, 
                  activity_reminders = ?, 
                  expense_alerts = ?, 
                  email_notifications = ?,
                  reminder_days_before = ?
                  WHERE user_id = ?";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $data['trip_reminders'] ?? 1,
            $data['activity_reminders'] ?? 1,
            $data['expense_alerts'] ?? 1,
            $data['email_notifications'] ?? 1,
            $data['reminder_days_before'] ?? 3,
            $user_id
        ]);
    }
}
?>
