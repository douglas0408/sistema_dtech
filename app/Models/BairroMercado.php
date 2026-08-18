<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BairroMercado extends Model
{
    protected $table = 'bairros_mercado';
    protected $fillable = ['nome', 'valor_entrega', 'ativo'];
}
