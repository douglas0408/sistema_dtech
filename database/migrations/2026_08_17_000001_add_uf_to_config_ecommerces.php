<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUfToConfigEcommerces extends Migration
{
    public function up()
    {
        if (Schema::hasTable('config_ecommerces') && !Schema::hasColumn('config_ecommerces', 'uf')) {
            Schema::table('config_ecommerces', function (Blueprint $table) {
                $table->string('uf', 2)->nullable()->default('')->after('cidade');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('config_ecommerces') && Schema::hasColumn('config_ecommerces', 'uf')) {
            Schema::table('config_ecommerces', function (Blueprint $table) {
                $table->dropColumn('uf');
            });
        }
    }
}
