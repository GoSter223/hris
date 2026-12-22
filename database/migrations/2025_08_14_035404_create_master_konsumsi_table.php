<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('konsumsi', function (Blueprint $table) {
            $table->id();
            $table->string('pengajuan');
            $table->string('pemesan');
            $table->string('jenis_acara')->nullable();
            $table->text('uraian_acara')->nullable();
            $table->text('rincian_makanan')->nullable();
            $table->text('rincian_minuman')->nullable();
            $table->date('tanggal_acara')->nullable();
            $table->string('approval1')->nullable();
            $table->string('approval2')->nullable();
            $table->string('approval3')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('konsumsi');
    }
};