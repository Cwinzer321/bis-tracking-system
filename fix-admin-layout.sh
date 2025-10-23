#!/bin/bash

# Script to fix admin layout - make it more compact
echo "🔧 Fixing admin layout to be more compact..."

# List of admin view files to fix
FILES=(
    "Bis-BE-Admin/resources/views/admin/violations.blade.php"
    "Bis-BE-Admin/resources/views/admin/reports.blade.php"
    "Bis-BE-Admin/resources/views/admin/driver-monitoring.blade.php"
)

for file in "${FILES[@]}"; do
    if [ -f "$file" ]; then
        echo "📝 Fixing $file..."
        
        # Replace h-screen with min-h-screen
        sed -i 's/flex h-screen/flex min-h-screen/g' "$file"
        
        # Replace overflow-hidden with normal flex
        sed -i 's/flex-1 flex flex-col overflow-hidden/flex-1 flex flex-col/g' "$file"
        
        # Replace py-4 with py-3 in headers
        sed -i 's/px-6 py-4/px-6 py-3/g' "$file"
        
        # Replace text-2xl with text-xl in headers
        sed -i 's/text-2xl font-bold/text-xl font-bold/g' "$file"
        
        # Replace text-gray-600 with text-sm text-gray-600 in descriptions
        sed -i 's/<p class="text-gray-600">/<p class="text-sm text-gray-600">/g' "$file"
        
        # Replace overflow-y-auto p-6 with p-4 in main content
        sed -i 's/flex-1 overflow-y-auto p-6/flex-1 p-4/g' "$file"
        
        # Replace gap-8 with gap-6 in grids
        sed -i 's/gap-8/gap-6/g' "$file"
        
        # Replace mb-8 with mb-6 in margins
        sed -i 's/mb-8/mb-6/g' "$file"
        
        echo "✅ Fixed $file"
    else
        echo "❌ File not found: $file"
    fi
done

echo "🎉 Admin layout fixed! All pages are now more compact."
