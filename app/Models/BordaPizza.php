<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class BordaPizza extends Model
{
	protected $table = 'borda_pizzas';

	protected $fillable = [
		'tamanho_id', 'complemento_id', 'valor'
	];

	public function complemento(){
		return $this->belongsTo(ComplementoDelivery::class, 'complemento_id');
	}

	public function tamanho(){
		return $this->belongsTo(TamanhoPizza::class, 'tamanho_id');
	}

	public static function garantirTabela(){
		try{
			if(!Schema::hasTable('borda_pizzas')){
				Schema::create('borda_pizzas', function($table){
					$table->increments('id');
					$table->unsignedInteger('tamanho_id');
					$table->unsignedInteger('complemento_id');
					$table->decimal('valor', 10, 2)->default(0);
					$table->timestamps();
				});
			}
			if(Schema::hasTable('item_pedido_complemento_deliveries') && !Schema::hasColumn('item_pedido_complemento_deliveries', 'valor')){
				Schema::table('item_pedido_complemento_deliveries', function($table){
					$table->decimal('valor', 10, 2)->nullable();
				});
			}
		}catch(\Throwable $e){}
	}
}
