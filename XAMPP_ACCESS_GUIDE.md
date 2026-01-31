# 🚀 XAMPP Access Guide - Football Portfolio

## ✅ How to Access Your Website Through XAMPP

Your football portfolio website is now fully configured to work with XAMPP and PHP!

## 📍 Access URLs

Once you've set up XAMPP, you can access your website using these URLs:

### Main Website
```
http://localhost/TALENT-main/
http://localhost/TALENT-main/index.php
http://localhost/TALENT-main/index.html
```

All three URLs will work! The `.htaccess` file ensures proper routing.

### Backend/Admin
```
Installation:  http://localhost/TALENT-main/backend/install.php
Admin Login:   http://localhost/TALENT-main/backend/admin/login.php
Admin Panel:   http://localhost/TALENT-main/backend/admin/dashboard.php
API Tester:    http://localhost/TALENT-main/backend/api/test-api.html
```

### Database
```
phpMyAdmin:    http://localhost/phpmyadmin
```

## 🔧 Quick Setup Steps

### 1. Start XAMPP
1. Open XAMPP Control Panel
2. Click **Start** next to **Apache**
3. Click **Start** next to **MySQL**
4. Both should show green "Running" status

### 2. Verify Project Location
Make sure your project is in the correct location:
```
C:\xampp\htdocs\TALENT-main\
```

If it's not there, copy the entire `TALENT-main` folder to `C:\xampp\htdocs\`

### 3. Install Database
1. Open browser
2. Go to: `http://localhost/TALENT-main/backend/install.php`
3. Fill in the form:
   - **Database Host**: localhost
   - **Database Username**: root
   - **Database Password**: (leave empty)
   - **Database Name**: football_portfolio
4. Click "Install Database"
5. Wait for success message

### 4. Access Your Website
Open browser and go to:
```
http://localhost/TALENT-main/
```

You should see your football portfolio website! 🎉

## 🎯 What Works Now

### ✅ Frontend Features (Accessible via Browser)
- **View Website**: `http://localhost/TALENT-main/`
- **Photo Gallery**: Works with all images
- **Video Highlights**: Plays videos
- **Contact Form**: Sends messages to database
- **CV Download**: Downloads CV from backend
- **Skills Chart**: Interactive radar chart
- **Smooth Navigation**: All sections work
- **Responsive Design**: Works on all devices

### ✅ Backend Features (PHP Powered)
- **Contact Form API**: Receives and stores messages
- **CV Upload System**: Admin can upload CV files
- **CV Download API**: Visitors can download CV
- **Admin Dashboard**: Manage content and view messages
- **Database Integration**: All data stored in MySQL

## 📂 File Structure (XAMPP Compatible)

```
C:\xampp\htdocs\TALENT-main\
│
├── index.php              ✅ Main page (PHP version)
├── index.html             ✅ Also works (redirects to index.php)
├── index.js               ✅ Frontend JavaScript
├── style.css              ✅ Styles
├── .htaccess              ✅ Apache configuration
│
├── backend/               ✅ PHP Backend
│   ├── config.php         ✅ Database config
│   ├── install.php        ✅ Easy installer
│   ├── api/               ✅ API endpoints
│   └── admin/             ✅ Admin panel
│
└── All images & videos    ✅ Media files
```

## 🔄 How It All Works Together

### 1. **When You Visit the Website**
```
Browser → http://localhost/TALENT-main/
    ↓
Apache Server (XAMPP)
    ↓
Serves index.php (or index.html)
    ↓
Loads CSS, JavaScript, Images
    ↓
Website Displays!
```

### 2. **When You Submit Contact Form**
```
User fills form → Click Send
    ↓
JavaScript (index.js)
    ↓
AJAX Request → backend/api/contact.php
    ↓
PHP validates & saves to MySQL
    ↓
Returns success/error message
    ↓
JavaScript shows message to user
```

### 3. **When You Download CV**
```
User clicks "Download CV"
    ↓
JavaScript checks → backend/api/get-cv-info.php
    ↓
If CV exists → backend/api/download-cv.php
    ↓
PHP retrieves file from database
    ↓
Browser downloads file
```

## 🌐 Different Ways to Access

### Option 1: Direct PHP Access (Recommended)
```
http://localhost/TALENT-main/
```
- Uses PHP processing
- Full backend functionality
- Contact form works
- CV download works

### Option 2: Specific File
```
http://localhost/TALENT-main/index.php
```
- Same as Option 1
- Explicitly uses PHP

### Option 3: HTML Version
```
http://localhost/TALENT-main/index.html
```
- Also works!
- Automatically uses PHP backend
- All features functional

## ✨ Key Features Enabled by PHP

### 1. **Dynamic Content**
- Contact messages stored in database
- CV files managed dynamically
- Admin can update content

### 2. **Security**
- Input validation and sanitization
- SQL injection protection
- Secure file uploads
- Session-based admin authentication

### 3. **Data Persistence**
- All messages saved to database
- CV files stored and retrievable
- Admin sessions maintained

## 🔍 Testing Your Setup

### Test 1: Website Loads
1. Go to: `http://localhost/TALENT-main/`
2. ✅ Should see the football portfolio
3. ✅ Images should load
4. ✅ Navigation should work

