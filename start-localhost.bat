@echo off
title Gyanman Interiors - Localhost Server
color 0B

echo.
echo  ============================================
echo    GYANMAN INTERIORS - Laravel Localhost
echo  ============================================
echo.

cd /d "%~dp0"

:: Check PHP
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo  [ERROR] PHP not found. Please install PHP 8.2+ and add it to PATH.
    echo.
    pause
    exit /b 1
)

:: Check .env exists
if not exist .env (
    echo  [SETUP] Creating .env from .env.example ...
    copy .env.example .env >nul
    php artisan key:generate
    echo.
    echo  [NOTE] For quick local testing, edit .env and set DB_CONNECTION=sqlite
    echo         then run:  php artisan migrate --seed
    echo.
)

:: Ensure sqlite database exists (for default local setup)
if not exist database\database.sqlite (
    type nul > database\database.sqlite
)

set PORT=8000

echo  Starting Laravel on http://localhost:%PORT%
echo  Admin panel:  http://localhost:%PORT%/login
echo  Default login: admin@gyanmaninteriors.com / Admin@12345
echo.
echo  Press Ctrl+C to stop the server.
echo.

:: Open browser after a short delay
start "" cmd /c "timeout /t 2 /nobreak >nul & start chrome http://localhost:%PORT% 2>nul || start msedge http://localhost:%PORT% 2>nul || start http://localhost:%PORT%"

:: Start PHP built-in server with Laravel router (works with ZTS PHP builds)
php -S 127.0.0.1:%PORT% -t public public/router.php

pause
