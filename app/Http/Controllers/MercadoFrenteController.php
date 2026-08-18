<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MercadoConfig;
use App\Models\CategoriaMercado;
use App\Models\ProdutoMercado;
use App\Models\ClienteMercado;
use App\Models\BairroMercado;
use App\Models\PedidoMercado;
use App\Models\ItemPedidoMercado;
use App\Models\EnderecoMercado;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

require_once __DIR__ . '/../../Helpers/EnvModulo.php';

class MercadoFrenteController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!session('user_logged')) {
                return redirect('/login');
            }
            if (function_exists('env_modulo_ativo') && !env_modulo_ativo('DELIVERY_MERCADO')) {
                session()->flash('mensagem_erro', 'Módulo Mercado desativado.');
                return redirect('/');
            }
            return $next($request);
        });
    }

    private function config()
    {
        return MercadoConfig::first();
    }

    public function frente()
    {
        $config = $this->config();
        if (!$config) {
            session()->flash('mensagem_erro', 'Configure o mercado em /configMercado');
            return redirect('/configMercado');
        }

        $produtos = ProdutoMercado::with('categoria')
            ->where('status', 1)
            ->orderBy('nome')
            ->get();

        $destaques = ProdutoMercado::where('status', 1)->where('destaque', 1)->orderBy('nome')->limit(12)->get();
        $categorias = CategoriaMercado::where('status', 1)->orderBy('nome')->get();
        $clientes = ClienteMercado::where('ativo', 1)->orderBy('nome')->get();
        $bairros = Schema::hasTable('bairros_mercado')
            ? BairroMercado::where('ativo', 1)->orderBy('nome')->get()
            : collect([]);

        // pedidos abertos (nv) para continuar
        $abertos = PedidoMercado::where('estado', 'nv')
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        return view('mercado.frente.index')
            ->with('config', $config)
            ->with('produtos', $produtos)
            ->with('destaques', $destaques)
            ->with('categorias', $categorias)
            ->with('clientes', $clientes)
            ->with('bairros', $bairros)
            ->with('abertos', $abertos)
            ->with('title', 'Frente de Pedido — Mercado');
    }

    public function abrirPedido(Request $request)
    {
        $clienteId = $request->cliente_id;
        if (!$clienteId) {
            return response()->json(['erro' => 'Selecione o cliente'], 422);
        }

        $aberto = PedidoMercado::where('estado', 'nv')->where('cliente_id', $clienteId)->first();
        if ($aberto) {
            return response()->json(['pedido_id' => $aberto->id, 'existente' => true]);
        }

        $cli = ClienteMercado::findOrFail($clienteId);
        $data = [
            'cliente_id' => $cli->id,
            'valor_total' => 0,
            'taxa_entrega' => 0,
            'desconto' => 0,
            'forma_pagamento' => '',
            'troco_para' => 0,
            'observacao' => '',
            'telefone' => $cli->telefone,
            'estado' => 'nv',
            'motivo_estado' => '',
            'endereco_texto' => '',
            'bairro' => '',
            'data_registro' => date('Y-m-d H:i:s'),
            'hash' => Str::random(20),
            'tipo_entrega' => 'entrega',
            'status_pagamento' => 'na_entrega',
        ];
        try {
            $cols = Schema::getColumnListing('pedidos_mercado');
            $data = array_intersect_key($data, array_flip($cols));
        } catch (\Throwable $e) {}

        $pedido = PedidoMercado::create($data);
        return response()->json(['pedido_id' => $pedido->id, 'existente' => false]);
    }

    public function novoCliente(Request $request)
    {
        $request->validate([
            'nome' => 'required|max:120',
            'telefone' => 'required|max:30',
        ]);
        $tel = preg_replace('/\D/', '', $request->telefone);
        if (ClienteMercado::where('telefone', $tel)->exists()) {
            session()->flash('mensagem_erro', 'Telefone já cadastrado.');
            return redirect('/mercadoPedido/frente');
        }
        $cli = ClienteMercado::create([
            'nome' => $request->nome,
            'sobre_nome' => $request->sobre_nome ?? '',
            'email' => $request->email ?: ($tel . '@mercado.local'),
            'telefone' => $tel,
            'senha' => Hash::make($request->senha ?: '1234'),
            'ativo' => 1, // frente de caixa ativa direto
            'token' => '',
        ]);

        $data = [
            'cliente_id' => $cli->id,
            'valor_total' => 0,
            'taxa_entrega' => 0,
            'desconto' => 0,
            'forma_pagamento' => '',
            'troco_para' => 0,
            'observacao' => '',
            'telefone' => $tel,
            'estado' => 'nv',
            'data_registro' => date('Y-m-d H:i:s'),
            'hash' => Str::random(20),
            'tipo_entrega' => 'entrega',
            'status_pagamento' => 'na_entrega',
        ];
        try {
            $cols = Schema::getColumnListing('pedidos_mercado');
            $data = array_intersect_key($data, array_flip($cols));
        } catch (\Throwable $e) {}

        $pedido = PedidoMercado::create($data);
        return redirect('/mercadoPedido/frente/' . $pedido->id);
    }

    public function frenteComPedido($id)
    {
        $pedido = PedidoMercado::with(['itens', 'cliente'])->findOrFail($id);
        if ($pedido->estado !== 'nv') {
            return redirect('/mercadoPedido/ver/' . $pedido->id);
        }

        $config = $this->config();
        $produtos = ProdutoMercado::with('categoria')->where('status', 1)->orderBy('nome')->get();
        $categorias = CategoriaMercado::where('status', 1)->orderBy('nome')->get();
        $bairros = Schema::hasTable('bairros_mercado')
            ? BairroMercado::where('ativo', 1)->orderBy('nome')->get()
            : collect([]);

        $enderecos = EnderecoMercado::where('cliente_id', $pedido->cliente_id)->orderByDesc('id')->get();

        return view('mercado.frente.pedido')
            ->with('pedido', $pedido)
            ->with('config', $config)
            ->with('produtos', $produtos)
            ->with('categorias', $categorias)
            ->with('bairros', $bairros)
            ->with('enderecos', $enderecos)
            ->with('title', 'Pedido Mercado #' . $pedido->id);
    }

    public function addItem(Request $request, $id)
    {
        $pedido = PedidoMercado::findOrFail($id);
        if ($pedido->estado !== 'nv') {
            return redirect('/mercadoPedido/ver/' . $id);
        }
        $prod = ProdutoMercado::findOrFail($request->produto_id);
        $qtd = max(0.001, (float) ($request->quantidade ?: 1));

        ItemPedidoMercado::create([
            'pedido_id' => $pedido->id,
            'produto_mercado_id' => $prod->id,
            'nome_produto' => $prod->nome,
            'quantidade' => $qtd,
            'valor' => $prod->valor,
            'observacao' => $request->observacao ?? '',
            'status' => 0,
        ]);

        $this->recalc($pedido);
        if ($request->ajax()) {
            return response()->json(['ok' => true, 'total' => $pedido->fresh()->valor_total]);
        }
        return redirect('/mercadoPedido/frente/' . $id);
    }

    public function removeItem($pedidoId, $itemId)
    {
        $pedido = PedidoMercado::findOrFail($pedidoId);
        ItemPedidoMercado::where('pedido_id', $pedidoId)->where('id', $itemId)->delete();
        $this->recalc($pedido);
        return redirect('/mercadoPedido/frente/' . $pedidoId);
    }

    private function recalc(PedidoMercado $pedido)
    {
        $sub = ItemPedidoMercado::where('pedido_id', $pedido->id)
            ->get()
            ->reduce(function ($c, $i) {
                return $c + ($i->quantidade * $i->valor);
            }, 0);
        $pedido->valor_total = $sub + (float) ($pedido->taxa_entrega ?? 0) - (float) ($pedido->desconto ?? 0);
        $pedido->save();
    }

    public function finalizar(Request $request, $id)
    {
        $pedido = PedidoMercado::with('itens')->findOrFail($id);
        if ($pedido->itens->count() === 0) {
            session()->flash('mensagem_erro', 'Adicione ao menos um item.');
            return redirect('/mercadoPedido/frente/' . $id);
        }

        $tipo = $request->tipo_entrega === 'retirada' ? 'retirada' : 'entrega';
        $taxa = 0;
        $bairroNome = '';
        $enderecoTexto = 'Retirada no local';

        if ($tipo === 'entrega') {
            if ($request->endereco_id) {
                $end = EnderecoMercado::find($request->endereco_id);
                if ($end) {
                    $bairroNome = method_exists($end, 'bairroNome') ? $end->bairroNome() : ($end->bairro ?? '');
                    $enderecoTexto = trim($end->rua . ', ' . $end->numero . ' - ' . $bairroNome);
                    if ($end->bairro_id) {
                        $b = BairroMercado::find($end->bairro_id);
                        if ($b) {
                            $taxa = (float) $b->valor_entrega;
                            $bairroNome = $b->nome;
                        }
                        if (Schema::hasColumn('pedidos_mercado', 'bairro_id')) {
                            $pedido->bairro_id = $end->bairro_id;
                        }
                    }
                    if (Schema::hasColumn('pedidos_mercado', 'endereco_id')) {
                        $pedido->endereco_id = $end->id;
                    }
                }
            } elseif ($request->bairro_id) {
                $b = BairroMercado::find($request->bairro_id);
                if ($b) {
                    $taxa = (float) $b->valor_entrega;
                    $bairroNome = $b->nome;
                    if (Schema::hasColumn('pedidos_mercado', 'bairro_id')) {
                        $pedido->bairro_id = $b->id;
                    }
                }
                $enderecoTexto = $request->endereco_texto ?: ($bairroNome ? 'Entrega — ' . $bairroNome : 'Entrega');
            } else {
                $enderecoTexto = $request->endereco_texto ?: 'Entrega';
            }
        }

        $pedido->tipo_entrega = $tipo;
        $pedido->taxa_entrega = $taxa;
        $pedido->bairro = $bairroNome;
        $pedido->endereco_texto = $enderecoTexto;
        $pedido->forma_pagamento = $request->forma_pagamento ?: 'dinheiro';
        $pedido->observacao = $request->observacao ?? '';
        $pedido->troco_para = (float) str_replace(['.', ','], ['', '.'], $request->troco_para ?? '0');
        $pedido->estado = 'ap'; // aprovado / pronto para produção-faturamento
        $this->recalc($pedido);

        session()->flash('mensagem_sucesso', 'Pedido #' . $pedido->id . ' finalizado e aprovado.');
        return redirect('/mercadoPedido/ver/' . $pedido->id);
    }

    /** Contagem para o badge do cabeçalho */
    public function emAberto()
    {
        try {
            $q = PedidoMercado::whereIn('estado', ['nv', 'ap'])->count();
            return response()->json($q);
        } catch (\Throwable $e) {
            return response()->json(0);
        }
    }
}
