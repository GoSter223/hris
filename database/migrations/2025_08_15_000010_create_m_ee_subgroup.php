<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMEeSubgroup extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m_ee_subgroup', function (Blueprint $table) {
			$table->engine = 'InnoDB';
			$table->charset = 'latin1';
			$table->collation = 'latin1_swedish_ci';

			$table->increments('id');
			$table->string('kode_ee_subgroup', 300)->nullable();
			$table->string('ee_subgroup', 200)->nullable();
			$table->string('keterangan', 200)->nullable();
			$table->string('kode_ee_group', 30)->nullable();
			$table->string('ee_group', 200)->nullable();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::dropIfExists('m_ee_subgroup');
	}
}



