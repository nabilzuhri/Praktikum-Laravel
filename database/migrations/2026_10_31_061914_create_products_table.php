<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id('id_product');
                $table->string('name_product', 150);
                $table->integer('stock_product');
                $table->integer('price_product');
                $table->text('desc_product');
                $table->unsignedBigInteger('id_category')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Tabel tidak dihapus agar data tetap aman.
    }
};