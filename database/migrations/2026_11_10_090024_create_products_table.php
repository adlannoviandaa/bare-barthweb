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
            $table->string('name');
            $table->integer('price'); // Menggunakan integer agar aman untuk nominal Rupiah
            $table->text('description');
            $table->string('category'); // woody / amber
            $table->string('theme');    // teal / amber / obsidian
            $table->string('number');   // 001, 002, 003
            $table->integer('stock')->default(10); // Tambahan kolom stok
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
