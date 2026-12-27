<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = ['name', 'category', 'price', 'image', 'is_available', 'orders_today'];

    protected $casts = ['price' => 'decimal:2', 'is_available' => 'boolean'];
}