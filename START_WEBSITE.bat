@echo off
echo ================================================
echo   FOOTBALL PORTFOLIO - Quick Start
echo ================================================
echo.
echo Starting your website...
echo.

REM Check if XAMPP is installed
if exist "C:\xampp\xampp-control.exe" (
    echo [OK] XAMPP found!
    echo.
    
    REM Start XAMPP Control Panel
    echo Opening XAMPP Control Panel...
    start "" "C:\xampp\xampp-control.exe"
    
    REM Wait a moment
    timeout /t 3 /nobreak > nul
    
    echo.
    echo ================================================
    echo   NEXT STEPS:
    echo ================================================
    echo.
    echo 1. In XAMPP Control Panel:
    echo    - Click START next to Apache
    echo    - Click START next to MySQL
    echo.
    echo 2. Then your website will open automatically!
    echo.
    echo ================================================
    
    REM Wait for services to start
    timeout /t 5 /nobreak > nul
    
    REM Open website in default browser
    echo Opening website...
    start "" "http://localhost/TALENT-main/"
    
    echo.
    echo ================================================
    echo   WEBSITE URLS:
    echo ================================================
    echo.
    echo Main Website:
    echo   http://localhost/TALENT-main/
    echo.
    echo Admin Panel:
    echo   http://localhost/TALENT-main/backend/admin/login.php
    echo.
    echo Database Setup:
    echo   http://localhost/TALENT-main/backend/install.php
    echo.
    echo ================================================
    echo.
    echo Press any key to exit...
    pause > nul
    
) else (
    echo [ERROR] XAMPP not found!
    echo.
    echo Please install XAMPP first:
    echo https://www.apachefriends.org/
    echo.
    echo After installing XAMPP:
    echo 1. Copy this TALENT-main folder to C:\xampp\htdocs\
    echo 2. Run this script again
    echo.
    echo Press any key to exit...
    pause > nul
)
