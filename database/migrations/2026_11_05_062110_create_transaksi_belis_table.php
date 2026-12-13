<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksi_belis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('kendaraan_id')->constrained('kendaraans')->onDelete('cascade');
        $table->string('metode_bayar');
        $table->string('bukti_bayar')->nullable();
        $table->string('nama_penerima');
        $table->string('no_telp_penerima');
        $table->text('alamat_kirim');
        $table->enum('status_transaksi', ['pending', 'dibayar', 'diproses', 'selesai', 'batal'])->default('pending');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_belis');
    }
};
