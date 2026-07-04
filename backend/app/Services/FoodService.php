<?php

namespace App\Services;

use App\Models\Food;
use App\Models\User;
use App\Models\UserFood;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class FoodService
{
    public static function buyFood(array $validatedData) {
        $redisKey = "user:{$validatedData['user_id']}";
        $cachedData = json_decode(Redis::get($redisKey), true);

        // Получаем объект еды из БД
        $food = Food::find($validatedData['food_id']);
        if (!$food) {
            return response()->json(['message' => 'Food not found'], 404);
        }

        // Первичная проверка по Redis (для скорости)
        if ($cachedData && $cachedData['user']['coins'] < $food->price) {
            return response()->json(['message' => "Not enough coins"], 400);
        }

        return DB::transaction(function () use ($validatedData, $food, $redisKey, $cachedData) {
            $user = User::where('id', $validatedData['user_id'])->lockForUpdate()->first();

            if ($user->coins < $food->price) {
                return response()->json(['message' => 'Not enough coins'], 400);
            }

            // 1. Работа с БД
            $user->decrement('coins', $food->price);

            $foodInventory = UserFood::updateOrCreate(
                ['user_id' => $user->id, 'food_id' => $food->id],
                ['quantity' => DB::raw('quantity + 1')]
            );
            // Подгружаем актуальные данные модели для Redis
            $foodInventory->refresh();

            // 2. Обновление Redis
            if ($cachedData) {
                // Обновляем коины
                $cachedData['user']['coins'] = $user->coins;

                // Ищем еду в массиве кэша
                $found = false;
                foreach ($cachedData['food'] as &$item) {
                    if ($item['food_id'] == $food->id) {
                        $item['quantity'] += 1;
                        $item['updated_at'] = $foodInventory->updated_at;
                        $found = true;
                        break;
                    }
                }

                // Если еды не было в кэше — добавляем структуру, которую вы прислали
                if (!$found) {
                    $cachedData['food'][] = [
                        "id" => $foodInventory->id,
                        "user_id" => $user->id,
                        "food_id" => $food->id,
                        "quantity" => 1,
                        "created_at" => $foodInventory->created_at,
                        "updated_at" => $foodInventory->updated_at,
                    ];
                }

                // Сохраняем обновленный массив обратно в Redis
                Redis::setex($redisKey, 86400, json_encode($cachedData));
            }

            return response()->json([
                'message' => 'success',
                'remaining_coins' => $user->coins,
                'food' => $cachedData['food'],
            ]);
        });
    }
}
