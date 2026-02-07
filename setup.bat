@echo off
echo ========================================
echo SETUP SISTEM POLIKLINIK
echo ========================================
echo.

echo [1/5] Checking Composer...
composer --version
if %errorlevel% neq 0 (
    echo ERROR: Composer not found!
    echo Please install Composer first: https://getcomposer.org/
    pause
    exit /b 1
)
echo.

echo [2/5] Installing dependencies...
composer install
echo.

echo [3/5] Checking .env file...
if not exist .env (
    echo Creating .env from env.example...
    copy env.example .env
    echo.
    echo IMPORTANT: Please edit .env file and set your database credentials!
    echo Press any key to open .env file...
    pause
    notepad .env
)
echo.

echo [4/5] Running migrations...
php spark migrate
if %errorlevel% neq 0 (
    echo.
    echo ERROR: Migration failed!
    echo Please check:
    echo 1. Database 'dev_paperless_hospital' exists
    echo 2. .env file configured correctly
    echo 3. MySQL service is running
    pause
    exit /b 1
)
echo.

echo [5/5] Seeding sample data...
php spark db:seed PoliklinikSeeder
if %errorlevel% neq 0 (
    echo.
    echo ERROR: Seeding failed!
    pause
    exit /b 1
)
echo.

echo ========================================
echo SETUP COMPLETED SUCCESSFULLY!
echo ========================================
echo.
echo To start the server, run:
echo php spark serve
echo.
echo Then open browser:
echo http://localhost:8080
echo.
pause
