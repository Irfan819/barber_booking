<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Staff;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    Staff::create([
        'name' => 'Aiman',
        'image' => 'image/staff/staff1.jpg',
        'rating' => 4.9
]);

    Staff::create([
        'name' => 'Hakim',
        'image' => 'image/staff/staff2.png',
        'rating' => 4.8
    ]);

    Staff::create([
        'name' => 'Kamarul',
        'image' => 'image/staff/staff3.png',
        'rating' => 4.9
    ]);

    Staff::create([
        'name' => 'Zack',
        'image' => 'image/staff/staff4.jpeg',
        'rating' => 4.8
    ]);
}
}
