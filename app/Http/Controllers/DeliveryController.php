<?php

namespace App\Http\Controllers;

require_once __DIR__ . '/../../Helpers/EnvModulo.php';

use Illuminate\Http\Request;
use App\Models\CategoriaProdutoDelivery;
use App\Models\ProdutoDelivery;
use App\Models\ClienteDelivery;
use Mail;
use App\Models\DeliveryConfig;
use App\Models\ProdutoPizza;
use App\Models\TamanhoPizza;
use App\Models\BordaPizza;
use App\Models\ItemPizzaPedido;
use App\Models\ItemPedidoComplementoDelivery;
use App\Models\TokenWeb;
use App\Models\CategoriaAdicional;
use Comtele\Services\TextMessageService;
use App\Rules\CelularDup;
use App\Rules\EmailDup;
use App\Models\ItemPedidoDelivery;
use App\Models\EnderecoDelivery;
use App\Models\PedidoDelivery;
use App\Models\BairroDelivery;
use App\Models\ConfigEcommerce;
use App\Models\FuncionamentoDelivery;

class DeliveryController extends Controller
{
    protected $config = null;

    public function __construct(){

        $this->config = DeliveryConfig::first();
        $delivery = getenv("DELIVERY");
        
    }

    public function index(){

        // Prioridade na raiz do sistema:
        // 1) Mercado (tabelas próprias)  2) Delivery lanchonete  3) Ecommerce  4) login
        if (function_exists('env_modulo_ativo') && env_modulo_ativo('DELIVERY_MERCADO')) {
            return redirect('/mercado');
        }

        $deliveryLancheAtivo = function_exists('env_modulo') ? env_modulo('DELIVERY', '0') : getenv('DELIVERY');
        $ecommerceAtivo = function_exists('env_modulo_ativo')
            ? env_modulo_ativo('ECOMMERCE')
            : (getenv('ECOMMERCE') == 1 || getenv('ECOMMERCE') === '1');

        if (!function_exists('env_modulo_ativo') || !env_modulo_ativo('DELIVERY')) {
            if ($ecommerceAtivo || ConfigEcommerce::first() != null) {
                return redirect('/loja');
            }
            return redirect('/login');
        }

        if ($this->config == null) {
            if ($ecommerceAtivo || ConfigEcommerce::first() != null) {
                return redirect('/loja');
            }
            return redirect('/login');
        }

        $clienteLog = session('cliente_log');
        session()->forget('tamanho_pizza');
        session()->forget('sabores');
        $categorias = CategoriaProdutoDelivery::all();
        $destaques = ProdutoDelivery::
        where('destaque', true)
        ->where('status', true)
        ->get();

        $dataHoje = date('Y-m-d');

        foreach($destaques as $d){

            $itens = ItemPedidoDelivery::
            selectRaw('DATE_FORMAT(created_at, "%Y-%m-%d") as data, quantidade')
            ->where('produto_id', $d->id)
            ->whereRaw('DATE_FORMAT(created_at, "%Y-%m-%d") = "' . $dataHoje . '"')
            ->get();

            $soma = 0;
            foreach($itens as $i){

                $soma += 2;
            }

            if($d->limite_diario <= $soma){
                $d->block = true;
            }
        }

        return view('delivery/index')
        ->with('categorias', $categorias)
        ->with('destaques', $destaques)
        ->with('config', $this->config)
        ->with('tokenJs', true)
        ->with('cliente_logado', $clienteLog['nome'] ?? '')
        ->with('title', 'INICIO');
    }

    public function filtroProduto(Request $request){

        $deliveryLancheAtivo = getenv('DELIVERY');
        $deliveryMercadoAtivo = getenv('DELIVERY_MERCADO');

        if($deliveryMercadoAtivo == 1){
            return redirect('/delivery');
        }else if($deliveryMercadoAtivo == 0 && $deliveryLancheAtivo == 0){
            return redirect('/login');
        }

        $clienteLog = session('cliente_log');
        session()->forget('tamanho_pizza');
        session()->forget('sabores');
        $categorias = CategoriaProdutoDelivery::all();
        $destaques = [];

        $dataHoje = date('Y-m-d');

        if($this->config == null || getenv("DELIVERY") == 0) {
            return redirect('/login');
        }

        $pesquisa = $request->pesquisa;



        $produtos = ProdutoDelivery::
        select('produto_deliveries.*')
        ->join('produtos', 'produtos.id', '=', 'produto_deliveries.produto_id')
        ->where('produtos.nome', 'LIKE', "%$pesquisa%")
        ->get();
        
        return view('delivery/index')
        ->with('categorias', $categorias)
        ->with('destaques', $destaques)
        ->with('produtos', $produtos)
        ->with('config', $this->config)
        ->with('pesquisa', $pesquisa)
        ->with('tokenJs', true)
        ->with('cliente_logado', $clienteLog['nome'])
        ->with('title', 'INICIO');
    }

    public function cardapio(){

        $funcionamento = $this->funcionamento();
        if(!$funcionamento['status']){
            if($funcionamento['funcionamento'] != null){
                session()->flash("message_erro", "Delivery das " .$funcionamento['funcionamento']->inicio_expediente. " às ".$funcionamento['funcionamento']->fim_expediente);

            }else{
                session()->flash("message_erro", "Não haverá delivery no dia de hoje!");
            }
            return redirect('/'); 
        }
        $value = session('cliente_log');
        if($value){
            session()->forget('tamanho_pizza');
            session()->forget('sabores');
            $categorias = CategoriaProdutoDelivery::all();

            return view('delivery/categorias')
            ->with('categorias', $categorias)
            ->with('config', $this->config)
            ->with('tokenJs', true)
            ->with('title', 'CARDÁPIO');
        }else{
            session()->flash("message_erro", "Voce precisa estar logado para comprar nossos produtos");
            return redirect('/autenticar'); 
        }
    }

