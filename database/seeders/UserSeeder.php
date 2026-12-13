<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Department; 
use App\Models\Position; 
use App\Models\Workflow; 
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo người dùng
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Đặng Thị Kim Mai',
            'email' => 'guest@example.com',
            'phone' => '0123456789',
            'password' => Hash::make('guest123'),
            'role' => 'guest',
        ]);
    }
}
