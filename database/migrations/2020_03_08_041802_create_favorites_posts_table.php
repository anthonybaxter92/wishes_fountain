<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFavoritesPostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('favorites_posts', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            /* foreign key ----------------------- */
            $table->integer('id_user')->unsigned();
            $table->integer('id_posts')->unsigned();
            /* ----------------------------------- */
            $table->timestamps();
            $table->softDeletes();
            /* Relations ----------------------------------------------------------------- */
            $table->foreign('id_user')->references('id')->on('users');
            $table->foreign('id_posts')->references('id')->on('posts');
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
        Schema::dropIfExists('favorites_posts');
    }
}
