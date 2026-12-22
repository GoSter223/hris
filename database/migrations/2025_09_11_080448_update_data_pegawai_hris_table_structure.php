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
        Schema::table('data_pegawai_hris', function (Blueprint $table) {
            // Drop kolom lama yang tidak digunakan
            $table->dropColumn([
                'nama_pegawai', 'jenis_pegawai', 'jenis_mutasi', 'akses_device',
                'tanggal_lahir', 'jabatan', 'penempatan', 'grade', 'pendidikan',
                'jurusan', 'bank', 'no_rekening', 'atas_nama', 'tgl_pegawai',
                'project', 'email1', 'email2'
            ]);
            
            // Tambah kolom baru sesuai dengan struktur data_pegawai_hris.sql
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('tgl_tetap')->nullable();
            $table->string('title')->nullable();
            $table->string('nama_lengkap');
            $table->string('gelar_depan')->nullable();
            $table->string('gelar_belakang')->nullable();
            $table->string('know_as')->nullable();
            $table->date('tgl_lahir')->nullable();
            $table->string('kode_negara')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->string('id_agama')->nullable();
            $table->string('status_nikah')->nullable();
            $table->date('tgl_nikah')->nullable();
            $table->string('status_warganegara')->nullable();
            $table->string('gol_darah')->nullable();
            $table->string('suku')->nullable();
            $table->string('telepon_utama')->nullable();
            $table->string('telepon_cadangan1')->nullable();
            $table->string('telepon_cadangan2')->nullable();
            $table->string('telepon_cadangan3')->nullable();
            $table->string('telepon_darurat')->nullable();
            $table->string('jenis_dplk')->nullable();
            $table->string('id_dplk')->nullable();
            $table->string('bank_dplk')->nullable();
            $table->string('no_bpjs_kes')->nullable();
            $table->string('no_bpjs_tk')->nullable();
            $table->string('bank_payroll')->nullable();
            $table->string('an_payroll')->nullable();
            $table->string('no_rek_payroll')->nullable();
            $table->string('status_integrasi')->nullable();
            $table->string('status_edit')->nullable();
            $table->timestamp('tgl_edit')->nullable();
            $table->string('user_edit')->nullable();
            $table->text('remarks')->nullable();
            $table->text('alasan_nonaktif')->nullable();
            $table->text('alamat')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('data_pegawai_hris', function (Blueprint $table) {
            // Kembalikan kolom lama
            $table->string('nama_pegawai');
            $table->string('jenis_pegawai')->nullable();
            $table->string('jenis_mutasi')->nullable();
            $table->string('akses_device')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('penempatan')->nullable();
            $table->string('grade')->nullable();
            $table->string('pendidikan')->nullable();
            $table->string('jurusan')->nullable();
            $table->string('bank')->nullable();
            $table->string('no_rekening')->nullable();
            $table->string('atas_nama')->nullable();
            $table->date('tgl_pegawai')->nullable();
            $table->string('project')->nullable();
            $table->string('email1')->unique()->nullable();
            $table->string('email2')->nullable();
            
            // Drop kolom baru
            $table->dropColumn([
                'start_date', 'end_date', 'tgl_tetap', 'title', 'nama_lengkap',
                'gelar_depan', 'gelar_belakang', 'know_as', 'tgl_lahir',
                'kode_negara', 'jenis_kelamin', 'id_agama', 'status_nikah',
                'tgl_nikah', 'status_warganegara', 'gol_darah', 'suku',
                'telepon_utama', 'telepon_cadangan1', 'telepon_cadangan2',
                'telepon_cadangan3', 'telepon_darurat', 'jenis_dplk', 'id_dplk',
                'bank_dplk', 'no_bpjs_kes', 'no_bpjs_tk', 'bank_payroll',
                'an_payroll', 'no_rek_payroll', 'status_integrasi', 'status_edit',
                'tgl_edit', 'user_edit', 'remarks', 'alasan_nonaktif', 'alamat'
            ]);
        });
    }
};
