-- Notifications System Tables
-- Add to your database

-- Notifications Table
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    trip_id INT DEFAULT NULL,
    type ENUM('trip_reminder', 'activity_reminder', 'expense_alert', 'system', 'share') NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT,
    is_read TINYINT(1) DEFAULT 0,
    link VARCHAR(255) COMMENT 'URL to redirect when clicked',
    scheduled_for DATETIME DEFAULT NULL COMMENT 'For future notifications',
    sent_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    INDEX idx_user_read (user_id, is_read),
    INDEX idx_scheduled (scheduled_for),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Notification Preferences Table
CREATE TABLE IF NOT EXISTS notification_preferences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    trip_reminders TINYINT(1) DEFAULT 1,
    activity_reminders TINYINT(1) DEFAULT 1,
    expense_alerts TINYINT(1) DEFAULT 1,
    email_notifications TINYINT(1) DEFAULT 1,
    reminder_days_before INT DEFAULT 3 COMMENT 'Days before trip to send reminder',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample Notifications (for demo)
INSERT INTO notifications (user_id, type, title, message, link, is_read) VALUES
(1, 'system', 'Welcome to Local Trip Organizer!', 'Start planning your first trip today. Create a new trip to get started.', 'index.php?page=create_trip', 0),
(1, 'system', 'New Features Available', 'Check out our new Hotels and Transport sections to plan your accommodation and travel.', 'index.php?page=hotels', 0);
