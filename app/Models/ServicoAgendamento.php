<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ServicoAgendamento extends Model
{
    protected $table = 'servico_agendamentos';
    protected $fillable = [
        'categoria_id', 'servico_id', 'nome', 'descricao',
        'valor', 'tempo_servico', 'imagem', 'status', 'destaque',
    ];

    public function categoria()
    {
        return $this->belongsTo(CategoriaServicoAgendamento::class, 'categoria_id');
    }

    /** Cadastro principal (dados fiscais / NFS-e) */
    public function servicoPrincipal()
    {
        return $this->belongsTo(Servico::class, 'servico_id');
    }

    public function nomeExibicao()
    {
        if (!empty($this->nome)) return $this->nome;
        try {
            if ($this->servicoPrincipal) return $this->servicoPrincipal->nome;
        } catch (\Throwable $e) {}
        return 'Serviço';
    }

    public function valorExibicao()
    {
        if ($this->valor !== null && $this->valor !== '') return (float) $this->valor;
        try {
            if ($this->servicoPrincipal) return (float) $this->servicoPrincipal->valor;
        } catch (\Throwable $e) {}
        return 0;
    }

    public function tempoExibicao()
    {
        if (!empty($this->tempo_servico)) return (int) $this->tempo_servico;
        try {
            if ($this->servicoPrincipal) return (int) ($this->servicoPrincipal->tempo_servico ?? 30);
        } catch (\Throwable $e) {}
        return 30;
    }
}
