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
        Schema::create('pembayarans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('transaksi_beli_id')->constrained('transaksi_belis')->onDelete('cascade');
        $table->decimal('nominal', 15, 2);
        $table->dateTime('waktu_bayar')->nullable();
        $table->string('bukti_bayar')->nullable();
        $table->enum('status_pembayaran', ['pending', 'lunas', 'gagal'])->default('pending');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
