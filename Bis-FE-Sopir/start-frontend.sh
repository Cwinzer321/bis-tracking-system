#!/bin/bash

echo "🚀 Starting BIS Frontend..."

# Colors for output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

# Check if we're in the right directory
if [ ! -f "package.json" ]; then
    echo "❌ Please run this script from the Bis-FE-Admin directory"
    exit 1
fi

# Check if node_modules exists
if [ ! -d "node_modules" ]; then
    print_status "Installing dependencies..."
    npm install
fi

# Check if .env exists
if [ ! -f .env ]; then
    print_status "Creating .env file..."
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

# Kill any existing process on port 3001
print_status "Checking port 3001..."
if lsof -Pi :3001 -sTCP:LISTEN -t >/dev/null ; then
    print_status "Port 3001 is in use. Killing existing process..."
    kill -9 $(lsof -Pi :3001 -sTCP:LISTEN -t)
fi

# Start React development server
print_status "Starting React development server on port 3001..."
PORT=3001 npm start
