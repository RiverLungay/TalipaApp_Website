<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

      
        
        
            User::create([
        'f_name' => 'Admin1',
        'l_name' => 'User1',
        'username' => 'admin1',
        'email' => 'admin1@gmail.com',
        'password' => Hash::make('elden_5600G'),
        'is_admin' => 1,
        'is_seller' => 0,
        'accepted_terms' => 1,
        'accepted_privacy' => 1,
        'email_verified_at' => now(),
    ]);
    }
}
