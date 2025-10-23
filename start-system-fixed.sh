#!/bin/bash

echo "🚌 Starting BIS Tracking System (Fixed Permissions)..."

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
if [ ! -d "Bis-BE-Admin" ] || [ ! -d "Bis-FE-Sopir" ]; then
    print_error "Please run this script from the Bis directory"
    exit 1
fi

# Fix permissions first
print_status "Fixing permissions..."
cd Bis-BE-Admin
mkdir -p storage/framework/sessions
chmod -R 777 storage
chmod -R 777 bootstrap/cache

# Check if .env exists
if [ ! -f ".env" ]; then
    print_warning ".env file not found, copying from env.example"
    cp env.example .env
fi

# Install dependencies if vendor doesn't exist
if [ ! -d "vendor" ]; then
    print_status "Installing backend dependencies..."
    composer install
fi

# Install PHP dependencies if vendor doesn't exist
if [ ! -d "vendor" ]; then
    print_status "Installing PHP dependencies..."
    composer install
fi

# Generate application key if not set
if ! grep -q "APP_KEY=" .env || grep -q "APP_KEY=$" .env; then
    print_status "Generating application key..."
    php artisan key:generate
fi

# Clear cache
print_status "Clearing cache..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Run migrations
print_status "Running database migrations..."
php artisan migrate --force

# Seed database if empty
if ! php artisan tinker --execute="echo App\Models\User::count();" | grep -q "[1-9]"; then
    print_status "Seeding database..."
    php artisan db:seed --force
fi

# Start Laravel server in background
print_status "Starting Laravel server on port 8000..."
php artisan serve --host=0.0.0.0 --port=8000 &
BACKEND_PID=$!

# Wait a moment for backend to start
sleep 3

# Start Frontend (React)
print_status "Starting Frontend Server..."
cd ../Bis-FE-Sopir

# Install dependencies if node_modules doesn't exist
if [ ! -d "node_modules" ]; then
    print_status "Installing frontend dependencies..."
    npm install
fi

# Start React development server
print_status "Starting React development server on port 3000..."
npm start &
FRONTEND_PID=$!

# Wait a moment for frontend to start
sleep 5

# Check if servers are running
if ps -p $BACKEND_PID > /dev/null; then
    print_success "Backend server is running on http://localhost:8000"
else
    print_error "Failed to start backend server"
fi

if ps -p $FRONTEND_PID > /dev/null; then
    print_success "Frontend server is running on http://localhost:3000"
else
    print_error "Failed to start frontend server"
fi

print_success "BIS Tracking System is now running!"
print_status "Access the application at: http://localhost:3000"
print_status "Admin login at: http://localhost:8000/login"
print_status "API endpoints available at: http://localhost:8000/api"

echo ""
echo "📋 System Features:"
echo "   ✅ Fixed Permissions"
echo "   ✅ No Login Required for Frontend"
echo "   ✅ Admin Login at /login"
echo "   ✅ GPS Tracking Simulation"
echo "   ✅ Real-time Location Updates"
echo "   ✅ Violation Detection"
echo "   ✅ WhatsApp Integration Ready"
echo ""

# Create a function to stop servers
stop_servers() {
    print_status "Stopping servers..."
    kill $BACKEND_PID 2>/dev/null
    kill $FRONTEND_PID 2>/dev/null
    print_success "Servers stopped"
    exit 0
}

# Set up signal handlers
trap stop_servers SIGINT SIGTERM

# Keep script running
print_status "Press Ctrl+C to stop the servers"
wait
