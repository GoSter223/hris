<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMAgama extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m_agama', function (Blueprint $table) {
			$table->engine = 'InnoDB';
			$table->charset = 'latin1';
			$table->collation = 'latin1_swedish_ci';

			$table->increments('id');
			$table->string('id_agama', 3)->default('');
			$table->string('label', 30)->default('');
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::dropIfExists('m_agama');
	}
}



