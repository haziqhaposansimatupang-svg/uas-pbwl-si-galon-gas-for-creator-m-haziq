<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan', 25)->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggans')->restrictOnDelete();
            $table->foreignId('produk_id')->constrained('produks')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->date('tanggal_pesan');
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('total_harga');
            $table->enum('status_antar', ['menunggu', 'diantar', 'selesai'])->default('menunggu');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
