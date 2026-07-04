<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $food_id
 * @property int $quantity
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Database\Factories\UserFoodFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserFood newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserFood newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserFood query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserFood whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserFood whereFoodId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserFood whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserFood whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserFood whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserFood whereUserId($value)
 * @mixin \Eloquent
 */
class UserFood extends Model
{
    /** @use HasFactory<\Database\Factories\UserFoodFactory> */
    use HasFactory;

    public function user():BelongsTo{
        return $this->belongsTo(User::class);
    }

    protected $fillable = [
        'user_id',
        'food_id',
        'quantity',
    ];
}
