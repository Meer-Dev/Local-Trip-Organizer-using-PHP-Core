<?php
/**
 * Fix Admin Password Script
 * This script updates the admin password to the correct hash for "admin123"
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Database.php';

// Generate the correct password hash for "admin123"
$correct_password = 'admin123';
$correct_hash = password_hash($correct_password, PASSWORD_DEFAULT);

echo "Generated password hash for 'admin123': " . $correct_hash . "\n\n";

// Update the admin user password in the database
try {
    $db = Database::getInstance()->getConnection();
    
    // Check if admin user exists
    $check_query = "SELECT id, email FROM users WHERE email = ?";
    $check_stmt = $db->prepare($check_query);
    $check_stmt->execute(['admin@triporganizer.com']);
    $admin = $check_stmt->fetch();
    
    if ($admin) {
        echo "Admin user found (ID: {$admin['id']}, Email: {$admin['email']})\n";
        
        // Update the password
        $update_query = "UPDATE users SET password = ? WHERE email = ?";
        $update_stmt = $db->prepare($update_query);
        
        if ($update_stmt->execute([$correct_hash, 'admin@triporganizer.com'])) {
            echo "✓ Admin password successfully updated!\n";
            echo "\nYou can now login with:\n";
            echo "Email: admin@triporganizer.com\n";
            echo "Password: admin123\n";
        } else {
            echo "✗ Failed to update admin password\n";
        }
    } else {
        echo "Admin user not found. Creating new admin user...\n";
        
        // Create admin user
        $insert_query = "INSERT INTO users (name, email, password, is_admin) VALUES (?, ?, ?, ?)";
        $insert_stmt = $db->prepare($insert_query);
        
        if ($insert_stmt->execute(['Admin', 'admin@triporganizer.com', $correct_hash, 1])) {
            echo "✓ Admin user created successfully!\n";
            echo "\nYou can now login with:\n";
            echo "Email: admin@triporganizer.com\n";
            echo "Password: admin123\n";
        } else {
            echo "✗ Failed to create admin user\n";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
