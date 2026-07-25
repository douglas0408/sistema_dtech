<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddQuantidadeMinMaxToComplementoDeliveries extends Migration
{
    public function up()
    {
        Schema::table('complemento_deliveries', function (Blueprint $table) {
            if (!Schema::hasColumn('complemento_deliveries', 'quantidade_minima')) {
                $table->integer('quantidade_minima')->default(0)->after('valor');
            }
            if (!Schema::hasColumn('complemento_deliveries', 'quantidade_maxima')) {
                $table->integer('quantidade_maxima')->default(10)->after('quantidade_minima');
            }
        });
    }

    public function down()
    {
        Schema::table('complemento_deliveries', function (Blueprint $table) {
            if (Schema::hasColumn('complemento_deliveries', 'quantidade_minima')) {
                $table->dropColumn('quantidade_minima');
            }
            if (Schema::hasColumn('complemento_deliveries', 'quantidade_maxima')) {
                $table->dropColumn('quantidade_maxima');
            }
        });
    }
}
