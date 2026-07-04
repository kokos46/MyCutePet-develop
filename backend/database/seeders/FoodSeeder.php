<?php

namespace Database\Seeders;

use App\Models\Food;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Food::create(['name' => 'apple', 'price' => 5, 'nutrition' => 5]);
        Food::create(['name' => 'pumpkin_cake', 'price' => 25, 'nutrition' => 35]);
        Food::create(['name' => 'steak', 'price' => 50, 'nutrition' => 80]);
    }
}
