# ⚽ Football Portfolio - Raduk Crispine Onyango

A professional football portfolio website with full-stack PHP backend, featuring contact form, CV management, and admin panel.

![Football Portfolio](https://img.shields.io/badge/Status-Ready-success)
![PHP](https://img.shields.io/badge/PHP-7.4+-blue)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange)
![License](https://img.shields.io/badge/License-Proprietary-red)

## 🌟 Features

### Frontend
- ⚡ Modern, responsive design
- 📸 Interactive photo gallery with lightbox
- 🎥 Video highlights section
- 📊 Skills visualization with Chart.js
- 📱 Mobile-friendly interface
- 🎨 Smooth animations and transitions
- 🌓 Dark mode toggle

### Backend
- 📧 Contact form with database storage
- 📄 CV upload and download system
- 🔐 Secure admin authentication
- 📊 Admin dashboard with statistics
- 💾 MySQL database integration
- 🛡️ Input validation and sanitization
- 🔒 SQL injection protection

## 🚀 Quick Start (3 Easy Steps!)

### Step 1: Install XAMPP
Download and install XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)

### Step 2: Setup Project
1. Copy `TALENT-main` folder to `C:\xampp\htdocs\`
2. Double-click `START_WEBSITE.bat`
3. Start Apache and MySQL in XAMPP Control Panel

### Step 3: Install Database
1. Double-click `INSTALL_DATABASE.bat`
2. Click "Install Database" button
3. Done! 🎉

## 📂 Project Structure

```
TALENT-main/
├── 📄 index.php              # Main website (PHP)
├── 📄 index.html             # Alternative entry point
├── 📜 index.js               # Frontend JavaScript
├── 🎨 style.css              # Styles
├── ⚙️ .htaccess              # Apache configuration
│
├── 🖼️ Images & Videos        # Media files
│   ├── Raduk.jpg
│   ├── *.JPG (gallery)
│   └── *.mp4 (highlights)
│
├── 🔧 Backend/               # PHP Backend System
│   ├── config.php            # Configuration
│   ├── database.sql          # Database schema
│   ├── install.php           # Installation wizard
│   ├── test-connection.php   # Connection tester
│   │
│   ├── api/                  # REST API Endpoints
│   │   ├── contact.php       # Contact form handler
│   │   ├── download-cv.php   # CV download
│   │   ├── get-cv-info.php   # CV information
│   │   └── test-api.html     # API testing tool
│   │
│   ├── admin/                # Admin Panel
│   │   ├── login.php         # Login page
│   │   ├── dashboard.php     # Dashboard
│   │   └── logout.php        # Logout
│   │
│   └── uploads/              # CV storage
│
├── 📖 Documentation/
│   ├── README.md                    # This file
│   ├── SETUP_INSTRUCTIONS.md        # Detailed setup
│   ├── XAMPP_ACCESS_GUIDE.md        # XAMPP guide
│   ├── PROJECT_OVERVIEW.md          # Technical docs
│   └── BACKEND_SETUP_COMPLETE.md    # Backend info
│
└── 🚀 Quick Start Scripts/
    ├── START_WEBSITE.bat            # Start everything
    ├── OPEN_ADMIN.bat               # Open admin panel
    └── INSTALL_DATABASE.bat         # Install database
```

## 🌐 Access URLs

### Website
```
Main Site:     http://localhost/TALENT-main/
Alternative:   http://localhost/TALENT-main/index.php
```

### Admin Panel
```
Login:         http://localhost/TALENT-main/backend/admin/login.php
Dashboard:     http://localhost/TALENT-main/backend/admin/dashboard.php
```

### Setup & Testing
```
Install DB:    http://localhost/TALENT-main/backend/install.php
Test API:      http://localhost/TALENT-main/backend/api/test-api.html
phpMyAdmin:    http://localhost/phpmyadmin
```

## 🔑 Default Credentials

### Admin Panel
- **Username**: `admin`
- **Password**: `admin123`

### Database
- **Host**: `localhost`
- **User**: `root`
- **Password**: *(empty)*
- **Database**: `football_portfolio`

⚠️ **IMPORTANT**: Change admin password after first login!

## 📋 Requirements

- **PHP**: 7.4 or higher
- **MySQL**: 5.7 or higher
- **Apache**: 2.4 or higher (included in XAMPP)
- **Browser**: Chrome, Firefox, Safari, Edge (latest versions)

## 🛠️ Installation Methods

### Method 1: Quick Start (Recommended)
1. Install XAMPP
2. Copy project to `C:\xampp\htdocs\`
3. Double-click `START_WEBSITE.bat`
4. Double-click `INSTALL_DATABASE.bat`
5. Done!

### Method 2: Manual Setup
1. Install XAMPP
2. Start Apache and MySQL
3. Copy project to `C:\xampp\htdocs\`
4. Open `http://localhost/TALENT-main/backend/install.php`
5. Fill in database details and click Install
6. Access website at `http://localhost/TALENT-main/`

### Method 3: Command Line
```bash
# Start XAMPP services
# Copy project
xcopy /E /I TALENT-main C:\xampp\htdocs\TALENT-main

# Import database
mysql -u root -p < backend/database.sql

# Open browser
start http://localhost/TALENT-main/
```

## 🎯 Features Overview

### 1. Contact Form
- Real-time validation
- AJAX submission (no page reload)
- Email and message validation
- Success/error notifications
- Data stored in MySQL database
- Admin can view all messages

### 2. CV Management
- **Upload**: Admin uploads CV (PDF/DOC/DOCX)
- **Download**: Visitors download latest CV
- **Validation**: File type and size checks
- **Security**: Protected upload directory
- **Versioning**: Automatic deactivation of old CVs

### 3. Admin Dashboard
- Login authentication
- View contact messages
- Upload/manage CV files
- Statistics overview
- Responsive design
- Secure session management

### 4. Photo Gallery
- Lightbox viewer
- Keyboard navigation (← →)
- Touch gestures support
- Lazy loading
- Smooth animations

### 5. Video Highlights
- HTML5 video player
- Multiple videos
- Custom controls
- Responsive layout

## 🔐 Security Features

- ✅ Input validation and sanitization
- ✅ SQL injection protection (PDO)
- ✅ Password hashing (bcrypt)
- ✅ File upload restrictions
- ✅ Directory access protection
- ✅ Session-based authentication
- ✅ CSRF protection
- ✅ XSS prevention

## 📊 Database Schema

### Tables

#### `contact_messages`
Stores contact form submissions
```sql
- id (INT, PRIMARY KEY)
- name (VARCHAR 255)
- email (VARCHAR 255)
- message (TEXT)
- created_at (TIMESTAMP)
- is_read (BOOLEAN)
```

#### `cv_files`
Stores CV file information
```sql
- id (INT, PRIMARY KEY)
- filename (VARCHAR 255)
- original_filename (VARCHAR 255)
- file_path (VARCHAR 500)
- file_size (INT)
- uploaded_at (TIMESTAMP)
- is_active (BOOLEAN)
```

#### `admin_sessions`
Manages admin sessions
```sql
- id (INT, PRIMARY KEY)
- session_token (VARCHAR 255)
- created_at (TIMESTAMP)
- expires_at (TIMESTAMP)
```

## 🔌 API Endpoints

### POST /backend/api/contact.php
Submit contact form
```json
Request:
{
  "name": "John Doe",
  "email": "john@example.com",
  "message": "Your message"
}

Response:
{
  "success": true,
  "message": "Thank you! Your message has been sent."
}
```

### GET /backend/api/get-cv-info.php
Get CV information
```json
Response:
{
  "success": true,
  "data": {
    "filename": "CV.pdf",
    "size": 524288,
    "uploaded_at": "2025-01-31 10:30:00"
  }
}
```

### GET /backend/api/download-cv.php
Download CV file (binary response)

## 🧪 Testing

### Test Contact Form
1. Go to website
2. Scroll to contact section
3. Fill and submit form
4. Check admin dashboard for message

### Test CV Upload
1. Login to admin panel
2. Upload a PDF/DOC/DOCX file
3. Check success message

### Test CV Download
1. Go to website
2. Click "Download CV" in navigation
3. File should download

### Use API Tester
Visit: `http://localhost/TALENT-main/backend/api/test-api.html`

## 🐛 Troubleshooting

### Website doesn't load
- ✅ Check Apache is running (XAMPP)
- ✅ Verify URL: `http://localhost/TALENT-main/`
- ✅ Check folder location: `C:\xampp\htdocs\TALENT-main\`

### Contact form error
- ✅ Check MySQL is running
- ✅ Run database installer
- ✅ Check browser console (F12)

### Admin login fails
- ✅ Username: `admin` (lowercase)
- ✅ Password: `admin123`
- ✅ Clear browser cookies

### CV upload fails
- ✅ Check file type (PDF/DOC/DOCX)
- ✅ Check file size (max 5MB)
- ✅ Verify `uploads/` folder exists

## 📱 Browser Support

- ✅ Chrome 90+
- ✅ Firefox 88+
- ✅ Safari 14+
- ✅ Edge 90+
- ✅ Opera 76+

## 🎨 Customization

### Change Colors
Edit `style.css`:
```css
/* Primary color */
--primary-color: #ff6b00;

/* Accent color */
--accent-color: #1e3799;
```

### Change Admin Password
Edit `backend/config.php`:
```php
define('ADMIN_PASSWORD', password_hash('YourNewPassword', PASSWORD_DEFAULT));
```

### Update Database Credentials
Edit `backend/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'football_portfolio');
```

## 📈 Performance

- ⚡ Lazy loading images
- 🚀 Minified CSS/JS (production)
- 💾 Browser caching enabled
- 🗜️ Optimized database queries
- 📦 CDN for external libraries

## 🚀 Deployment (Going Live)

### Pre-deployment Checklist
- [ ] Change admin password
- [ ] Update database credentials
- [ ] Delete `install.php`
- [ ] Enable HTTPS
- [ ] Set proper file permissions
- [ ] Disable PHP error display
- [ ] Enable error logging
- [ ] Test all features
- [ ] Backup database

### Deployment Steps
1. Upload files to web host
2. Import database
3. Update `config.php` with production settings
4. Test all functionality
5. Monitor error logs

## 📞 Support & Contact

**Developer**: Raduk Crispine Onyango

**Email**: chrispineraduk25@icloud.com

**Phone**: +254 716 161 422

## 📚 Documentation

- **Setup Guide**: `SETUP_INSTRUCTIONS.md`
- **XAMPP Guide**: `XAMPP_ACCESS_GUIDE.md`
- **Technical Docs**: `PROJECT_OVERVIEW.md`
- **Backend Info**: `BACKEND_SETUP_COMPLETE.md`

## 🙏 Credits

- **Font Awesome** - Icons
- **Chart.js** - Data visualization
- **Google Fonts** - Typography (Poppins, Bebas Neue)
- **Unsplash** - Placeholder images

## 📄 License

© 2025 Raduk Crispine Onyango. All rights reserved.

This is proprietary software. Unauthorized copying, modification, or distribution is prohibited.

## 🎉 Version History

### Version 1.0.0 (January 31, 2025)
- ✅ Initial release
- ✅ Frontend website
- ✅ PHP backend
- ✅ Contact form system
- ✅ CV management
- ✅ Admin panel
- ✅ Database integration
- ✅ Full documentation

---

**Made with ❤️ and ⚽ by Raduk Crispine Onyango**

*"Football is more than a game, it's a lifestyle"*
