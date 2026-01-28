<?php
// database/seeders/UserSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // User admin
        User::create([
            'name' => 'Admin SkyCast',
            'email' => 'admin@skycast.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // User demo
        User::create([
            'name' => 'Gabriel Adetya Utomo',
            'email' => 'gabriel.2211010059@mail.darmajaya.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'is_active' => true,
        ]);

        // Users dummy
        User::factory()->count(5)->create();
    }
}