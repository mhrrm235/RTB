<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 50)->unique();
            $table->dateTime('tanggal_transaksi');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_penerima');
            $table->string('nomor_telepon', 25);
            $table->text('alamat_pengiriman');
            $table->enum('metode_pembayaran', ['transfer', 'tunai_cod'])->default('transfer');
            $table->string('bukti_pembayaran')->nullable();
            $table->decimal('total_bayar', 14, 2)->default(0);
            $table->enum('status', ['menunggu_konfirmasi', 'dikonfirmasi', 'selesai', 'dibatalkan'])->default('menunggu_konfirmasi');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
