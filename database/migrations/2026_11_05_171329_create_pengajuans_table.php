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
{
    Schema::create('pengajuans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        // Target kendaraan bisa null jika pengajuan hanya jual, bukan tukar tambah
        $table->foreignId('target_kendaraan_id')->nullable()->constrained('kendaraans')->onDelete('set null'); 
        
        $table->enum('tipe_pengajuan', ['jual', 'tukar_tambah']);
        $table->string('jenis_kendaraan_lama');
        $table->string('merek_lama');
        $table->string('model_lama');
        $table->year('tahun_lama');
        $table->string('foto_lama')->nullable();
        $table->text('deskripsi_lama')->nullable();
        $table->text('alamat_inspeksi');
        $table->decimal('taksiran_harga', 15, 2)->nullable();
        $table->enum('status_pengajuan', ['pending', 'inspeksi', 'ditawarkan', 'selesai', 'batal'])->default('pending');
        $table->timestamps();
    });
}
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};
