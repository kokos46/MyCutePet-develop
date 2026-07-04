<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\UserFood;
use App\Services\FoodService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class FoodController extends Controller
{
    public function getUserFood(int $id){
        $userFood = UserFood::where('user_id', $id)->get();

        return $userFood;
    }

    public function buyFood(Request $request){
        $validatedData = $request->validate([
            'food_id' => 'required',
            'user_id' => 'required'
        ]);

        return FoodService::buyFood($validatedData);
    }


}
