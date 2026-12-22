<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTantiemTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tantiem', function (Blueprint $table) {
            $table->id();
            $table->string('tahun'); 
            $table->string('blth'); 
            $table->string('nip');
            $table->string('nama_pegawai');
            $table->string('jabatan')->nullable();
            $table->decimal('jumlah_tantiem', 15, 2)->nullable();
            $table->decimal('pph21', 15, 2)->nullable();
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
        Schema::dropIfExists('tantiem');
    }
}
