<?php

namespace Database\Seeders;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pet = Pet::create([
            'name'       => 'Тестовый Питомец',
            'type'       => 1, // ID типа питомца, нужно чтобы существовал в pet_types
            'level'      => 1,
            'sleep'      => false,
            'exp'        => 0,
            'hunger'     => 100,
            'sleep_initiator_id' => null,
        ]);

        // Создаем одного пользователя, привязанного к этому питомцу
        User::create([
            'telegram_id'       => 1234,
            'coins'             => 100000,
            'referred'          => false,
            'referrer_telegram_id' => null,
            'pet_id'            => $pet->id,
            'next_reward_at'    => Carbon::now()->addMinutes(10),
        ]);
    }
}
