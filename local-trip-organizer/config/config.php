<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'local_trip_organizer');

// Application Configuration
define('APP_NAME', 'Local Trip Organizer');
define('APP_URL', 'http://localhost/local-trip-organizer');
define('BASE_PATH', __DIR__ . '/..');

// Google Maps API Configuration
define('GOOGLE_MAPS_API_KEY', 'AIzaSyBWZtUOdw9gLJgfV0w-JK4ADme3S_TtdkY');

// Session Configuration
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds

// Upload Configuration
define('UPLOAD_PATH', BASE_PATH . '/uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes

// Pagination
define('ITEMS_PER_PAGE', 10);

// Admin Credentials (Default - Change after first login)
define('ADMIN_EMAIL', 'admin@triporganizer.com');
define('ADMIN_PASSWORD', 'admin123'); // Will be hashed in database

// Email Configuration (for trip sharing)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('SMTP_FROM', 'noreply@triporganizer.com');
define('SMTP_FROM_NAME', 'Local Trip Organizer');

// Timezone
date_default_timezone_set('Asia/Karachi');

// Error Reporting (Set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
