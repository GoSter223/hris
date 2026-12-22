<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNaturaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('natura', function (Blueprint $table) {
            $table->id();
            $table->string('tahun_realisasi'); 
            $table->string('bulan_realisasi'); 
            $table->string('nip');
            $table->string('nama_pegawai');
            $table->string('jabatan')->nullable();
            $table->decimal('cop_kendaraan', 15, 2)->nullable();
            $table->decimal('fasilitas_hp', 15, 2)->nullable();
            $table->decimal('reimburse_kesehatan', 15, 2)->nullable();
            $table->decimal('asuransi_kesehatan', 15, 2)->nullable();
            $table->decimal('sarana_kerja', 15, 2)->nullable();
            $table->decimal('sppd_manual', 15, 2)->nullable();
            $table->decimal('asuransi_purna_jabatan', 15, 2)->nullable();
            $table->decimal('medical_check_up', 15, 2)->nullable();
            $table->decimal('non_rutin_penyesuaian', 15, 2)->nullable();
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
        Schema::dropIfExists('natura');
    }
}
