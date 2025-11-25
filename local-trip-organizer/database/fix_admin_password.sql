-- Fix Admin Password Script
-- Run this in phpMyAdmin to update the admin password

-- First, let's check if the admin user exists
SELECT id, name, email, is_admin FROM users WHERE email = 'admin@triporganizer.com';

-- Update the admin password to the correct hash for "admin123"
-- This hash is generated using PHP's password_hash() function
UPDATE users 
SET password = '$2y$10$YourHashWillBeGeneratedHere' 
WHERE email = 'admin@triporganizer.com';

-- If the admin user doesn't exist, create it:
-- INSERT INTO users (name, email, password, is_admin) 
-- VALUES ('Admin', 'admin@triporganizer.com', '$2y$10$YourHashWillBeGeneratedHere', 1);

-- Note: The hash above is a placeholder. 
-- We need to generate the actual hash using PHP.
