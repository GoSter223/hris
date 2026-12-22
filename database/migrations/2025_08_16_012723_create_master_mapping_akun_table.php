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
        Schema::create('master_mapping_akun', function (Blueprint $table) {
            $table->id();
            $table->string('kolom');
            $table->string('kode_akun')->unique();
            $table->text('uraian');
            $table->string('item_no')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_mapping_akun');
    }
};
