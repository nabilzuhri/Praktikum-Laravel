<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('category_product')) {
            Schema::create('category_product', function (Blueprint $table) {
                $table->id('id_category');
                $table->string('category_name', 150);
                $table->text('description');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus tabel kategori agar data tetap aman.
    }
};