<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateModulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('modules', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            $table->integer('id_type_of_component')->unsigned();
            $table->string('code',20);
            $table->string('name');
            $table->string('icon',30);
            /* ------------------------------------ */
            $table->timestamps();
            $table->softDeletes();
            
            /* Relations ----------------------------------------------------------------- */
            $table->foreign('id_type_of_component')->references('id')->on('types_of_components');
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
        Schema::dropIfExists('module');
    }
}
