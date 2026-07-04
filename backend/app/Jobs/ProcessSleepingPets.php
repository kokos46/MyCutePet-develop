<?php

namespace App\Jobs;

use App\Events\PlayerDataUpdated;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Redis;

class ProcessSleepingPets
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $redis = Redis::connection()->client();
        $prefix = config('database.redis.options.prefix');

        $cursor = 0;

        do {
            // SCAN на уровне клиента часто требует передачи префикса в match
            // Но возвращает ключи ВСЕГДА с этим префиксом
            [$cursor, $keys] = Redis::scan($cursor, [
                'match' => $prefix . 'user:*',
                'count' => 100
            ]);

            if (!empty($keys)) {
                foreach ($keys as $fullKey) {
                    // ВАЖНО: Удаляем префикс вручную для методов фасада
                    // Либо используем $redis->get() напрямую без префикса
                    $cleanKey = str_replace($prefix, '', $fullKey);

                    $rawData = Redis::get($cleanKey);
                    $data = json_decode($rawData, true);

                    // Проверяем, что данные распарсились и условие сна соблюдено
                    if (is_array($data) && isset($data['pet']) && ($data['pet']['sleep'] ?? 0) > 0) {

                        $data['pet']['exp'] = ($data['pet']['exp'] ?? 0) + 10;
                        $data['pet']['hunger']--;
                        if ($data['pet']['sleep']){
                            $data['user']['coins']++;
                        }

                        // Сохраняем: Ключ (без префикса), TTL, Значение
                        // Используем setex (Set with Expiration)
                        Redis::setex($cleanKey, 86400, json_encode($data));

                        $userId = str_replace('user:', '', $cleanKey);
                        broadcast(new PlayerDataUpdated($userId, $data));
                    }
                }
            }

        } while ($cursor != 0);

        User::join('pets', 'users.pet_id', '=', 'pets.id')
            ->where('pets.sleep', true)
            ->increment('users.coins');

        Pet::where('sleep', true)->decrement('hunger');
        Pet::where('sleep', true)->increment('exp', 10);
    }

    public function displayName(): string
    {
        return 'Farming: Начисление монет за сон';
    }
}
