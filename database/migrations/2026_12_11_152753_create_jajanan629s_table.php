<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('jajanan629s', function (Blueprint $table) {
            $table->id();
            $table->string('kode_menu')->unique();
            $table->string('nama_jajanan');
            $table->enum('kategori', ['Jajanan Basah', 'Jajanan Kering', 'Gorengan', 'Minuman', 'Paket Hampers']);
            $table->integer('harga');
            $table->integer('stok');
            $table->enum('status_produk', ['Tersedia', 'Habis', 'Pre-Order'])->default('Tersedia');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jajanan629s');
    }
};