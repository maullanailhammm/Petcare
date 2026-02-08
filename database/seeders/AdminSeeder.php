<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin Petcare',
            'email' => 'admin@petcare.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Create regular user
        User::create([
            'name' => 'Allan User',
            'email' => 'user@petcare.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);

        // Create sample services
        Service::create([
            'name' => 'Grooming',
            'description' => 'Professional pet grooming service',
            'price' => 45000,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Vaccination',
            'description' => 'Pet vaccination service',
            'price' => 40000,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Checkup',
            'description' => 'Regular health checkup',
            'price' => 35000,
            'status' => 'active',
        ]);

        Service::create([
            'name' => 'Treatment',
            'description' => 'Medical treatment service',
            'price' => 60000,
            'status' => 'active',
        ]);

        echo "✓ Admin and sample data created successfully!\n";
        echo "Admin: admin@petcare.com / admin123\n";
        echo "User: user@petcare.com / user123\n";
    }
}
