<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus kolom posisi foto lama. Editor foto kini memotong gambar langsung,
     * sehingga posisi fokus foto tidak lagi disimpan di database.
     */
    public function up(): void
    {
        if (! Schema::hasTable('products')) {
            return;
        }

        $columns = array_values(array_filter(
            ['image_position_x', 'image_position_y'],
            fn (string $column): bool => Schema::hasColumn('products', $column)
        ));

        if ($columns !== []) {
            Schema::table('products', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }

    public function down(): void
    {
        // Kolom posisi foto sudah tidak dipakai; tidak perlu dikembalikan.
    }
};
