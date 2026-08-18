<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CategoriaMercado extends Model
{
    protected $table = 'categorias_mercado';
    protected $fillable = ['nome', 'descricao', 'path', 'status'];
    public function produtos()
    {
        return $this->hasMany(ProdutoMercado::class, 'categoria_id');
    }
}
