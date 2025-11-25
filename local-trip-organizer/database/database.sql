-- Local Trip Organizer Database Schema
-- Create Database
CREATE DATABASE IF NOT EXISTS local_trip_organizer;
USE local_trip_organizer;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    profile_image VARCHAR(255),
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Trips Table
CREATE TABLE trips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    city VARCHAR(100) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    budget DECIMAL(10, 2) DEFAULT 0.00,
    description TEXT,
    status ENUM('planning', 'ongoing', 'completed', 'cancelled') DEFAULT 'planning',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_dates (start_date, end_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Trip Members Table (for group trips and expense splitting)
CREATE TABLE trip_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    is_owner TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    INDEX idx_trip_id (trip_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Itineraries Table
CREATE TABLE itineraries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    day_number INT NOT NULL,
    activity_date DATE NOT NULL,
    place_name VARCHAR(200) NOT NULL,
    place_address TEXT,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    start_time TIME,
    end_time TIME,
    description TEXT,
    category ENUM('attraction', 'restaurant', 'hotel', 'transport', 'shopping', 'other') DEFAULT 'attraction',
    order_index INT DEFAULT 0,
    reminder_set TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    INDEX idx_trip_id (trip_id),
    INDEX idx_day (trip_id, day_number),
    INDEX idx_date (activity_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Expenses Table
CREATE TABLE expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    user_id INT NOT NULL,
    category ENUM('food', 'transport', 'hotel', 'shopping', 'entertainment', 'other') NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    description VARCHAR(255),
    expense_date DATE NOT NULL,
    is_split TINYINT(1) DEFAULT 0,
    receipt_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_trip_id (trip_id),
    INDEX idx_user_id (user_id),
    INDEX idx_category (category),
    INDEX idx_date (expense_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Expense Splits Table
CREATE TABLE expense_splits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expense_id INT NOT NULL,
    member_id INT NOT NULL,
    split_amount DECIMAL(10, 2) NOT NULL,
    is_paid TINYINT(1) DEFAULT 0,
    paid_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (expense_id) REFERENCES expenses(id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES trip_members(id) ON DELETE CASCADE,
    INDEX idx_expense_id (expense_id),
    INDEX idx_member_id (member_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Recommendations Table (Admin managed)
CREATE TABLE recommendations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    city VARCHAR(100) NOT NULL,
    place_name VARCHAR(200) NOT NULL,
    category ENUM('attraction', 'restaurant', 'hotel', 'shopping', 'transport') NOT NULL,
    description TEXT,
    address TEXT,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    rating DECIMAL(2, 1) DEFAULT 0.0,
    image_url VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_city (city),
    INDEX idx_category (category),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Activity Log Table (for admin analytics)
CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_action (action),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Default Admin User
INSERT INTO users (name, email, password, is_admin) 
VALUES ('Admin', 'admin@triporganizer.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);
-- Default password: admin123 (hashed with bcrypt)

-- Insert Sample Cities Recommendations
INSERT INTO recommendations (city, place_name, category, description, rating, is_active) VALUES
('Lahore', 'Badshahi Mosque', 'attraction', 'Historic mosque built during Mughal era', 4.8, 1),
('Lahore', 'Lahore Fort', 'attraction', 'UNESCO World Heritage Site', 4.7, 1),
('Lahore', 'Food Street Gawalmandi', 'restaurant', 'Famous street food destination', 4.5, 1),
('Karachi', 'Clifton Beach', 'attraction', 'Popular beach destination', 4.2, 1),
('Karachi', 'Mohatta Palace', 'attraction', 'Beautiful heritage museum', 4.6, 1),
('Islamabad', 'Faisal Mosque', 'attraction', 'Largest mosque in Pakistan', 4.9, 1),
('Islamabad', 'Daman-e-Koh', 'attraction', 'Scenic viewpoint in Margalla Hills', 4.7, 1),
('Murree', 'Mall Road', 'attraction', 'Famous shopping and tourist street', 4.3, 1),
('Hunza', 'Attabad Lake', 'attraction', 'Stunning turquoise lake', 4.9, 1),
('Swat', 'Malam Jabba', 'attraction', 'Ski resort and hill station', 4.6, 1);

-- Create Views for Analytics
CREATE VIEW trip_statistics AS
SELECT 
    u.id as user_id,
    u.name as user_name,
    COUNT(DISTINCT t.id) as total_trips,
    COUNT(DISTINCT CASE WHEN t.status = 'completed' THEN t.id END) as completed_trips,
    COUNT(DISTINCT CASE WHEN t.status = 'ongoing' THEN t.id END) as ongoing_trips,
    COALESCE(SUM(e.amount), 0) as total_expenses
FROM users u
LEFT JOIN trips t ON u.id = t.user_id
LEFT JOIN expenses e ON t.id = e.trip_id
GROUP BY u.id, u.name;

CREATE VIEW popular_cities AS
SELECT 
    city,
    COUNT(*) as trip_count,
    AVG(budget) as avg_budget,
    COUNT(DISTINCT user_id) as unique_visitors
FROM trips
GROUP BY city
ORDER BY trip_count DESC;