    public function produtos($id){

        $funcionamento = $this->funcionamento();
        if(!$funcionamento['status']){
            if($funcionamento['funcionamento'] != null){
                session()->flash("message_erro", "Delivery das " .$funcionamento['funcionamento']->inicio_expediente. " às ".$funcionamento['funcionamento']->fim_expediente);

            }else{
                session()->flash("message_erro", "Não haverá delivery no dia de hoje!");
            }
            return redirect('/'); 
        }

        $value = session('cliente_log');
        if($value){
            $categoria = CategoriaProdutoDelivery::where('id', $id)->first();

            if(strpos(strtolower($categoria->nome), 'izza') !== false){

                $tamanhos = TamanhoPizza::all();
                return view('delivery/tipoPizza')
                ->with('tamanhos', $tamanhos)
                ->with('config', $this->config)
                ->with('categoria', $categoria)
                ->with('title', 'TIPO DA PIZZA'); 

            }else{
                return view('delivery/produtos')
                ->with('produtos', $categoria->produtos)
                ->with('categoria', $categoria)
                ->with('config', $this->config)
                ->with('title', 'PRODUTOS'); 
            }
        }
        else{
            session()->flash("message_erro", "Voce precisa estar logado para comprar nossos produtos");
            return redirect('/autenticar'); 
        }

    }

    public function verProduto($id){

        $produto = ProdutoDelivery
        ::where('id', $id)
        ->first();

        if($produto != null){
            $deliveryMercadoAtivo = getenv('DELIVERY_MERCADO');

            if($deliveryMercadoAtivo == 0){
                return view('delivery/ver_produto')
                ->with('produto', $produto)
                ->with('config', $this->config)
                ->with('title', 'ADICIONAR'); 
            }else{
                return redirect('/delivery/produto/'.$id); 
            }
        }else{
            return redirect('/');
        }


    }

    public function escolherSabores(Request $request){

        if($request->tipo){
            $tipo = $request->tipo;
            $tamanho = explode("-", $tipo)[0];
            $auxSabor = $sabores = explode("-", $tipo)[1];
            $categoria = $request->categoria;

            $session = [
                'tamanho' => $tamanho,
                'sabores' => $sabores
            ];

            session(['tamanho_pizza' => $session]);


            $t = TamanhoPizza::
            where('nome', $tamanho)
            ->first();
            $tamanho = session('tamanho_pizza');

            $sabores = session('sabores');

            if(empty($sabores) && $request->produto > 0){
                $session = [
                    $request->produto,
                ];
                session(['sabores' => $session]);
                $sabores = session('sabores');
                if($auxSabor == 1){
                    return redirect('/pizza/adicionais');
                }
            }


            $saboresIncluidos = [];
            $valorPizza;
            $somaValores = 0;
            $valorPizza = 0;
            $maiorValor = 0;
            if($sabores){
                foreach($sabores as $s){
                    $p = ProdutoDelivery::
                    where('id', $s)
                    ->first();

                    $p->produto;
                    $p->galeria;


                    foreach($p->pizza as $pz){
                        if($tamanho['tamanho'] == $pz->tamanho->nome){
                            $valor = $pz->valor;
                        }
                    }
                    $somaValores += $p->valorPizza = $valor;
                    if($valor > $maiorValor) $maiorValor = $valor;

                    array_push($saboresIncluidos, $p);
                }
            }

            if(getenv("DIVISAO_VALOR_PIZZA") == 1 && is_array($sabores) && sizeof($sabores) > 0){
                $valorPizza = $somaValores/sizeof($sabores);
            }else{
                $valorPizza = $maiorValor;
            }

            return view('delivery/pizzas')
            ->with('pizzas', $t->produtoPizza)
            ->with('config', $this->config)
            ->with('pizzaJs', true)
            ->with('categoria', $categoria)
            ->with('valorPizza', $valorPizza)
            ->with('saboresIncluidos', $saboresIncluidos)
            ->with('proximoPizza', $this->proximoPassoPizza())
            ->with('title', 'PIZZAS'); 
        }else{
            session()->flash("message_erro", "Escolha um sabor");
            return back()->withInput();
        }
    }

    public function pesquisa(Request $request){
        $pesquisa = $request->input('pesquisa');
    // $pizzas = ProdutoDelivery::
    // select('produto_pizzas.*')
    // ->join('produto_deliveries', 'produto_pizzas.produto_id', '=', 'produto_deliveries.id')
    // ->join('produtos', 'produtos.id', '=', 'produto_deliveries.produto_id')
    // ->where('produtos.nome', 'LIKE', "%$pesquisa%")->get();
        $tamanho = session('tamanho_pizza');
        $produtos = ProdutoPizza::
        select('produto_pizzas.*')
        ->join('produto_deliveries', 'produto_pizzas.produto_id', '=', 'produto_deliveries.id')
        ->join('tamanho_pizzas', 'produto_pizzas.tamanho_id', '=', 'tamanho_pizzas.id')
        ->join('produtos', 'produtos.id', '=', 'produto_deliveries.produto_id')
        ->where('produtos.nome', 'LIKE', "%$pesquisa%")
        ->where('tamanho_pizzas.nome', $tamanho['tamanho'])
        ->get();

        $sabores = session('sabores');
        $saboresIncluidos = [];
        $somaValores = 0;
        $valorPizza = 0;
        $maiorValor = 0;
        if($sabores){
            foreach($sabores as $s){
                $p = ProdutoDelivery::
                where('id', $s)
                ->first();

                $p->produto;
                $p->galeria;
                $valor = 0;

                foreach($p->pizza as $pz){
                    if($tamanho['tamanho'] == $pz->tamanho->nome){
                        $valor = $pz->valor;
                    }
                }
                $somaValores += $p->valorPizza = $valor;
                $p->valorPizza = $valor;

                array_push($saboresIncluidos, $p);
            }
        }
        if(getenv("DIVISAO_VALOR_PIZZA") == 1 && sizeof($sabores) > 0){
            $valorPizza = $somaValores/sizeof($sabores);
        }else{
            $valorPizza = $maiorValor;
        }

        $link = $request->link;
        return view('delivery/pizzas')
        ->with('pizzas', $produtos)
        ->with('config', $this->config)
        ->with('pizzaJs', true)
        ->with('pesquisa', true)
        ->with('link', $link)
        ->with('valorPizza', $valorPizza)
        ->with('saboresIncluidos', $saboresIncluidos)
        ->with('proximoPizza', $this->proximoPassoPizza())
        ->with('title', 'PIZZAS'); 
    }

