<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MotoboyMercado extends Model
{
    protected $table = 'motoboys_mercado';
    protected $fillable = ['nome', 'telefone', 'senha', 'ativo'];
}
