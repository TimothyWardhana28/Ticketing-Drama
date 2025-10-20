@echo off
echo ========================================
echo TicketEase Setup Script
echo ========================================
echo.

echo [1/4] Installing Backend Dependencies...
cd backend
call npm install
if %errorlevel% neq 0 (
    echo Error: Failed to install backend dependencies
    pause
    exit /b 1
)

echo.
echo [2/4] Creating Database...
echo Please enter your MySQL root password:
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS ticketease;"
if %errorlevel% neq 0 (
    echo Error: Failed to create database
    pause
    exit /b 1
)

echo.
echo [3/4] Importing Database Schema...
mysql -u root -p ticketease < database/schema.sql
if %errorlevel% neq 0 (
    echo Error: Failed to import database schema
    pause
    exit /b 1
)

echo.
echo [4/4] Starting Backend Server...
echo Starting Node.js server on port 3000...
start "TicketEase Backend" cmd /k "cd backend && npm start"

echo.
echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo Backend API: http://localhost:3000
echo Frontend: Start your PHP server
echo Admin Panel: http://localhost/admin/
echo.
echo Default Admin Credentials:
echo Username: admin
echo Password: admin123
echo.
echo Press any key to exit...
pause > nul
