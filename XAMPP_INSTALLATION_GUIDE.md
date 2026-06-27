# XAMPP Installation Guide

This guide will walk you through installing and running the Tourism Platform on XAMPP.

## Prerequisites

1. **Download and Install XAMPP**
   - Download XAMPP from: https://www.apachefriends.org/
   - Install XAMPP (choose a location like `C:\xampp` or `D:\xampp`)
   - During installation, select:
     - Apache
     - MySQL
     - PHP
     - phpMyAdmin (optional but recommended)

## Step-by-Step Installation

### Step 1: Copy Project Files

1. Copy your project folder (`Sam1`) to the XAMPP `htdocs` directory:
   ```
   C:\xampp\htdocs\Sam1
   ```
   Or if you installed XAMPP elsewhere:
   ```
   D:\xampp\htdocs\Sam1
   ```

2. Your project structure should look like:
   ```
   C:\xampp\htdocs\Sam1\
   ├── api\
   ├── includes\
   ├── admin.php
   ├── index.php
   ├── database_schema.sql
   └── ... (all other files)
   ```

### Step 2: Start XAMPP Services

1. Open **XAMPP Control Panel** (search for "XAMPP Control Panel" in Windows)

2. Start the following services:
   - Click **Start** button next to **Apache**
   - Click **Start** button next to **MySQL**
   
   Both should show green "Running" status.

### Step 3: Create Database

#### Option A: Using phpMyAdmin (Recommended)

1. Open your web browser
2. Go to: `http://localhost/phpmyadmin`
3. Click on **"New"** in the left sidebar
4. Enter database name: `safari_travel`
5. Select collation: `utf8mb4_unicode_ci`
6. Click **"Create"**

#### Option B: Using MySQL Command Line

1. Open Command Prompt (cmd)
2. Navigate to XAMPP MySQL bin directory:
   ```cmd
   cd C:\xampp\mysql\bin
   ```
3. Run MySQL:
   ```cmd
   mysql.exe -u root
   ```
4. Create database:
   ```sql
   CREATE DATABASE safari_travel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   exit;
   ```

### Step 4: Import Database Schema

#### Using phpMyAdmin:

1. In phpMyAdmin, click on `safari_travel` database in the left sidebar
2. Click on the **"Import"** tab at the top
3. Click **"Choose File"** button
4. Navigate to your project folder and select `database_schema.sql`
   ```
   C:\xampp\htdocs\Sam1\database_schema.sql
   ```
5. Scroll down and click **"Go"** button
6. Wait for the import to complete (you should see "Import has been successfully finished")

#### Using Command Line:

1. Open Command Prompt
2. Navigate to your project directory:
   ```cmd
   cd C:\xampp\htdocs\Sam1
   ```
3. Import the SQL file:
   ```cmd
   C:\xampp\mysql\bin\mysql.exe -u root safari_travel < database_schema.sql
   ```

### Step 5: Configure Database Connection

1. Open the file: `C:\xampp\htdocs\Sam1\includes\db.php`

2. Update the database credentials (usually these defaults work for XAMPP):
   ```php
   $dbHost = getenv('DB_HOST') ?: 'localhost';
   $dbName = getenv('DB_NAME') ?: 'safari_travel';
   $dbUser = getenv('DB_USER') ?: 'root';
   $dbPass = getenv('DB_PASS') ?: '';  // Usually empty for XAMPP default
   ```

   **Note**: If you set a MySQL root password during XAMPP setup, enter it in `$dbPass`.

### Step 6: Create Uploads Directory (Optional)

If you plan to upload images:

1. Create the directory structure:
   ```
   C:\xampp\htdocs\Sam1\uploads\tours
   ```

2. You can do this via File Explorer or Command Prompt:
   ```cmd
   mkdir C:\xampp\htdocs\Sam1\uploads
   mkdir C:\xampp\htdocs\Sam1\uploads\tours
   ```

### Step 7: Access the Application

1. Open your web browser
2. Go to: `http://localhost/Sam1/`
   - Or: `http://localhost/Sam1/index.php`

3. You should see the homepage with tour listings!

## Testing the Installation

### Test Admin Login

1. Go to: `http://localhost/Sam1/admin_login.php`
2. Use these credentials:
   - **Username**: `admin`
   - **Password**: `admin@tours`

### Test User Registration

1. Go to: `http://localhost/Sam1/register.php`
2. Register as a tourist or service provider
3. Try logging in at: `http://localhost/Sam1/login.php`

