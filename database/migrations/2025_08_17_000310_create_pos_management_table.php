<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePosManagementTable extends Migration
{
	public function up(): void
	{
		Schema::create('pos_management', function (Blueprint $table) {
			$table->engine = 'InnoDB';
			$table->increments('id');
			$table->string('kode_posisi', 100)->default('');
			$table->string('nama_posisi', 255)->default('');
			$table->string('status', 20)->default('Active');
			$table->date('start_date')->nullable();
			$table->date('end_date')->nullable();
			$table->string('nip', 50)->nullable();
			$table->string('job_key', 100)->nullable();
			$table->string('job_level', 100)->nullable();
			$table->string('ftk', 50)->nullable();
			$table->unsignedInteger('posisi_kunci_id')->nullable();
			$table->string('kode_posisi_atasan_langsung', 100)->nullable();
			$table->string('nama_posisi_atasan_langsung', 255)->nullable();
			$table->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('pos_management');
	}
}


