<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    // Haircut (category_id = 1)
    Service::create([
        'name' => "Adult's Haircut",
        'price' => 25,
        'duration' => 45,
        'category_id' => 1
    ]);

    Service::create([
        'name' => "Student's Haircut",
        'price' => 20,
        'duration' => 40,
        'category_id' => 1
    ]);

    Service::create([
        'name' => "Kid's Haircut",
        'price' => 20,
        'duration' => 30,
        'category_id' => 1
    ]);

    // Perming & Treatment (category_id = 2)
    Service::create([
        'name' => "Down Perm",
        'price' => 80,
        'duration' => 60,
        'category_id' => 2
    ]);

    Service::create([
        'name' => "Korean Texture Perm",
        'price' => 130,
        'duration' => 120,
        'category_id' => 2
    ]);

    Service::create([
        'name' => "Keratin Repairs",
        'price' => 190,
        'duration' => 90,
        'category_id' => 2
    ]);

    // Hair Colour (category_id = 3)
    Service::create([
        'name' => "Dark Brown",
        'price' => 80,
        'duration' => 60,
        'category_id' => 3
    ]);

    Service::create([
        'name' => "Fashion Colour (No Bleach)",
        'price' => 100,
        'duration' => 90,
        'category_id' => 3
    ]);

    Service::create([
        'name' => "Premium Ash (Bleach)",
        'price' => 200,
        'duration' => 180,
        'category_id' => 3
    ]);
}
}
