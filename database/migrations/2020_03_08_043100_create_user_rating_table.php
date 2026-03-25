<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUserRatingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_rating', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            /* foreign key ----------------------- */
            $table->integer('id_user')->unsigned();
            $table->integer('id_score')->unsigned();
            $table->integer('id_post')->unsigned();
            //$table->integer('id_chapter')->unsigned();
            $table->date('date')->nullable();
            /* ----------------------------------- */
            $table->timestamps();
            $table->softDeletes();
            /* Relations ----------------------------------------------------------------- */
            $table->foreign('id_user')->references('id')->on('users');
            $table->foreign('id_score')->references('id')->on('scores');
            $table->foreign('id_post')->references('id')->on('posts');
            //$table->foreign('id_chapter')->references('id')->on('chapters');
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
        Schema::dropIfExists('user_rating');
    }
}
