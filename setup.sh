#!/bin/bash

echo "========================================"
echo "  SETUP SISTEM POLIKLINIK"
echo "========================================"
echo

echo "[1/5] Checking Composer..."
if ! command -v composer &> /dev/null
then
    echo "ERROR: Composer not found!"
    echo "Please install Composer first: https://getcomposer.org/"
    exit 1
fi
composer --version
echo

echo "[2/5] Installing dependencies..."
composer install
echo

echo "[3/5] Checking .env file..."
if [ ! -f .env ]; then
    echo "Creating .env from env.example..."
    cp env.example .env
    echo
    echo "IMPORTANT: Please edit .env file and set your database credentials!"
    echo "Press Enter to continue..."
    read
    nano .env
fi
echo

echo "[4/5] Running migrations..."
php spark migrate
if [ $? -ne 0 ]; then
    echo
    echo "ERROR: Migration failed!"
    echo "Please check:"
    echo "1. Database 'dev_paperless_hospital' exists"
    echo "2. .env file configured correctly"
    echo "3. MySQL service is running"
    exit 1
fi
echo

echo "[5/5] Seeding sample data..."
php spark db:seed PoliklinikSeeder
if [ $? -ne 0 ]; then
    echo
    echo "ERROR: Seeding failed!"
    exit 1
fi
echo

echo "========================================"
echo "  SETUP COMPLETED SUCCESSFULLY!"
echo "========================================"
echo
echo "To start the server, run:"
echo "php spark serve"
echo
echo "Then open browser:"
echo "http://localhost:8080"
echo
