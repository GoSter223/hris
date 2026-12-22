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
        Schema::create('bantuan_mutasi', function (Blueprint $table) {
            $table->id();
            $table->string('jarak_awal');
            $table->string('jarak_akhir');
            $table->foreignId('status_kawin_id')->constrained('status_kawin')->onDelete('cascade');
            $table->decimal('tarif', 15, 2);
            $table->decimal('level_1', 15, 2);
            $table->decimal('level_2', 15, 2);
            $table->decimal('level_3', 15, 2);
            $table->decimal('level_4', 15, 2);
            $table->decimal('level_5', 15, 2);
            $table->decimal('level_6', 15, 2);
            $table->decimal('level_7', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bantuan_mutasi');
    }
};
