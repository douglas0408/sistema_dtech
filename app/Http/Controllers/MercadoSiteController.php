<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MercadoConfig;
use App\Models\CategoriaMercado;
use App\Models\ProdutoMercado;
use App\Models\PedidoMercado;
use App\Models\ItemPedidoMercado;

require_once __DIR__ . '/../../Helpers/EnvModulo.php';

class MercadoSiteController extends Controller
{
    private function config()
    {
        $c = MercadoConfig::first();
        if (!$c && env_modulo_ativo('DELIVERY_MERCADO')) {
            $c = MercadoConfig::create([
                'email' => 'contato@mercadoteste.local',
                'funcionamento' => 'Seg a Sáb 08:00 - 20:00',
                'descricao' => 'Mercado Teste',
                'nome_exibicao' => 'Mercado Teste',
                'telefone' => '(00) 00000-0000',
                'endereco' => 'Endereço de teste',
                'total_de_produtos' => 0,
                'total_de_clientes' => 0,
                'total_de_funcionarios' => 0,
            ]);
        }
        return $c;
    }

    public function index()
    {
        if (!env_modulo_ativo('DELIVERY_MERCADO')) {
            return redirect('/login');
        }
        $config = $this->config();
        $categorias = CategoriaMercado::where('status', 1)->orderBy('nome')->get();
        $destaques = ProdutoMercado::where('status', 1)->where('destaque', 1)->orderBy('nome')->limit(12)->get();
        $produtos = ProdutoMercado::where('status', 1)->orderBy('nome')->limit(24)->get();

        return view('mercado.site.index')
            ->with('config', $config)
            ->with('categorias', $categorias)
            ->with('destaques', $destaques)
            ->with('produtos', $produtos)
            ->with('title', $config->nome_exibicao ?? 'Mercado');
    }

    public function categoria($id)
    {
        if (!env_modulo_ativo('DELIVERY_MERCADO')) {
            return redirect('/login');
        }
        $config = $this->config();
        $categoria = CategoriaMercado::find($id);
        if (!$categoria) {
            return redirect('/mercado');
        }
        $produtos = ProdutoMercado::where('status', 1)->where('categoria_id', $id)->orderBy('nome')->get();
        $categorias = CategoriaMercado::where('status', 1)->orderBy('nome')->get();

        return view('mercado.site.categoria')
            ->with('config', $config)
            ->with('categoria', $categoria)
            ->with('produtos', $produtos)
            ->with('categorias', $categorias)
            ->with('title', $categoria->nome);
    }

    public function produto($id)
    {
        if (!env_modulo_ativo('DELIVERY_MERCADO')) {
            return redirect('/login');
        }
        $config = $this->config();
        $produto = ProdutoMercado::with('categoria')->find($id);
        if (!$produto || !$produto->status) {
            return redirect('/mercado');
        }
        return view('mercado.site.produto')
            ->with('config', $config)
            ->with('produto', $produto)
            ->with('title', $produto->nome);
    }
}
