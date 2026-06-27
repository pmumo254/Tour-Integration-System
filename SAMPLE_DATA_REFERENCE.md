# Sample Data Reference

This document describes all the sample/test data included in `database_schema.sql`.

## Test Accounts

### Admin Account
- **Email**: `admin@safari.local`
- **Username**: `admin` (for admin login)
- **Password**: `admin@tours`
- **Type**: Admin
- **Status**: Verified
- **Access**: Admin panel at `admin.php` or `admin_login.php`

### Tourist Accounts
1. **John Tourist**
   - Email: `tourist1@example.com`
   - Password: `password` (hashed)
   - Phone: `+254712345678`
   - Type: Tourist
   - Status: Verified

2. **Jane Traveler**
   - Email: `tourist2@example.com`
   - Password: `password` (hashed)
   - Phone: `+254723456789`
   - Type: Tourist
   - Status: Verified

3. **Mike Explorer**
   - Email: `tourist3@example.com`
   - Password: `password` (hashed)
   - Phone: `+254734567890`
   - Type: Tourist
   - Status: Verified

### Service Provider Accounts
1. **Safari Adventures Ltd**
   - Email: `provider1@example.com`
   - Password: `password` (hashed)
   - Phone: `+254745678901`
   - Company: Safari Adventures Ltd
   - Business License: BL-001-2024
   - Tax ID: TAX-001-2024
   - Location: Nairobi, Kenya
   - Status: **Verified** ✅

2. **Wildlife Tours Kenya**
   - Email: `provider2@example.com`
   - Password: `password` (hashed)
   - Phone: `+254756789012`
   - Company: Wildlife Tours Kenya
   - Business License: BL-002-2024
   - Tax ID: TAX-002-2024
   - Location: Mombasa, Kenya
   - Status: **Verified** ✅

3. **Kenya Safari Experts**
   - Email: `provider3@example.com`
   - Password: `password` (hashed)
   - Phone: `+254767890123`
   - Company: Kenya Safari Experts
   - Business License: BL-003-2024
   - Tax ID: TAX-003-2024
   - Location: Nairobi, Kenya
   - Status: **Pending** ⏳ (for testing verification)

## Tour Operators/Companies

1. **Safari Adventures Tours**
   - Provider: Safari Adventures Ltd
   - Contact: tours@safariadventures.ke
   - Phone: +254745678901
   - Rating: 4.8 ⭐ (150 reviews)

2. **Wildlife Tours**
   - Provider: Wildlife Tours Kenya
   - Contact: info@wildlifetours.ke
   - Phone: +254756789012
   - Rating: 4.6 ⭐ (89 reviews)

3. **Safari Experts**
   - Provider: Kenya Safari Experts
   - Contact: contact@safariexperts.ke
   - Phone: +254767890123
   - Rating: 4.2 ⭐ (45 reviews)

## Tours

### 1. Maasai Mara 3-Day Safari
- **Company**: Safari Adventures Tours
- **Destination**: Maasai Mara
- **Type**: Group
- **Price**: KSH 45,000 per person
- **Duration**: 3 days
- **Available Spots**: 12
- **Dates**: June 1-3, 2024
- **Rating**: 4.8 ⭐ (120 reviews)
- **Description**: Experience the Great Migration in Maasai Mara. Includes game drives, accommodation, and meals.
- **Steps**: 6 step-by-step guide entries

### 2. Amboseli Elephant Safari
- **Company**: Safari Adventures Tours
- **Destination**: Amboseli
- **Type**: Group
- **Price**: KSH 35,000 per person
- **Duration**: 2 days
- **Available Spots**: 8
- **Dates**: June 5-6, 2024
- **Rating**: 4.7 ⭐ (95 reviews)
- **Description**: Witness elephants with Mount Kilimanjaro backdrop. Perfect for photography enthusiasts.
- **Steps**: 5 step-by-step guide entries

