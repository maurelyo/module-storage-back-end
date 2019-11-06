<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConfigTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_config', function (Blueprint $table) {
            $table->uuid('id_config');
            $table->primary('id_config');
            $table->string('ds_recurso', 200)->unique();
            $table->string('tp_permitido', 200)->nullable();
            $table->boolean('in_publico')->default(true);
            $table->bigInteger('nu_tamanho_limite')->nullable();
            $table->smallInteger('nu_quantidade_limite')->nullable();
            $table->timestamp('dt_exclusao')->nullable();
            $table->timestamp('dt_alteracao')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_config');
    }
}
