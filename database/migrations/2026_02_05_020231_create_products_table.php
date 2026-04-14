<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->decimal('berat', 8, 2);
            $table->integer('karat')->default(24); // 24K, 22K, 18K, dll
            $table->integer('stok')->default(1);
            $table->decimal('harga', 12, 0);
            $table->text('deskripsi');
            $table->string('gambar')->nullable();
            $table->boolean('is_new')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_best_seller')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};