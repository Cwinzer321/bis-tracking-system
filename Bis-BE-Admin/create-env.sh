#!/bin/bash

echo "🔧 Creating .env file..."

# Copy from example
cp .env.example .env

echo "✅ .env file created successfully!"
echo ""
echo "📋 Next steps:"
echo "1. Edit .env file with your database credentials"
echo "2. Run: php artisan key:generate"
echo "3. Run: ./setup-database.sh"
echo ""
echo "🔑 Don't forget to:"
echo "- Update DB_DATABASE, DB_USERNAME, DB_PASSWORD"
echo "- Set your WhatsApp API credentials"
echo "- Configure GPS settings if needed"
