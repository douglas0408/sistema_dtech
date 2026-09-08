<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ContatoAgendamento extends Model
{
    protected $table = 'contato_agendamentos';
    protected $fillable = ['nome','email','telefone','mensagem','status','resposta'];
}
