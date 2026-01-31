@echo off
echo ================================================
echo   FOOTBALL PORTFOLIO - Admin Panel
echo ================================================
echo.
echo Opening Admin Panel...
echo.

REM Open admin login page
start "" "http://localhost/TALENT-main/backend/admin/login.php"

echo.
echo ================================================
echo   DEFAULT LOGIN CREDENTIALS:
echo ================================================
echo.
echo Username: admin
echo Password: admin123
echo.
echo IMPORTANT: Change these after first login!
echo.
echo ================================================
echo.
echo Press any key to exit...
pause > nul
