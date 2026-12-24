<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('products')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'image_position_x')) {
                $table->unsignedTinyInteger('image_position_x')->default(50)->after('image');
            }

            if (! Schema::hasColumn('products', 'image_position_y')) {
                $table->unsignedTinyInteger('image_position_y')->default(50)->after('image_position_x');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('products')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['image_position_x', 'image_position_y'],
                fn (string $column): bool => Schema::hasColumn('products', $column)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
