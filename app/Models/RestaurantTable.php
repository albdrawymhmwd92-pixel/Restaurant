<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RestaurantTable extends Model
{
    protected $fillable = ['name', 'seats', 'status', 'shape'];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}