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
        Schema::create('sppd', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_pegawai_organikplnt_id')->nullable();
            // Relasi ke tabel lain (asumsi sudah ada)
            // $table->foreign('data_pegawai_organikplnt_id')->references('id')->on('data_pegawai_organikplnt')->onDelete('cascade');
            $table->foreignId('kota_asal_id')->constrained('master_kota')->onDelete('cascade');
            $table->foreignId('kota_tujuan_id')->constrained('master_kota')->onDelete('cascade');

            // Info SPPD
            $table->string('nomor_sppd_unik')->unique(); // e.g., 2025000146
            $table->string('nomor_surat')->nullable(); // e.g., 0146.SPPD/...
            $table->text('maksud_perjalanan');
            $table->string('jenis_perjalanan')->default('Dalam Negeri'); // Dalam/Luar Negeri
            $table->string('tipe_sppd'); // e.g., SPPD Pindah

            // Info Perjalanan
            $table->string('transportasi');
            $table->integer('jarak_km')->nullable();
            $table->date('tanggal_berangkat');
            $table->date('tanggal_kembali');

            // Info Biaya & Keuangan
            $table->string('cost_center_code')->nullable();
            $table->string('cost_center_description')->nullable();
            $table->decimal('total_biaya', 15, 2)->default(0);
            $table->decimal('total_restitusi', 15, 2)->default(0);

            // Status Global
            $table->enum('status_pembayaran', ['belum_dibayar', 'sudah_dibayar'])->default('belum_dibayar');
            $table->date('tanggal_pembayaran')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sppd');
    }
};
