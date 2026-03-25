<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEducationLevelByUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('education_level_by_user', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            $table->integer('id_user')->unsigned();
            $table->integer('id_education_level')->unsigned();
            $table->string('university_name');
            $table->string('career_title');
            /* ------------------------------------ */
            $table->timestamps();
            $table->softDeletes();
            /* Relations ----------------------------------------------------------------- */
            $table->foreign('id_user')->references('id')->on('users');
            $table->foreign('id_education_level')->references('id')->on('education_level');
            /* --------------------------------------------------------------------------- */
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('education_level_by_user');
    }
}
