<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VehicleType;

class VehicleTypeSeeder extends Seeder
{
    public function run(): void
    {
        VehicleType::create([
            'name' => "Xe tải",
            'description' => "Xe tải",
        ]);

        VehicleType::create([
            'name' => "Xe máy",
            'description' => "Xe máy",
        ]);

        VehicleType::create([
            'name' => "Xe ô tô",
            'description' => "Xe ô tô",
        ]);
    }
}
