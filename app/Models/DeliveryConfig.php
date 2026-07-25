<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryConfig extends Model
{
    protected $fillable = [
        'link_face',
        'link_twiteer',
        'link_google',
        'link_instagram',
        'telefone',
        'endereco',
        'tempo_medio_entrega',
        'valor_entrega',
        'tempo_maximo_cancelamento',
        'nome_exibicao_web',
        'latitude',
        'longitude',
        'politica_privacidade',
        'entrega_gratis_ate',
        'valor_km',
        'usar_bairros',
        'maximo_km_entrega',
        'maximo_adicionais',
        'maximo_adicionais_pizza',
        'separar_cozinha_delivery',
        'alerta_amarelo_delivery',
        'alerta_vermelho_delivery',
        'pedido_inteiro_producao',
        'prioridade_fila_delivery',
        'largura_card_producao',
    ];

    public function nomeExib($pos = 0)
    {
        $nome = trim($this->nome_exibicao_web ?? '');
        if ($nome === '') {
            return '';
        }
        $partes = preg_split('/\s+/', $nome);
        return $partes[$pos] ?? '';
    }

    public function pedidoInteiroProducao()
    {
        return $this->pedido_inteiro_producao == 1
            || $this->pedido_inteiro_producao === true
            || $this->pedido_inteiro_producao === '1';
    }
}
