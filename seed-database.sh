#!/bin/bash

echo "🌱 Seeding BIS Tracking Database..."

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

# Check if we're in the right directory
if [ ! -d "Bis-BE-Admin" ]; then
    print_error "Please run this script from the Bis directory"
    exit 1
fi

cd Bis-BE-Admin

# Check if .env exists
if [ ! -f ".env" ]; then
    print_error ".env file not found! Please run setup-database.sh first"
    exit 1
fi

# Run seeders
print_status "Seeding database with sample data..."
php artisan db:seed --force

print_success "Database seeded successfully!"
print_status "📋 Sample Data Created:"
print_status "   👤 Admin: admin / admin123"
print_status "   👤 Sopir: budi_santoso / sopir123"
print_status "   👤 Sopir: siti_rahayu / sopir123"
print_status "   👤 Sopir: ahmad_wijaya / sopir123"
print_status "   👤 Sopir: rina_sari / sopir123"
print_status "   👤 Sopir: joko_susilo / sopir123"
print_status "   🚌 5 Bus data created"
print_status "   📊 Database ready for use!"

echo ""
print_status "You can now run the system with: ./run-system.sh"
