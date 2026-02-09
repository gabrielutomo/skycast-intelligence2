<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // HAPUS SEMUA DATA USER LAMA
        DB::table('users')->truncate();
        
        // Atau gunakan cara aman dengan firstOrCreate
        $users = [
            [
                'name' => 'Admin SkyCast',
                'email' => 'admin@skycast.com',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'User Demo',
                'email' => 'user@skycast.com',
                'password' => Hash::make('demo123'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Operator Bandar Lampung',
                'email' => 'operator@bandarlampung.com',
                'password' => Hash::make('lampung123'),
                'email_verified_at' => now(),
            ],
        ];
        
        foreach ($users as $userData) {
            User::firstOrCreate(
                ['email' => $userData['email']], // Cek berdasarkan email
                $userData
            );
        }
        
        $this->command->info('✅ Successfully seeded 3 users!');
        $this->command->info('👤 Admin: admin@skycast.com / password123');
        $this->command->info('👤 User: user@skycast.com / demo123');
        $this->command->info('👤 Operator: operator@bandarlampung.com / lampung123');
    }
}