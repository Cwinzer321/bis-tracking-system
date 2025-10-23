<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Sopir;
use App\Models\Bus;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Check if data already exists
        if (User::count() > 0) {
            $this->command->info('Database already has data, skipping seeding.');
            return;
        }

        // Run UserSeeder
        $this->call([
            UserSeeder::class,
        ]);
    }
}