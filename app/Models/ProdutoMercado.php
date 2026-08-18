<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ProdutoMercado extends Model
{
    protected $table = 'produtos_mercado';
    protected $fillable = [
        'categoria_id', 'produto_id', 'nome', 'descricao', 'valor', 'valor_anterior',
        'imagem', 'codigo_barras', 'referencia', 'unidade', 'status', 'destaque', 'estoque',
    ];

    public function categoria()
    {
        return $this->belongsTo(CategoriaMercado::class, 'categoria_id');
    }

    public function produto()
    {
        return $this->belongsTo(Produto::class, 'produto_id');
    }
}
