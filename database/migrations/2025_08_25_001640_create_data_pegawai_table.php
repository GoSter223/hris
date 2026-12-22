<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDataPegawaiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('data_pegawai_hris', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->unique();
            $table->string('nama_pegawai');
            $table->string('jenis_pegawai')->nullable(); // Jenis (BOD, HONOR, dll)
            $table->string('jenis_mutasi')->nullable(); // Jenis Mutasi (Pegawai Baru, Pegawai Mutasi)
            $table->string('akses_device')->nullable(); // Akses Device (Android, iOS)
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('penempatan')->nullable();
            $table->string('grade')->nullable();
            $table->string('pendidikan')->nullable();
            $table->string('jurusan')->nullable();
            $table->string('bank')->nullable();
            $table->string('no_rekening')->nullable();
            $table->string('atas_nama')->nullable();
            $table->date('tgl_masuk')->nullable(); // Diubah menjadi nullable
            $table->date('tgl_capeg')->nullable();
            $table->date('tgl_pegawai')->nullable();
            $table->string('project')->nullable();
            $table->string('email1')->unique()->nullable();
            $table->string('email2')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('data_pegawai_hris');
    }
}
