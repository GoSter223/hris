<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProsesPayrollTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proses_payroll', function (Blueprint $table) {
            $table->id();
            $table->string('tahun'); 
            $table->string('bulan'); 

            
            $table->string('slip_gaji_path')->nullable()->comment('Path atau URL ke file PDF slip gaji');
            

            $table->string('nip'); 
            $table->string('nama'); 
            $table->string('jenis')->nullable(); 
            $table->decimal('gaji_dasar', 15, 2)->nullable(); 
            $table->decimal('honorium', 15, 2)->nullable(); 
            $table->decimal('honorer', 15, 2)->nullable(); 
            $table->decimal('tarif_grade_p1', 15, 2)->nullable(); 
            $table->decimal('p2_1a', 15, 2)->nullable(); 
            $table->decimal('p2_1b', 15, 2)->nullable(); 
            $table->decimal('t_lokasi', 15, 2)->nullable(); 
            $table->decimal('t_perumahan', 15, 2)->nullable(); 
            $table->decimal('t_transportasi', 15, 2)->nullable(); 
            $table->decimal('bantuan_pulsa', 15, 2)->nullable(); 
            $table->decimal('t_kompetensi', 15, 2)->nullable(); 

            
            $table->decimal('tunjangan1', 15, 2)->nullable();
            $table->decimal('tunjangan2', 15, 2)->nullable();
            $table->decimal('tunjangan3', 15, 2)->nullable();
            $table->decimal('tunjangan4', 15, 2)->nullable();

            $table->decimal('total_pendapatan', 15, 2)->nullable(); 

            
            $table->decimal('dplk_persero_benefit', 15, 2)->nullable();
            $table->decimal('dplk_perusahaan_benefit', 15, 2)->nullable();
            $table->decimal('jp_perusahaan_benefit', 15, 2)->nullable();
            $table->decimal('jkm_perusahaan_benefit', 15, 2)->nullable();
            $table->decimal('jkk_perusahaan_benefit', 15, 2)->nullable();
            $table->decimal('jht_perusahaan_benefit', 15, 2)->nullable();
            $table->decimal('kes_perusahaan_benefit', 15, 2)->nullable(); 

            $table->decimal('total_benefit', 15, 2)->nullable(); 
            $table->decimal('pendapatan_plus_benefit', 15, 2)->nullable(); 

            
            $table->decimal('potongan_koperasi', 15, 2)->nullable();
            $table->decimal('potongan_bazis', 15, 2)->nullable();
            $table->decimal('dplk_simponi', 15, 2)->nullable();
            $table->decimal('dplk_pribadi', 15, 2)->nullable();
            $table->decimal('cop_kendaraan', 15, 2)->nullable();
            $table->decimal('iuran_peserta', 15, 2)->nullable();
            $table->decimal('brpr', 15, 2)->nullable();
            $table->decimal('sewa_mess', 15, 2)->nullable();
            $table->decimal('qurban', 15, 2)->nullable();
            $table->decimal('arisan', 15, 2)->nullable();
            $table->decimal('jp_pegawai_potongan', 15, 2)->nullable();
            $table->decimal('jht_pegawai_potongan', 15, 2)->nullable();
            $table->decimal('kes_pegawai_potongan', 15, 2)->nullable();

            
            $table->decimal('potongan1', 15, 2)->nullable();
            $table->decimal('potongan2', 15, 2)->nullable();
            $table->decimal('potongan3', 15, 2)->nullable();
            $table->decimal('potongan4', 15, 2)->nullable();

            $table->decimal('total_potongan', 15, 2)->nullable(); 
            $table->decimal('jumlah_diterima', 15, 2)->nullable(); 
            $table->string('npwp')->nullable(); 
            $table->string('kpp')->nullable(); 
            $table->string('bank')->nullable(); 
            $table->string('rekening')->nullable(); 
            $table->string('nama_payroll')->nullable(); 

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
        Schema::dropIfExists('proses_payroll');
    }
}
