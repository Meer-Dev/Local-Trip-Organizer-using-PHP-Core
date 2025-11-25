-- Hotel and Transport Recommendations Tables
-- Add these to your database

-- Hotels Table
CREATE TABLE IF NOT EXISTS hotels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    city VARCHAR(100) NOT NULL,
    name VARCHAR(200) NOT NULL,
    category ENUM('budget', 'mid-range', 'luxury') NOT NULL DEFAULT 'mid-range',
    address TEXT,
    phone VARCHAR(20),
    email VARCHAR(100),
    price_range VARCHAR(50) COMMENT 'e.g., PKR 3000-5000 per night',
    rating DECIMAL(2,1) DEFAULT 0.0,
    amenities TEXT COMMENT 'Comma-separated: WiFi, Parking, Restaurant, etc.',
    description TEXT,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    image_url VARCHAR(255),
    website VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_city (city),
    INDEX idx_category (category),
    INDEX idx_rating (rating)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Transport Options Table
CREATE TABLE IF NOT EXISTS transport_options (
    id INT AUTO_INCREMENT PRIMARY KEY,
    city VARCHAR(100) NOT NULL,
    type ENUM('bus', 'train', 'taxi', 'rental', 'airline', 'other') NOT NULL,
    name VARCHAR(200) NOT NULL,
    route VARCHAR(255) COMMENT 'e.g., Lahore to Islamabad',
    price_range VARCHAR(50) COMMENT 'e.g., PKR 1500-2000',
    contact VARCHAR(100),
    schedule TEXT COMMENT 'Departure times, frequency, etc.',
    duration VARCHAR(50) COMMENT 'e.g., 4-5 hours',
    description TEXT,
    rating DECIMAL(2,1) DEFAULT 0.0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_city (city),
    INDEX idx_type (type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample Hotel Data for Pakistan
INSERT INTO hotels (city, name, category, address, phone, price_range, rating, amenities, description) VALUES
('Islamabad', 'Pearl Continental Hotel', 'luxury', 'Club Road, Islamabad', '+92-51-111-505-505', 'PKR 15000-25000 per night', 4.5, 'WiFi, Parking, Restaurant, Pool, Gym, Spa', 'Luxury 5-star hotel in the heart of Islamabad with world-class amenities'),
('Islamabad', 'Ramada Islamabad', 'mid-range', 'Plot 64, Jinnah Avenue', '+92-51-111-222-444', 'PKR 8000-12000 per night', 4.2, 'WiFi, Parking, Restaurant, Conference Rooms', 'Modern hotel with excellent business facilities'),
('Islamabad', 'Hotel One Islamabad', 'budget', 'G-9 Markaz', '+92-51-111-786-111', 'PKR 3000-5000 per night', 3.8, 'WiFi, Parking, Restaurant', 'Clean and affordable accommodation'),

('Lahore', 'Avari Hotel Lahore', 'luxury', 'Mall Road, Lahore', '+92-42-111-222-333', 'PKR 18000-30000 per night', 4.6, 'WiFi, Parking, Restaurant, Pool, Gym, Spa, Business Center', 'Historic luxury hotel on Mall Road'),
('Lahore', 'Hospitality Inn', 'mid-range', 'Main Boulevard, Gulberg', '+92-42-111-467-111', 'PKR 7000-11000 per night', 4.0, 'WiFi, Parking, Restaurant', 'Comfortable stay in Gulberg area'),
('Lahore', 'Hotel One Gulberg', 'budget', 'Main Boulevard, Gulberg III', '+92-42-111-786-111', 'PKR 4000-6000 per night', 3.9, 'WiFi, Parking, Restaurant', 'Budget-friendly option in prime location'),

('Karachi', 'Movenpick Hotel Karachi', 'luxury', 'Club Road, Karachi', '+92-21-111-202-202', 'PKR 20000-35000 per night', 4.7, 'WiFi, Parking, Restaurant, Pool, Gym, Spa, Beach Access', 'Premium beachfront hotel'),
('Karachi', 'Ramada Plaza Karachi', 'mid-range', 'Sharah-e-Faisal', '+92-21-111-123-456', 'PKR 9000-14000 per night', 4.1, 'WiFi, Parking, Restaurant, Conference Rooms', 'Convenient location near airport'),
('Karachi', 'Hotel Mehran', 'budget', 'Shahrah-e-Faisal', '+92-21-111-635-726', 'PKR 3500-5500 per night', 3.7, 'WiFi, Parking, Restaurant', 'Economical choice for travelers'),

('Murree', 'Pearl Continental Bhurban', 'luxury', 'Bhurban, Murree', '+92-51-111-505-505', 'PKR 12000-20000 per night', 4.4, 'WiFi, Parking, Restaurant, Spa, Mountain View', 'Scenic mountain resort'),
('Murree', 'Lockwood Hotel', 'mid-range', 'The Mall, Murree', '+92-51-111-111-999', 'PKR 6000-9000 per night', 3.9, 'WiFi, Parking, Restaurant, Heating', 'Classic hill station hotel'),

('Faisalabad', 'Serena Hotel Faisalabad', 'luxury', 'Club Road, Faisalabad', '+92-41-111-133-133', 'PKR 14000-22000 per night', 4.3, 'WiFi, Parking, Restaurant, Pool, Gym', 'Premium business hotel'),
('Faisalabad', 'Hotel One Faisalabad', 'budget', 'Susan Road', '+92-41-111-786-111', 'PKR 3500-5000 per night', 3.8, 'WiFi, Parking, Restaurant', 'Affordable and clean accommodation');

-- Sample Transport Data for Pakistan
INSERT INTO transport_options (city, type, name, route, price_range, contact, schedule, duration, rating, description) VALUES
('Islamabad', 'bus', 'Daewoo Express', 'Islamabad to Lahore', 'PKR 1200-1500', '+92-51-111-113-113', 'Hourly departures from 6 AM to 11 PM', '4-5 hours', 4.5, 'Premium bus service with comfortable seating and AC'),
('Islamabad', 'bus', 'Faisal Movers', 'Islamabad to Karachi', 'PKR 2500-3000', '+92-51-111-342-725', 'Daily departures at 6 PM', '18-20 hours', 4.2, 'Overnight bus service to Karachi'),
('Islamabad', 'taxi', 'Careem/InDriver', 'Within city', 'PKR 300-1500', 'Via App', '24/7 available', 'Varies', 4.0, 'Ride-hailing services for local transport'),
('Islamabad', 'rental', 'Rent a Car Services', 'Self-drive or with driver', 'PKR 3000-8000 per day', '+92-51-111-222-333', 'Book in advance', 'As needed', 4.1, 'Car rental for flexible travel'),

('Lahore', 'bus', 'Daewoo Express', 'Lahore to Islamabad', 'PKR 1200-1500', '+92-42-111-113-113', 'Hourly departures from 6 AM to 11 PM', '4-5 hours', 4.5, 'Premium bus service with comfortable seating'),
('Lahore', 'bus', 'Niazi Express', 'Lahore to Multan', 'PKR 800-1000', '+92-42-111-642-942', 'Multiple daily departures', '5-6 hours', 4.0, 'Reliable bus service to southern Punjab'),
('Lahore', 'train', 'Pakistan Railways', 'Lahore to Karachi', 'PKR 1500-4000', '+92-42-111-727-111', 'Daily trains available', '18-22 hours', 3.8, 'Train service with AC and economy options'),
('Lahore', 'taxi', 'Careem/InDriver', 'Within city', 'PKR 250-1200', 'Via App', '24/7 available', 'Varies', 4.0, 'Convenient ride-hailing services'),

('Karachi', 'airline', 'PIA/Airblue', 'Karachi to Islamabad', 'PKR 8000-15000', '+92-21-111-786-786', 'Multiple daily flights', '1.5 hours', 4.2, 'Domestic flights between major cities'),
('Karachi', 'bus', 'Daewoo Express', 'Karachi to Lahore', 'PKR 2500-3000', '+92-21-111-113-113', 'Daily evening departures', '18-20 hours', 4.3, 'Overnight bus service'),
('Karachi', 'taxi', 'Careem/InDriver', 'Within city', 'PKR 200-1000', 'Via App', '24/7 available', 'Varies', 3.9, 'Local transport via ride-hailing'),

('Murree', 'taxi', 'Local Taxi Services', 'Islamabad to Murree', 'PKR 2500-3500', 'At taxi stands', 'Available throughout day', '1.5-2 hours', 3.7, 'Shared or private taxi service to Murree'),
('Murree', 'bus', 'Local Bus Service', 'Rawalpindi to Murree', 'PKR 150-200', 'At bus terminal', 'Frequent departures', '2-3 hours', 3.5, 'Economical bus service to hill station'),

('Faisalabad', 'bus', 'Daewoo Express', 'Faisalabad to Lahore', 'PKR 600-800', '+92-41-111-113-113', 'Multiple daily departures', '2-3 hours', 4.4, 'Comfortable bus service'),
('Faisalabad', 'bus', 'Faisal Movers', 'Faisalabad to Islamabad', 'PKR 900-1200', '+92-41-111-342-725', 'Daily departures', '3-4 hours', 4.1, 'Direct service to capital');
