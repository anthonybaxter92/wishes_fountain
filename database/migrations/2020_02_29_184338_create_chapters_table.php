<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateChaptersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('chapters', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            $table->integer('id_post')->unsigned();
            $table->string('name',300);
            $table->string('path_file',300);
            /* ------------------------------------ */
            $table->timestamps();
            $table->softDeletes();
            /* Relations ----------------------------------------------------------------- */
            $table->foreign('id_post')->references('id')->on('posts');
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
        Schema::dropIfExists('chapter');
    }
}
