# Installation Guide - Local Trip Organizer

This guide will walk you through the complete installation process of the Local Trip Organizer system on XAMPP.

## Prerequisites

Before you begin, ensure you have:
- XAMPP installed (Download from https://www.apachefriends.org/)
- A Google Maps API Key (Get from https://console.cloud.google.com/)
- A modern web browser (Chrome, Firefox, Edge, or Safari)

## Step-by-Step Installation

### Step 1: Install XAMPP

1. Download XAMPP for Windows from the official website
2. Run the installer and follow the installation wizard
3. Install to the default location: `C:\xampp`
4. Select Apache and MySQL components during installation

### Step 2: Start XAMPP Services

1. Open XAMPP Control Panel
2. Click "Start" next to Apache
3. Click "Start" next to MySQL
4. Both should show green "Running" status

### Step 3: Place Project Files

1. Navigate to `C:\xampp\htdocs\` (or your XAMPP htdocs directory)
2. Copy the `local-trip-organizer` folder into htdocs
3. The final path should be: `C:\xampp\htdocs\local-trip-organizer\`

### Step 4: Create Database

1. Open your web browser
2. Go to: `http://localhost/phpmyadmin`
3. Click "New" in the left sidebar
4. Database name: `local_trip_organizer`
5. Collation: `utf8mb4_general_ci`
6. Click "Create"

### Step 5: Import Database Schema

1. Click on the `local_trip_organizer` database you just created
2. Click the "Import" tab at the top
3. Click "Choose File"
4. Navigate to: `C:\xampp\htdocs\local-trip-organizer\database\database.sql`
5. Click "Go" at the bottom
6. Wait for the success message

### Step 6: Configure the Application

1. Open the project folder in a text editor (VS Code recommended)
2. Navigate to `config/config.php`
3. Verify database settings:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Leave empty for default XAMPP
   define('DB_NAME', 'local_trip_organizer');
   ```

### Step 7: Get Google Maps API Key

1. Go to: https://console.cloud.google.com/
2. Create a new project or select existing
3. Enable these APIs:
   - Maps JavaScript API
   - Places API
   - Directions API
4. Go to "Credentials"
5. Click "Create Credentials" → "API Key"
6. Copy your API key

### Step 8: Add API Key to Configuration

1. Open `config/config.php`
2. Find this line:
   ```php
   define('GOOGLE_MAPS_API_KEY', 'YOUR_GOOGLE_MAPS_API_KEY_HERE');
   ```
3. Replace `YOUR_GOOGLE_MAPS_API_KEY_HERE` with your actual API key
4. Save the file

### Step 9: Set Folder Permissions

1. Right-click on the `uploads` folder
2. Properties → Security
3. Ensure "Users" have Write permissions
4. Apply changes

### Step 10: Access the Application

1. Open your web browser
2. Go to: `http://localhost/local-trip-organizer`
3. You should see the homepage

## Default Login Credentials

### Admin Account
- **Email**: admin@triporganizer.com
- **Password**: admin123

### Create User Account
1. Click "Register" on the homepage
2. Fill in your details
3. Click "Create Account"
4. Login with your credentials

## Verification Steps

### Test Database Connection
1. Go to: `http://localhost/local-trip-organizer`
2. If you see the homepage, database connection is working

### Test User Registration
1. Click "Register"
2. Create a new account
3. You should be redirected to login page

### Test Admin Login
1. Click "Login"
2. Use admin credentials
3. You should see the admin dashboard

### Test Google Maps
1. Login as user
2. Create a new trip
3. Go to itinerary
4. Try searching for a location
5. Map should load and show results

## Troubleshooting

### Issue: "Database Connection Failed"
**Solution:**
- Ensure MySQL is running in XAMPP
- Check database name is correct
- Verify credentials in config.php

### Issue: "Page Not Found" or 404 Error
**Solution:**
- Ensure Apache is running
- Check project is in htdocs folder
- Verify URL: `http://localhost/local-trip-organizer`

### Issue: Google Maps Not Loading
**Solution:**
- Verify API key is correct
- Enable required APIs in Google Cloud Console
- Check browser console for errors
- Ensure internet connection is active

### Issue: "Permission Denied" on File Upload
**Solution:**
- Check uploads folder exists
- Set folder permissions to writable
- On Windows: Right-click → Properties → Security

### Issue: Blank White Page
**Solution:**
- Enable error reporting in config.php
- Check Apache error logs in XAMPP
- Verify PHP version is 7.4 or higher

### Issue: Session Errors
**Solution:**
- Clear browser cookies
- Restart Apache in XAMPP
- Check session.save_path in php.ini

### Issue: "Invalid Credentials" for Admin Login
**Solution:**
If you cannot login with the default admin credentials (admin@triporganizer.com / admin123):
1. Open your browser
2. Go to: `http://localhost/local-trip-organizer/fix_admin.php`
3. Click "Fix Admin Password" button
4. The tool will automatically update the admin password
5. Try logging in again with the default credentials

Alternatively, you can run the command-line fix script:
```bash
C:\xampp\php\php.exe database/fix_admin_password.php
```

## Configuration Options

### Change Database Password
If your MySQL has a password:
```php
define('DB_PASS', 'your_password_here');
```

### Change Application URL
If using a different port or domain:
```php
define('APP_URL', 'http://localhost:8080/local-trip-organizer');
```

### Adjust Upload Limits
In `config/config.php`:
```php
define('MAX_FILE_SIZE', 10485760); // 10MB in bytes
```

### Change Session Timeout
```php
define('SESSION_TIMEOUT', 7200); // 2 hours in seconds
```

## Post-Installation Steps

### 1. Change Admin Password
1. Login as admin
2. Go to Profile
3. Change password
4. Logout and login again

### 2. Add Sample Data
1. Login as admin
2. Add city recommendations
3. Create sample trips for testing

### 3. Configure Email (Optional)
For trip sharing via email, update SMTP settings in `config/config.php`

### 4. Backup Database
Regular backups recommended:
1. Go to phpMyAdmin
2. Select database
3. Click "Export"
4. Save SQL file

## System Requirements

### Minimum Requirements
- PHP 7.4+
- MySQL 5.7+
- 512MB RAM
- 100MB Disk Space

### Recommended Requirements
- PHP 8.0+
- MySQL 8.0+
- 1GB RAM
- 500MB Disk Space

## Browser Compatibility

- Google Chrome (Recommended)
- Mozilla Firefox
- Microsoft Edge
- Safari

## Getting Help

If you encounter issues:
1. Check the troubleshooting section above
2. Review error logs in XAMPP
3. Check browser console for JavaScript errors
4. Verify all installation steps were followed

## Next Steps

After successful installation:
1. Explore the user dashboard
2. Create your first trip
3. Add itinerary items
4. Track expenses
5. Explore Google Maps features

---

**Installation Complete! Start planning your trips! ✈️**
