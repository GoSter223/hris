<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('data_pegawai_hris', function (Blueprint $table) {
        $table->unsignedBigInteger('kd_unit_pelaksana')->nullable()->after('id');
    });
}

public function down()
{
    Schema::table('data_pegawai_hris', function (Blueprint $table) {
        $table->dropColumn('kd_unit_pelaksana');
    });
}

};
