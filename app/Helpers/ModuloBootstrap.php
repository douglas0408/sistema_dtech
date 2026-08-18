<?php

namespace App\Helpers;

use App\Models\DeliveryConfig;
use App\Models\MercadoConfig;
use App\Models\ConfigEcommerce;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Garante configuracoes minimas de teste quando o modulo
 * esta ativo no .env mas ainda nao foi configurado no banco.
 */
class ModuloBootstrap
{
    public static function ensureMercado()
    {
        require_once __DIR__ . '/EnvModulo.php';

        if (!env_modulo_ativo('DELIVERY_MERCADO')) {
            return null;
        }

        $delivery = self::ensureDeliveryConfig('Mercado Teste');
        $mercado = MercadoConfig::first();
        if ($mercado === null) {
            try {
                $data = [
                    'email' => 'contato@mercadoteste.local',
                    'funcionamento' => 'Segunda a Sabado — 08:00 as 20:00',
                    'descricao' => 'Mercado Teste — configuracao automatica. Edite em /configMercado.',
                    'total_de_produtos' => 0,
                    'total_de_clientes' => 0,
                    'total_de_funcionarios' => 0,
                ];
                $data = self::filterExistingColumns('mercado_configs', $data);
                $mercado = MercadoConfig::create($data);
            } catch (\Throwable $e) {
                Log::warning('ModuloBootstrap mercado: ' . $e->getMessage());
                $mercado = MercadoConfig::first();
            }
        }
        return ['delivery' => $delivery, 'mercado' => $mercado];
    }

    public static function ensureEcommerce()
    {
        require_once __DIR__ . '/EnvModulo.php';

        if (!env_modulo_ativo('ECOMMERCE')) {
            return null;
        }

        $config = ConfigEcommerce::first();
        if ($config !== null) {
            return $config;
        }

        try {
            $data = [
                'nome' => 'Loja Teste',
                'link' => '',
                'logo' => '',
                'rua' => 'Rua Teste',
                'numero' => '100',
                'bairro' => 'Centro',
                'cidade' => 'Cidade Teste',
                'cep' => '00000000',
                'telefone' => '(00) 00000-0000',
                'email' => 'contato@lojateste.local',
                'link_facebook' => '',
                'link_twiter' => '',
                'link_instagram' => '',
                'frete_gratis_valor' => 0,
                'mercadopago_public_key' => '',
                'mercadopago_access_token' => '',
                'funcionamento' => 'Segunda a Sexta — 09:00 as 18:00',
                'latitude' => '0',
                'longitude' => '0',
                'politica_privacidade' => 'Politica de privacidade de teste. Substitua em /configEcommerce.',
                'src_mapa' => '',
                'cor_principal' => '#3490dc',
                'google_api' => '',
                'tema_ecommerce' => 'ecommerce',
                'uf' => 'SC',
            ];
            $data = self::filterExistingColumns('config_ecommerces', $data);
            $config = ConfigEcommerce::create($data);
        } catch (\Throwable $e) {
            Log::warning('ModuloBootstrap ecommerce: ' . $e->getMessage());
            $config = ConfigEcommerce::first();
        }
        return $config;
    }

    public static function ensureDeliveryConfig($nomeExibicao = 'Delivery Teste')
    {
        $config = DeliveryConfig::first();
        if ($config !== null) {
            return $config;
        }
        try {
            $data = [
                'link_face' => '',
                'link_twiteer' => '',
                'link_google' => '',
                'link_instagram' => '',
                'telefone' => '(00) 00000-0000',
                'endereco' => 'Endereco de teste',
                'tempo_medio_entrega' => 60,
                'valor_entrega' => 0,
                'tempo_maximo_cancelamento' => 5,
                'nome_exibicao_web' => $nomeExibicao,
                'latitude' => '0',
                'longitude' => '0',
                'politica_privacidade' => 'Politica de teste.',
                'entrega_gratis_ate' => 0,
                'valor_km' => 0,
                'usar_bairros' => 0,
                'maximo_km_entrega' => 20,
                'maximo_adicionais' => 10,
                'maximo_adicionais_pizza' => 5,
            ];
            $table = (new DeliveryConfig())->getTable();
            $data = self::filterExistingColumns($table, $data);
            $config = DeliveryConfig::create($data);
        } catch (\Throwable $e) {
            Log::warning('ModuloBootstrap deliveryConfig: ' . $e->getMessage());
            $config = DeliveryConfig::first();
        }
        return $config;
    }

    protected static function filterExistingColumns($table, array $data)
    {
        try {
            if (!Schema::hasTable($table)) {
                return $data;
            }
            $cols = Schema::getColumnListing($table);
            $out = [];
            foreach ($data as $k => $v) {
                if (in_array($k, $cols, true)) {
                    $out[$k] = $v;
                }
            }
            return $out;
        } catch (\Throwable $e) {
            return $data;
        }
    }
}
