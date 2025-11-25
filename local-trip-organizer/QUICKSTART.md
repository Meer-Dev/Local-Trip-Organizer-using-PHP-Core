# Quick Start Guide

## 🚀 Get Started in 5 Minutes!

### Step 1: Start XAMPP (30 seconds)
1. Open XAMPP Control Panel
2. Click "Start" for Apache
3. Click "Start" for MySQL

### Step 2: Create Database (1 minute)
1. Go to: http://localhost/phpmyadmin
2. Click "New" → Database name: `local_trip_organizer`
3. Click "Create"
4. Click "Import" → Choose `database/database.sql`
5. Click "Go"

### Step 3: Configure Google Maps (2 minutes)
1. Get API key from: https://console.cloud.google.com/
2. Enable: Maps JavaScript API, Places API, Directions API
3. Open `config/config.php`
4. Replace `YOUR_GOOGLE_MAPS_API_KEY_HERE` with your key

### Step 4: Access Application (30 seconds)
Go to: **http://localhost/local-trip-organizer**

### Step 5: Login (30 seconds)
**Admin Account:**
- Email: `admin@triporganizer.com`
- Password: `admin123`

**Or create a new user account!**

---

## ✅ What You Can Do Now

### As a User:
1. **Create a Trip**
   - Click "New Trip"
   - Add destination, dates, budget
   
2. **Plan Itinerary**
   - Open trip → "Manage Itinerary"
   - Search places with Google Maps
   - Add activities day-by-day

3. **Track Expenses**
   - Open trip → "Track Expenses"
   - Add expenses by category
   - Split costs with friends

### As Admin:
1. **View Analytics**
   - Login as admin
   - See user statistics
   - Monitor popular destinations

2. **Manage Recommendations**
   - Add city attractions
   - Manage places database

---

## 🎯 Quick Tips

- **Search Places**: Use Google Maps autocomplete when adding itinerary items
- **Budget Tracking**: Set a budget and watch it in real-time
- **Group Trips**: Add members to split expenses
- **Mobile Friendly**: Works on all devices

---

## 🆘 Need Help?

**Database Error?**
- Check MySQL is running in XAMPP
- Verify database name is `local_trip_organizer`

**Maps Not Loading?**
- Add your Google Maps API key in `config/config.php`
- Enable required APIs in Google Cloud Console

**Page Not Found?**
- Ensure project is in `htdocs/local-trip-organizer/`
- Check Apache is running

---

## 📚 Full Documentation

- [README.md](README.md) - Complete features list
- [INSTALLATION.md](INSTALLATION.md) - Detailed setup guide

---

**Happy Planning! ✈️**
