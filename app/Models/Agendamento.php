<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agendamento extends Model
{
    protected $fillable = [
        'funcionario_id', 'cliente_id', 'cliente_agendamento_id',
        'data', 'inicio', 'termino', 'observacao', 'total',
        'desconto', 'acrescimo', 'status', 'valor_comissao',
    ];

    public function itens()
    {
        return $this->hasMany(ItemAgendamento::class, 'agendamento_id', 'id');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function clienteAgendamento()
    {
        return $this->belongsTo(ClienteAgendamento::class, 'cliente_agendamento_id');
    }

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id');
    }

    /** Nome para exibição (webapp ou ERP) */
    public function nomeCliente()
    {
        if ($this->clienteAgendamento) {
            return $this->clienteAgendamento->nomeCompleto();
        }
        if ($this->cliente) {
            return $this->cliente->razao_social ?: $this->cliente->nome_fantasia;
        }
        return '—';
    }
}
