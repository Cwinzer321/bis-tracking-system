#!/bin/bash

echo "🛑 Stopping BIS System..."

# Kill Laravel processes
echo "Stopping Backend (Laravel)..."
pkill -f "php artisan serve" 2>/dev/null || echo "Backend already stopped"

# Kill React processes
echo "Stopping Frontend (React)..."
pkill -f "react-scripts start" 2>/dev/null || echo "Frontend already stopped"

# Kill any node processes related to our app
pkill -f "npm start" 2>/dev/null || echo "npm processes already stopped"

echo "✅ BIS System stopped successfully!"
echo ""
echo "To start again, run: ./start-system.sh"
