<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreProfile extends Model
{
    protected $fillable = [
        'description',
        'whatsapp_number',
        'address',
        'hours',
        'email',
        'instagram_url',
        'facebook_url',
        'maps_url',
    ];

    public static function current(): static
    {
        $defaults = [
            'description' => 'Lebih dari sekadar toko, '.config('quenchless.name').' adalah rumah bagi para perajin, musisi, dan inovator audio. Kami menghadirkan instrumen pilihan kelas dunia serta layanan kustomisasi dan restorasi berstandar tinggi.',
            'whatsapp_number' => config('quenchless.whatsapp.display', config('quenchless.whatsapp.number', '6281234567890')),
            'address' => config('quenchless.showroom.address'),
            'hours' => config('quenchless.showroom.hours'),
            'email' => config('quenchless.showroom.email'),
            'instagram_url' => config('quenchless.social.instagram'),
            'facebook_url' => config('quenchless.social.facebook'),
            'maps_url' => config('quenchless.showroom.maps_url'),
        ];

        $profile = static::query()->first();

        if (! $profile) {
            return new static($defaults);
        }

        foreach ($defaults as $field => $fallback) {
            if ($profile->getAttribute($field) === null || trim((string) $profile->getAttribute($field)) === '') {
                $profile->setAttribute($field, $fallback);
            }
        }

        return $profile;
    }
}