# Football Portfolio Backend

This is the PHP backend for the Football Portfolio website. It handles contact form submissions, CV uploads, and CV downloads.

## Features

- **Contact Form API**: Receives and stores contact messages from website visitors
- **CV Upload System**: Admin panel to upload and manage CV files
- **CV Download API**: Allows visitors to download the latest CV
- **Admin Dashboard**: Secure admin panel to manage content

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- PDO PHP Extension
- File upload permissions

## Installation

### 1. Database Setup

1. Create a MySQL database:
```sql
CREATE DATABASE football_portfolio;
```

2. Import the database schema:
```bash
mysql -u root -p football_portfolio < database.sql
```

Or run the SQL commands from `database.sql` in phpMyAdmin or your MySQL client.

### 2. Configuration

1. Open `config.php` and update the database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'football_portfolio');
```

2. **IMPORTANT**: Change the admin password:
```php
define('ADMIN_PASSWORD', password_hash('your_secure_password', PASSWORD_DEFAULT));
```

### 3. File Permissions

Make sure the `uploads` directory is writable:
```bash
chmod 755 uploads/
```

### 4. Web Server Configuration

#### Apache (.htaccess)
An `.htaccess` file is included for Apache servers. Make sure `mod_rewrite` is enabled.

#### Nginx
Add this to your server block:
```nginx
location /backend/uploads/ {
    deny all;
    return 403;
}
```

## API Endpoints

### Contact Form
**Endpoint**: `POST /backend/api/contact.php`

**Request Body**:
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "message": "Your message here"
}
```

**Response**:
```json
{
  "success": true,
  "message": "Thank you! Your message has been sent successfully."
}
```

### Get CV Info
**Endpoint**: `GET /backend/api/get-cv-info.php`

**Response**:
```json
{
  "success": true,
  "data": {
    "filename": "Raduk_CV.pdf",
    "size": 524288,
    "uploaded_at": "2025-01-31 10:30:00"
  }
}
```

### Download CV
**Endpoint**: `GET /backend/api/download-cv.php`

Downloads the most recent active CV file.

## Admin Panel

### Access
Navigate to: `http://yoursite.com/backend/admin/login.php`

**Default Credentials**:
- Username: `admin`
- Password: `admin123` (CHANGE THIS!)

### Features
- Upload new CV files (PDF, DOC, DOCX)
- View all contact messages
- Statistics dashboard

## Security Notes

1. **Change default admin password** immediately after installation
2. The `uploads` directory is protected from direct access
3. All inputs are sanitized and validated
4. SQL injection protection using PDO prepared statements
5. CSRF protection on admin forms (session-based)
6. File upload restrictions (type and size)

## File Structure

```
backend/
├── config.php              # Configuration and database connection
├── database.sql            # Database schema
├── api/
│   ├── contact.php         # Contact form handler
│   ├── download-cv.php     # CV download handler
│   └── get-cv-info.php     # Get CV information
├── admin/
│   ├── login.php           # Admin login page
│   ├── dashboard.php       # Admin dashboard
│   └── logout.php          # Logout handler
├── uploads/                # CV file storage (created automatically)
└── .htaccess              # Apache configuration
```

## Troubleshooting

### Database Connection Error
- Check database credentials in `config.php`
- Ensure MySQL service is running
- Verify database exists

### File Upload Issues
- Check `uploads/` directory permissions (755 or 777)
- Verify PHP `upload_max_filesize` and `post_max_size` settings
- Check disk space

### Contact Form Not Working
- Verify CORS headers in `config.php`
- Check browser console for errors
- Ensure database tables exist

### Admin Login Issues
- Clear browser cookies
- Check session configuration in `php.ini`
- Verify admin credentials

## Support

For issues or questions, contact: chrispineraduk25@icloud.com

## License

© 2025 Raduk Crispine Onyango. All rights reserved.
