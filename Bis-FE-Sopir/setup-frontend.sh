#!/bin/bash

echo "🚀 Setting up BIS Frontend..."

# Check if .env exists, if not create it
if [ ! -f .env ]; then
    echo "📝 Creating .env file..."
    cat > .env << EOF
REACT_APP_API_URL=http://localhost:8000/api
REACT_APP_APP_NAME=BIS Admin Dashboard
REACT_APP_VERSION=1.0.0
REACT_APP_MAPS_PROVIDER=openstreetmap
REACT_APP_MAPS_CENTER_LAT=-6.2088
REACT_APP_MAPS_CENTER_LNG=106.8456
REACT_APP_MAPS_DEFAULT_ZOOM=13
EOF
    echo "✅ .env file created"
fi

# Install dependencies
echo "📦 Installing dependencies..."
npm install

# Build the project
echo "🔨 Building project..."
npm run build

echo "✅ Frontend setup completed successfully!"
echo ""
echo "🚀 Next steps:"
echo "1. Run: npm start (for development)"
echo "2. Or run: npm run build && serve -s build (for production)"
echo ""
echo "🔗 Frontend will be available at:"
echo "- Development: http://localhost:3000"
echo "- Production: http://localhost:5000 (if using serve)"
echo ""
echo "📋 Features available:"
echo "- Real-time GPS tracking with OpenStreetMap"
echo "- WhatsApp integration status"
echo "- ChatBot management"
echo "- Driver management"
echo "- Violation monitoring"
echo "- Statistics dashboard"
