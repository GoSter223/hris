<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePendMutasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pend_mutasi', function (Blueprint $table) {
            $table->id();
            $table->string('nip'); 
            $table->string('nama_pegawai'); 
            $table->string('tahun'); 
            $table->string('bulan_awal'); 
            $table->string('bulan_akhir'); 
            $table->decimal('pendapatan_netto', 15, 2)->nullable(); 
            $table->decimal('pph_terpotong', 15, 2)->nullable(); 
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
        Schema::dropIfExists('pend_mutasi');
    }
}