    public function adicionais(Request $request){
        $ctx = $this->contextoPizza();
        if($ctx === null){
            session()->flash("message_erro", "Voce precisa estar logado para comprar nossos produtos");
            return redirect('/autenticar');
        }
        if($ctx === false){
            session()->flash("message_erro", "Monte a pizza antes de continuar.");
            return redirect('/');
        }

        $passo = (string)$request->input('passo', '');
        if($passo === 'seguir' || $passo === 'final'){
            $permitidos = [];
            foreach($ctx['adicionais'] as $a){
                $permitidos[] = (int)$a->complemento_id;
            }
            $ids = $request->input('adicionais', session('pizza_adicionais_ids') ?: []);
            if(!is_array($ids)) $ids = $ids === null || $ids === '' ? [] : explode(',', (string)$ids);
            $escolhidos = [];
            foreach($ids as $id){
                $id = (int)$id;
                if(in_array($id, $permitidos, true) && !in_array($id, $escolhidos, true)){
                    $escolhidos[] = $id;
                }
            }
            session(['pizza_adicionais_ids' => $escolhidos]);

            if($passo === 'seguir' && count($ctx['bordas']) > 0){
                return view('delivery/bordaPizza')
                ->with('maiorValor', $ctx['maiorValor'])
                ->with('saboresIncluidos', $ctx['saboresIncluidos'])
                ->with('bordas', $ctx['bordas'])
                ->with('config', $this->config)
                ->with('title', 'Borda da Pizza');
            }

            $borda = null;
            $bordaId = (int)$request->input('borda_id', 0);
            foreach($ctx['bordas'] as $b){
                if((int)$b->complemento_id === $bordaId) $borda = $b;
            }
            $qtd = (int)$request->input('quantidade', 1);
            if($qtd < 1) $qtd = 1;
            return $this->finalizarPizzaMontagem($escolhidos, $borda, $qtd, (string)$request->input('observacao', ''));
        }

        if(count($ctx['adicionais']) > 0){
            session()->forget('pizza_adicionais_ids');
            return view('delivery/adicionalPizza')
            ->with('maiorValor', $ctx['maiorValor'])
            ->with('saboresIncluidos', $ctx['saboresIncluidos'])
            ->with('adicionais', $ctx['adicionais'])
            ->with('temBorda', count($ctx['bordas']) > 0)
            ->with('config', $this->config)
            ->with('title', 'Adicionais para Pizza');
        }
        if(count($ctx['bordas']) > 0){
            return view('delivery/bordaPizza')
            ->with('maiorValor', $ctx['maiorValor'])
            ->with('saboresIncluidos', $ctx['saboresIncluidos'])
            ->with('bordas', $ctx['bordas'])
            ->with('config', $this->config)
            ->with('title', 'Borda da Pizza');
        }
        return $this->finalizarPizzaMontagem([], null, 1, '');
    }

    private function proximoPassoPizza(){
        $ctx = $this->contextoPizza();
        if(!is_array($ctx)) return 'adicionar';
        if(count($ctx['adicionais']) > 0) return 'adicionais';
        if(count($ctx['bordas']) > 0) return 'borda';
        return 'adicionar';
    }

    public function continuarPizza(){
        $ctx = $this->contextoPizza();
        if($ctx === null){
            session()->flash("message_erro", "Voce precisa estar logado para comprar nossos produtos");
            return redirect('/autenticar');
        }
        if($ctx === false){
            session()->flash("message_erro", "Monte a pizza antes de continuar.");
            return redirect('/');
        }
        session()->forget('pizza_adicionais_ids');
        if(count($ctx['adicionais']) > 0) return redirect('/pizza/adicionais');
        if(count($ctx['bordas']) > 0) return redirect('/pizza/bordas');
        return $this->finalizarPizzaMontagem([], null, 1, '');
    }

    public function salvarAdicionaisPizza(Request $request){
        $ctx = $this->contextoPizza();
        if(!$ctx) return redirect('/pizza/continuar');
        $permitidos = [];
        foreach($ctx['adicionais'] as $a){
            $permitidos[] = (int)$a->complemento_id;
        }
        $ids = $request->input('adicionais', []);
        if(!is_array($ids)) $ids = [];
        $escolhidos = [];
        foreach($ids as $id){
            $id = (int)$id;
            if(in_array($id, $permitidos, true) && !in_array($id, $escolhidos, true)){
                $escolhidos[] = $id;
            }
        }
        session(['pizza_adicionais_ids' => $escolhidos]);
        if(count($ctx['bordas']) > 0) return redirect('/pizza/bordas');
        $qtd = (int)$request->input('quantidade', 1);
        if($qtd < 1) $qtd = 1;
        return $this->finalizarPizzaMontagem($escolhidos, null, $qtd, (string)$request->input('observacao', ''));
    }

    public function bordasPizza(){
        $ctx = $this->contextoPizza();
        if($ctx === null){
            session()->flash("message_erro", "Voce precisa estar logado para comprar nossos produtos");
            return redirect('/autenticar');
        }
        if($ctx === false) return redirect('/');
        if(count($ctx['bordas']) == 0){
            $ids = session('pizza_adicionais_ids') ?: [];
            return $this->finalizarPizzaMontagem($ids, null, 1, '');
        }
        return view('delivery/bordaPizza')
        ->with('maiorValor', $ctx['maiorValor'])
        ->with('saboresIncluidos', $ctx['saboresIncluidos'])
        ->with('bordas', $ctx['bordas'])
        ->with('config', $this->config)
        ->with('title', 'Borda da Pizza');
    }

