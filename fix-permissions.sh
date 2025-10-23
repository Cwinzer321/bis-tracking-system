#!/bin/bash

echo "🔧 Fixing Laravel Permissions..."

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

print_status "Creating necessary directories..."

# Create storage directories
mkdir -p storage/framework/sessions
mkdir -p storage/framework/cache
mkdir -p storage/framework/views
mkdir -p storage/logs
mkdir -p bootstrap/cache

print_status "Setting permissions..."

# Set permissions
chmod -R 777 storage
chmod -R 777 bootstrap/cache

print_status "Clearing cache..."

# Clear Laravel cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

print_status "Creating .gitignore for storage..."

# Create .gitignore for storage
cat > storage/.gitignore << 'EOF'
*
!.gitignore
EOF

print_status "Testing session directory..."

# Test if we can write to sessions directory
if touch storage/framework/sessions/test.txt 2>/dev/null; then
    print_success "Session directory is writable"
    rm storage/framework/sessions/test.txt
else
    print_error "Session directory is not writable"
    print_status "Trying alternative approach..."
    
    # Try with sudo if available
    if command -v sudo &> /dev/null; then
        sudo chmod -R 777 storage
        sudo chmod -R 777 bootstrap/cache
        print_status "Permissions set with sudo"
    else
        print_warning "Sudo not available, please run manually:"
        print_warning "sudo chmod -R 777 storage bootstrap/cache"
    fi
fi

print_success "Permission fix completed!"
print_status "You can now try logging in again"
