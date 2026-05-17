<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id', 'cat', 'name', 'price', 'was', 'rating', 'reviews',
        'tag', 'desc', 'stock', 'colors', 'images', 'active',
    ];

    protected function casts(): array
    {
        return [
            'colors' => 'array',
            'images' => 'array',
            'active' => 'boolean',
            'rating' => 'float',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function getPrimaryImageAttribute(): string
    {
        return $this->images[0] ?? '';
    }
}