### 3. Tsavo East & West Adventure
- **Company**: Wildlife Tours
- **Destination**: Tsavo
- **Type**: Group
- **Price**: KSH 55,000 per person
- **Duration**: 4 days
- **Available Spots**: 15
- **Dates**: June 10-13, 2024
- **Rating**: 4.6 ⭐ (78 reviews)
- **Description**: Explore both Tsavo East and West National Parks. See the red elephants and diverse wildlife.

### 4. Lake Nakuru Bird Watching
- **Company**: Wildlife Tours
- **Destination**: Lake Nakuru
- **Type**: Personal
- **Price**: KSH 28,000 per person
- **Duration**: 1 day
- **Available Spots**: 4
- **Dates**: June 15, 2024
- **Rating**: 4.9 ⭐ (45 reviews)
- **Description**: Personalized bird watching tour at Lake Nakuru. Perfect for bird enthusiasts.

### 5. Samburu Cultural Safari
- **Company**: Safari Experts
- **Destination**: Samburu
- **Type**: Group
- **Price**: KSH 42,000 per person
- **Duration**: 3 days
- **Available Spots**: 10
- **Dates**: June 20-22, 2024
- **Rating**: 4.5 ⭐ (32 reviews)
- **Description**: Combine wildlife viewing with cultural experiences in Samburu. Meet local communities.

## Tour Steps (Step-by-Step Guides)

### Maasai Mara 3-Day Safari Steps:
1. **Departure from Nairobi** (2 hours)
   - Early morning pickup from your hotel in Nairobi
   - Brief introduction and safari overview

2. **Arrival at Maasai Mara** (1.5 hours)
   - Arrive at the reserve entrance
   - Check-in at the lodge and lunch

3. **Afternoon Game Drive** (3 hours)
   - First game drive to spot the Big Five
   - Witness the Great Migration if in season

4. **Sunset & Dinner** (2 hours)
   - Return to lodge for sunset viewing
   - Traditional dinner and cultural entertainment

5. **Full Day Game Drive** (8 hours)
   - Early morning game drive (6 AM)
   - Breakfast in the bush
   - Continue exploring the reserve

6. **Return to Nairobi** (5 hours)
   - Final morning game drive
   - Check-out and return journey to Nairobi

### Amboseli Elephant Safari Steps:
1. **Nairobi to Amboseli** (4 hours)
2. **Lodge Check-in** (1.5 hours)
3. **Afternoon Game Drive** (3 hours)
4. **Sunset Photography** (2 hours)
5. **Morning Game Drive & Departure** (5 hours)

## Tour Guides

### 1. James Kipchoge
- **Company**: Safari Adventures Ltd
- **Languages**: English, Swahili, Maasai
- **Specialties**: Big Five, Bird Watching, Photography
- **Experience**: 15 years
- **Rating**: 4.9 ⭐ (200 reviews)
- **Hourly Rate**: KSH 5,000
- **Daily Rate**: KSH 35,000
- **Status**: Verified ✅
- **Available**: Yes
- **Bio**: Experienced guide with 15 years in the field. Expert in wildlife behavior and photography.

### 2. Sarah Wanjiku
- **Company**: Safari Adventures Ltd
- **Languages**: English, Swahili, French
- **Specialties**: Cultural Tours, History, Nature Walks
- **Experience**: 10 years
- **Rating**: 4.8 ⭐ (150 reviews)
- **Hourly Rate**: KSH 4,500
- **Daily Rate**: KSH 30,000
- **Status**: Verified ✅
- **Available**: Yes
- **Bio**: Passionate about sharing Kenyan culture and history. Fluent in multiple languages.

### 3. David Ochieng
- **Company**: Wildlife Tours Kenya
- **Languages**: English, Swahili, German
- **Specialties**: Wildlife Photography, Bird Watching
- **Experience**: 12 years
- **Rating**: 4.7 ⭐ (180 reviews)
- **Hourly Rate**: KSH 5,500
- **Daily Rate**: KSH 38,000
- **Status**: Verified ✅
- **Available**: Yes
- **Bio**: Professional wildlife photographer and guide. Specializes in bird watching tours.

