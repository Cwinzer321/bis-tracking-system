#!/bin/bash

# Script to fix logout buttons - add icons and improve styling
echo "🔧 Fixing logout buttons in all admin pages..."

# List of admin view files to fix
FILES=(
    "Bis-BE-Admin/resources/views/admin/map.blade.php"
    "Bis-BE-Admin/resources/views/admin/vehicles.blade.php"
    "Bis-BE-Admin/resources/views/admin/violations.blade.php"
    "Bis-BE-Admin/resources/views/admin/reports.blade.php"
    "Bis-BE-Admin/resources/views/admin/driver-monitoring.blade.php"
)

for file in "${FILES[@]}"; do
    if [ -f "$file" ]; then
        echo "📝 Fixing logout button in $file..."
        
        # Add logout icon before the text
        sed -i 's/                    Logout/                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">\n                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"><\/path>\n                    <\/svg>\n                    Logout/g' "$file"
        
        echo "✅ Fixed logout button in $file"
    else
        echo "❌ File not found: $file"
    fi
done

echo "🎉 Logout buttons fixed! All buttons now have proper styling and icons."
