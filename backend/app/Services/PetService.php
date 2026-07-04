<?php

namespace App\Services;

use App\Models\Food;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class PetService
{
    public static function feed($validatedData){
        $redisKey = "user:{$validatedData['user_id']}";

        $data = json_decode(Redis::get($redisKey), true);

        if( !$data ){
            return response()->json(['message'=>'Data not initialized'], 400);
        }

        $foodIndex = null;
        foreach ($data['food'] as $index => $f) {
            if ($f['food_id'] == $validatedData['food_id']) {
                $foodIndex = $index;
                break;
            }
        }

        if ($foodIndex === null || $data['food'][$foodIndex]['quantity'] <= 0) {
            return response()->json(['message' => 'Food not found in inventory'], 400);
        }

        $food = Food::find($validatedData['food_id']);
        if($data['pet']['hunger'] < 100){
            $data['pet']['hunger'] = min($data['pet']['hunger'] + $food->nutrition, 100);
            $data['food'][$foodIndex]['quantity']--;
        }

        Redis::setex($redisKey, 86400, json_encode($data));

        try{
            DB::transaction(function () use ($validatedData, $data){
                DB::table('pets')->where('id', $validatedData['pet_id'])->update(['hunger' => $data['pet']['hunger']]);
                DB::table('user_food')->where('user_id', $validatedData['user_id'])->where('food_id', $validatedData['food_id'])->decrement('quantity');
            });
        } catch (\Exception $exception){
            return response()->json(['message' => $exception->getMessage()], 400);
        }

        return response()->json($data);
    }
}
