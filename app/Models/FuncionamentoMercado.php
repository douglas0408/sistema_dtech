<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class FuncionamentoMercado extends Model {
    protected $table = 'funcionamento_mercado';
    protected $fillable = ['dia','inicio','fim','ativo'];
}
