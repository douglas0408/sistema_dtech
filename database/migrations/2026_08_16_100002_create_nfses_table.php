<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNfsesTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('nfses')) {
            return;
        }
        Schema::create('nfses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('ordem_servico_id')->unsigned();
            $table->integer('cliente_id')->unsigned()->nullable();
            $table->integer('numero')->default(0);
            $table->string('serie', 5)->default('1');
            $table->string('codigo_verificacao', 50)->nullable();
            $table->string('chave', 60)->nullable();
            $table->string('status', 30)->default('rascunho');
            // rascunho | pendente_envio | autorizada | rejeitada | cancelada
            $table->decimal('valor_servicos', 12, 2)->default(0);
            $table->decimal('valor_deducoes', 12, 2)->default(0);
            $table->decimal('base_calculo', 12, 2)->default(0);
            $table->decimal('aliquota_iss', 5, 2)->default(0);
            $table->decimal('valor_iss', 12, 2)->default(0);
            $table->decimal('valor_liquido', 12, 2)->default(0);
            $table->boolean('iss_retido')->default(0);
            $table->tinyInteger('ambiente')->default(2);
            $table->text('discriminacao')->nullable();
            $table->longText('payload_json')->nullable();
            $table->longText('xml')->nullable();
            $table->string('protocolo', 80)->nullable();
            $table->text('mensagem')->nullable();
            $table->timestamp('data_emissao')->nullable();
            $table->timestamps();

            $table->foreign('ordem_servico_id')->references('id')->on('ordem_servicos');
        });
    }

    public function down()
    {
        Schema::dropIfExists('nfses');
    }
}
