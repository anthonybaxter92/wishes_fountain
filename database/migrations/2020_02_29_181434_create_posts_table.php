<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            $table->integer('id_module')->unsigned();
            $table->integer('id_submodule')->unsigned();
            $table->integer('id_user')->unsigned();
            $table->string('title');
            $table->string('description',500);
            /* ------------------------------------ */
            $table->timestamps();
            $table->softDeletes();

            /* Relations ----------------------------------------------------------------- */
            $table->foreign('id_module')->references('id')->on('modules');
            $table->foreign('id_submodule')->references('id')->on('submodules');
            $table->foreign('id_user')->references('id')->on('users');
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
        Schema::dropIfExists('post');
    }
}
