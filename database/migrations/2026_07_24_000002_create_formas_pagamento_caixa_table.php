<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFormasPagamentoCaixaTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('formas_pagamento_caixa')) {
            Schema::create('formas_pagamento_caixa', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('usuario_id');
                $table->string('nome', 80);
                $table->string('codigo', 10)->default('99');
                $table->string('tecla', 5)->nullable();
                $table->boolean('ativo')->default(1);
                $table->integer('ordem')->default(0);
                $table->timestamps();
                $table->index('usuario_id');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('formas_pagamento_caixa');
    }
}
