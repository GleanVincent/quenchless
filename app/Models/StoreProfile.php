<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreProfile extends Model
{
    protected $fillable = [
        'description',
        'whatsapp_number',
    ];

    public static function current(): static
    {
        return static::query()->first() ?? new static([
            'description' => 'Lebih dari sekadar toko, '.config('quenchless.name').' adalah rumah bagi para perajin, musisi, dan inovator audio. Kami menghadirkan instrumen pilihan kelas dunia serta layanan kustomisasi dan restorasi berstandar tinggi.',
            'whatsapp_number' => config('quenchless.whatsapp.display', config('quenchless.whatsapp.number', '6281234567890')),
        ]);
    }
}