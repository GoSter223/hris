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
        Schema::create('data_pegawai_organikplnt', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kd_unit_pelaksana')->nullable();
            $table->string('nip', 255)->nullable();
            $table->string('nama_pegawai', 255)->nullable();
            $table->string('jenis_pegawai', 255)->nullable();
            $table->string('jenis_mutasi', 255)->nullable();
            $table->string('akses_device', 255)->nullable();
            $table->string('tempat_lahir', 255)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('jabatan', 255)->nullable();
            $table->string('penempatan', 255)->nullable();
            $table->string('grade', 255)->nullable();
            $table->string('pendidikan', 255)->nullable();
            $table->string('jurusan', 255)->nullable();
            $table->string('bank', 255)->nullable();
            $table->string('no_rekening', 255)->nullable();
            $table->string('atas_nama', 255)->nullable();
            $table->date('tgl_masuk')->nullable();
            $table->date('tgl_capeg')->nullable();
            $table->date('tgl_pegawai')->nullable();
            $table->string('project', 255)->nullable();
            $table->string('email1', 255)->nullable();
            $table->string('email2', 255)->nullable();
            $table->timestamps();
            
            // Additional fields
            $table->string('niplama', 90)->nullable();
            $table->string('no_sk', 255)->nullable();
            $table->string('jenis_kelamin', 9)->nullable();
            $table->string('alamat', 255)->nullable();
            $table->string('alamat_domisili', 255)->nullable();
            $table->string('divisi', 255)->nullable();
            $table->string('bidang', 255)->nullable();
            $table->string('sub_bidang', 255)->nullable();
            $table->string('region', 255)->nullable();
            $table->string('unit', 255)->nullable();
            $table->string('skala_grade', 90)->nullable();
            $table->string('nik', 255)->nullable();
            $table->string('no_kk', 255)->nullable();
            $table->string('status', 30)->nullable();
            $table->string('telepon', 255)->nullable();
            $table->string('tgl_awal_pkwt', 30)->nullable();
            $table->string('tgl_akhir_pkwt', 30)->nullable();
            $table->string('tgl_awal_pkwtt', 30)->nullable();
            $table->string('tgl_awal_tugaskarya', 30)->nullable();
            $table->string('tgl_akhir_tugaskarya', 30)->nullable();
            $table->string('agama', 9)->nullable();
            $table->string('gol_darah', 30)->nullable();
            $table->string('npwp', 255)->nullable();
            $table->string('kpp', 255)->nullable();
            $table->string('nama_bank2', 255)->nullable();
            $table->string('no_rekening2', 255)->nullable();
            $table->string('nama_rekening2', 255)->nullable();
            $table->string('ibu_kandung', 255)->nullable();
            $table->string('baju', 60)->nullable();
            $table->string('celana', 60)->nullable();
            $table->string('sepatu', 60)->nullable();
            $table->string('no_bpjs_kes', 255)->nullable();
            $table->string('tgl_bpjs_kes', 30)->nullable();
            $table->string('va_bpjs_kes', 255)->nullable();
            $table->string('no_bpjs_tk', 255)->nullable();
            $table->string('tgl_bpjs_tk', 30)->nullable();
            $table->string('va_bpjs_tk', 255)->nullable();
            $table->string('no_inhealth', 255)->nullable();
            $table->string('tgl_inhealth', 30)->nullable();
            $table->string('nama_bankdplk', 180)->nullable();
            $table->string('no_rekeningdplk', 180)->nullable();
            $table->string('no_cifdplk', 90)->nullable();
            $table->string('aktif', 9)->nullable();
            $table->string('tgl_berhenti', 30)->nullable();
            $table->string('keterangan', 255)->nullable();
            $table->string('password', 255)->nullable();
            $table->string('atasan_langsung', 180)->nullable();
            $table->string('atasan_atasan_langsung', 180)->nullable();
            $table->string('level_sppd', 9)->nullable();
            $table->string('akses', 255)->nullable();
            $table->string('kode_device', 255)->nullable();
            $table->string('userid', 255)->nullable();
            $table->string('welcome', 9)->nullable();
            $table->string('foto', 255)->nullable();
            $table->string('approval_sdm', 9)->nullable();
            $table->string('approval_pembayaran', 9)->nullable();
            $table->string('approval_konsumsi', 9)->nullable();
            $table->string('approval_keluhan', 9)->nullable();
            $table->string('kasir', 9)->nullable();
            $table->string('ttd', 255)->nullable();
            $table->string('kd_project_sap', 180)->nullable();
            $table->string('active_session_id', 255)->nullable();
            $table->string('session_time', 255)->nullable();
            $table->string('validasi_device', 18)->nullable();
            $table->string('validasi_password', 18)->nullable();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_pegawai_organikplnt');
    }
};
