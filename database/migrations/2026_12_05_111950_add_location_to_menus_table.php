<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table): void {
            $table->string('location', 20)
                ->default('header');

            $table->index(
                ['location', 'parent_id', 'sort_order'],
                'menus_location_parent_sort_order_index',
            );
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table): void {
            $table->dropIndex('menus_location_parent_sort_order_index');
            $table->dropColumn('location');
        });
    }
};
