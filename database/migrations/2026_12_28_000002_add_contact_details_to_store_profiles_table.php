<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('store_profiles')) {
            return;
        }

        Schema::table('store_profiles', function (Blueprint $table) {
            if (! Schema::hasColumn('store_profiles', 'address')) {
                $table->string('address', 500)->nullable()->after('whatsapp_number');
            }
            if (! Schema::hasColumn('store_profiles', 'hours')) {
                $table->string('hours', 150)->nullable()->after('address');
            }
            if (! Schema::hasColumn('store_profiles', 'email')) {
                $table->string('email', 150)->nullable()->after('hours');
            }
            if (! Schema::hasColumn('store_profiles', 'instagram_url')) {
                $table->string('instagram_url', 255)->nullable()->after('email');
            }
            if (! Schema::hasColumn('store_profiles', 'facebook_url')) {
                $table->string('facebook_url', 255)->nullable()->after('instagram_url');
            }
            if (! Schema::hasColumn('store_profiles', 'maps_url')) {
                $table->string('maps_url', 500)->nullable()->after('facebook_url');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('store_profiles')) {
            return;
        }

        $columns = array_values(array_filter(
            ['address', 'hours', 'email', 'instagram_url', 'facebook_url', 'maps_url'],
            fn (string $column): bool => Schema::hasColumn('store_profiles', $column)
        ));

        if ($columns !== []) {
            Schema::table('store_profiles', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
