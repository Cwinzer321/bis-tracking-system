#!/bin/bash

# Script to improve UX across all admin pages
echo "🚀 Improving UX across all admin pages..."

# List of admin view files to improve
FILES=(
    "Bis-BE-Admin/resources/views/admin/map.blade.php"
    "Bis-BE-Admin/resources/views/admin/vehicles.blade.php"
    "Bis-BE-Admin/resources/views/admin/violations.blade.php"
    "Bis-BE-Admin/resources/views/admin/reports.blade.php"
    "Bis-BE-Admin/resources/views/admin/driver-monitoring.blade.php"
)

for file in "${FILES[@]}"; do
    if [ -f "$file" ]; then
        echo "📝 Improving UX in $file..."
        
        # Add mobile sidebar toggle
        sed -i 's/class="bg-white shadow-lg sidebar-transition w-64"/class="bg-white shadow-lg sidebar-transition w-64 fixed lg:relative -translate-x-full lg:translate-x-0 z-30 h-full"/g' "$file"
        
        # Add mobile toggle button to header
        sed -i 's/<div class="flex items-center justify-between">/<div class="flex items-center justify-between">\n                        <div class="flex items-center">\n                            <button id="sidebar-toggle" class="lg:hidden mr-4 p-2 rounded-lg hover:bg-gray-100">\n                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">\n                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"><\/path>\n                                <\/svg>\n                            <\/button>\n                            <div>/g' "$file"
        
        # Close the div properly
        sed -i 's/                        <\/div>/                        <\/div>\n                        <\/div>/g' "$file"
        
        echo "✅ Improved UX in $file"
    else
        echo "❌ File not found: $file"
    fi
done

echo "🎉 UX improvements applied to all admin pages!"
