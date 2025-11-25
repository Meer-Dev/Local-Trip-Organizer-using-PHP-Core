# Complete Testing Guide - Local Trip Organizer

## Test Cases for All Features

### Phase 1: PDF Export & Sharing

#### Test Case #1: PDF Export
**Preconditions**: User must be logged in with at least one trip created

**Steps**:
1. Navigate to any trip view page
2. Click "Share" dropdown button
3. Click "Download PDF"
4. New tab opens with formatted itinerary
5. Click "Print / Save as PDF" button or use Ctrl+P

**Expected Result**: PDF downloads with trip details, itinerary, and expenses

**Status**: ✅ PASS / ❌ FAIL

---

#### Test Case #2: Email Sharing
**Preconditions**: User must be logged in, PHP mail() must be configured

**Steps**:
1. Go to trip view page
2. Click "Share" → "Share via Email"
3. Enter recipient email
4. Add optional message
5. Click "Send"

**Expected Result**: Success message shown, email sent to recipient

**Status**: ✅ PASS / ❌ FAIL

---

#### Test Case #3: WhatsApp Sharing
**Preconditions**: User must be logged in

**Steps**:
1. Go to trip view page
2. Click "Share" → "Share on WhatsApp"
3. WhatsApp Web/App opens with pre-filled message

**Expected Result**: WhatsApp opens with trip details

**Status**: ✅ PASS / ❌ FAIL

---

#### Test Case #4: Copy Link
**Preconditions**: User must be logged in

**Steps**:
1. Go to trip view page
2. Click "Share" → "Copy Link"
3. Alert shows "Link copied to clipboard"
4. Paste link in browser

**Expected Result**: Link copied successfully, opens trip when pasted

**Status**: ✅ PASS / ❌ FAIL

---

### Phase 2: Notifications System

#### Test Case #5: View Notifications
**Preconditions**: User must be logged in, notifications SQL imported

**Steps**:
1. Login to user account
2. Check notification bell icon in header
3. See unread count badge
4. Click bell icon
5. View dropdown with recent notifications

**Expected Result**: Notifications displayed with icons and timestamps

**Status**: ✅ PASS / ❌ FAIL

---

#### Test Case #6: Mark as Read
**Preconditions**: User has unread notifications

**Steps**:
1. Click notification bell
2. Click "View All"
3. Click "Mark as Read" on a notification
4. Notification background changes
5. Unread count decreases

**Expected Result**: Notification marked as read, count updated

**Status**: ✅ PASS / ❌ FAIL

---

#### Test Case #7: Delete Notification
**Preconditions**: User has notifications

**Steps**:
1. Go to notifications page
2. Click delete icon on a notification
3. Confirm deletion
4. Notification removed from list

**Expected Result**: Notification deleted successfully

**Status**: ✅ PASS / ❌ FAIL

---

### Phase 3: Hotels & Transport

#### Test Case #8: Browse Hotels
**Preconditions**: hotels_transport.sql imported

**Steps**:
1. Login to account
2. Click "Hotels" in navigation
3. View list of hotels grouped by city
4. Filter by city (select "Lahore")
5. Filter by category (select "Luxury")
6. Click "Search"

**Expected Result**: Hotels filtered correctly, showing only Lahore luxury hotels

**Status**: ✅ PASS / ❌ FAIL

---

#### Test Case #9: View Hotel Details
**Preconditions**: Hotels data imported

**Steps**:
1. Go to Hotels page
2. View hotel card
3. Check rating stars
4. View amenities
5. See price range
6. Click phone/website buttons

**Expected Result**: All hotel information displayed correctly

**Status**: ✅ PASS / ❌ FAIL

---

#### Test Case #10: Browse Transport
**Preconditions**: hotels_transport.sql imported

**Steps**:
1. Click "Transport" in navigation
2. View transport options grouped by type
3. Filter by city (select "Islamabad")
4. Filter by type (select "Bus")
5. Click "Search"

**Expected Result**: Transport options filtered correctly

**Status**: ✅ PASS / ❌ FAIL

---

#### Test Case #11: View Transport Details
**Preconditions**: Transport data imported

**Steps**:
1. Go to Transport page
2. View transport card
3. Check route information
4. View schedule and duration
5. See price range
6. Check contact information

**Expected Result**: All transport details displayed correctly

**Status**: ✅ PASS / ❌ FAIL

