<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder {
    public function run(): void {
        User::updateOrCreate(
            ['email' => 'admin@tchi.ph'],
            [
                'name'     => 'TCHI Admin',
                'email'    => 'admin@tchi.ph',
                'password' => Hash::make('Admin@12345'),
            ]
        );
        $this->command->info('Admin created: admin@tchi.ph / Admin@12345');
    }
}