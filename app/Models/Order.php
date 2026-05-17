<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'status', 'customer_name', 'customer_email',
        'customer_phone', 'shipping_address', 'shipping_method', 'payment_method',
        'subtotal', 'shipping_cost', 'tax', 'total',
    ];

    protected function casts(): array
    {
        return [
            'shipping_address' => 'array',
        ];
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => '#E8B43A',
            'processing' => '#2C4A6B',
            'shipped' => '#1F6F47',
            'delivered' => '#1F6F47',
            'cancelled' => '#B33A1A',
            default => '#6B6A66',
        };
    }
}
