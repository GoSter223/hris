<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	public function up(): void
	{
		Schema::table('pegawai', function (Blueprint $table) {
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
				'phone_utama', 'phone_cadangan_1', 'phone_cadangan_2', 'phone_cadangan_3', 'phone_darurat',
				'nik', 'npwp'
			]);
		});
	}
};


