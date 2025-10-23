#!/bin/bash

echo "📊 Importing database from bis_tracking_db.sql..."

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if SQL file exists
if [ ! -f "bis_tracking_db.sql" ]; then
    print_error "bis_tracking_db.sql file not found!"
    exit 1
fi

# Database configuration
DB_NAME="bis_tracking_db"
DB_USER="root"
DB_PASS=""

print_status "Creating database if not exists..."
mysql -u $DB_USER -p$DB_PASS -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

print_status "Importing database from SQL file..."
mysql -u $DB_USER -p$DB_PASS $DB_NAME < bis_tracking_db.sql

if [ $? -eq 0 ]; then
    print_success "Database imported successfully!"
    print_status "Database: $DB_NAME"
    print_status "Tables imported:"
    mysql -u $DB_USER -p$DB_PASS -e "USE $DB_NAME; SHOW TABLES;" | grep -v "Tables_in"
else
    print_error "Failed to import database!"
    exit 1
fi

print_status "Updating Laravel .env file..."
cd Bis-BE-Admin

# Update .env file with correct database name
if [ -f ".env" ]; then
    sed -i "s/DB_DATABASE=.*/DB_DATABASE=$DB_NAME/" .env
    print_success ".env file updated with database name: $DB_NAME"
else
    print_warning ".env file not found, please create it manually"
fi

print_status "Running Laravel migrations to ensure schema is up to date..."
php artisan migrate --force

print_success "Database setup completed!"
print_status "You can now run the system with: ./run-system.sh"
