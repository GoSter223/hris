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
        Schema::create('riwayat_kalkulasi_pajak', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('pegawai_id')->constrained('pegawai')->cascadeOnDelete();
            $table->string('nama_pegawai');
            $table->foreignId('kpp_id')->constrained('pengaturan_kpp')->cascadeOnDelete();
            $table->integer('tahun_pajak');
            $table->integer('bulan_pajak');
            $table->enum('tipe_kalkulasi', ['BEBAN_PPH', 'SPT_MASA', 'SPT_TAHUNAN', 'SPT_TAHUNAN_MANUAL']);
            $table->integer('nomor_urut');

            // Komponen Penghasilan
            $table->decimal('gaji', 15, 2)->default(0);
            $table->decimal('tunjangan_pph', 15, 2)->default(0);
            $table->decimal('tunjangan_lainnya', 15, 2)->default(0);
            $table->decimal('honorarium', 15, 2)->default(0);
            $table->decimal('benefit', 15, 2)->default(0);
            $table->decimal('natura', 15, 2)->default(0);
            $table->decimal('penghasilan_non_rutin', 15, 2)->default(0);

            // Perhitungan Rutin (Bulan & Disetahunkan)
            $table->decimal('rutin_bruto_bulan', 15, 2)->default(0);
            $table->decimal('rutin_biaya_jabatan_bulan', 15, 2)->default(0);
            $table->decimal('rutin_iuran_pensiun_bulan', 15, 2)->default(0);

            $table->decimal('rutin_bruto_disetahunkan', 15, 2)->default(0);
            $table->decimal('rutin_biaya_jabatan_disetahunkan', 15, 2)->default(0);
            $table->decimal('rutin_iuran_pensiun_disetahunkan', 15, 2)->default(0);
            $table->decimal('rutin_biaya_pengangguran_disetahunkan', 15, 2)->default(0);
            $table->decimal('rutin_netto_disetahunkan', 15, 2)->default(0);

            // Perhitungan Total (Rutin + Non Rutin)
            $table->decimal('total_bruto', 15, 2)->default(0);
            $table->decimal('total_biaya_jabatan', 15, 2)->default(0);
            $table->decimal('total_iuran_pensiun', 15, 2)->default(0);
            $table->decimal('total_biaya_pengangguran', 15, 2)->default(0);
            $table->decimal('total_netto', 15, 2)->default(0);

            // Tahapan Perhitungan PPh
            $table->decimal('netto_masa_sebelumnya', 15, 2)->default(0);
            $table->decimal('netto_untuk_pkp', 15, 2)->default(0);
            $table->decimal('ptkp', 15, 2)->default(0);
            $table->decimal('pkp', 15, 2)->default(0);
            $table->decimal('pph_setahun', 15, 2)->default(0);
            $table->decimal('pph_sudah_dipotong', 15, 2)->default(0);
            $table->decimal('pph_terutang_setahun', 15, 2)->default(0);

            // PPh Terutang Bulan Ini
            $table->decimal('pph_terutang_rutin_bulan_ini', 15, 2)->default(0);
            $table->decimal('pph_terutang_non_rutin_bulan_ini', 15, 2)->default(0);
            $table->decimal('pph_terutang_total_bulan_ini', 15, 2)->default(0);
            $table->decimal('beban_pph', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_kalkulasi_pajak');
    }
};
