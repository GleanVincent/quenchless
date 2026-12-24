<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $appends = ['image_url', 'image_object_position'];

    protected $fillable = [
        'slug',
        'name',
        'category',
        'category_label',
        'subtitle',
        'price',
        'stock',
        'featured',
        'image',
        'image_position_x',
        'image_position_y',
        'description',
        'specs',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
            'featured' => 'boolean',
            'image_position_x' => 'integer',
            'image_position_y' => 'integer',
            'specs' => 'array',
        ];
    }

    public function getImageUrlAttribute(): string
    {
        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        if (Str::startsWith($this->image, 'products/')) {
            return asset('storage/'.$this->image);
        }

        return asset($this->image);
    }

    public function getImageObjectPositionAttribute(): string
    {
        $x = max(0, min(100, (int) ($this->image_position_x ?? 50)));
        $y = max(0, min(100, (int) ($this->image_position_y ?? 50)));

        return "{$x}% {$y}%";
    }
}