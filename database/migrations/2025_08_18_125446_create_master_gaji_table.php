<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMasterGajiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('master_gaji', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->unique();
            $table->string('nama');
            $table->decimal('gaji_dasar', 15, 2)->default(0);
            $table->decimal('honorium', 15, 2)->default(0);
            $table->decimal('honorer', 15, 2)->default(0);
            $table->decimal('tarif_grade_p1', 15, 2)->nullable();
            $table->decimal('t_posisi_p2_1a', 15, 2)->nullable();
            $table->decimal('t_posisi_p2_1b', 15, 2)->nullable();
            $table->decimal('t_lokasi', 15, 2)->nullable();
            $table->decimal('t_perumahan', 15, 2)->nullable();
            $table->decimal('t_transportasi', 15, 2)->nullable();
            $table->decimal('t_komunikasi', 15, 2)->nullable();
            $table->decimal('dplk_dibayar_perusahaan', 15, 2)->nullable();

            $table->string('tunjangan_lainnya1_uraian')->nullable();
            $table->decimal('tunjangan_lainnya1_rupiah', 15, 2)->nullable();
            $table->string('tunjangan_lainnya2_uraian')->nullable();
            $table->decimal('tunjangan_lainnya2_rupiah', 15, 2)->nullable();
            $table->string('tunjangan_lainnya3_uraian')->nullable();
            $table->decimal('tunjangan_lainnya3_rupiah', 15, 2)->nullable();
            $table->string('tunjangan_lainnya4_uraian')->nullable();
            $table->decimal('tunjangan_lainnya4_rupiah', 15, 2)->nullable();

            $table->decimal('jp_perusahaan_persen', 5, 2)->nullable();
            $table->decimal('jp_perusahaan_rupiah', 15, 2)->nullable();
            $table->decimal('jkm_perusahaan_persen', 5, 2)->nullable();
            $table->decimal('jkm_perusahaan_rupiah', 15, 2)->nullable();
            $table->decimal('jkk_perusahaan_persen', 5, 2)->nullable();
            $table->decimal('jkk_perusahaan_rupiah', 15, 2)->nullable();
            $table->decimal('jht_perusahaan_persen', 5, 2)->nullable();
            $table->decimal('jht_perusahaan_rupiah', 15, 2)->nullable();
            $table->decimal('bpjs_kes_perusahaan_persen', 5, 2)->nullable();


            $table->decimal('jp_pegawai_persen', 5, 2)->nullable();
            $table->decimal('jp_pegawai_rupiah', 15, 2)->nullable();
            $table->decimal('jht_pegawai_persen', 5, 2)->nullable();
            $table->decimal('jht_pegawai_rupiah', 15, 2)->nullable();
            $table->decimal('bpjs_kes_pegawai_persen', 5, 2)->nullable();

            $table->decimal('potongan_koperasi', 15, 2)->nullable();
            $table->decimal('potongan_bazis', 15, 2)->nullable();
            $table->decimal('dplk_persero', 15, 2)->nullable();
            $table->decimal('dplk_dibayar_pegawai_persen', 5, 2)->nullable();
            $table->decimal('pot_dplk_pribadi', 15, 2)->nullable();
            $table->decimal('cop_kendaraan', 15, 2)->nullable();
            $table->decimal('iuran_peserta', 15, 2)->nullable();
            $table->decimal('potongan_brpr', 15, 2)->nullable();
            $table->decimal('sewa_mess', 15, 2)->nullable();
            $table->decimal('potongan_qurban', 15, 2)->nullable();
            $table->decimal('potongan_arisan', 15, 2)->nullable();


            $table->string('pot_lainnya1_uraian')->nullable();
            $table->decimal('pot_lainnya1_rupiah', 15, 2)->nullable();
            $table->string('pot_lainnya2_uraian')->nullable();
            $table->decimal('pot_lainnya2_rupiah', 15, 2)->nullable();
            $table->string('pot_lainnya3_uraian')->nullable();
            $table->decimal('pot_lainnya3_rupiah', 15, 2)->nullable();
            $table->string('pot_lainnya4_uraian')->nullable();
            $table->decimal('pot_lainnya4_rupiah', 15, 2)->nullable();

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
        Schema::dropIfExists('master_gaji');
    }
}
