<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePesangonTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pesangon', function (Blueprint $table) {
            $table->id();
            $table->string('blth'); 
            $table->string('nip');
            $table->string('nama_pegawai');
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
        Schema::dropIfExists('pesangon');
    }
}
