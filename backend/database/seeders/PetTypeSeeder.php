<?php

namespace Database\Seeders;

use App\Models\PetType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PetTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $petTypes = [
            // common
            ['type' => 'fire', 'rarity' => 'common', 'probability' => 0.7],
            ['type' => 'ice', 'rarity' => 'common', 'probability' => 0.7],
            ['type' => 'forest', 'rarity' => 'common', 'probability' => 0.7],

            // rare
            ['type' => 'love', 'rarity' => 'rare', 'probability' => 0.25],
            ['type' => 'purple', 'rarity' => 'rare', 'probability' => 0.25],

            // legendary
            ['type' => 'bonemaster', 'rarity' => 'legendary', 'probability' => 0.05],
        ];


        foreach ($petTypes as $petType) {
            PetType::create($petType);
        }
    }
}
