#!/bin/bash

echo "🚀 Setting up BIS Database..."

# Check if .env exists, if not create it
if [ ! -f .env ]; then
    echo "📝 Creating .env file from example..."
    cp .env.example .env
    echo "⚠️  Please edit .env file with your database credentials before continuing."
    echo "   Update: DB_DATABASE, DB_USERNAME, DB_PASSWORD"
    echo ""
    read -p "Press Enter after updating .env file..."
fi

# Install dependencies
echo "📦 Installing dependencies..."
composer install --no-dev --optimize-autoloader

# Generate application key
echo "🔑 Generating application key..."
php artisan key:generate

# Run migrations
echo "🗄️ Running migrations..."
php artisan migrate --force

# Run seeders
echo "🌱 Running seeders..."
php artisan db:seed --force

# Create storage links
echo "🔗 Creating storage links..."
php artisan storage:link

# Create necessary directories
echo "📁 Creating necessary directories..."
mkdir -p storage/whatsapp-sessions
mkdir -p storage/whatsapp-qr
chmod -R 775 storage/

# Clear caches
echo "🧹 Clearing caches..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Database setup completed successfully!"
echo ""
echo "📋 Configuration files created:"
echo "- config/whatsapp.php - WhatsApp settings"
echo "- config/gps.php - GPS tracking settings"
echo "- config/chatbot.php - ChatBot settings"
echo ""
echo "🚀 Next steps:"
echo "1. Run: php artisan serve"
echo "2. Access the API at: http://localhost:8000/api"
echo "3. Test WhatsApp integration (update API credentials in .env)"
echo ""
echo "🔗 API Endpoints:"
echo "- GET /api/bus - List all buses"
echo "- GET /api/sopir - List all drivers"
echo "- GET /api/tracking/active-buses - Get active buses"
echo "- GET /api/violations - List violations"
echo "- POST /api/whatsapp/send-message - Send WhatsApp message"
echo "- GET /api/statistics/dashboard - Get dashboard statistics"
echo ""
echo "🤖 WhatsApp Bot Commands:"
echo "- MENU - Show main menu"
echo "- STATUS - Check bus status"
echo "- TRACK - Track bus location"
echo "- PELANGGARAN - View violations"
echo "- ALASAN - List stop reasons"
