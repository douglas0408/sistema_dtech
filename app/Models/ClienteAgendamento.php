<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClienteAgendamento extends Model
{
    protected $table = 'clientes_agendamento';

    protected $fillable = [
        'nome', 'sobrenome', 'celular', 'email', 'senha',
        'token', 'email_token', 'email_confirmado', 'ativo', 'observacao',
    ];

    protected $hidden = ['senha', 'token', 'email_token'];

    public function nomeCompleto()
    {
        return trim(($this->nome ?? '').' '.($this->sobrenome ?? ''));
    }

    public function agendamentos()
    {
        return $this->hasMany(Agendamento::class, 'cliente_agendamento_id');
    }
}
