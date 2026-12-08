<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Placeholder credential for local dev only — change it before going live.
        User::firstOrCreate(
            ['email' => 'admin@studiodentale.org'],
            [
                'name' => 'Studio Dentale Admin',
                'username' => 'admin',
                'password' => Hash::make('Password123!'),
                'status' => 1,
            ]
        );

        $this->call(PageTemplateSeeder::class);
    }
}
