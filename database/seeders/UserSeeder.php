<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat Admin - menggunakan Hash::make() langsung karena casts bisa bermasalah
        $admin = User::firstOrNew(['email' => 'admin@smartscheduler.com']);
        $admin->name = 'Administrator';
        $admin->email = 'admin@smartscheduler.com';
        $admin->password = Hash::make('admin123');
        $admin->role = 'admin';
        $admin->email_verified_at = now();
        $admin->save();

        // Buat User/Influencer
        $user = User::firstOrNew(['email' => 'user@smartscheduler.com']);
        $user->name = 'Test User';
        $user->email = 'user@smartscheduler.com';
        $user->password = Hash::make('user123');
        $user->role = 'influencer';
        $user->email_verified_at = now();
        $user->save();

        // Buat Manager
        $manager = User::firstOrNew(['email' => 'manager@smartscheduler.com']);
        $manager->name = 'Manager';
        $manager->email = 'manager@smartscheduler.com';
        $manager->password = Hash::make('manager123');
        $manager->role = 'manager';
        $manager->email_verified_at = now();
        $manager->save();

        $this->command->info('========================================');
        $this->command->info('Users created successfully!');
        $this->command->info('========================================');
        $this->command->info('Admin:    admin@smartscheduler.com / admin123');
        $this->command->info('User:     user@smartscheduler.com / user123');
        $this->command->info('Manager:  manager@smartscheduler.com / manager123');
        $this->command->info('========================================');
    }
}

