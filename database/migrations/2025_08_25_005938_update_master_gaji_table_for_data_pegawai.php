<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Import DB facade

class UpdateMasterGajiTableForDataPegawai extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('master_gaji', function (Blueprint $table) {
            $table->unsignedBigInteger('data_pegawai_hris_id')->nullable()->after('id');

            if (Schema::hasColumn('master_gaji', 'nip')) {
                $table->dropColumn('nip');
            }
            if (Schema::hasColumn('master_gaji', 'nama')) {
                $table->dropColumn('nama');
            }
            // $table->foreign('data_pegawai_hris_id')->references('id')->on('data_pegawai_hris')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('master_gaji', function (Blueprint $table) {
            // Drop foreign key dan kolom jika ada
            if (Schema::hasColumn('master_gaji', 'data_pegawai_hris_id')) {
                // try {
                //     $table->dropForeign(['data_pegawai_hris_id']);
                // } catch (\Exception $e) {
                //     // Ignore error if foreign key doesn't exist
                // }
                $table->dropColumn('data_pegawai_hris_id');
            }

            // Tambah kolom nip jika belum ada
            if (!Schema::hasColumn('master_gaji', 'nip')) {
                $table->string('nip')->nullable()->after('id');
            }
            // Tambah kolom nama jika belum ada
            if (!Schema::hasColumn('master_gaji', 'nama')) {
                $table->string('nama')->nullable()->after('nip');
            }
        });
    }
}