    public function salvarBordaPizza(Request $request){
        $ctx = $this->contextoPizza();
        if(!$ctx) return redirect('/pizza/continuar');
        $bordaId = (int)$request->input('borda_id', 0);
        $borda = null;
        foreach($ctx['bordas'] as $b){
            if((int)$b->complemento_id === $bordaId) $borda = $b;
        }
        $ids = session('pizza_adicionais_ids') ?: [];
        $qtd = (int)$request->input('quantidade', 1);
        if($qtd < 1) $qtd = 1;
        return $this->finalizarPizzaMontagem($ids, $borda, $qtd, (string)$request->input('observacao', ''));
    }

    private function finalizarPizzaMontagem($adicionaisIds, $borda, $quantidade, $observacao){
        $ctx = $this->contextoPizza();
        if(!$ctx || $ctx === false) return redirect('/');
        BordaPizza::garantirTabela();
        $clienteLog = session('cliente_log');
        $pedido = PedidoDelivery::where('estado', 'nv')
        ->where('cliente_id', $clienteLog['id'])
        ->where('valor_total', 0)
        ->orderBy('id', 'desc')
        ->first();
        if($pedido == null){
            $pedido = PedidoDelivery::create([
                'cliente_id' => $clienteLog['id'],
                'valor_total' => 0,
                'telefone' => '',
                'observacao' => '',
                'forma_pagamento' => '',
                'estado'=> 'nv',
                'motivoEstado'=> '',
                'endereco_id' => NULL,
                'troco_para' => 0,
                'desconto' => 0,
                'cupom_id' => NULL,
                'app' => false
            ]);
        }
        $item = ItemPedidoDelivery::create([
            'pedido_id' => $pedido->id,
            'produto_id' => $ctx['sabores'][0],
            'status' => false,
            'observacao' => $observacao ?? '',
            'quantidade' => $quantidade,
            'tamanho_id' => $ctx['tamanhoId']
        ]);
        foreach($ctx['sabores'] as $s){
            ItemPizzaPedido::create([
                'item_pedido' => $item->id,
                'sabor_id' => $s
            ]);
        }
        foreach($adicionaisIds as $cid){
            ItemPedidoComplementoDelivery::create([
                'item_pedido_id' => $item->id,
                'complemento_id' => $cid,
                'quantidade' => 1
            ]);
        }
        if($borda){
            ItemPedidoComplementoDelivery::create([
                'item_pedido_id' => $item->id,
                'complemento_id' => $borda->complemento_id,
                'quantidade' => 1,
                'valor' => $borda->valor
            ]);
        }
        session()->forget(['sabores', 'pizza_adicionais_ids']);
        session()->flash("message_sucesso", "Pizza adicionada ao carrinho.");
        return redirect('/carrinho');
    }

    private function contextoPizza(){
        $value = session('cliente_log');
        if(!$value) return null;
        $sabores = session('sabores');
        $tamanho = session('tamanho_pizza');
        if(!$sabores || !$tamanho || count($sabores) == 0) return false;

        BordaPizza::garantirTabela();
        $saboresIncluidos = [];
        $tamanhoId = 0;
        $maiorValor = 0;
        $somaValores = 0;
        foreach($sabores as $s){
            $p = ProdutoDelivery::
            select('produto_deliveries.*')
            ->join('produto_pizzas', 'produto_pizzas.produto_id', '=', 'produto_deliveries.id')
            ->join('tamanho_pizzas', 'produto_pizzas.tamanho_id', '=', 'tamanho_pizzas.id')
            ->where('produto_deliveries.id', $s)
            ->where('tamanho_pizzas.nome', $tamanho['tamanho'])
            ->first();
            if(!$p) continue;
            $p->produto;
            $p->galeria;
            $saboresIncluidos[] = $p;
            foreach($p->pizza as $t){
                if($t->tamanho->nome == $tamanho['tamanho']){
                    $tamanhoId = $t->tamanho->id;
                    $somaValores += $t->valor;
                    if($t->valor > $maiorValor) $maiorValor = $t->valor;
                }
            }
        }
        if(count($saboresIncluidos) == 0) return false;
        if(getenv("DIVISAO_VALOR_PIZZA") == 1 && count($sabores) > 0){
            $maiorValor = $somaValores/count($sabores);
        }

        $bordas = $tamanhoId ? BordaPizza::where('tamanho_id', $tamanhoId)->with('complemento')->get() : collect();
        $bordaIds = [];
        foreach($bordas as $b){ $bordaIds[] = (int)$b->complemento_id; }
        $letra = substr($tamanho['tamanho'], 0, 1);
        $adicionais = [];
        $vistos = [];
        foreach($saboresIncluidos as $produto){
            foreach($produto->adicionais as $a){
                if(!$a->complemento) continue;
                $cid = (int)$a->complemento_id;
                if(in_array($cid, $bordaIds, true) || isset($vistos[$cid])) continue;
                $nome = $a->complemento->nome;
                $ex = explode('>', $nome);
                if(sizeof($ex) > 1 && strtolower($ex[0]) != strtolower($letra)) continue;
                $vistos[$cid] = true;
                $adicionais[] = $a;
            }
        }

        return [
            'sabores' => $sabores,
            'saboresIncluidos' => $saboresIncluidos,
            'tamanhoId' => $tamanhoId,
            'maiorValor' => $maiorValor,
            'adicionais' => $adicionais,
            'bordas' => $bordas
        ];
    }

