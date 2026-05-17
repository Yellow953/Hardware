<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'product_id', 'name', 'price', 'qty', 'image', 'opts'];

    protected function casts(): array
    {
        return [
            'opts' => 'array',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getLineTotalAttribute(): int
    {
        return $this->price * $this->qty;
    }
}
