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
        Schema::create('list_pajak', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_pegawai_hris_id')->nullable();
            // $table->foreign('data_pegawai_hris_id')->references('id')->on('data_pegawai_hris')->onDelete('cascade');
            // $table->unsignedBigInteger('pegawai_id');
            $table->timestamps();

            // $table->foreign('pegawai_id')->references('id')->on('pegawai')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('list_pajak');
    }
};
