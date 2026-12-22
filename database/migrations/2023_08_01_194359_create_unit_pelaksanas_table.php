<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('unit_pelaksana', function (Blueprint $table) {
            $table->bigIncrements('id_unit_pelaksana');
            $table->string('nama_unit_pelaksana', 255)->unique();
            $table->string('alamat')->nullable();
            $table->string('nomor_telepon', 20)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Kembalikan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('unit_pelaksana');
    }
};
