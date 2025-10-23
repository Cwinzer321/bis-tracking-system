<?php

// Simple debug script to test login
require_once 'Bis-BE-Admin/vendor/autoload.php';

use Illuminate\Support\Facades\Hash;
use App\Models\User;

// Bootstrap Laravel
$app = require_once 'Bis-BE-Admin/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🔐 Debug Login System\n";
echo "====================\n\n";

// Check if admin user exists
$admin = User::where('username', 'admin')->first();

if ($admin) {
    echo "✅ Admin user found:\n";
    echo "   Name: " . $admin->name . "\n";
    echo "   Username: " . $admin->username . "\n";
    echo "   Role: " . $admin->role . "\n";
    echo "   Status: " . $admin->status . "\n";
    echo "   Password hash: " . substr($admin->password, 0, 20) . "...\n\n";
    
    // Test password verification
    $testPassword = 'admin123';
    $isValid = Hash::check($testPassword, $admin->password);
    echo "🔑 Password verification:\n";
    echo "   Test password: " . $testPassword . "\n";
    echo "   Is valid: " . ($isValid ? 'YES' : 'NO') . "\n\n";
    
    // Test authentication
    echo "🔍 Authentication test:\n";
    if (Auth::attempt(['username' => 'admin', 'password' => 'admin123'])) {
        echo "   ✅ Login successful\n";
        echo "   User ID: " . Auth::id() . "\n";
        echo "   User role: " . Auth::user()->role . "\n";
    } else {
        echo "   ❌ Login failed\n";
    }
    
} else {
    echo "❌ Admin user NOT found!\n";
    echo "Please run: ./seed-database.sh\n";
}

echo "\n📋 Next steps:\n";
echo "1. Check if database is seeded\n";
echo "2. Check if .env is configured correctly\n";
echo "3. Check if session is working\n";
echo "4. Try login at: http://localhost:8000/login\n";
