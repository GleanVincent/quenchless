<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $appends = ['image_url'];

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
        'description',
        'specs',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
            'featured' => 'boolean',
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
}