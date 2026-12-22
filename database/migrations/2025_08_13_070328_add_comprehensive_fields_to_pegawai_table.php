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
        Schema::table('pegawai', function (Blueprint $table) {
            $table->string('jenis')->nullable()->after('status_kepegawaian');
            $table->string('jenis_mutasi')->nullable()->after('jenis');
            $table->string('akses')->nullable()->after('jenis_mutasi');
            $table->string('ttl')->nullable()->after('akses');
            $table->string('penempatan')->nullable()->after('position');
            $table->string('grade')->nullable()->after('penempatan');
            $table->string('pendidikan')->nullable()->after('grade');
            $table->string('jurusan')->nullable()->after('pendidikan');
            $table->string('bank')->nullable()->after('jurusan');
            $table->string('no_rekening')->nullable()->after('bank');
            $table->string('atas_nama')->nullable()->after('no_rekening');
            $table->date('tanggal_masuk')->nullable()->after('atas_nama');
            $table->date('tanggal_capeg')->nullable()->after('tanggal_masuk');
            $table->date('tanggal_pegawai')->nullable()->after('tanggal_capeg');
            $table->string('project')->nullable()->after('tanggal_pegawai');
            $table->string('email_1')->nullable()->after('project');
            $table->string('email_2')->nullable()->after('email_1');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pegawai', function (Blueprint $table) {
            $table->dropColumn([
                'jenis',
                'jenis_mutasi',
                'akses',
                'ttl',
                'penempatan',
                'grade',
                'pendidikan',
                'jurusan',
                'bank',
                'no_rekening',
                'atas_nama',
                'tanggal_masuk',
                'tanggal_capeg',
                'tanggal_pegawai',
                'project',
                'email_1',
                'email_2'
            ]);
        });
    }
};
