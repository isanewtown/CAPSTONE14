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
        Schema::create('riwayat_statuses', function (Blueprint $table) {
        $table->id();
        // Nullable karena riwayat bisa untuk transaksi beli ATAU booking
        $table->foreignId('transaksi_beli_id')->nullable()->constrained('transaksi_belis')->onDelete('cascade');
        $table->foreignId('booking_id')->nullable()->constrained('bookings')->onDelete('cascade');
        
        $table->string('status_sebelumnya')->nullable();
        $table->string('status_terbaru');
        $table->dateTime('tanggal_perubahan');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_statuses');
    }
};
