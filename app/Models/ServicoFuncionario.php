<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ServicoFuncionario extends Model
{
    protected $table = 'servico_funcionario';
    protected $fillable = ['servico_id', 'funcionario_id'];
}
