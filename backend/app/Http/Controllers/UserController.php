<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserFood;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class UserController extends Controller
{
    public function show(int $id){
        return User::findOrFail($id);
    }

    public function showByTgId(int $id){

        $userId = User::where('telegram_id', $id)->firstOrFail()->id;

        $redisKey = "user:{$userId}";

        $cachedData = Redis::get($redisKey);

        if ($cachedData) {
            return response()->json(json_decode($cachedData, true));
        }

        $user = User::where('telegram_id', $id)->with('pet')->first();
        $userFood = UserFood::where('user_id', $user->id)->get();

        $responseData = [
            'user' => $user->makeHidden('pet')->toArray(),
            'pet' => $user->pet ? $user->pet->toArray() : null,
            'food' => $userFood->toArray(),
        ];

        Redis::setex($redisKey, 86400, json_encode($responseData));

        return response()->json($responseData);
    }

    public function store(Request $request){
        $validated = $request->validate([
            'telegram_id' => 'required|integer',
            'ref' => 'boolean',
            'ref_id' => 'integer'
        ]);

        return UserService::createUser($validated);
    }
}
