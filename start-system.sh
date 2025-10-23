#!/bin/bash

echo "🚀 Starting BIS System..."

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
    print_error "Please run this script from the Bis project root directory"
    exit 1
fi

print_status "Starting BIS System components..."

# Start Backend (Laravel)
print_status "Starting Backend (Laravel)..."
cd Bis-BE-Admin

# Check if .env exists
if [ ! -f .env ]; then
    print_warning ".env file not found. Creating from example..."
    cp .env.example .env
    print_warning "Please update .env file with your database credentials before continuing"
    print_warning "Update: DB_DATABASE, DB_USERNAME, DB_PASSWORD"
    read -p "Press Enter after updating .env file..."
fi

# Install dependencies if needed
if [ ! -d "vendor" ]; then
    print_status "Installing backend dependencies..."
    composer install --no-dev --optimize-autoloader
fi

# Generate key if needed
print_status "Generating application key..."
php artisan key:generate

# Run migrations
print_status "Running database migrations..."
php artisan migrate --force

# Run seeders
print_status "Running database seeders..."
php artisan db:seed --force

# Start Laravel server in background
print_status "Starting Laravel server on port 8000..."
php artisan serve --host=0.0.0.0 --port=8000 &
BACKEND_PID=$!

# Wait a moment for backend to start
sleep 3

# Check if backend is running
if curl -s http://localhost:8000/api > /dev/null; then
    print_success "Backend is running on http://localhost:8000"
else
    print_warning "Backend might not be ready yet. Please check manually."
fi

# Go back to project root
cd ..

# Start Frontend (React)
print_status "Starting Frontend (React)..."
cd Bis-FE-Sopir

# Check if node_modules exists
if [ ! -d "node_modules" ]; then
    print_status "Installing frontend dependencies..."
    npm install
fi

# Check if .env exists
if [ ! -f .env ]; then
    print_status "Creating frontend .env file..."
    cat > .env << EOF
REACT_APP_API_URL=http://localhost:8000/api
REACT_APP_APP_NAME=BIS Admin Dashboard
REACT_APP_VERSION=1.0.0
REACT_APP_MAPS_PROVIDER=openstreetmap
REACT_APP_MAPS_CENTER_LAT=-6.2088
REACT_APP_MAPS_CENTER_LNG=106.8456
REACT_APP_MAPS_DEFAULT_ZOOM=13
EOF
fi

# Start React development server
print_status "Starting React development server on port 3001..."
PORT=3001 npm start &
FRONTEND_PID=$!

# Wait a moment for frontend to start
sleep 5

print_success "BIS System started successfully!"
echo ""
echo "🌐 Access URLs:"
echo "   Frontend: http://localhost:3001"
echo "   Backend API: http://localhost:8000/api"
echo "   Backend Admin: http://localhost:8000"
echo ""
echo "📱 WhatsApp Integration:"
echo "   1. Check terminal for QR code"
echo "   2. Scan with WhatsApp mobile"
echo "   3. Wait for 'Connected' status"
echo ""
echo "🗺️ Maps:"
echo "   - Using OpenStreetMap (free)"
echo "   - Real-time GPS tracking"
echo "   - Restricted zones display"
echo ""
echo "📊 Features Available:"
echo "   - Real-time vehicle tracking"
echo "   - WhatsApp notifications"
echo "   - ChatBot management"
echo "   - Driver management"
echo "   - Violation monitoring"
echo "   - Statistics dashboard"
echo ""
echo "🛑 To stop the system:"
echo "   Press Ctrl+C or run: ./stop-system.sh"
echo ""

# Function to handle cleanup on exit
cleanup() {
    print_status "Stopping BIS System..."
    
    if [ ! -z "$BACKEND_PID" ]; then
        kill $BACKEND_PID 2>/dev/null
        print_status "Backend stopped"
    fi
    
    if [ ! -z "$FRONTEND_PID" ]; then
        kill $FRONTEND_PID 2>/dev/null
        print_status "Frontend stopped"
    fi
    
    print_success "BIS System stopped"
    exit 0
}

# Set trap to cleanup on exit
trap cleanup SIGINT SIGTERM

# Keep script running
print_status "System is running... Press Ctrl+C to stop"
wait
