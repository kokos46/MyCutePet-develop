<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string|null $name
 * @property \App\Models\PetType|null $type
 * @property int $level
 * @property int $sleep
 * @property int $exp
 * @property int $hunger
 * @property int|null $sleep_initiator_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pet newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pet newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pet query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pet whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pet whereExp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pet whereHunger($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pet whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pet whereLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pet whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pet whereSleep($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pet whereSleepInitiatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pet whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pet whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Pet extends Model
{
    public function type(): BelongsTo{
        return $this->belongsTo(PetType::class);
    }

    public function users(): HasMany{
        return $this->hasMany(User::class);
    }

    protected $fillable = [
        'name',
        'type',
        'level',
        'sleep',
        'exp',
        'hunger',
        'sleep_initiator_id',
    ];
}
