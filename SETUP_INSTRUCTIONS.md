# Tourism Platform Setup Instructions

> **For XAMPP Installation**: See [XAMPP_INSTALLATION_GUIDE.md](XAMPP_INSTALLATION_GUIDE.md) for detailed XAMPP-specific instructions.

## Overview
This is a comprehensive tourism platform that allows tourists and service providers to register, book tours, accommodations, and tour guides. It includes an admin panel for managing the platform.

## Features

### 1. User Registration & Authentication
- **Tourists**: Can register and create accounts to book services
- **Service Providers**: Can register their businesses with company details, business license, and tax ID
- **Admin**: Special admin accounts for platform management

### 2. Tour Guide Pages
- Step-by-step information about various tour destinations and packages
- Detailed itinerary with locations, durations, and descriptions
- Accessible from tour detail pages

### 3. Booking System
- **Tours**: Book tours with real-time availability updates
- **Accommodations**: Book hotels, lodges, camps, resorts, and guesthouses
- **Tour Guides**: Book professional tour guides with hourly/daily rates
- Real-time availability checking and automatic spot/room reduction

### 4. Tourist Dashboard
- View all bookings (tours, accommodations, tour guides)
- Access service provider contact information
- Track booking status and approval status

### 5. Admin Panel
- Manage service providers and verify their accounts
- Verify tour operators and guides
- Monitor platform activities through activity logs
- Manage tours, bookings, and view statistics

## Database Setup

### Step 1: Create Database
```sql
CREATE DATABASE safari_travel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 2: Import Schema
Import the `database_schema.sql` file which includes:
- All table structures
- Foreign key relationships
- Sample test data for testing

```bash
mysql -u root -p safari_travel < database_schema.sql
```

Or using phpMyAdmin:
1. Select the `safari_travel` database
2. Go to Import tab
3. Choose `database_schema.sql` file
4. Click Go

### Step 3: Configure Database Connection
Edit `includes/db.php` and update the database credentials:
```php
$dbHost = 'localhost';  // Your database host
$dbName = 'safari_travel';  // Database name
$dbUser = 'root';  // Database username
$dbPass = '';  // Database password
```

Or set environment variables:
- `DB_HOST`
- `DB_NAME`
- `DB_USER`
- `DB_PASS`

## Default Test Accounts

After importing the database schema, you can use these test accounts:

### Admin Account
- **Email**: admin@safari.local
- **Username**: admin
- **Password**: admin@tours
- **Access**: `admin_login.php` or `admin.php`

### Tourist Accounts
- **Email**: tourist1@example.com
- **Password**: password (hashed in database)
- **Email**: tourist2@example.com
- **Password**: password

### Service Provider Accounts
- **Email**: provider1@example.com
- **Password**: password
- **Company**: Safari Adventures Ltd (Verified)

## File Structure

```
/
├── api/
│   ├── auth.php              # Authentication API (login, register)
│   ├── bookings.php          # Booking API (tours, accommodations, guides)
│   └── tours.php             # Tours API
├── includes/
│   ├── db.php                # Database connection
│   ├── header.php            # Common header
│   └── footer.php            # Common footer
├── admin.php                 # Admin panel
├── admin_login.php           # Admin login page
├── index.php                 # Homepage (tour listings)
├── register.php              # Registration page
├── login.php                 # Login page
├── dashboard.php             # Tourist dashboard
├── account.php               # User account settings
├── tour.php                  # Tour detail page
├── tour_guide.php            # Step-by-step tour guide page
├── book.php                  # Tour booking page
├── accommodations.php        # Accommodation listings
├── book_accommodation.php    # Accommodation booking page
├── tour_guides.php           # Tour guide listings
├── book_tour_guide.php       # Tour guide booking page
├── database_schema.sql       # Complete database schema with test data
└── SETUP_INSTRUCTIONS.md    # This file
```

## Key Pages

### For Tourists
1. **Homepage** (`index.php`): Browse and search tours
2. **Dashboard** (`dashboard.php`): View all bookings and service provider contacts
3. **Tour Guide** (`tour_guide.php?tour_id=X`): Step-by-step tour information
4. **Booking Pages**: Book tours, accommodations, and tour guides

### For Service Providers
1. **Registration** (`register.php`): Register as service provider
2. **Dashboard** (`dashboard.php`): View bookings (when implemented)

### For Admins
1. **Admin Panel** (`admin.php`): Manage platform
   - Service provider verification
   - Tour guide verification
   - Activity monitoring
   - Booking management
   - Tour management

## API Endpoints

### Authentication (`api/auth.php`)
- `POST ?action=register` - Register new user
- `POST ?action=login` - User login
- `POST ?action=admin_login` - Admin login
- `GET ?action=me` - Get current user info
- `POST ?action=logout` - Logout

### Bookings (`api/bookings.php`)
- `GET ?action=mine` - Get user's bookings
- `POST ?action=create` - Create tour booking
- `POST ?action=create_accommodation` - Create accommodation booking
- `POST ?action=create_tour_guide` - Create tour guide booking
- `POST ?action=approve` - Approve booking (admin)
- `POST ?action=decline` - Decline booking (admin)

## Real-Time Availability

The booking system automatically:
- Checks availability before booking
- Reduces available spots/rooms when booking is created
- Prevents overbooking
- Updates availability in real-time

## Activity Logging

All important actions are logged in the `activity_logs` table:
- User logins
- Booking creations
- Service provider verifications
- Tour guide verifications
- Admin actions

## Security Features

1. **Password Hashing**: All passwords are hashed using PHP's `password_hash()`
2. **Session Management**: Secure session handling
3. **SQL Injection Protection**: Prepared statements throughout
4. **Admin Access Control**: Admin-only pages check for admin privileges
5. **Input Validation**: Server-side validation for all inputs

## Testing the Platform

1. **As a Tourist**:
   - Register a new account
   - Browse tours on homepage
   - View step-by-step tour guides
   - Book a tour, accommodation, or tour guide
   - View bookings in dashboard
   - Contact service providers

2. **As a Service Provider**:
   - Register with company details
   - Wait for admin verification
   - (Additional features can be added)

3. **As an Admin**:
   - Login with admin credentials
   - Verify service providers
   - Verify tour guides
   - Monitor activity logs
   - Manage bookings
   - Create/edit tours

## Troubleshooting

### Database Connection Issues
- Check database credentials in `includes/db.php`
- Ensure MySQL/MariaDB is running
- Verify database exists: `SHOW DATABASES;`

### Login Issues
- Check if user exists in database
- Verify password hashing
- Check session configuration

### Booking Issues
- Verify availability in database
- Check foreign key constraints
- Review error logs

## Next Steps

1. Set up your web server (Apache/Nginx with PHP)
2. Import the database schema
3. Configure database connection
4. Test with default accounts
5. Customize as needed

## Support

For issues or questions, check:
- Database schema in `database_schema.sql`
- API endpoints in `api/` directory
- PHP error logs
