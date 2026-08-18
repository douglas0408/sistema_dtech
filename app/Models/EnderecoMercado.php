<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class EnderecoMercado extends Model
{
    protected $table = 'enderecos_mercado';
    protected $fillable = [
        'cliente_id', 'rua', 'numero', 'bairro', 'bairro_id', 'cep',
        'referencia', 'latitude', 'longitude', 'cidade', 'uf'
    ];

    public function cliente()
    {
        return $this->belongsTo(ClienteMercado::class, 'cliente_id');
    }

    public function bairroRel()
    {
        return $this->belongsTo(BairroMercado::class, 'bairro_id');
    }

    public function bairroNome()
    {
        if ($this->bairro_id > 0) {
            $b = BairroMercado::find($this->bairro_id);
            return $b ? $b->nome : ($this->bairro ?: '—');
        }
        return $this->bairro ?: '—';
    }

    public function bairroComValor()
    {
        if ($this->bairro_id > 0) {
            $b = BairroMercado::find($this->bairro_id);
            if ($b) {
                return $b->nome . ', R$ ' . number_format($b->valor_entrega, 2, ',', '.');
            }
        }
        return $this->bairro ?: '—';
    }
}
