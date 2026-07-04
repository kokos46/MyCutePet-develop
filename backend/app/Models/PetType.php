<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $type
 * @property string $rarity
 * @property float $probability
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pet> $pets
 * @property-read int|null $pets_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PetType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PetType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PetType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PetType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PetType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PetType whereProbability($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PetType whereRarity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PetType whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PetType whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class PetType extends Model
{
    public function pets(): HasMany{
        return $this->hasMany(Pet::class);
    }
}
