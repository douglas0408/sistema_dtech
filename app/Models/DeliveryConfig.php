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
        'informar_motoboy_frente',
        'modo_controle_pedido',
        'gestao_delivery_pdv',
        'texto_banner_destaque',
        'texto_boas_vindas'
    ];

    /**
     * Divide o nome de exibição em partes (ex: "DTECH DELIVERY")
     * nomeExib(0) = primeira palavra | nomeExib(1) = segunda palavra
     */
    public function nomeExib($pos = 0)
    {
        $nome = trim($this->nome_exibicao_web ?? '');
        if ($nome === '') {
            return '';
        }

        $partes = preg_split('/\s+/', $nome);

        return $partes[$pos] ?? '';
    }

    /**
     * tela = controle na cozinha (itens pendentes)
     * impressao = controle por impressao (nao usa tela de producao)
     */
    public function isModoImpressao()
    {
        return ($this->modo_controle_pedido ?? 'tela') === 'impressao';
    }

    public function isModoTela()
    {
        return !$this->isModoImpressao();
    }
}
