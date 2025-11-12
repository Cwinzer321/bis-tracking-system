<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class UpdateAdminCredentials extends Command
{
    protected $signature = 'admin:update-credentials {--force : Force update without confirmation}';
    protected $description = 'Update admin credentials to match new validation rules (username must have uppercase, password must meet criteria)';

    public function handle()
    {
        $this->info('🔄 Updating admin credentials...');
        $this->newLine();

        // Get all admin users
        $admins = User::where('role', 'admin')->get();

        if ($admins->isEmpty()) {
            $this->warn('No admin users found in database.');
            return 0;
        }

        $updatedCount = 0;

        foreach ($admins as $admin) {
            $this->info("Processing admin: {$admin->username} (ID: {$admin->id})");
            
            $needsUpdate = false;
            $updates = [];

            // Check username - must have at least one uppercase letter
            if (!preg_match('/[A-Z]/', $admin->username)) {
                // Convert first letter to uppercase or add uppercase prefix
                $newUsername = ucfirst($admin->username);
                
                // Check if new username already exists
                $exists = User::where('username', $newUsername)
                    ->where('id', '!=', $admin->id)
                    ->exists();
                
                if ($exists) {
                    // If exists, try adding 'Admin' prefix
                    $newUsername = 'Admin' . ucfirst($admin->username);
                    
                    // Check again
                    $exists = User::where('username', $newUsername)
                        ->where('id', '!=', $admin->id)
                        ->exists();
                    
                    if ($exists) {
                        $this->warn("  ⚠️  Cannot update username '{$admin->username}' - alternative username already exists. Skipping username update.");
                    } else {
                        $updates['username'] = $newUsername;
                        $needsUpdate = true;
                        $this->line("  ✓ Username will be updated: {$admin->username} → {$newUsername}");
                    }
                } else {
                    $updates['username'] = $newUsername;
                    $needsUpdate = true;
                    $this->line("  ✓ Username will be updated: {$admin->username} → {$newUsername}");
                }
            } else {
                $this->line("  ✓ Username already valid: {$admin->username}");
            }

            // Check password - update to secure default that meets all criteria
            // Default password: Admin123! (meets all criteria: 8+ chars, uppercase, lowercase, number, special char)
            $defaultPassword = 'Admin123!';
            
            // Always update password to ensure it meets criteria
            // (We can't verify existing hashed password, so we update it)
            $updates['password'] = Hash::make($defaultPassword);
            $needsUpdate = true;
            $this->line("  ✓ Password will be updated to: Admin123!");

            // Update if needed
            if ($needsUpdate) {
                $admin->update($updates);
                $updatedCount++;
                $this->info("  ✅ Admin '{$admin->username}' updated successfully!");
                
                if (isset($updates['username'])) {
                    $this->line("     New username: {$updates['username']}");
                }
                if (isset($updates['password'])) {
                    $this->line("     Password: Updated (default: Admin123!)");
                }
            } else {
                $this->line("  ℹ️  No updates needed for '{$admin->username}'");
            }
            
            $this->newLine();
        }

        $this->info("✅ Update completed! {$updatedCount} admin(s) updated.");
        $this->newLine();
        $this->info("📋 Updated Admin Credentials:");
        
        // Refresh and display updated admins
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $this->line("   Username: {$admin->username}");
            $this->line("   Password: Admin123!");
            $this->newLine();
        }
        
        $this->warn("⚠️  IMPORTANT: Please change the default password after first login!");

        return 0;
    }
}

