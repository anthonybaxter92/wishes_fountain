<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProfilePicturesByUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('profile_pictures_by_user', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            $table->integer('id_user')->unsigned();
            $table->string('picture_path');
            $table->boolean('status')->default(1);
            /* ------------------------------------ */
            $table->timestamps();
            $table->softDeletes();
            /* Relations ----------------------------------------------------------------- */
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
        Schema::dropIfExists('profile_picture_by_user');
    }
}
