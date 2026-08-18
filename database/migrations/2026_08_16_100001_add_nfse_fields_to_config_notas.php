<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNfseFieldsToConfigNotas extends Migration
{
    public function up()
    {
        Schema::table('config_notas', function (Blueprint $table) {
            if (!Schema::hasColumn('config_notas', 'inscricao_municipal')) {
                $table->string('inscricao_municipal', 20)->nullable();
            }
            if (!Schema::hasColumn('config_notas', 'numero_serie_nfse')) {
                $table->string('numero_serie_nfse', 5)->default('1');
            }
            if (!Schema::hasColumn('config_notas', 'ultimo_numero_nfse')) {
                $table->integer('ultimo_numero_nfse')->default(0);
            }
            if (!Schema::hasColumn('config_notas', 'nfse_ambiente')) {
                // 1=producao 2=homologacao (padrao nacional)
                $table->tinyInteger('nfse_ambiente')->default(2);
            }
            if (!Schema::hasColumn('config_notas', 'nfse_ativo')) {
                $table->boolean('nfse_ativo')->default(0);
            }
        });
    }

    public function down()
    {
        Schema::table('config_notas', function (Blueprint $table) {
            foreach ([
                'inscricao_municipal', 'numero_serie_nfse',
                'ultimo_numero_nfse', 'nfse_ambiente', 'nfse_ativo'
            ] as $col) {
                if (Schema::hasColumn('config_notas', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
