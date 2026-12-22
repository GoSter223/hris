<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSuplisiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('suplisi', function (Blueprint $table) {
            $table->id();
            $table->string('nip');
            $table->string('nama_pegawai');
            $table->string('bulan'); 
            $table->decimal('gaji', 15, 2)->nullable();
            $table->decimal('p2_1a', 15, 2)->nullable();
            $table->decimal('p2_1b', 15, 2)->nullable();
            $table->decimal('tunjangan_lokasi', 15, 2)->nullable();
            $table->decimal('tunjangan_perumahan', 15, 2)->nullable();
            $table->decimal('tunjangan_transportasi', 15, 2)->nullable();
            $table->decimal('bantuan_pulsa', 15, 2)->nullable();
            $table->decimal('cuti', 15, 2)->nullable();
            $table->decimal('thr', 15, 2)->nullable();
            $table->decimal('iks', 15, 2)->nullable();
            $table->decimal('ikp', 15, 2)->nullable();
            $table->decimal('winduan', 15, 2)->nullable();
            $table->decimal('honorarium_eo', 15, 2)->nullable();
            $table->decimal('total', 15, 2)->nullable();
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
        Schema::dropIfExists('suplisi');
    }
}
