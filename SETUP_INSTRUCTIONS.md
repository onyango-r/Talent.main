# Football Portfolio - Setup Instructions

## Quick Start Guide

This guide will help you set up the Football Portfolio website with PHP backend.

## Prerequisites

Before you begin, make sure you have:

1. **XAMPP** or **WAMP** or **MAMP** (includes PHP, MySQL, and Apache)
   - Download XAMPP: https://www.apachefriends.org/
   - Or any local PHP development environment

2. **Web Browser** (Chrome, Firefox, Edge, etc.)

## Step-by-Step Setup

### Step 1: Install XAMPP (if not already installed)

1. Download and install XAMPP from https://www.apachefriends.org/
2. Start Apache and MySQL from the XAMPP Control Panel

### Step 2: Move Project Files

1. Copy the entire `TALENT-main` folder to your web server directory:
   - **XAMPP**: `C:\xampp\htdocs\`
   - **WAMP**: `C:\wamp64\www\`
   - **MAMP**: `/Applications/MAMP/htdocs/`

2. Your project should now be at:
   - `C:\xampp\htdocs\TALENT-main\` (for XAMPP)

### Step 3: Create Database

1. Open your web browser and go to: `http://localhost/phpmyadmin`

2. Click on "New" in the left sidebar to create a new database

3. Name it: `football_portfolio`

4. Click "Create"

5. Select the `football_portfolio` database

6. Click on "Import" tab

7. Click "Choose File" and select:
   `C:\xampp\htdocs\TALENT-main\backend\database.sql`

8. Click "Go" at the bottom

### Step 4: Configure Database Connection

1. Open `backend/config.php` in a text editor

2. Update these lines if needed (default XAMPP settings):
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Empty for XAMPP default
define('DB_NAME', 'football_portfolio');
```

3. **IMPORTANT**: Change the admin password:
```php
define('ADMIN_PASSWORD', password_hash('YourSecurePassword123', PASSWORD_DEFAULT));
```

4. Save the file

### Step 5: Test the Website

1. Open your web browser

2. Go to: `http://localhost/TALENT-main/index.html`

3. You should see the football portfolio website!

### Step 6: Test Contact Form

1. Scroll down to the contact section

2. Fill in the form with:
   - Your name
   - Your email
   - A test message

3. Click "Send Message"

4. You should see a success message!

### Step 7: Access Admin Panel

1. Go to: `http://localhost/TALENT-main/backend/admin/login.php`

2. Login with:
   - **Username**: `admin`
   - **Password**: `admin123` (or the password you set in Step 4)

3. You should see the admin dashboard!

### Step 8: Upload CV

1. In the admin dashboard, find the "Upload CV" section

2. Click "Choose File" and select a PDF, DOC, or DOCX file

3. Click "Upload CV"

4. The CV will now be available for download on the website!

### Step 9: Test CV Download

1. Go back to the website: `http://localhost/TALENT-main/index.html`

2. Click on "Download CV" in the navigation menu

3. The CV should download automatically!

## Troubleshooting

### Problem: "Database connection failed"
**Solution**: 
- Make sure MySQL is running in XAMPP Control Panel
- Check database credentials in `backend/config.php`
- Verify database `football_portfolio` exists in phpMyAdmin

### Problem: "Contact form not working"
**Solution**:
- Open browser console (F12) and check for errors
- Make sure Apache is running in XAMPP
- Check that the path to `backend/api/contact.php` is correct

### Problem: "Cannot upload CV"
**Solution**:
- Check that `backend/uploads/` folder exists
- Make sure the folder has write permissions
- Verify file size is under 5MB
- Only PDF, DOC, and DOCX files are allowed

### Problem: "Admin login not working"
**Solution**:
- Clear browser cookies
- Check that you're using the correct username: `admin`
- Verify the password you set in `config.php`

### Problem: "Page not found" errors
**Solution**:
- Make sure you're accessing via `http://localhost/TALENT-main/`
- Check that all files are in the correct directory
- Verify Apache is running

## File Paths Reference

If you're using XAMPP on Windows:

- **Website**: `http://localhost/TALENT-main/index.html`
- **Admin Login**: `http://localhost/TALENT-main/backend/admin/login.php`
- **phpMyAdmin**: `http://localhost/phpmyadmin`
- **Project Location**: `C:\xampp\htdocs\TALENT-main\`

## Default Admin Credentials

⚠️ **IMPORTANT**: Change these after first login!

- **Username**: `admin`
- **Password**: `admin123`

## Features Overview

### For Website Visitors:
- View football journey and timeline
- Browse photo gallery
- Watch video highlights
- Send contact messages
- Download CV

### For Admin:
- Upload new CV files
- View all contact messages
- See statistics (total messages, active CV)
- Manage content

## Security Recommendations

1. **Change admin password** immediately after setup
2. Use a strong password (mix of letters, numbers, symbols)
3. Don't use default credentials in production
4. Keep PHP and MySQL updated
5. Regular backups of database

## Need Help?

If you encounter any issues:

1. Check the browser console (F12 → Console tab)
2. Check Apache error logs in XAMPP
3. Verify all files are in the correct location
4. Make sure Apache and MySQL are running

## Contact

For support or questions:
- Email: chrispineraduk25@icloud.com
- Phone: +254 716 161 422

---

© 2025 Raduk Crispine Onyango. All rights reserved.