### Test Accounts (After Database Import)

**Admin:**
- URL: `http://localhost/Sam1/admin_login.php`
- Username: `admin`
- Password: `admin@tours`

**Tourist:**
- URL: `http://localhost/Sam1/login.php`
- Email: `tourist1@example.com`
- Password: `password`

## Common Issues and Solutions

### Issue 1: "Database connection failed"

**Solution:**
- Make sure MySQL is running in XAMPP Control Panel
- Check database name in `includes/db.php` matches `safari_travel`
- Verify database was created successfully in phpMyAdmin

### Issue 2: "Access Denied" or "Cannot connect to MySQL"

**Solution:**
- Check if MySQL service is running (green in XAMPP Control Panel)
- If you set a MySQL password, update `$dbPass` in `includes/db.php`
- Try resetting MySQL password in XAMPP Control Panel → MySQL → Config

### Issue 3: "404 Not Found" or "Page not found"

**Solution:**
- Verify Apache is running in XAMPP Control Panel
- Check the URL: should be `http://localhost/Sam1/` (not `http://localhost/Sam1/index.php/`)
- Make sure files are in `C:\xampp\htdocs\Sam1\`
- Check Apache error logs: `C:\xampp\apache\logs\error.log`

### Issue 4: "Permission denied" for uploads

**Solution:**
- Make sure `uploads` folder exists
- On Windows, usually no permission issues, but if needed:
  - Right-click `uploads` folder → Properties → Security
  - Give "Full control" to your user account

### Issue 5: Port conflicts (Apache/MySQL won't start)

**Solution:**
- If port 80 is in use, change Apache port:
  - XAMPP Control Panel → Apache → Config → `httpd.conf`
  - Change `Listen 80` to `Listen 8080`
  - Access site at: `http://localhost:8080/Sam1/`
- If port 3306 is in use, change MySQL port:
  - XAMPP Control Panel → MySQL → Config → `my.ini`
  - Change port number
  - Update `$dbHost` in `includes/db.php` to include port: `localhost:3307`

## Project URLs

After installation, you can access:

- **Homepage**: `http://localhost/Sam1/`
- **Login**: `http://localhost/Sam1/login.php`
- **Register**: `http://localhost/Sam1/register.php`
- **Dashboard**: `http://localhost/Sam1/dashboard.php` (after login)
- **Admin Panel**: `http://localhost/Sam1/admin.php` (admin login required)
- **Admin Login**: `http://localhost/Sam1/admin_login.php`
- **Accommodations**: `http://localhost/Sam1/accommodations.php`
- **Tour Guides**: `http://localhost/Sam1/tour_guides.php`

## File Permissions

On Windows with XAMPP, file permissions are usually not an issue. However, if you encounter permission errors:

1. Right-click the project folder → Properties
2. Go to Security tab
3. Ensure your user account has "Full control"

## PHP Configuration (if needed)

If you need to adjust PHP settings:

1. Open: `C:\xampp\php\php.ini`
2. Common settings to check:
   ```ini
   upload_max_filesize = 10M
   post_max_size = 10M
   max_execution_time = 300
   memory_limit = 256M
   ```
3. Restart Apache after changes

## Stopping XAMPP

When you're done:

1. Open XAMPP Control Panel
2. Click **Stop** next to Apache
3. Click **Stop** next to MySQL

## Quick Start Checklist

- [ ] XAMPP installed
- [ ] Project files copied to `htdocs/Sam1`
- [ ] Apache started
- [ ] MySQL started
- [ ] Database `safari_travel` created
- [ ] Database schema imported
- [ ] Database connection configured in `includes/db.php`
- [ ] Can access `http://localhost/Sam1/`
- [ ] Can login as admin
- [ ] Can register new users

## Next Steps

1. Test all features:
   - Register as tourist
   - Register as service provider
   - Browse tours
   - View tour guide pages
   - Make bookings
   - Access dashboard
   - Login as admin and verify providers

2. Customize:
   - Update database with your own data
   - Modify styling
   - Add more features

3. Production Deployment:
   - When ready, deploy to a web server
   - Update database credentials
   - Configure proper security settings

## Support

If you encounter issues:
1. Check XAMPP Control Panel for service status
2. Check Apache error logs: `C:\xampp\apache\logs\error.log`
3. Check PHP error logs: `C:\xampp\php\logs\php_error_log`
4. Verify database connection in phpMyAdmin
5. Check browser console for JavaScript errors (F12)

---

**Happy Coding!** 🚀
