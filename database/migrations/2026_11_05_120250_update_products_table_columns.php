<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('products', 'stock')) {
            Schema::table('products', function (Blueprint $table) {
                $table->renameColumn('stock', 'stock_product');
            });
        }

        if (Schema::hasColumn('products', 'price')) {
            Schema::table('products', function (Blueprint $table) {
                $table->renameColumn('price', 'price_product');
            });
        }

        if (Schema::hasColumn('products', 'description')) {
            Schema::table('products', function (Blueprint $table) {
                $table->renameColumn('description', 'desc_product');
            });
        }

        if (!Schema::hasColumn('products', 'id_category')) {
            Schema::table('products', function (Blueprint $table) {
                $table->unsignedBigInteger('id_category')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Tidak mengubah struktur tabel saat rollback.
    }
};