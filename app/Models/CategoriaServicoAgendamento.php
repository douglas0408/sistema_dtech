<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CategoriaServicoAgendamento extends Model
{
    protected $table = 'categoria_servico_agendamentos';
    protected $fillable = ['nome', 'path', 'status'];

    public function servicos()
    {
        return $this->hasMany(ServicoAgendamento::class, 'categoria_id', 'id');
    }
}
