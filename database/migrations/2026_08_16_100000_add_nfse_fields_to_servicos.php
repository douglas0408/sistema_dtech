<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNfseFieldsToServicos extends Migration
{
    public function up()
    {
        Schema::table('servicos', function (Blueprint $table) {
            if (!Schema::hasColumn('servicos', 'codigo_lc116')) {
                $table->string('codigo_lc116', 10)->nullable()->after('comissao');
            }
            if (!Schema::hasColumn('servicos', 'codigo_tributacao_municipio')) {
                $table->string('codigo_tributacao_municipio', 20)->nullable();
            }
            if (!Schema::hasColumn('servicos', 'cnae')) {
                $table->string('cnae', 10)->nullable();
            }
            if (!Schema::hasColumn('servicos', 'aliquota_iss')) {
                $table->decimal('aliquota_iss', 5, 2)->default(0);
            }
            if (!Schema::hasColumn('servicos', 'iss_retido')) {
                $table->boolean('iss_retido')->default(0);
            }
            if (!Schema::hasColumn('servicos', 'exigibilidade_iss')) {
                $table->tinyInteger('exigibilidade_iss')->default(1);
            }
            if (!Schema::hasColumn('servicos', 'discriminacao')) {
                $table->string('discriminacao', 2000)->nullable();
            }
            if (!Schema::hasColumn('servicos', 'codigo_nbs')) {
                $table->string('codigo_nbs', 15)->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('servicos', function (Blueprint $table) {
            foreach ([
                'codigo_lc116', 'codigo_tributacao_municipio', 'cnae',
                'aliquota_iss', 'iss_retido', 'exigibilidade_iss',
                'discriminacao', 'codigo_nbs'
            ] as $col) {
                if (Schema::hasColumn('servicos', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
