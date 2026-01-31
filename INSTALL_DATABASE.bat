@echo off
echo ================================================
echo   FOOTBALL PORTFOLIO - Database Installer
echo ================================================
echo.
echo Opening Database Installation Wizard...
echo.

REM Open installation page
start "" "http://localhost/TALENT-main/backend/install.php"

echo.
echo ================================================
echo   DEFAULT DATABASE SETTINGS:
echo ================================================
echo.
echo Database Host: localhost
echo Database User: root
echo Database Pass: (leave empty)
echo Database Name: football_portfolio
echo.
echo ================================================
echo.
echo Follow the on-screen instructions to complete
echo the database setup.
echo.
echo Press any key to exit...
pause > nul