---

### Integration Tests

#### Test Case #12: Complete Trip Flow
**Preconditions**: User logged in, all SQL files imported

**Steps**:
1. Create a new trip
2. Add itinerary items
3. Add expenses
4. Check notification bell (should have welcome notification)
5. Download PDF of trip
6. Share trip via email
7. Browse hotels for destination city
8. Browse transport options

**Expected Result**: All features work together seamlessly

**Status**: ✅ PASS / ❌ FAIL

---

#### Test Case #13: Admin Features
**Preconditions**: Logged in as admin

**Steps**:
1. Access admin dashboard
2. View user management
3. View all trips
4. View recommendations
5. Verify no notification bell for admin

**Expected Result**: Admin features accessible, notifications hidden for admin

**Status**: ✅ PASS / ❌ FAIL

---

### Performance Tests

#### Test Case #14: Page Load Speed
**Steps**:
1. Measure load time of Hotels page
2. Measure load time of Transport page
3. Measure load time of Notifications page
4. Measure PDF generation time

**Expected Result**: All pages load within 2-3 seconds

**Status**: ✅ PASS / ❌ FAIL

---

#### Test Case #15: Database Query Performance
**Steps**:
1. Filter hotels with multiple criteria
2. Filter transport with multiple criteria
3. Load notifications page with 50+ notifications

**Expected Result**: Queries execute quickly, no lag

**Status**: ✅ PASS / ❌ FAIL

---

### Security Tests

#### Test Case #16: Authentication Check
**Steps**:
1. Logout from account
2. Try to access: `/index.php?page=notifications`
3. Try to access: `/index.php?page=hotels`
4. Try to access: `/index.php?page=download_pdf&trip_id=1`

**Expected Result**: Redirected to login for protected pages

**Status**: ✅ PASS / ❌ FAIL

---

#### Test Case #17: Authorization Check
**Steps**:
1. Login as regular user
2. Try to access admin pages
3. Try to download PDF of another user's trip

**Expected Result**: Access denied, appropriate error messages

**Status**: ✅ PASS / ❌ FAIL

---

### Browser Compatibility

#### Test Case #18: Cross-Browser Testing
**Browsers to Test**: Chrome, Firefox, Edge, Safari

**Features to Test**:
- PDF generation
- Notification bell dropdown
- Share buttons
- Hotel/Transport filtering

**Expected Result**: All features work in all browsers

**Status**: ✅ PASS / ❌ FAIL

---

### Mobile Responsiveness

#### Test Case #19: Mobile View
**Steps**:
1. Open site on mobile device or use browser dev tools
2. Test navigation menu (hamburger)
3. Test notification bell
4. Test hotel cards layout
5. Test transport cards layout
6. Test PDF generation

**Expected Result**: All features responsive and usable on mobile

**Status**: ✅ PASS / ❌ FAIL

---

## SQL Import Checklist

- [ ] `database/hotels_transport.sql` imported
- [ ] `database/notifications.sql` imported
- [ ] Tables created: `hotels`, `transport_options`, `notifications`, `notification_preferences`
- [ ] Sample data loaded (13 hotels, 14 transport options, 2 notifications)

---

## Feature Completion Checklist

### Phase 1: Sharing ✅
- [x] PDF Export
- [x] Email Sharing
- [x] WhatsApp Sharing
- [x] Copy Link

### Phase 2: Notifications ✅
- [x] Notification System
- [x] Notification Bell UI
- [x] Mark as Read
- [x] Delete Notifications
- [x] Unread Count Badge

### Phase 3: Hotels & Transport ✅
- [x] Hotels Database & Model
- [x] Hotels View with Filtering
- [x] Transport Database & Model
- [x] Transport View with Filtering
- [x] Navigation Links
- [x] Sample Data

---

## Known Issues / Limitations

1. **Email Sending**: Requires PHP mail() configuration on server
2. **PDF Styling**: Uses browser print, styling may vary by browser
3. **Notifications**: Currently manual creation, no automated reminders (cron job needed)
4. **Hotel/Transport**: Static data, no real-time availability

---

## Testing Summary

**Total Test Cases**: 19  
**Passed**: ___  
**Failed**: ___  
**Blocked**: ___  

**Tested By**: Mahnoor (BC190404860)  
**Date**: November 25, 2025  
**Version**: 1.0
