<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	public function up(): void
	{
		Schema::table('pegawai', function (Blueprint $table) {
			if (!Schema::hasColumn('pegawai', 'nip')) {
				$table->string('nip')->nullable()->after('nama');
			}
			if (!Schema::hasColumn('pegawai', 'start_date')) {
				$table->date('start_date')->nullable()->after('tanggal_bergabung');
			}
			if (!Schema::hasColumn('pegawai', 'end_date')) {
				$table->date('end_date')->nullable()->after('start_date');
			}

			// Relasi master data
			if (!Schema::hasColumn('pegawai', 'keterangan_mutasi_id')) {
				$table->unsignedInteger('keterangan_mutasi_id')->nullable()->after('jenis_mutasi');
			}
			if (!Schema::hasColumn('pegawai', 'grade_id')) {
				$table->unsignedInteger('grade_id')->nullable()->after('grade');
			}
			if (!Schema::hasColumn('pegawai', 'title_id')) {
				$table->unsignedInteger('title_id')->nullable()->after('nama');
			}
			if (!Schema::hasColumn('pegawai', 'gelar_depan_id')) {
				$table->unsignedInteger('gelar_depan_id')->nullable()->after('title_id');
			}
			if (!Schema::hasColumn('pegawai', 'gelar_belakang_id')) {
				$table->unsignedInteger('gelar_belakang_id')->nullable()->after('gelar_depan_id');
			}

			// Data pribadi
			if (!Schema::hasColumn('pegawai', 'known_as')) {
				$table->string('known_as')->nullable()->after('nama');
			}
			if (!Schema::hasColumn('pegawai', 'tempat_lahir')) {
				$table->string('tempat_lahir')->nullable()->after('ttl');
			}
			if (!Schema::hasColumn('pegawai', 'tanggal_lahir')) {
				$table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
			}
			if (!Schema::hasColumn('pegawai', 'negara_kelahiran_id')) {
				$table->unsignedInteger('negara_kelahiran_id')->nullable()->after('tanggal_lahir');
			}
			if (!Schema::hasColumn('pegawai', 'jenis_kelamin_id')) {
				$table->unsignedInteger('jenis_kelamin_id')->nullable()->after('negara_kelahiran_id');
			}
			if (!Schema::hasColumn('pegawai', 'agama_id')) {
				$table->unsignedInteger('agama_id')->nullable()->after('jenis_kelamin_id');
			}
			if (!Schema::hasColumn('pegawai', 'status_nikah_id')) {
				$table->unsignedInteger('status_nikah_id')->nullable()->after('agama_id');
			}
			if (!Schema::hasColumn('pegawai', 'tanggal_nikah')) {
				$table->date('tanggal_nikah')->nullable()->after('status_nikah_id');
			}
			if (!Schema::hasColumn('pegawai', 'kewarganegaraan_id')) {
				$table->unsignedInteger('kewarganegaraan_id')->nullable()->after('tanggal_nikah');
			}
			if (!Schema::hasColumn('pegawai', 'gol_darah_id')) {
				$table->unsignedInteger('gol_darah_id')->nullable()->after('kewarganegaraan_id');
			}
			if (!Schema::hasColumn('pegawai', 'suku_id')) {
				$table->unsignedInteger('suku_id')->nullable()->after('gol_darah_id');
			}

			// DPLK & BPJS
			if (!Schema::hasColumn('pegawai', 'jenis_dplk_id')) {
				$table->unsignedInteger('jenis_dplk_id')->nullable()->after('suku_id');
			}
			if (!Schema::hasColumn('pegawai', 'id_dplk')) {
				$table->string('id_dplk')->nullable()->after('jenis_dplk_id');
			}
			if (!Schema::hasColumn('pegawai', 'bank_dplk')) {
				$table->string('bank_dplk')->nullable()->after('id_dplk');
			}
			if (!Schema::hasColumn('pegawai', 'no_bpjs_kesehatan')) {
				$table->string('no_bpjs_kesehatan')->nullable()->after('bank_dplk');
			}
			if (!Schema::hasColumn('pegawai', 'no_bpjs_ketenagakerjaan')) {
				$table->string('no_bpjs_ketenagakerjaan')->nullable()->after('no_bpjs_kesehatan');
			}

			// Bank payroll
			if (!Schema::hasColumn('pegawai', 'bank_payroll')) {
				$table->string('bank_payroll')->nullable()->after('bank');
			}
			if (!Schema::hasColumn('pegawai', 'status_integrasi')) {
				$table->string('status_integrasi', 32)->nullable()->after('atas_nama');
			}

			// Nomor telepon
			if (!Schema::hasColumn('pegawai', 'phone_utama')) {
				$table->string('phone_utama')->nullable()->after('phone');
			}
			if (!Schema::hasColumn('pegawai', 'phone_cadangan_1')) {
				$table->string('phone_cadangan_1')->nullable()->after('phone_utama');
			}
			if (!Schema::hasColumn('pegawai', 'phone_cadangan_2')) {
				$table->string('phone_cadangan_2')->nullable()->after('phone_cadangan_1');
			}
			if (!Schema::hasColumn('pegawai', 'phone_cadangan_3')) {
				$table->string('phone_cadangan_3')->nullable()->after('phone_cadangan_2');
			}
			if (!Schema::hasColumn('pegawai', 'phone_darurat')) {
				$table->string('phone_darurat')->nullable()->after('phone_cadangan_3');
			}

			// Identitas kependudukan/perpajakan
			if (!Schema::hasColumn('pegawai', 'nik')) {
				$table->string('nik')->nullable()->after('nip');
			}
			if (!Schema::hasColumn('pegawai', 'npwp')) {
				$table->string('npwp')->nullable()->after('nik');
			}
		});
	}

	public function down(): void
	{
		Schema::table('pegawai', function (Blueprint $table) {
			$table->dropColumn([
				'nip','start_date','end_date',
				'keterangan_mutasi_id','grade_id','title_id','gelar_depan_id','gelar_belakang_id',
				'known_as','tempat_lahir','tanggal_lahir','negara_kelahiran_id','jenis_kelamin_id','agama_id','status_nikah_id','tanggal_nikah','kewarganegaraan_id','gol_darah_id','suku_id',
				'jenis_dplk_id','id_dplk','bank_dplk','no_bpjs_kesehatan','no_bpjs_ketenagakerjaan',
				'bank_payroll','status_integrasi',
				'phone_utama','phone_cadangan_1','phone_cadangan_2','phone_cadangan_3','phone_darurat',
				'nik','npwp'
			]);
		});
	}
};


