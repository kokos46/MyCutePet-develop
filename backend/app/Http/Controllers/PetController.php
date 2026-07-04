<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Services\PetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class PetController extends Controller
{
    public function feed(Request $request){
        $validatedData = $request->validate([
            'pet_id' => 'required|integer',
            'food_id' => 'required|integer',
            'user_id' => 'required|integer',
        ]);

        return PetService::feed($validatedData);
    }

    public function sleep(int $userId, int $petId){
        $redisKey = "user:{$userId}";
        $cachedData = json_decode(Redis::get($redisKey), true);

        if(!$cachedData['pet']['sleep']){
            $cachedData['pet']['sleep'] = true;
        }

        Redis::setex($redisKey, 86400, json_encode($cachedData));

        DB::table('pets')->where('id', $petId)->update(['sleep' => true]);
        DB::table('users')->where('id', $userId)->update(['next_reward_at' => now()->addMinutes(10)]);

        return response()->json($cachedData['pet']);
    }

    public function wakeUp(int $userId, int $petId){
        $redisKey = "user:{$userId}";
        $cachedData = json_decode(Redis::get($redisKey), true);

        if(!$cachedData['pet']['sleep']){
            $cachedData['pet']['sleep'] = false;
        }

        Redis::setex($redisKey, 86400, json_encode($cachedData));
        DB::table('pets')->where('id', $petId)->update(['sleep' => false]);
        DB::table('users')->where('id', $userId)->update(['next_reward_at' => null]);
        return response()->json($cachedData['pet']);
    }
}
