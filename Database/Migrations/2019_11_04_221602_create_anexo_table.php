<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnexoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_anexo', function (Blueprint $table) {
            $table->uuid('id_anexo');
            $table->primary('id_anexo');

            $table->uuid('id_config');
            $table->foreign('id_config')->references('id_config')->on('tb_config');


            $table->uuid('id_referencia');

            $table->string('no_anexo', 200);
            $table->string('no_hash', 200);
            $table->string('tp_anexo', 200);

            $table->bigInteger('nu_tamanho');

            $table->timestamp('dt_exclusao')->nullable();
            $table->timestamp('dt_alteracao')->useCurrent();
            $table->integer('id_usuario')->useCurrent();
            $table->foreign('id_usuario')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_anexo');
    }
}
