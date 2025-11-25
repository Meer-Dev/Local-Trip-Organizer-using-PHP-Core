# Local Trip Organizer

A comprehensive PHP-based travel management system for planning and managing domestic trips within Pakistan. Built with Core PHP, MySQL, Bootstrap, and Google Maps API integration.

![Version](https://img.shields.io/badge/version-1.0.0-blue)
![PHP](https://img.shields.io/badge/PHP-7.4+-purple)
![License](https://img.shields.io/badge/license-MIT-green)

## 🌟 Features

### User Features
- **User Authentication** - Secure registration and login system
- **Trip Management** - Create, edit, and manage trips with dates and budgets
- **Itinerary Planning** - Build day-by-day schedules with activities and locations
- **Expense Tracking** - Log expenses by category with visual analytics
- **Expense Splitting** - Split costs among group members and track payments
- **Google Maps Integration** - Visualize routes, calculate distances, and find locations
- **City Recommendations** - Discover popular attractions, restaurants, and hotels
- **Trip Sharing** - Share itineraries via email, WhatsApp, or PDF download

### Admin Features
- **Admin Dashboard** - System analytics and user engagement metrics
- **User Management** - View and manage registered users
- **Trip Monitoring** - Overview of all trips in the system
- **Recommendations Management** - Add and manage city-based recommendations

## 🛠️ Technology Stack

- **Backend**: Core PHP with MVC Architecture
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **JavaScript**: jQuery, AJAX for dynamic features
- **APIs**: Google Maps API for location services
- **Libraries**: Chart.js for expense visualization

## 📋 Requirements

- **PHP**: 7.4 or higher
- **MySQL**: 5.7 or higher
- **Web Server**: Apache (XAMPP recommended)
- **Google Maps API Key**: Required for map features

## 🚀 Installation

### 1. Clone or Download the Project

```bash
# Place the project in your XAMPP htdocs directory
d:/xampp/htdocs/local-trip-organizer
```

### 2. Database Setup

1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `local_trip_organizer`
3. Import the database schema:
   - Navigate to the database
   - Click "Import"
   - Select `database/database.sql`
   - Click "Go"

### 3. Configuration

1. Open `config/config.php`
2. Update database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'local_trip_organizer');
   ```

3. Add your Google Maps API Key:
   ```php
   define('GOOGLE_MAPS_API_KEY', 'YOUR_API_KEY_HERE');
   ```

### 4. Start XAMPP

1. Start Apache and MySQL services
2. Access the application at: `http://localhost/local-trip-organizer`

## 🔑 Default Credentials

**Admin Account:**
- Email: `admin@triporganizer.com`
- Password: `admin123`

**Important:** Change the admin password after first login!

## 📱 Usage Guide

### Creating a Trip

1. Login to your account
2. Click "New Trip" from the dashboard
3. Fill in trip details (title, destination, dates, budget)
4. Click "Create Trip"

### Planning Itinerary

1. Open a trip
2. Click "Manage Itinerary"
3. Add activities with locations and times
4. Use Google Maps to search for places
5. View your route on the map

### Tracking Expenses

1. Open a trip
2. Click "Track Expenses"
3. Add expenses by category
4. Upload receipts (optional)
5. Split expenses among group members
6. View expense analytics

### Admin Functions

1. Login with admin credentials
2. Access Admin Dashboard
3. Manage users, trips, and recommendations
4. View system analytics

## 📁 Project Structure

```
local-trip-organizer/
├── api/                    # AJAX API endpoints
├── assets/
│   ├── css/               # Stylesheets
│   ├── js/                # JavaScript files
│   └── images/            # Image assets
├── classes/               # Core classes (Database)
├── config/                # Configuration files
├── controllers/           # MVC Controllers
├── database/              # SQL schema
├── includes/              # Helper functions
├── models/                # MVC Models
├── uploads/               # User uploads
├── views/                 # View templates
│   ├── admin/            # Admin views
│   ├── auth/             # Authentication views
│   ├── expenses/         # Expense views
│   ├── includes/         # Header/Footer
│   ├── trips/            # Trip views
│   └── user/             # User views
└── index.php             # Main entry point
```

## 🎨 Features Breakdown

### Trip Management
- Create trips with destination, dates, and budget
- Edit trip details
- Track trip status (planning, ongoing, completed)
- Delete trips

### Itinerary Planning
- Add activities day-by-day
- Set time schedules
- Add locations with Google Maps
- Categorize activities
- Reorder itinerary items

### Expense Tracking
- Log expenses by category
- Upload receipt images
- View expense summaries
- Category-wise breakdown
- Budget vs. actual comparison

### Expense Splitting
- Add trip members
- Split expenses equally or custom
- Track who paid what
- Monitor settlement status
- View individual balances

### Google Maps Features
- Location autocomplete
- Route visualization
- Distance calculation
- Nearby places search
- Interactive markers

## 🔧 Customization

### Adding New Cities
1. Login as admin
2. Go to Recommendations
3. Add places for new cities

### Changing Theme Colors
Edit `assets/css/style.css`:
```css
:root {
    --primary: #your-color;
    --secondary: #your-color;
}
```

## 🐛 Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check database credentials in `config/config.php`
- Ensure database exists

### Google Maps Not Loading
- Verify API key is correct
- Enable Maps JavaScript API in Google Cloud Console
- Check browser console for errors

### Upload Errors
- Ensure `uploads/` directory exists
- Check folder permissions (755)
- Verify `MAX_FILE_SIZE` in config

## 📝 API Endpoints

### Itinerary
- `POST /api?endpoint=add_itinerary` - Add itinerary item
- `POST /api?endpoint=update_itinerary` - Update item
- `GET /api?endpoint=delete_itinerary` - Delete item

### Expenses
- `POST /api?endpoint=add_expense` - Add expense
- `POST /api?endpoint=update_expense` - Update expense
- `GET /api?endpoint=delete_expense` - Delete expense

### Recommendations
- `GET /api?endpoint=get_recommendations` - Get city recommendations

## 🔐 Security Features

- Password hashing with bcrypt
- SQL injection prevention with PDO prepared statements
- XSS protection with input sanitization
- CSRF protection on forms
- Session management
- File upload validation

## 🚀 Future Enhancements

- [ ] Email notifications for trip reminders
- [ ] PDF export for itineraries
- [ ] WhatsApp integration for sharing
- [ ] Multi-language support
- [ ] Mobile app version
- [ ] Weather integration
- [ ] Hotel booking integration
- [ ] Transport booking

## 📄 License

This project is open-source and available under the MIT License.

## 👨‍💻 Developer

Created as a web application project for travel management.

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!

## 📞 Support

For support, email support@triporganizer.com or create an issue in the repository.

---

**Happy Traveling! ✈️**
