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
        Schema::create('cuti', function (Blueprint $table) {
            $table->id();
            $table->string('nip'); // NIP pegawai
            $table->string('jenis_cuti'); // Jenis cuti (tahunan, sakit, dll)
            $table->date('tgl_pengajuan'); // Tanggal pengajuan
            $table->date('tgl_awal'); // Tanggal mulai cuti
            $table->date('tgl_akhir'); // Tanggal selesai cuti
            $table->integer('hari'); // Jumlah hari
            $table->text('keperluan_cuti'); // Alasan/keperluan cuti
            $table->string('alamat')->nullable(); // Alamat selama cuti
            $table->string('telepon')->nullable(); // Nomor telepon selama cuti
            
            // Approval Level 1
            $table->string('approval1')->nullable(); // NIP approver 1
            $table->enum('approve1', ['0', '1', '2'])->default('0'); // 0=pending, 1=rejected, 2=approved
            $table->date('tgl_approve1')->nullable(); // Tanggal approve 1
            $table->text('alasan_reject1')->nullable(); // Alasan reject 1
            
            // Approval Level 2
            $table->string('approval2')->nullable(); // NIP approver 2
            $table->enum('approve2', ['0', '1', '2'])->default('0'); // 0=pending, 1=rejected, 2=approved
            $table->date('tgl_approve2')->nullable(); // Tanggal approve 2
            $table->text('alasan_reject2')->nullable(); // Alasan reject 2
            
            $table->timestamps();
            $table->softDeletes();
            
            // Index untuk performa
            $table->index('nip');
            $table->index(['tgl_awal', 'tgl_akhir']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuti');
    }
};
