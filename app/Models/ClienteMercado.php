<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ClienteMercado extends Model
{
    protected $table = 'clientes_mercado';
    protected $fillable = [
        'nome', 'sobre_nome', 'telefone', 'celular', 'email', 'token', 'ativo',
        'data_token', 'senha', 'referencia'
    ];
    protected $hidden = ['senha', 'token'];

    public function enderecos()
    {
        return $this->hasMany(EnderecoMercado::class, 'cliente_id', 'id');
    }

    public function pedidos()
    {
        return $this->hasMany(PedidoMercado::class, 'cliente_id', 'id');
    }

    /** Celular ou telefone unificado para exibição */
    public function getTelefoneExibicaoAttribute()
    {
        return $this->telefone ?: ($this->celular ?? '');
    }
}
