<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePemberhentianTable extends Migration
{
	public function up(): void
	{
		Schema::create('pemberhentian', function (Blueprint $table) {
			$table->engine = 'InnoDB';
			$table->increments('id');
			$table->string('nip', 50)->default('');
			$table->string('nama', 200)->default('');
			$table->string('person_grade', 50)->nullable();
			$table->decimal('phdp_terakhir', 18, 2)->nullable();
			$table->unsignedInteger('agama_id')->nullable();
			$table->unsignedInteger('jenis_kelamin_id')->nullable();
			$table->string('nik', 30)->nullable();
			$table->unsignedInteger('jenis_dplk_id')->nullable();
			$table->string('no_peserta', 100)->nullable();
			$table->date('tgl_lahir')->nullable();
			$table->date('tgl_masuk')->nullable();
			$table->date('tgl_capeg')->nullable();
			$table->date('tgl_tetap')->nullable();
			$table->date('tgl_berhenti')->nullable();
			$table->smallInteger('tahun_pemberhentian')->nullable();
			$table->unsignedInteger('alasan_berhenti_id')->nullable();
			$table->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('pemberhentian');
	}
}