    private function preparaCategorias($adicionais){
        $categorias = [];
        $categoriasAdicional = CategoriaAdicional::all();

        foreach($adicionais as $a){
            foreach($categoriasAdicional as $c){

                if($a->complemento->categoria_id == $c->id){
                    if(!in_array($c, $categorias))
                        array_push($categorias, $c);
                }
            }
        }

        return $categorias;
    }

    public function pizzas(Request $request){
        $categorias = CategoriaProdutoDelivery::
        where('nome', 'like', '%izza%')
        ->get();
        $produtos = [];
        foreach($categorias as $categoria){
            foreach($categoria->produtos as $p){
                if($p->produto->delivery){
                    $p->produto->delivery->galeria;
                    foreach($p->produto->delivery->pizza as $pp){
                        if($request->tamanho == $pp->tamanho_id){
                            $p->tamanhoValor = $pp->valor;
                        }
                    }

                } else{
                    $p->produto;
                    $p->tamanhoValor = 0;
                }

                array_push($produtos, $p);
            }
        }

        echo json_encode($produtos);
    }


    public function adicionarSabor(Request $request){
        $sabores = session('sabores');
        if($sabores){
            array_push($sabores, $request->pizza_id);

            session(['sabores' => $sabores]);
        }else{
            $session = [
                $request->pizza_id,
            ];
            session(['sabores' => $session]);
        }
        $link = (string)$request->link;
        session()->flash("message_sucesso", "Sabor adicionado!!");
        if($link)
            return redirect($link);
        else
            return redirect()->back();

    }

    public function removeSabor($id){
        $sabores = session('sabores');
        $temp = [];
        if($sabores){
            foreach($sabores as $s){
                if($s != $id){
                    array_push($temp, $s);
                }
            }
            session(['sabores' => $temp]);
        }
        return redirect()->back();
    }

    public function verificaPizzaAdicionada(Request $request){
        $sabores = session('sabores');
        if($sabores){
            foreach($sabores as $s){
                if(in_array($request->pizza_id, $sabores)){
                    return json_encode(true);
                }
            }
            return json_encode(false);
        }else{
            return json_encode(false);
        }
    }

    public function acompanhamento($id){

        $value = session('cliente_log');
        if($value){
            $produto = ProdutoDelivery::where('id', $id)
            ->first();

            $funcionamento = $this->funcionamento();
            if(!$funcionamento['status']){
                if($funcionamento['funcionamento'] != null){
                    session()->flash("message_erro", "Delivery das " .$funcionamento['funcionamento']->inicio_expediente. " às ".$funcionamento['funcionamento']->fim_expediente);

                }else{
                    session()->flash("message_erro", "Não haverá delivery no dia de hoje!");
                }
                return redirect('/'); 
            }

            if(strpos(strtolower($produto->categoria->nome), 'izza') !== false){

                $tamanhos = TamanhoPizza::all();
                return view('delivery/tipoPizza')
                ->with('tamanhos', $tamanhos)
                ->with('config', $this->config)
                ->with('produto', $produto)
                ->with('categoria', $produto->categoria)
                ->with('title', 'TIPO DA PIZZA'); 
            }else{

                $categorias = $this->preparaCategorias($produto->adicionais);

                $adicionaisTemp = [];
                foreach($produto->adicionais as $p){
                    array_push($adicionaisTemp, $p->complemento_id);
                    $p->complemento->categoria;
                }
                return view('delivery/acompanhamentos')
                ->with('produto', $produto)
                ->with('categorias', $categorias)
                ->with('acompanhamento', true)
                ->with('historico', true)
            // ->with('adicionais', $produto->adicionais)
                ->with('adicionaisTemp', $adicionaisTemp)
                ->with('adicionais', $produto->adicionais)
                ->with('config', $this->config)
                ->with('title', 'ACOMPANHAMENTO');
            }
        }else{
            session()->flash("message_erro", "Voce precisa estar logado para comprar nossos produtos");
            return redirect('/autenticar'); 
        }
    }

    public function login(){
        return view('delivery/login')
        ->with('config', $this->config)
        ->with('tokenJs', true)
        ->with('title', 'AUTENTICAR');
    }

    private function setaMascaraPhone($phone){
        $d = preg_replace('/\D+/', '', $phone ?? '');
        if(strlen($d) <= 10){
            return substr($d, 0, 2) . ' ' . substr($d, 2, 4) . '-' . substr($d, 6, 4);
        }
        return substr($d, 0, 2) . ' ' . substr($d, 2, 5) . '-' . substr($d, 7, 4);
    }

    private function apenasDigitos($valor){
        return preg_replace('/\D+/', '', $valor ?? '');
    }

    private function celularSqlNormalizado(){
        // remove (, ), espaço, hífen e ponto do campo celular no SQL
        return "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(celular,'(',''),')',''),' ',''),'-',''),'.','')";
    }

    
    /**
     * Mensagem de boas-vindas configurável em /configDelivery.
     * Placeholder: {nome} = nome do cliente.
     */
    private function mensagemBoasVindas($nomeCliente)
    {
        $nome = trim((string) ($nomeCliente ?? ''));
        $tpl = '';
        try {
            if ($this->config && !empty($this->config->texto_boas_vindas)) {
                $tpl = trim((string) $this->config->texto_boas_vindas);
            }
        } catch (\Throwable $e) {
            $tpl = '';
        }
        if ($tpl === '') {
            return $nome !== '' ? ('Bem vindo ' . $nome) : 'Bem vindo';
        }
        return str_replace(
            ['{nome}', '{NOME}', '{{nome}}', '{ name }'],
            $nome,
            $tpl
        );
    }

