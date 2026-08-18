<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servico extends Model
{
    protected $fillable = [
        'nome', 'unidade_cobranca', 'valor', 'categoria_id', 'tempo_servico', 'comissao',
        // NFS-e (padrao nacional)
        'codigo_lc116', 'codigo_tributacao_municipio', 'cnae', 'codigo_nbs',
        'aliquota_iss', 'iss_retido', 'exigibilidade_iss', 'discriminacao',
    ];

    public function categoria()
    {
        return $this->belongsTo(CategoriaServico::class, 'categoria_id');
    }

    /** Exigibilidade ISS (padrao nacional / ABRASF) */
    public static function listaExigibilidadeIss()
    {
        return [
            1 => '1 - Exigível',
            2 => '2 - Não incidência',
            3 => '3 - Isenção',
            4 => '4 - Exportação',
            5 => '5 - Imunidade',
            6 => '6 - Exigibilidade suspensa por decisão judicial',
            7 => '7 - Exigibilidade suspensa por processo administrativo',
        ];
    }

    public function prontoParaNfse()
    {
        return !empty($this->codigo_lc116) && (float) $this->aliquota_iss >= 0;
    }
}