### 4. Mary Akinyi
- **Company**: Wildlife Tours Kenya
- **Languages**: English, Swahili
- **Specialties**: Family Tours, Educational Tours
- **Experience**: 8 years
- **Rating**: 4.6 ⭐ (120 reviews)
- **Hourly Rate**: KSH 4,000
- **Daily Rate**: KSH 28,000
- **Status**: Verified ✅
- **Available**: No (for testing availability)
- **Bio**: Great with families and children. Makes learning about wildlife fun and engaging.

### 5. Peter Kamau
- **Company**: Kenya Safari Experts
- **Languages**: English, Swahili
- **Specialties**: Adventure Tours, Hiking
- **Experience**: 5 years
- **Rating**: 4.5 ⭐ (60 reviews)
- **Hourly Rate**: KSH 3,500
- **Daily Rate**: KSH 25,000
- **Status**: **Pending** ⏳ (for testing verification)
- **Available**: Yes
- **Bio**: Young and energetic guide. Specializes in adventure and hiking tours.

## Accommodations

### 1. Mara Safari Lodge
- **Type**: Lodge
- **Location**: Maasai Mara, Narok
- **Provider**: Safari Adventures Ltd
- **Price**: KSH 25,000 per night
- **Total Rooms**: 20
- **Available Rooms**: 12
- **Rating**: 4.8 ⭐ (150 reviews)
- **Amenities**: WiFi, Pool, Restaurant, Bar, Spa
- **Contact**: lodge@safariadventures.ke, +254745678901

### 2. Amboseli View Camp
- **Type**: Camp
- **Location**: Amboseli, Kajiado
- **Provider**: Safari Adventures Ltd
- **Price**: KSH 15,000 per night
- **Total Rooms**: 15
- **Available Rooms**: 8
- **Rating**: 4.6 ⭐ (95 reviews)
- **Amenities**: Restaurant, Bar, Campfire, WiFi
- **Contact**: camp@safariadventures.ke, +254745678902

### 3. Tsavo Safari Resort
- **Type**: Resort
- **Location**: Tsavo, Taita Taveta
- **Provider**: Wildlife Tours Kenya
- **Price**: KSH 30,000 per night
- **Total Rooms**: 30
- **Available Rooms**: 18
- **Rating**: 4.7 ⭐ (120 reviews)
- **Amenities**: WiFi, Pool, Gym, Restaurant, Spa, Conference Room
- **Contact**: resort@wildlifetours.ke, +254756789012

### 4. Nakuru Guesthouse
- **Type**: Guesthouse
- **Location**: Lake Nakuru, Nakuru
- **Provider**: Wildlife Tours Kenya
- **Price**: KSH 8,000 per night
- **Total Rooms**: 10
- **Available Rooms**: 6
- **Rating**: 4.5 ⭐ (65 reviews)
- **Amenities**: WiFi, Restaurant, Parking
- **Contact**: guesthouse@wildlifetours.ke, +254756789013

### 5. Samburu Eco Camp
- **Type**: Camp
- **Location**: Samburu, Isiolo
- **Provider**: Kenya Safari Experts
- **Price**: KSH 12,000 per night
- **Total Rooms**: 12
- **Available Rooms**: 9
- **Rating**: 4.4 ⭐ (45 reviews)
- **Amenities**: Restaurant, Bar, Campfire, Solar Power
- **Contact**: camp@safariexperts.ke, +254767890123

## Sample Bookings

### Tour Bookings
1. **Booking #1** (Confirmed)
   - Tourist: John Tourist (tourist1@example.com)
   - Tour: Maasai Mara 3-Day Safari
   - People: 2
   - Total: KSH 90,000
   - Status: Confirmed
   - Approval: Approved
   - Date: June 1, 2024

2. **Booking #2** (Pending)
   - Tourist: Jane Traveler (tourist2@example.com)
   - Tour: Amboseli Elephant Safari
   - People: 1
   - Total: KSH 35,000
   - Status: Pending
   - Approval: Pending
   - Date: June 5, 2024

### Accommodation Bookings
1. **Booking #1** (Confirmed)
   - Tourist: John Tourist
   - Accommodation: Mara Safari Lodge
   - Check-in: June 1, 2024
   - Check-out: June 3, 2024
   - Rooms: 1
   - Guests: 2
   - Total: KSH 50,000
   - Status: Confirmed
   - Approval: Approved