    public function autenticar(Request $request){

        $mailPhone = trim($request->mail_phone ?? '');
        $senha = md5($request->senha);
        $cliente = null;

        if(strpos($mailPhone, '@') !== false){
            // Login por e-mail
            if(!filter_var($mailPhone, FILTER_VALIDATE_EMAIL)){
                session()->flash('message_erro_telefone', 'Informe um e-mail válido (ex: nome@gmail.com).');
                return redirect("/autenticar");
            }
            $cliente = ClienteDelivery::where('email', $mailPhone)
            ->where('senha', $senha)
            ->first();
        }else{
            // Login por telefone (aceita máscara ou só dígitos)
            $digits = $this->apenasDigitos($mailPhone);
            if(strlen($digits) < 10 || strlen($digits) > 11){
                session()->flash('message_erro_telefone', 'Telefone inválido. Use DDD + número, ex: (43) 9999-9999 ou (43) 99999-9999.');
                return redirect("/autenticar");
            }

            $norm = $this->celularSqlNormalizado();
            $cliente = ClienteDelivery::where('senha', $senha)
            ->where(function($q) use ($digits, $norm){
                $q->where('celular', $digits)
                  ->orWhereRaw("$norm = ?", [$digits]);
            })
            ->first();
        }
        if($cliente == null){

            session()->flash('message_erro', 'Credenciais inválidas.');
            return redirect('/autenticar');
        }else{

            if(getenv("AUTENTICACAO_SMS") == 0 && getenv("AUTENTICACAO_EMAIL") == 0){
                $cliente->ativo = 1;
                $cliente->save();

                $session = [
                    'id' => $cliente->id,
                    'nome' => $cliente->nome,
                ];
                session(['cliente_log' => $session]);
                session()->flash("message_sucesso", $this->mensagemBoasVindas($cliente->nome));
                return redirect('/'); 
            }

            if($cliente->ativo == 0){

                $celular = $this->apenasDigitos($cliente->celular);
                if(getenv("AUTENTICACAO_SMS") == 1) $this->sendSms($celular, $cliente->token);

                if(getenv("AUTENTICACAO_EMAIL") == 1) $this->sendEmailLink($cliente->email, $cliente->token);
                return view('delivery/ativar')
                ->with('config', $this->config)
                ->with('cliente', $cliente)
                ->with('login_ative', true)
                ->with('title', 'ATIVAR CADASTRO');
            }else{
                $session = [
                    'id' => $cliente->id,
                    'nome' => $cliente->nome,
                ];
                session(['cliente_log' => $session]);
                session()->flash("message_sucesso", $this->mensagemBoasVindas($cliente->nome));
                return redirect('/'); 
            }

        }

    }

    public function refreshToken(Request $request){
        $cliente = ClienteDelivery::where('id', $request->id)
        ->first();
        $cod = rand(100000, 888888);

        $celular = $this->apenasDigitos($cliente->celular);
        if(getenv("AUTENTICACAO_SMS") == 1) $this->sendSms($celular, $cod);
    // $this->sendEmailCod($cliente->email, $cod);
        if(getenv("AUTENTICACAO_EMAIL") == 1 && getenv("SERVIDOR_WEB") == 1) $this->sendEmailLink($cliente->email, $cod);
        $cliente->token = $cod;
        if($cliente->save())
            return response()->json($cliente, 200);
        else 
            return response()->json(false, 204);

    }



    public function logoff(){
        session()->forget('cliente_log');

        session()->flash('message_erro', 'Logoff realizado.');
        return redirect("/autenticar");
    }


    public function registro(){
        $clienteLog = session('cliente_log');
        if(!$clienteLog){
            return view('delivery/registro')
            ->with('config', $this->config)
            ->with('title', 'REGISTRAR-SE');
        }else{
            session()->flash("message_sucesso", $this->mensagemBoasVindas($clienteLog['nome'] ?? ''));
            return redirect('/'); 
        }
    }

    public function salvarRegistro(Request $request){

        // Normaliza celular antes da validação/gravação
        $celular = $this->apenasDigitos($request->celular);
        $request->merge([
            'celular' => $celular,
            'email' => strtolower(trim($request->email ?? '')),
        ]);

        $this->_validate($request);
        $cod = rand(100000, 888888);
        $request->merge([ 'senha' => md5($request->senha)]);
        $request->merge([ 'ativo' => false]);
        $request->merge([ 'token' => $cod]);

        $result = ClienteDelivery::create($request->all());
        if($result){

            if(getenv("AUTENTICACAO_SMS") == 1){
                $this->sendSms($celular, $cod);
            }
            else if(getenv("AUTENTICACAO_EMAIL") == 1) {
                $this->sendEmailLink($request->email, $cod);
            }else{
                $cliente = ClienteDelivery::find($result->id);
                $session = [
                    'id' => $cliente->id,
                    'nome' => $cliente->nome,
                ];
                $cliente->ativo = 1;
                $cliente->save();
                session(['cliente_log' => $session]);
                session()->flash("message_sucesso", $this->mensagemBoasVindas($cliente->nome));
                return redirect('/'); 
            }

            return view('delivery/autenticarCliente')
            ->with('config', $this->config)
            ->with('celular', $celular)
            ->with('cadastro_ative', true)
            ->with('title', 'AUTENTICAR');

        }else{
            session()->flash('message_erro', 'Erro ao se registrar!');
            return redirect('/');
        }
    }

    private function sendSms($phone, $cod){
        $nomeEmpresa = getenv('SMS_NOME_EMPRESA');
        $nomeEmpresa = str_replace("_", " ",  $nomeEmpresa);
        $nomeEmpresa = str_replace("_", " ",  $nomeEmpresa);
        $content = $nomeEmpresa. " codigo de Autorizacao ". $cod;
        $textMessageService = new TextMessageService(getenv('SMS_KEY'));
        $res = $textMessageService->send("Sender", $content, [$phone]);
        return $res;
    }

    private function sendEmailCod($email, $cod){
        Mail::send('mail.codigo_verifica', ['cod' => $cod], function($m) use ($email){
            $nomeEmail = getenv('MAIL_NAME');
            $nomeEmail = str_replace("_", " ", $nomeEmail);
            $m->from(getenv('MAIL_USERNAME'), $nomeEmail);
            $m->subject('Autenticação');
            $m->to($email);
        });
    }


