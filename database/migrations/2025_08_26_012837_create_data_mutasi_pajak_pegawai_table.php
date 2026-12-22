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
        Schema::create('data_mutasi_pajak_pegawai', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_pegawai_hris_id')->nullable();
            // $table->foreign('data_pegawai_hris_id')->references('id')->on('data_pegawai_hris')->onDelete('cascade');
            // $table->string('nama_pegawai');
            $table->enum('tipe_mutasi', ['MASUK', 'KELUAR'])->default('MASUK');
            $table->integer('tahun');
            $table->date('periode_awal');
            $table->date('periode_akhir');
            $table->decimal('pendapatan_netto', 15, 2);
            $table->decimal('pph21_terbayar', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_mutasi_pajak_pegawai');
    }
};
