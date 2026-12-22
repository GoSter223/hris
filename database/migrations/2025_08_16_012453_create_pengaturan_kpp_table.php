<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengaturan_kpp', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kpp');
            $table->text('alamat_1');
            $table->text('alamat_2')->nullable();
            $table->string('telepon')->nullable();
            $table->string('email')->nullable();
            $table->string('npwp_pemotong');
            $table->string('nama_pemotong');
            $table->string('npwp_pejabat');
            $table->string('nama_pejabat');
            $table->string('jabatan_penandatangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaturan_kpp');
    }
};
