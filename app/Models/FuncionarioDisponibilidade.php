<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class FuncionarioDisponibilidade extends Model
{
    protected $table = 'funcionario_disponibilidades';
    protected $fillable = ['funcionario_id', 'dia_semana', 'hora_inicio', 'hora_fim', 'ativo'];

    public static function nomeDia($d)
    {
        $n = ['Domingo','Segunda','Terça','Quarta','Quinta','Sexta','Sábado'];
        return $n[(int)$d] ?? '';
    }
}
