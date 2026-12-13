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
    Schema::create('riwayat_penawarans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pengajuan_id')->constrained('pengajuans')->onDelete('cascade');
        $table->decimal('nominal_penawaran', 15, 2);
        $table->dateTime('tanggal');
        $table->enum('status_penawaran', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_penawarans');
    }
};
