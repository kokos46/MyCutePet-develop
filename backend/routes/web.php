<?php

use App\Events\PlayerDataUpdated;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-broadcast', function () {
    $userId = 1; // Убедись, что на фронте ты залогинен под ID 1 (или смени на нужный)
    $data = [
        'user' => ['coins' => rand(100, 999)],
        'pet' => ['exp' => rand(1, 50)]
    ];

    // Вызов события
    event(new PlayerDataUpdated($userId, $data));

    return "Событие отправлено для ID: " . $userId;
});
