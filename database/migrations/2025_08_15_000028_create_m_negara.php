<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMNegara extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m_negara', function (Blueprint $table) {
			$table->engine = 'InnoDB';
			$table->charset = 'latin1';
			$table->collation = 'latin1_swedish_ci';
			$table->rowFormat = 'COMPACT';

			$table->increments('id');
			$table->string('kode_negara', 2)->default('');
			$table->string('nama_negara', 60)->default('');
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::dropIfExists('m_negara');
	}
}



