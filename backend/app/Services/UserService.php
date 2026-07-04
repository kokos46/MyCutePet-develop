<?php

namespace App\Services;

use App\Models\Pet;
use App\Models\PetType;
use App\Models\User;

class UserService
{
    private static function weightedRandom(array $items)
    {
        $totalWeight = 0;
        $cumulative = [];

        foreach ($items as $index => $item) {
            $weight = $item['probability'] ?? 1;
            $totalWeight += $weight;
            $cumulative[$index] = $totalWeight;
        }

        $random = mt_rand(0, $totalWeight * 10000) / 10000;

        foreach ($cumulative as $index => $weight){
            if ($random <= $weight){
                return $items[$index];
            }
        }

        return $items[array_key_last($items)];
    }

    public static function createUser(array $validated){
        $types = PetType::all()->toArray();

        $type = self::weightedRandom($types);

        $pet = Pet::create([
            'type' => $type['id'],
        ]);

        if($validated['ref']){
            $user = User::create([
                'telegram_id' => $validated['telegram_id'],
                'referred' => true,
                'referrer_telegram_id' => $validated['ref_id'],
                'pet_id' => $pet->id,
            ]);
        } else {
            $user = User::create([
                'telegram_id' => $validated['telegram_id'],
                'pet_id' => $pet->id,
            ]);
        }


        return response()->json([
            'user' => $user,
            'pet' => $pet,
        ]);
    }
}
