<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMEdata extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m_edata', function (Blueprint $table) {
			$table->engine = 'InnoDB';
			$table->charset = 'latin1';
			$table->collation = 'latin1_swedish_ci';

			$table->integer('id');
			$table->string('nama_data', 120)->default('');
			$table->string('nama_tabel', 120)->default('');
			$table->string('nama_file', 255)->default('');
			$table->string('nama_tabel_update', 60)->default('');
			$table->string('url_api', 250)->default('');
			$table->string('url', 200)->default('');
			$table->string('status', 1)->default('0');
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::dropIfExists('m_edata');
	}
}



