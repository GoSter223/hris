<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateThrTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('thr', function (Blueprint $table) {
            $table->id();
            $table->string('blth'); 
            $table->string('nip');
            $table->string('nama_pegawai');
            $table->integer('jenis_thr'); 
            $table->string('agama')->nullable();
            $table->decimal('koef', 8, 2)->nullable();
            $table->decimal('p1', 15, 2)->nullable();
            $table->decimal('thr_amount', 15, 2)->nullable(); 
            $table->string('bulan_awal')->nullable(); 
            $table->string('bulan_akhir')->nullable(); 
            $table->integer('jumlah_bulan')->nullable();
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
        Schema::dropIfExists('thr');
    }
}
