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
        Schema::create('biaya_sppd', function (Blueprint $table) {
            $table->id();
            $table->date('periode_awal');
            $table->date('periode_akhir');
            $table->foreignId('level_sppd_id')->constrained('level_sppd')->onDelete('cascade');
            $table->decimal('konsumsi', 15, 2);
            $table->decimal('loundry', 15, 2);
            $table->decimal('transportasi_lokal', 15, 2);
            $table->decimal('penginapan', 15, 2);
            $table->decimal('lumpsum_penginapan', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biaya_sppd');
    }
};
