<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $appends = ['image_url', 'image_object_position', 'gallery_urls'];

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
        'gallery',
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
            'gallery' => 'array',
            'image_position_x' => 'integer',
            'image_position_y' => 'integer',
            'specs' => 'array',
        ];
    }

    public function resolveImageUrl(?string $path): string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return '';
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, 'products/')) {
            return asset('storage/'.$path);
        }

        return asset($path);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->image);
    }

    /**
     * All product image URLs (main cover photo first, followed by up to 4 gallery photos).
     *
     * @return array<int, string>
     */
    public function getGalleryUrlsAttribute(): array
    {
        $urls = [];

        if ($this->image_url !== '') {
            $urls[] = $this->image_url;
        }

        foreach ((array) ($this->gallery ?? []) as $path) {
            $url = $this->resolveImageUrl(is_string($path) ? $path : null);
            if ($url !== '' && ! in_array($url, $urls, true)) {
                $urls[] = $url;
            }
        }

        return $urls;
    }

    /**
     * Extra gallery items with raw storage path and public URL (for admin edit form).
     *
     * @return array<int, array{path: string, url: string}>
     */
    public function getExtraGalleryItemsAttribute(): array
    {
        return collect((array) ($this->gallery ?? []))
            ->filter(fn ($path): bool => is_string($path) && trim($path) !== '')
            ->map(fn (string $path): array => [
                'path' => $path,
                'url' => $this->resolveImageUrl($path),
            ])
            ->values()
            ->all();
    }

    public function getImageObjectPositionAttribute(): string
    {
        $x = max(0, min(100, (int) ($this->image_position_x ?? 50)));
        $y = max(0, min(100, (int) ($this->image_position_y ?? 50)));

        return "{$x}% {$y}%";
    }
}