2. **Booking #2** (Pending)
   - Tourist: Jane Traveler
   - Accommodation: Amboseli View Camp
   - Check-in: June 5, 2024
   - Check-out: June 6, 2024
   - Rooms: 1
   - Guests: 1
   - Total: KSH 15,000
   - Status: Pending
   - Approval: Pending

### Tour Guide Bookings
1. **Booking #1** (Confirmed)
   - Tourist: John Tourist
   - Guide: James Kipchoge
   - Date: June 2, 2024
   - Time: 06:00 - 18:00
   - Duration: 12 hours
   - People: 2
   - Location: Maasai Mara
   - Total: KSH 70,000
   - Status: Confirmed
   - Approval: Approved

2. **Booking #2** (Pending)
   - Tourist: Mike Explorer
   - Guide: David Ochieng
   - Date: June 10, 2024
   - Time: 08:00 - 16:00
   - Duration: 8 hours
   - People: 1
   - Location: Tsavo National Park
   - Total: KSH 44,000
   - Status: Pending
   - Approval: Pending

## Sample Payments

1. **Payment #1**
   - Booking: Tour Booking #1
   - Amount: KSH 90,000
   - Method: M-Pesa
   - Status: Completed
   - Transaction ID: MPESA-001

2. **Payment #2**
   - Booking: Accommodation Booking #1
   - Amount: KSH 50,000
   - Method: M-Pesa
   - Status: Completed
   - Transaction ID: MPESA-002

3. **Payment #3**
   - Booking: Tour Guide Booking #1
   - Amount: KSH 70,000
   - Method: M-Pesa
   - Status: Completed
   - Transaction ID: MPESA-003

## Activity Logs

Sample activity logs include:
- Admin login
- Booking creations
- Service provider verifications
- Tour guide verifications

## Testing Scenarios

### Scenario 1: Tourist Experience
1. Login as `tourist1@example.com` / `password`
2. View dashboard - see existing bookings
3. Browse tours on homepage
4. View step-by-step tour guide for Maasai Mara
5. Book a new tour/accommodation/guide
6. View service provider contacts

### Scenario 2: Service Provider Registration
1. Register new service provider
2. Login as admin
3. Verify the new service provider
4. Check activity logs

### Scenario 3: Admin Management
1. Login as admin
2. View service providers - verify pending ones
3. View tour guides - verify pending ones
4. Monitor activity logs
5. Manage bookings (approve/decline)
6. Create/edit tours

### Scenario 4: Booking Flow
1. Browse tours/accommodations/guides
2. Make a booking
3. Check availability reduction
4. View booking in dashboard
5. Admin approves booking

## Data Statistics

- **Total Users**: 7 (1 admin, 3 tourists, 3 service providers)
- **Total Service Providers**: 3 (2 verified, 1 pending)
- **Total Companies**: 3
- **Total Tours**: 5
- **Total Tour Steps**: 11
- **Total Tour Guides**: 5 (4 verified, 1 pending)
- **Total Accommodations**: 5
- **Total Bookings**: 2 tour bookings, 2 accommodation bookings, 2 tour guide bookings
- **Total Payments**: 3

## Notes

- All passwords are hashed using PHP's `password_hash()` function
- Default password for test accounts: `password`
- All dates are set for June 2024 (adjust as needed)
- Phone numbers follow Kenyan format (+254...)
- Prices are in Kenyan Shillings (KSH)
- Some data is intentionally pending for testing verification workflows

## Adding More Sample Data

To add more sample data:

1. **Via phpMyAdmin**:
   - Go to `http://localhost/phpmyadmin`
   - Select `safari_travel` database
   - Use SQL tab to insert new records

2. **Via SQL File**:
   - Create additional INSERT statements
   - Run them through phpMyAdmin or command line

3. **Via Application**:
   - Register new users
   - Create bookings through the interface
   - Admin can create tours

---

**All sample data is ready to use after importing `database_schema.sql`!**
