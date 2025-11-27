<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateDefaultUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:create-default';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create default admin and user accounts';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating default users...');

        // Buat Admin
        $admin = User::firstOrNew(['email' => 'admin@smartscheduler.com']);
        $admin->name = 'Administrator';
        $admin->password = Hash::make('admin123');
        $admin->role = 'admin';
        $admin->email_verified_at = now();
        $admin->save();

        $this->info('✓ Admin created: admin@smartscheduler.com / admin123');

        // Buat User/Influencer
        $user = User::firstOrNew(['email' => 'user@smartscheduler.com']);
        $user->name = 'Test User';
        $user->password = Hash::make('user123');
        $user->role = 'influencer';
        $user->email_verified_at = now();
        $user->save();

        $this->info('✓ User created: user@smartscheduler.com / user123');

        // Buat Manager
        $manager = User::firstOrNew(['email' => 'manager@smartscheduler.com']);
        $manager->name = 'Manager';
        $manager->password = Hash::make('manager123');
        $manager->role = 'manager';
        $manager->email_verified_at = now();
        $manager->save();

        $this->info('✓ Manager created: manager@smartscheduler.com / manager123');

        $this->newLine();
        $this->info('========================================');
        $this->info('Login Credentials:');
        $this->info('========================================');
        $this->info('Admin:    admin@smartscheduler.com / admin123');
        $this->info('User:     user@smartscheduler.com / user123');
        $this->info('Manager:  manager@smartscheduler.com / manager123');
        $this->info('========================================');

        return Command::SUCCESS;
    }
}