### Test 2: Contact Form
1. Scroll to contact section
2. Fill in: Name, Email, Message
3. Click "Send Message"
4. ✅ Should see success message
5. ✅ Message saved to database

### Test 3: Admin Panel
1. Go to: `http://localhost/TALENT-main/backend/admin/login.php`
2. Login: username=`admin`, password=`admin123`
3. ✅ Should see dashboard
4. ✅ Should see contact messages

### Test 4: CV Upload
1. In admin dashboard
2. Choose a PDF/DOC/DOCX file
3. Click "Upload CV"
4. ✅ Should see success message
5. ✅ File uploaded

### Test 5: CV Download
1. Go back to main website
2. Click "Download CV" in navigation
3. ✅ CV should download

## 🐛 Troubleshooting

### Problem: "This site can't be reached"
**Solution**:
- Make sure Apache is running in XAMPP (green status)
- Check the URL is correct: `http://localhost/TALENT-main/`
- Try: `http://127.0.0.1/TALENT-main/`

### Problem: "404 Not Found"
**Solution**:
- Verify folder is at: `C:\xampp\htdocs\TALENT-main\`
- Check folder name spelling (case-sensitive)
- Restart Apache in XAMPP

### Problem: Contact form shows error
**Solution**:
- Make sure MySQL is running in XAMPP
- Run the database installer first
- Check browser console (F12) for errors

### Problem: Images/Videos not loading
**Solution**:
- Check files exist in TALENT-main folder
- Verify file names match (case-sensitive)
- Clear browser cache (Ctrl + F5)

### Problem: Admin login fails
**Solution**:
- Username: `admin` (lowercase)
- Password: `admin123` (default)
- Clear browser cookies
- Check `backend/config.php` for credentials

### Problem: CV download doesn't work
**Solution**:
- Upload a CV first in admin panel
- Check `backend/uploads/` folder exists
- Verify file was uploaded successfully

## 📱 Access from Other Devices (Same Network)

Want to test on your phone or another computer?

### 1. Find Your Computer's IP Address
Open Command Prompt and type:
```
ipconfig
```
Look for "IPv4 Address" (e.g., 192.168.1.100)

### 2. Update XAMPP Config
Edit `C:\xampp\apache\conf\extra\httpd-xampp.conf`

Find this section:
```apache
<Directory "C:/xampp/htdocs">
    Require local
</Directory>
```

Change to:
```apache
<Directory "C:/xampp/htdocs">
    Require all granted
</Directory>
```

### 3. Restart Apache

### 4. Access from Other Device
On your phone/tablet, open browser:
```
http://192.168.1.100/TALENT-main/
```
(Replace with your actual IP address)

## 🎓 Understanding the Setup

### Why PHP?
- **Backend Logic**: Handles form submissions, file uploads
- **Database**: Connects to MySQL to store data
- **Security**: Validates and sanitizes user input
- **Dynamic Content**: Serves content from database

### Why XAMPP?
- **Apache**: Web server to serve your website
- **MySQL**: Database to store messages and CV info
- **PHP**: Server-side scripting language
- **All-in-One**: Easy local development environment

### How They Work Together
```
Browser (You)
    ↓
Apache (XAMPP) - Serves web pages
    ↓
PHP - Processes backend logic
    ↓
MySQL (XAMPP) - Stores data
    ↓
Back to Browser - Shows results
```

## 📊 Performance Tips

### 1. **Optimize Images**
- Compress large JPG files
- Use appropriate image sizes
- Enable lazy loading (already implemented)

### 2. **Cache Static Files**
- CSS and JS files are cached by browser
- Images cached after first load

### 3. **Database Optimization**
- Regular backups
- Clean old messages periodically
- Index important columns

## 🔐 Security Checklist

Before going live (production):

- [ ] Change admin password in `config.php`
- [ ] Update database credentials
- [ ] Delete `install.php` file
- [ ] Enable HTTPS
- [ ] Set proper file permissions
- [ ] Disable PHP error display
- [ ] Enable error logging
- [ ] Regular backups

## 📞 Quick Reference

### Important Files
- **Main Page**: `index.php` or `index.html`
- **Config**: `backend/config.php`
- **Database**: `backend/database.sql`
- **Apache Config**: `.htaccess`

### Important URLs
- **Website**: `http://localhost/TALENT-main/`
- **Admin**: `http://localhost/TALENT-main/backend/admin/login.php`
- **Install**: `http://localhost/TALENT-main/backend/install.php`
- **phpMyAdmin**: `http://localhost/phpmyadmin`

### Default Credentials
- **Admin User**: admin
- **Admin Pass**: admin123
- **DB User**: root
- **DB Pass**: (empty)

## 🎉 Success!

Your website is now fully accessible through XAMPP with PHP backend!

**You can now:**
- ✅ View the website at `http://localhost/TALENT-main/`
- ✅ Submit contact forms (data saved to database)
- ✅ Upload CV files through admin panel
- ✅ Download CV from the website
- ✅ Manage content through admin dashboard
- ✅ Access from any browser on your computer
- ✅ Test all features locally before going live

---

**Need Help?**
- Check `SETUP_INSTRUCTIONS.md` for detailed setup
- Check `PROJECT_OVERVIEW.md` for technical details
- Use API tester at `backend/api/test-api.html`

**Contact**: chrispineraduk25@icloud.com

© 2025 Raduk Crispine Onyango. All rights reserved.
