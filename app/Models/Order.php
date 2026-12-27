<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = ['order_number', 'restaurant_table_id', 'guest', 'item_count', 'status', 'fulfillment_type', 'delivery_address', 'payment_method', 'customer_email', 'total', 'accent', 'ordered_at'];

    protected $casts = ['total' => 'decimal:2', 'ordered_at' => 'datetime'];

    public function table(): BelongsTo
    {
        return $this->belongsTo(RestaurantTable::class, 'restaurant_table_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}