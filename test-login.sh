#!/bin/bash

echo "🔐 Testing Admin Login..."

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
    print_error ".env file not found!"
    exit 1
fi

# Test database connection
print_status "Testing database connection..."
php artisan tinker --execute="echo 'Database connected: ' . (DB::connection()->getPdo() ? 'YES' : 'NO');"

# Check if admin user exists
print_status "Checking admin user..."
php artisan tinker --execute="
\$admin = App\Models\User::where('username', 'admin')->first();
if (\$admin) {
    echo 'Admin user found: ' . \$admin->name . ' (' . \$admin->username . ')';
    echo PHP_EOL . 'Role: ' . \$admin->role;
    echo PHP_EOL . 'Status: ' . \$admin->status;
} else {
    echo 'Admin user NOT found!';
}
"

# Test login endpoint
print_status "Testing login endpoint..."
curl -X POST http://localhost:8000/login \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -H "X-CSRF-TOKEN: test" \
  -d "username=admin&password=admin123" \
  -v

print_status "Test completed!"
print_status "If login is working, you should see a redirect to /admin"
print_status "If not, check the error messages above"
