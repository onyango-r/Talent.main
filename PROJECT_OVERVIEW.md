# Football Portfolio - Complete Project Overview

## 🎯 Project Description

A professional football portfolio website for Raduk Crispine Onyango featuring:
- Personal football journey and timeline
- Photo gallery with lightbox
- Video highlights
- Contact form with backend integration
- CV download functionality
- Admin panel for content management

## 🏗️ Architecture

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Modern styling with animations
- **JavaScript (Vanilla)** - Interactive features
- **Font Awesome** - Icons
- **Chart.js** - Skills visualization

### Backend
- **PHP 7.4+** - Server-side logic
- **MySQL** - Database
- **PDO** - Database abstraction
- **RESTful API** - JSON endpoints

## 📁 Project Structure

```
TALENT-main/
├── index.html                  # Main website page
├── style.css                   # Website styles
├── index.js                    # Frontend JavaScript
├── App.js                      # Additional JS (empty)
├── package.json                # Node dependencies (if needed)
├── *.JPG, *.mp4               # Media files
├── Raduk.jpg                   # Profile image
│
├── backend/                    # PHP Backend
│   ├── config.php             # Database configuration
│   ├── database.sql           # Database schema
│   ├── install.php            # Installation wizard
│   ├── test-connection.php    # Connection tester
│   ├── .htaccess              # Apache configuration
│   ├── README.md              # Backend documentation
│   │
│   ├── api/                   # API Endpoints
│   │   ├── contact.php        # Contact form handler
│   │   ├── download-cv.php    # CV download
│   │   └── get-cv-info.php    # CV information
│   │
│   ├── admin/                 # Admin Panel
│   │   ├── login.php          # Admin login
│   │   ├── dashboard.php      # Admin dashboard
│   │   └── logout.php         # Logout handler
│   │
│   └── uploads/               # CV file storage
│       └── .htaccess          # Protect uploads
│
├── SETUP_INSTRUCTIONS.md       # Setup guide
└── PROJECT_OVERVIEW.md         # This file
```

## 🔌 API Endpoints

### 1. Contact Form Submission
**Endpoint**: `POST /backend/api/contact.php`

**Request**:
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

**Validation**:
- Name: 2-255 characters
- Email: Valid email format
- Message: 10-5000 characters

### 2. Get CV Information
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

### 3. Download CV
**Endpoint**: `GET /backend/api/download-cv.php`

**Response**: Binary file download

**Headers**:
- Content-Type: application/octet-stream
- Content-Disposition: attachment; filename="Raduk_CV.pdf"

## 🗄️ Database Schema

### Table: `contact_messages`
```sql
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_read BOOLEAN DEFAULT FALSE
);
```

### Table: `cv_files`
```sql
CREATE TABLE cv_files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    original_filename VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);
```

### Table: `admin_sessions`
```sql
CREATE TABLE admin_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_token VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NOT NULL
);
```

## 🔐 Security Features

1. **Input Validation**
   - All inputs sanitized with `htmlspecialchars()`
   - Email validation with `filter_var()`
   - Length constraints on all fields

2. **SQL Injection Protection**
   - PDO prepared statements
   - Parameter binding

3. **File Upload Security**
   - File type validation (PDF, DOC, DOCX only)
   - File size limit (5MB)
   - Unique filename generation
   - Protected upload directory

4. **Admin Authentication**
   - Session-based authentication
   - Password hashing with `password_hash()`
   - Login required for admin panel

5. **CORS Configuration**
   - Controlled cross-origin requests
   - Proper headers for API endpoints

6. **Directory Protection**
   - `.htaccess` files prevent direct access
   - Sensitive files protected

## 🎨 Frontend Features

### 1. Hero Section
- Profile image
- Name and tagline
- Welcome message

### 2. Navigation
- Smooth scrolling
- Sticky navigation
- Mobile responsive

### 3. Football Journey Timeline
- Interactive timeline
- Key milestones
- Team history

### 4. Photo Gallery
- Lazy loading images
- Lightbox viewer
- Keyboard navigation
- Touch gestures support

### 5. Video Section
- HTML5 video player
- Multiple highlights
- Responsive layout

### 6. Contact Form
- Real-time validation
- AJAX submission
- Success/error messages
- Form reset after submission

### 7. Skills Chart
- Radar chart visualization
- Interactive display
- Key football skills

### 8. CV Download
- One-click download
- Backend integration
- File availability check

## 🛠️ Admin Panel Features

### Dashboard
- Statistics overview
- Total messages count
- Active CV status

### CV Management
- Upload new CV
- File validation
- View current CV details
- Automatic deactivation of old CVs

### Message Management
- View all contact messages
- Sort by date
- Message preview
- Read/unread status

## 📱 Responsive Design

- Mobile-first approach
- Breakpoints for tablets and desktops
- Touch-friendly interface
- Optimized images

## ⚡ Performance Optimizations

1. **Image Optimization**
   - Lazy loading
   - Appropriate formats
   - Compressed files

2. **Code Optimization**
   - Minified CSS/JS (in production)
   - Async script loading
   - Efficient DOM manipulation

3. **Database Optimization**
   - Indexed columns
   - Efficient queries
   - Connection pooling

## 🚀 Deployment Checklist

### Before Going Live:

1. **Security**
   - [ ] Change admin password
   - [ ] Update database credentials
   - [ ] Remove install.php
   - [ ] Enable HTTPS
   - [ ] Set proper file permissions

2. **Configuration**
   - [ ] Update CORS settings
   - [ ] Configure email notifications
   - [ ] Set up backups
   - [ ] Configure error logging

3. **Testing**
   - [ ] Test contact form
   - [ ] Test CV upload
   - [ ] Test CV download
   - [ ] Test admin login
   - [ ] Test on mobile devices

4. **Optimization**
   - [ ] Minify CSS/JS
   - [ ] Optimize images
   - [ ] Enable caching
   - [ ] Configure CDN (optional)

## 🔧 Configuration Files

### config.php
```php
// Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'football_portfolio');

// Admin
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', password_hash('admin123', PASSWORD_DEFAULT));

// Upload
define('UPLOAD_DIR', '../uploads/');
define('MAX_FILE_SIZE', 5242880);
define('ALLOWED_EXTENSIONS', ['pdf', 'doc', 'docx']);
```

## 📊 Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Opera 76+

## 🐛 Common Issues & Solutions

### Issue: Contact form not submitting
**Solution**: Check browser console, verify API endpoint path, ensure database connection

### Issue: CV upload fails
**Solution**: Check file permissions on uploads directory, verify file size and type

### Issue: Admin login not working
**Solution**: Clear cookies, verify credentials, check session configuration

### Issue: Database connection error
**Solution**: Verify MySQL is running, check credentials in config.php

## 📈 Future Enhancements

- Email notifications for contact form
- Multiple CV versions
- Image upload for gallery
- Video upload functionality
- Newsletter subscription
- Social media integration
- Analytics dashboard
- Multi-language support

## 📞 Support & Contact

**Developer**: Raduk Crispine Onyango
**Email**: chrispineraduk25@icloud.com
**Phone**: +254 716 161 422

## 📄 License

© 2025 Raduk Crispine Onyango. All rights reserved.

## 🙏 Credits

- Font Awesome for icons
- Chart.js for data visualization
- Google Fonts for typography
- Unsplash for placeholder images

---

**Last Updated**: January 31, 2025
**Version**: 1.0.0
