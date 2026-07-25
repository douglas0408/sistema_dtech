<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQzTrayFieldsToConfigCaixas extends Migration
{
    public function up()
    {
        Schema::table('config_caixas', function (Blueprint $table) {
            if (!Schema::hasColumn('config_caixas', 'qz_ativo')) {
                $table->boolean('qz_ativo')->default(0)->after('impressora_modelo');
            }
            if (!Schema::hasColumn('config_caixas', 'impressora_nome')) {
                $table->string('impressora_nome', 120)->nullable()->after('qz_ativo');
            }
            if (!Schema::hasColumn('config_caixas', 'impressora_marca')) {
                $table->string('impressora_marca', 60)->nullable()->default('generica')->after('impressora_nome');
            }
        });
    }

    public function down()
    {
        Schema::table('config_caixas', function (Blueprint $table) {
            $cols = [];
            foreach (['qz_ativo', 'impressora_nome', 'impressora_marca'] as $c) {
                if (Schema::hasColumn('config_caixas', $c)) $cols[] = $c;
            }
            if ($cols) $table->dropColumn($cols);
        });
    }
}