    public function validaToken(Request $request){
        $token = $request->codToken;
        $celular = $this->apenasDigitos($request->celular);
        $validCelular = $celular;
        $norm = $this->celularSqlNormalizado();

        $cliente = ClienteDelivery::where('celular', $validCelular)
            ->orWhereRaw("$norm = ?", [$validCelular])
        ->first();

        if($cliente->token == $token){
            $cliente->ativo = true;
            $cliente->save();
            $session = [
                'id' => $cliente->id,
                'nome' => $cliente->nome,
            ];
            session(['cliente_log' => $session]);
            session()->flash("message_sucesso", $this->mensagemBoasVindas($cliente->nome));
            return response()->json(true, 200);
        }else{
            session()->flash("message_erro", "Código de verificação inválido");
            return response()->json(false, 204);
        }
    }

    private function setMask($celular){
        $c = substr($celular, 0, 2) . " " . 
        substr($celular, 2,5) . "-" . substr($celular, 7,4);
        return $c;
    }

    private function _validate(Request $request){
        $rules = [
            'nome' => 'required|max:30',
            'sobre_nome' => 'required|max:30',
            'senha' => 'required|min:4|max:10|same:senha_confirma',
            'celular' => ['required', 'min:10', 'max:11', new CelularDup],
            'email' => ['required', 'max:50','email', new EmailDup],
            'senha_confirma' => 'required'

        ];

        $messages = [
            'nome.required' => 'O campo nome é obrigatório.',
            'nome.max' => 'Maximo de 30 caracteres',
            'sobre_nome.required' => 'O campo sobre nome é obrigatório.',
            'sobre_nome.max' => 'Maximo de 30 caracteres',
            'senha.required' => 'O campo senha é obrigatório.',
            'senha.max' => 'Maximo de 10 caracteres',
            'senha.min' => 'Maximo de 4 caracteres',
            'senha.same' => 'Senhas não coincidem',
            'senha_confirma.required' => 'O campo confirma senha é obrigatório',
            'celular.required' => 'O campo celular é obrigatório.',
            'celular.min' => 'Informe DDD + número',
            'celular.max' => 'Telefone muito longo',
            'email.required' => 'O campo email é obrigatório.',
            'email.max' => 'Maximo de 50 caracteres',
            'email.email' => 'Email inválido'
        ];
        $this->validate($request, $rules, $messages);
    }

    public function recuperarSenha(){
        return view('delivery/recuperarSenha')
        ->with('config', $this->config)
        ->with('title', 'Recuperar Senha');
    }

    public function enviarSenha(Request $request){
        $mailPhone = trim($request->mail_phone ?? '');
        $cliente = null;

        if(strpos($mailPhone, '@') !== false){
            if(!filter_var($mailPhone, FILTER_VALIDATE_EMAIL)){
                session()->flash('message_erro_telefone', 'Informe um e-mail válido.');
                return redirect("/autenticar/esqueceu_a_senha");
            }
            $cliente = ClienteDelivery::where('email', $mailPhone)->first();
        }else{
            $digits = $this->apenasDigitos($mailPhone);
            if(strlen($digits) < 10 || strlen($digits) > 11){
                session()->flash('message_erro_telefone', 'Telefone inválido. Ex: (43) 99999-9999');
                return redirect("/autenticar/esqueceu_a_senha");
            }
            $norm = $this->celularSqlNormalizado();
            $cliente = ClienteDelivery::whereRaw("$norm = ?", [$digits])->first();
            $mailPhone = $digits; // SMS usa dígitos
        }

        if($cliente == null){
            session()->flash('message_erro', 'Email ou telefone não encontrado.');
            return redirect('/autenticar/esqueceu_a_senha');
        }else{
            $newPass = $this->randomPassword();
            if(getenv("AUTENTICACAO_SMS") == 1) {

                $this->sendSmsSenha($mailPhone, $newPass);
                $cliente->senha = md5($newPass);
                $cliente->save();
                session()->flash('message_sucesso', 'SMS enviado com sua nova senha, aguarde o recebimento...');
                return redirect('/autenticar');
            }
            if(getenv("AUTENTICACAO_EMAIL") == 1 && getenv("SERVIDOR_WEB") == 1) {

                Mail::send('mail.nova_senha', ['senha' => $newPass], function($m) use ($cliente){

                    $nomeEmail = getenv('MAIL_NAME');
                    $nomeEmail = str_replace("_", " ", $nomeEmail);
                    $m->from(getenv('MAIL_USERNAME'), $nomeEmail);

                    $m->subject('recuperacao de senha');
                    $m->to($cliente->email);
                });
                $cliente->senha = md5($newPass);
                $cliente->save();
                session()->flash('message_sucesso', 'Email enviado com sua nova senha, aguarde o recebimento...');
                return redirect('/autenticar/esqueceu_a_senha');
            }else{
                session()->flash('message_sucesso', 'Nada configurado.');
                return redirect('/autenticar');
            }


        }

    }

    private function sendSmsSenha($phone, $cod){
        $nomeEmpresa = getenv('SMS_NOME_EMPRESA');
        $nomeEmpresa = str_replace("_", " ",  $nomeEmpresa);
        $nomeEmpresa = str_replace("_", " ",  $nomeEmpresa);
        $content = $nomeEmpresa. ", sua nova senha é ". $cod;
        $textMessageService = new TextMessageService(getenv('SMS_KEY'));
        $res = $textMessageService->send("Sender", $content, [$phone]);
        return $res;
    }

    private function randomPassword() {
        $alphabet = 'abcdefghijklmnopqrstuvwxyz1234567890';
        $pass = array(); 
        $alphaLength = strlen($alphabet) - 1; 
        for ($i = 0; $i < 4; $i++) {
            $n = rand(0, $alphaLength);
            $pass[] = $alphabet[$n];
        }
        return implode($pass); 
    }

