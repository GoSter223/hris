<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTunjanganCutiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tunjangan_cuti', function (Blueprint $table) {
            $table->id();
            $table->string('blth'); 
            $table->string('nip');
            $table->string('nama_pegawai');
            $table->string('periode_masa_kerja')->nullable(); 
            $table->string('sub_periode_masa_kerja_awal')->nullable(); 
            $table->string('sub_periode_masa_kerja_akhir')->nullable(); 
            $table->decimal('rupiah', 15, 2)->nullable();
            $table->string('bank')->nullable();
            $table->string('rekening')->nullable();
            $table->string('atas_nama')->nullable();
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
        Schema::dropIfExists('tunjangan_cuti');
    }
}