    public function saveTokenWeb(Request $request){
        $tk = TokenWeb::
        where('token', $request->token)
        ->first();

        if($tk == null){
            $res = TokenWeb::create([
                'token' => $request->token,
                'cliente_id' => $request->user > 0 ? $request->user : null
            ]);
            echo json_encode('insert');

        }else{
            if($request->user > 0){
                $tk->cliente_id = $request->user;
                $tk->save();
            }
            echo json_encode('update');
        }
    }

    private function sendEmailLink($email, $cod){
        Mail::send('mail.link_verifica', ['link' => md5("$cod-$email")], function($m) use ($email){
            $nomeEmail = getenv('MAIL_NAME');
            $nomeEmail = str_replace("_", " ", $nomeEmail);
            $m->from(getenv('MAIL_USERNAME'), $nomeEmail);
            $m->subject('Autenticação');
            $m->to($email);
        });
    }

    public function autenticarClienteEmail($cod){

        $clientes = ClienteDelivery::all();
        $cliente = null;
        foreach($clientes as $c){
            if(md5("$c->token-$c->email") == $cod){
                $c->ativo = true;
                $c->save();
                $cliente = $c;
            }
        }

        if($cliente != null){
            $session = [
                'id' => $cliente->id,
                'nome' => $cliente->nome,
            ];
            session(['cliente_log' => $session]);
            session()->flash("message_sucesso", $this->mensagemBoasVindas($cliente->nome));
            return redirect('/'); 
        }else{
            echo "Erro";
        }

    }

    private function funcionamento(){
        $atual = strtotime(date('H:i'));
        $dias = FuncionamentoDelivery::dias();
        $hoje = $dias[date('w')];
        $func = FuncionamentoDelivery::where('dia', $hoje)->first();

        if($func){
            if($atual >= strtotime($func->inicio_expediente) && $atual < strtotime($func->fim_expediente) && $func->ativo){
                return ['status' => true, 'funcionamento' => $func];
            }else{
                return ['status' => false, 'funcionamento' => $func];
            }
        }else{
            return ['status' => false, 'funcionamento' => null];
        }
    }

    public function rotaEntrega($id){

        $pedido = PedidoDelivery::find($id);
        $endereco = $pedido->endereco;

        $config = DeliveryConfig::first();

        if($endereco != null){
            return view('clienteDelivery/enderecoMap2')
            ->with('title', 'ver Mapa')
            ->with('mapJs', true)
            ->with('config', $config)
            ->with('endereco', $endereco);
        }else{
            echo "<h1>Não possui endereço!!</h1>";
        }
    }

    public function infos(){
        $clienteLog = session('cliente_log');
        if($clienteLog){
            $cliente = ClienteDelivery::find($clienteLog['id']);

            return view('delivery/infos')
            ->with('cliente', $cliente)
            ->with('config', $this->config)
            ->with('pass', true)
            ->with('title', 'Minhas informações');
        }else{
            session()->flash("message_erro", "Você não esta logado!!");
            return redirect('/'); 
        }
    }

    public function meusPedidos(){
        $clienteLog = session('cliente_log');
        if(!$clienteLog){
            session()->flash("message_erro", "Você não esta logado!!");
            return redirect('/');
        }

        $clienteId = $clienteLog['id'];
        try {
            $pedidos = PedidoDelivery::with(['itens.produto.produto', 'endereco'])
                ->where('cliente_id', $clienteId)
                ->where('valor_total', '>', 0)
                ->orderBy('id', 'desc')
                ->get();
        } catch (\Throwable $e) {
            try {
                $pedidos = PedidoDelivery::with(['itens', 'endereco'])
                    ->where('cliente_id', $clienteId)
                    ->where('valor_total', '>', 0)
                    ->orderBy('id', 'desc')
                    ->get();
            } catch (\Throwable $e2) {
                $pedidos = PedidoDelivery::where('cliente_id', $clienteId)
                    ->where('valor_total', '>', 0)
                    ->orderBy('id', 'desc')
                    ->get();
            }
        }

        return view('delivery.meus_pedidos')
            ->with('pedidos', $pedidos)
            ->with('config', $this->config)
            ->with('pass', true)
            ->with('title', 'Meus pedidos');
    }


    public function atualizarSenha(Request $request){
        try{
            $cliente = ClienteDelivery::find($request->id);
            $novaSenha = md5($request->senha);
            $cliente->senha = $novaSenha;
            $cliente->save();
            return response()->json($novaSenha, 200);
        }catch(\Exception $e){
            return response()->json("Erro", 404);

        }
    }

    public function alterarEndereco($id){
        $clienteLog = session('cliente_log');
        if($clienteLog){
            $endereco = EnderecoDelivery::where('id', $id)
            ->where('cliente_id', $clienteLog['id'])
            ->first();
            if($endereco == null){
                session()->flash("message_erro", "Nada encontrado!!");
                return redirect('/info'); 
            }else{

                $bairros = BairroDelivery::orderBy('nome')->get();

                return view('delivery/alterar_endereco')
                ->with('config', $this->config)
                ->with('bairros', $bairros)
                ->with('endereco', $endereco)
                ->with('title', 'Alterar endereço');
            }
        }else{
            session()->flash("message_erro", "Você não esta logado!!");
            return redirect('/'); 
        }
    }

    public function updateEndereco(Request $request){
        try{
            $endereco = EnderecoDelivery::find($request->endereco_id);
            $endereco->rua = $request->rua;
            $endereco->numero = $request->numero;
            $endereco->referencia = $request->referencia;
            if($request->bairro_id){
                $endereco->bairro_id = $request->bairro_id;
            }else{
                $endereco->bairro = $request->bairro;
            }
            $endereco->save();
            session()->flash("message_sucesso", "Endereço atualziado!!");
            return redirect('/info'); 

        }catch(\Exception $e){

        }
    }


}
