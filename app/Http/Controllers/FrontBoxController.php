<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VendaCaixa;
use App\Helpers\StockMove;
use App\Models\ConfigNota;
use App\Models\NaturezaOperacao;
use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Cliente;
use App\Models\Tributacao;
use App\Models\Usuario;
use App\Models\Certificado;
use App\Models\ListaPreco;
use App\Models\AberturaCaixa;
use App\Models\ProdutoPizza;
use App\Models\Orcamento;
use App\Models\CreditoVenda;
use App\Models\ConfigCaixa;
use App\Models\FormaPagamentoCaixa;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\PedidoDelete;
use App\Models\ItemPedido;
use App\Models\ComplementoDelivery;
use App\Models\ItemPedidoComplementoLocal;

class FrontBoxController extends Controller
{
	public function __construct(){
        $this->middleware(function ($request, $next) {
            $value = session('user_logged');
            if(!$value){
                return redirect("/login");
            }else{
                if($value['acesso_caixa'] == 0){
                    return redirect("/sempermissao");
                }
            }
            return $next($request);
        });
    }

    public function index($pedidoId = 0){

        $config = ConfigNota::first();
        $naturezas = NaturezaOperacao::all();
        
        $categorias = Categoria::
        orderBy('nome', 'desc')
        ->get();

        $produtos = Produto::
        where('valor_venda', '>', 0)
        ->get();

        $tributacao = Tributacao::first();
        $tiposPagamento = VendaCaixa::tiposPagamento();
        $config = ConfigNota::first();
        $certificado = Certificado::first();
        $usuario = Usuario::find(get_id_user());

        if(count($naturezas) == 0 || count($produtos) == 0 || $config == null || count($categorias) == 0 || $tributacao == null){

            return view("frontBox/alerta")
            ->with('produtos', count($produtos))
            ->with('categorias', count($categorias))
            ->with('naturezas', $naturezas)
            ->with('config', $config)
            ->with('tributacao', $tributacao)
            ->with('title', "Validação para Emitir");
        }else{
            if($config->nat_op_padrao == 0){
                session()->flash('mensagem_erro', 'Informe a natureza de operação para o PDV!');
                return redirect('/configNF');
            }else{
                $tiposPagamentoMulti = VendaCaixa::tiposPagamentoMulti();
                $imgDelivery = [];
                try {
                    $dels = \App\Models\ProdutoDelivery::with('galeria')->get(['id', 'produto_id']);
                    foreach ($dels as $d) {
                        $path = '';
                        foreach ($d->galeria as $g) {
                            $path = trim((string) ($g->path ?? ''));
                            if ($path !== '') break;
                        }
                        if ($path !== '' && !empty($d->produto_id)) {
                            $imgDelivery[(int) $d->produto_id] = '/imagens_produtos/' . ltrim($path, '/');
                        }
                    }
                } catch (\Throwable $e) {}
                $produtos = Produto::
                where('valor_venda', '>', 0)
                ->orderBy('nome')->get();
                foreach($produtos as $p){
                    $p->listaPreco;
                    if($p->grade){
                        $p->nome .= " $p->str_grade";
                    }
                    $src = $imgDelivery[(int) $p->id] ?? '';
                    if ($src === '' && !empty($p->imagem)) {
                        $src = '/imgs_produtos/' . ltrim((string) $p->imagem, '/');
                    }
                    if ($src === '') {
                        $src = '/imgs/no_image.png';
                    }
                    $p->imagem_cardapio = $src;
                }
                $categorias = Categoria::orderBy('nome')->get();
                $clientes = Cliente::orderBy('razao_social')->get();

                foreach($clientes as $c){
                    $c->totalEmAberto = 0;
                    $soma = $this->getTotalContaCredito($c);
                    if($soma != null){
                        $c->totalEmAberto = $soma->total;
                    }
                }
                $orcamentoAtivo = false;
                try {
                    $v = getenv('ORCAMENTO');
                    $orcamentoAtivo = ($v == 1 || $v === '1' || strtolower((string)$v) === 'true');
                    if (!$orcamentoAtivo && function_exists('env')) {
                        $ev = env('ORCAMENTO', 0);
                        $orcamentoAtivo = ($ev == 1 || $ev === '1' || $ev === true);
                    }
                } catch (\Throwable $e) {}
                $orcamentos = null;
                if ($orcamentoAtivo) {
                    $orcamentos = Orcamento::
                    where('estado', 'NOVO')
                    ->get();
                }


                $formasPagamento = \App\Models\FormaPagamentoCaixa::listarAtivas(get_id_user());
                if($formasPagamento->count() == 0){
                    foreach(\App\Models\FormaPagamentoCaixa::padroes(get_id_user()) as $p){
                        \App\Models\FormaPagamentoCaixa::create($p);
                    }
                    $formasPagamento = \App\Models\FormaPagamentoCaixa::listarAtivas(get_id_user());
                }
                $atalhos = ConfigCaixa::
                where('usuario_id', get_id_user())
                ->first();

                $view = 'main';
                if($atalhos != null && $atalhos->modelo_pdv == 1){
                    $view = 'main2';
                }

                $mesas = Mesa::all();

                $adicionais = ComplementoDelivery::all();
                foreach($adicionais as $a){
                    $a->nome = $a->nome();
                }

                $pedido = null;

                if($pedidoId > 0){
                    $pedido = Pedido::
                    where('id', $pedidoId)
                    ->where('desativado', false)
                    ->first();
                }

                $pedidos = Pedido::
                where('desativado', false)
                ->orderBy('comanda')
                ->get();

                return view('frontBox/'.$view)
                ->with('frenteCaixa', true)
                ->with('tiposPagamento', $tiposPagamento)
                ->with('config', $config)
                ->with('pedidos', $pedidos)
                ->with('atalhos', $atalhos)
                ->with('formasPagamento', isset($formasPagamento) ? $formasPagamento : \App\Models\FormaPagamentoCaixa::listarAtivas(get_id_user()))
                ->with('adicionais', $adicionais)
                ->with('mesas', $mesas)
                ->with('pedido', $pedido)
                ->with('orcamentos', $orcamentos)
                ->with('orcamentoAtivo', $orcamentoAtivo)
                ->with('certificado', $certificado)
                ->with('listaPreco', ListaPreco::all())
                ->with('disableFooter', true)
                ->with('usuario', $usuario)
                ->with('produtos', $produtos)
                ->with('clientes', $clientes)
                ->with('categorias', $categorias)
                ->with('tiposPagamentoMulti', $tiposPagamentoMulti)
                ->with('title', 'Frente de Caixa');
            }
        }
    }

    private function getTotalContaCredito($cliente){
        return CreditoVenda::
        selectRaw('sum(vendas.valor_total) as total')
        ->join('vendas', 'vendas.id', '=', 'credito_vendas.venda_id')
        ->where('credito_vendas.cliente_id', $cliente->id)
        ->where('status', 0)
        ->first();
    }

    private function cancelarNFCe($venda){
        $config = ConfigNota::first();

        $cnpj = str_replace(".", "", $config->cnpj);
        $cnpj = str_replace("/", "", $cnpj);
        $cnpj = str_replace("-", "", $cnpj);
        $cnpj = str_replace(" ", "", $cnpj);
        $nfe_service = new NFeService([
            "atualizacao" => date('Y-m-d h:i:s'),
            "tpAmb" => 2,
            "razaosocial" => $config->razao_social,
            "siglaUF" => $config->UF,
            "cnpj" => $cnpj,
            "schemes" => "PL_009_V4",
            "versao" => "4.00",
            "tokenIBPT" => "AAAAAAA",
            "CSC" => "XTZOH6COASX5DYLKBUZXG5TABFG7ZFTQVSA2",
            "CSCid" => "000001"
        ], 65);

        $nfce = $nfe_service->cancelarNFCe($venda->id, "Troca de produtos requisitada pelo cliente");
        return is_array($nfce);
    }

    public function deleteVenda($id){
        $venda = VendaCaixa
        ::where('id', $id)
        ->first();


        $stockMove = new StockMove();

        foreach($venda->itens as $i){
            if($i->produto->receita){
                $receita = $i->produto->receita;
                foreach($receita->itens as $rec){

                    if($i->itemPedido != NULL && $i->itemPedido->tamanho != NULL){
                        $totalSabores = count($i->itemPedido->sabores);
                        $produtoPizza = ProdutoPizza::
                        where('produto_id', $i->produto->delivery->id)
                        ->where('tamanho_id', $i->itemPedido->tamanho->id)
                        ->first();

                        $stockMove->pluStock(
                            $rec->produto_id, $i->quantidade 
                      * 
                            ((($rec->quantidade/$totalSabores)/$receita->pedacos)*$produtoPizza->tamanho->pedacos)/$receita->rendimento
                        );

                    }else{
                        $stockMove->pluStock($rec->produto_id, 
                            $i->quantidade);
                    }
                }
            }else{
                $stockMove->pluStock($i->produto_id, 
                        $i->quantidade); // -50 na altera valor compra
            }
        }

        if($venda->delete()){
            session()->flash("mensagem_sucesso", "Venda removida com sucesso!");
        }else{
            session()->flash('mensagem_erro', 'Erro ao remover venda!');
        }
        return redirect('/frenteCaixa/devolucao');

    }

    public function list(){
        // $vendas = VendaCaixa::
        // orderBy('id', 'desc')
        // ->get();

        $vendas = VendaCaixa::filtroData(
            $this->parseDate(date("Y-m-d")),
            $this->parseDate(date("Y-m-d"), true)
        );


        $somaTiposPagamento = $this->somaTiposPagamento($vendas);
        $cfgCaixa = ConfigCaixa::where('usuario_id', get_id_user())->first();
        return view('frontBox/list')
        ->with('vendas', $vendas)
        ->with('frenteCaixa', true)
        ->with('somaTiposPagamento', $somaTiposPagamento)
        ->with('cfgCaixa', $cfgCaixa)
        ->with('info', "Lista de vendas de Hoje: " . date("d/m/Y") )
        ->with('title', 'Lista de Vendas na Frente de Caixa');
    }

    private function dinheiroDaVenda($v){
        $venda = (float) str_replace(',', '.', (string)($v->valor_total ?? 0));
        $itens = 0.0;
        try {
            foreach($v->itens as $i){
                $q = (float) str_replace(',', '.', (string)$i->quantidade);
                $vu = (float) str_replace(',', '.', (string)$i->valor);
                if($q <= 0) $q = 1;
                $itens += $q * $vu;
            }
        } catch (\Throwable $e) {}

        $dinheiro = 0.0;
        $outros = 0.0;
        foreach([1, 2, 3] as $n){
            $tp = trim((string)($v->{'tipo_pagamento_'.$n} ?? ''));
            $vl = (float) str_replace(',', '.', (string)($v->{'valor_pagamento_'.$n} ?? 0));
            if($tp === '' || abs($vl) < 0.0001) continue;
            if($tp === '1') $tp = '01';
            if($tp === '01') $dinheiro += $vl;
            else $outros += $vl;
        }
        $recebido = (float) str_replace(',', '.', (string)($v->dinheiro_recebido ?? 0));
        $tipo = trim((string)($v->tipo_pagamento ?? ''));
        if($tipo === '1') $tipo = '01';

        $ehDinheiro = ($dinheiro > 0) || $tipo === '01' || ($recebido > 0 && $outros <= 0);
        if(!$ehDinheiro) return 0.0;

        $base = $venda;
        if($itens > 0.009 && ($base <= 0 || $base > $itens + 0.05)) $base = $itens;
        $nota = $dinheiro > 0 ? $dinheiro : $recebido;
        if($nota <= 0) return $base > 0 ? $base : 0;
        $troco = (float) str_replace(',', '.', (string)($v->troco ?? 0));
        if($troco < 0) $troco = 0;
        if($troco <= 0.009 && $nota > $base + 0.009 && $base > 0) $troco = $nota - $base;
        if($troco > $nota) $troco = 0;
        $ficou = $nota - $troco;
        if($outros > 0 && $base > 0){
            $parte = $base - $outros;
            if($parte < 0) $parte = 0;
            if($ficou > $parte) $ficou = $parte;
        }
        if($ficou < 0) $ficou = 0;
        return $ficou;
    }

    private function somaTiposPagamento($vendas){
        $tipos = $this->preparaTipos();

        foreach($vendas as $v){
            $partes = [];
            foreach([1, 2, 3] as $n){
                $tp = trim((string)($v->{'tipo_pagamento_'.$n} ?? ''));
                $vl = (float) str_replace(',', '.', (string)($v->{'valor_pagamento_'.$n} ?? 0));
                if($tp !== '' && abs($vl) > 0.0001){
                    if($tp === '1') $tp = '01';
                    $partes[] = ['tipo' => $tp, 'valor' => $vl];
                }
            }

            $ficouDinheiro = $this->dinheiroDaVenda($v);

            if(count($partes) > 0){
                foreach($partes as $p){
                    if($p['tipo'] === '01') continue;
                    if(!isset($tipos[$p['tipo']])) $tipos[$p['tipo']] = 0;
                    $tipos[$p['tipo']] += $p['valor'];
                }
                if(!isset($tipos['01'])) $tipos['01'] = 0;
                $tipos['01'] += $ficouDinheiro;
                continue;
            }

            $tp = trim((string)($v->tipo_pagamento ?? ''));
            if($tp === '1') $tp = '01';
            if($tp === '01'){
                if(!isset($tipos['01'])) $tipos['01'] = 0;
                $tipos['01'] += $ficouDinheiro;
                continue;
            }
            if($tp === '' || !isset($tipos[$tp])) continue;
            $tipos[$tp] += (float)$v->valor_total;
        }
        return $tipos;

    }

    private function somasFechamento($somaTiposPagamento){
        $somas = [];
        foreach($somaTiposPagamento as $code => $valor){
            $valor = (float)$valor;
            if($valor <= 0.0001 && (string)$code !== '01') continue;
            $somas[$code] = [
                'nome' => \App\Models\VendaCaixa::getTipoPagamento($code) ?: (string)$code,
                'sistema' => $valor,
            ];
        }
        if(!isset($somas['01'])){
            $somas = ['01' => ['nome' => 'Dinheiro', 'sistema' => 0]] + $somas;
        }
        return $somas;
    }

    private function preparaTipos(){
        $temp = [];
        foreach(VendaCaixa::tiposPagamento() as $key => $tp){
            $temp[$key] = 0;
        }
        return $temp;
    }

    public function devolucao(){
        $vendas = VendaCaixa::
        orderBy('id', 'desc')
        ->limit(20)
        ->get();
        return view('frontBox/devolucao')
        ->with('vendas', $vendas)
        ->with('frenteCaixa', true)
        ->with('nome', '')
        ->with('nfce', '')
        ->with('valor', '')
        ->with('info', "Lista das ultimas 20 vendas")

        ->with('title', 'Devolução');
    }

    public function filtro(Request $request){
        $dataInicial = $request->data_inicial;
        $dataFinal = $request->data_final;

        $vendas = VendaCaixa::filtroData(
            $this->parseDate($dataInicial),
            $this->parseDate($dataFinal, true)
        );

        $somaTiposPagamento = $this->somaTiposPagamento($vendas);

        $cfgCaixa = ConfigCaixa::where('usuario_id', get_id_user())->first();
        return view('frontBox/list')
        ->with('vendas', $vendas)
        ->with('dataInicial', $dataInicial)
        ->with('somaTiposPagamento', $somaTiposPagamento)
        ->with('cfgCaixa', $cfgCaixa)
        ->with('info', "Lista de vendas período: $dataInicial até $dataFinal")
        ->with('dataFinal', $dataFinal)
        ->with('frenteCaixa', true)
        ->with('title', 'Filtro de Vendas na Frente de Caixa');
    }


    private function parseDate($date, $plusDay = false){
        if($plusDay == false)
            return date('Y-m-d', strtotime(str_replace("/", "-", $date)));
        else
            return date('Y-m-d', strtotime("+1 day",strtotime(str_replace("/", "-", $date))));
    }



    public function filtroCliente(Request $request){

        $vendas = VendaCaixa::filtroCliente($request->nome);
        return view('frontBox/devolucao')
        ->with('vendas', $vendas)
        ->with('frenteCaixa', true)
        ->with('valor', '')
        ->with('nome', $request->nome)
        ->with('nfce', '')
        ->with('info', "Filtro cliente: $request->nome")

        ->with('title', 'Filtro por cliente');
    }


    public function filtroNFCe(Request $request){

        $vendas = VendaCaixa::filtroNFCe($request->nfce);
        return view('frontBox/devolucao')
        ->with('vendas', $vendas)
        ->with('frenteCaixa', true)
        ->with('valor', '')
        ->with('nfce', $request->nfce)
        ->with('nome', '')
        ->with('info', "Filtro NFCE: $request->nfce")
        ->with('title', 'Filtro por NFCe');
    }

    public function filtroValor(Request $request){

        $vendas = VendaCaixa::filtroValor($request->valor);
        return view('frontBox/devolucao')
        ->with('vendas', $vendas)
        ->with('frenteCaixa', true)
        ->with('nfce', '')
        ->with('valor', $request->valor)
        ->with('nome', '')
        ->with('info', "Filtro valor: $request->valor")

        ->with('title', 'Filtro por Valor');
    }

    public function fechar(){
        $abertura = AberturaCaixa::where('ultima_venda', 0)->orderBy('id', 'desc')->first();
        $ultimaFechada = AberturaCaixa::where('ultima_venda', '>', 0)->orderBy('id', 'desc')->first();

        $ultimaVendaCaixa = VendaCaixa::orderBy('id', 'desc')->first();
        $vendas = [];
        $somaTiposPagamento = [];
        if($ultimaVendaCaixa != null){
            $ultimaVendaCaixa = $ultimaVendaCaixa->id;

            $vendas = VendaCaixa
            ::whereBetween('id', [($ultimaFechada != null ? $ultimaFechada->ultima_venda+1 : 0), 
                $ultimaVendaCaixa])
            ->with('itens')
            ->get();

            $somaTiposPagamento = $this->somaTiposPagamento($vendas);

        }
        $somas = $this->somasFechamento($somaTiposPagamento);
        if(isset($somas['01'])){
            $somas['01']['troco'] = 0;
        }
        if($abertura == null){
            return redirect('/frenteCaixa')->with('erro', 'O caixa esta fechado!!');
        }else{
            return view('frontBox/fechar_caixa')
            ->with('vendas', $vendas)
            ->with('abertura', $abertura)
            ->with('fundo', (float)($abertura->valor ?? 0))
            ->with('somaTiposPagamento', $somaTiposPagamento)
            ->with('somas', $somas)
            ->with('title', 'Fechar caixa');
        }
    }

    public function fecharPost(Request $request){
        $id = $request->abertura_id;
        $abertura = AberturaCaixa::find($id);
        $ultimaVendaCaixa = VendaCaixa::orderBy('id', 'desc')->first();
        $abertura->ultima_venda = $ultimaVendaCaixa->id;
        $abertura->save();
        session()->flash("mensagem_sucesso", "Caixa fechado com sucesso!");
        return redirect('frenteCaixa/list');
    }

    public function fechamentos(){
        $aberturas = AberturaCaixa::where('ultima_venda', '>', 0)->get();
        $arr = [];

        for($i = 0; $i < sizeof($aberturas); $i++){
            $atual = $aberturas[$i]->ultima_venda;
            if($i == 0){
                $anterior = 0;
            }else{
                $anterior = $aberturas[$i-1]->ultima_venda;
            }
            $vendas = VendaCaixa
            ::whereBetween('id', [$anterior+1, 
                $atual])
            ->get();

            $total = 0;
            foreach($vendas as $v){
                $total += $v->valor_total;
            }

            $temp = [
                'inicio' => \Carbon\Carbon::parse($aberturas[$i]->created_at)->format('d/m/Y H:i:s'),
                'fim' => \Carbon\Carbon::parse($aberturas[$i]->updated_at)->format('d/m/Y H:i:s'),
                'total' => $total,
                'id' => $aberturas[$i]->id
            ];

            array_push($arr, $temp);
        }

        usort($arr, function ($a, $b) {
            return ($a['id'] < $b['id']) ? 1 : -1;
        });

        return view('frontBox/fechamentos')
        ->with('fechamentos', $arr)
        ->with('title', 'Lista de Caixas');
    }

    public function listaFechamento($id){
        $aberturas = AberturaCaixa::all();
        $abertura = null;
        $inicio = 0;
        $fim = 0;

        for($i = 0; $i < sizeof($aberturas); $i++){
            if($aberturas[$i]->id == $id){
                $abertura = $aberturas[$i];
                if($i > 0){
                    $inicio = $aberturas[$i-1]->ultima_venda +1;
                }

                $fim = $aberturas[$i]->ultima_venda;
            }
        }

        $vendas = [];
        $somaTiposPagamento = [];


        $vendas = VendaCaixa
        ::whereBetween('id', [$inicio, 
            $fim])
        ->get();

        $somaTiposPagamento = $this->somaTiposPagamento($vendas);

        return view('frontBox/lista_fecha_caixa')
        ->with('vendas', $vendas)
        ->with('abertura', $abertura)
        ->with('fundo', (float)($abertura->valor ?? 0))
        ->with('somaTiposPagamento', $somaTiposPagamento)
        ->with('somas', $this->somasFechamento($somaTiposPagamento))
        ->with('title', 'Detalhe fecha caixa');
    }

    public function config(){

        $config = ConfigCaixa::
        where('usuario_id', get_id_user())
        ->first();

        $usuarioId = get_id_user();
        $formas = FormaPagamentoCaixa::where('usuario_id', $usuarioId)
            ->orderBy('ordem')->orderBy('id')->get();

        // se ainda não cadastrou, cria padrões
        if($formas->count() == 0){
            foreach(FormaPagamentoCaixa::padroes($usuarioId) as $p){
                FormaPagamentoCaixa::create($p);
            }
            $formas = FormaPagamentoCaixa::where('usuario_id', $usuarioId)
                ->orderBy('ordem')->orderBy('id')->get();
        }

        $codigosNfce = [
            '01' => 'Dinheiro',
            '02' => 'Cheque',
            '03' => 'Cartão de Crédito',
            '04' => 'Cartão de Débito',
            '05' => 'Crédito Loja',
            '10' => 'Vale Alimentação',
            '11' => 'Vale Refeição',
            '12' => 'Vale Presente',
            '13' => 'Vale Combustível',
            '15' => 'Boleto Bancário',
            '16' => 'Depósito Bancário',
            '17' => 'Pagamento Instantâneo (PIX)',
            '18' => 'Transferência bancária',
            '19' => 'Programa de fidelidade',
            '90' => 'Sem pagamento',
            '99' => 'Outros',
        ];

        return view('frontBox/config')
        ->with('config', $config)
        ->with('formas', $formas)
        ->with('codigosNfce', $codigosNfce)
        ->with('title', 'Configuração Caixa');
    }

    public function formaPagamentoSave(Request $request){
        $usuarioId = get_id_user();
        $id = $request->id ? (int)$request->id : 0;
        $nome = trim($request->nome ?? '');
        $codigo = trim($request->codigo ?? '99');
        $tecla = strtolower(substr(trim($request->tecla ?? ''), 0, 1));
        $ordem = (int)($request->ordem ?? 0);
        $ativo = $request->ativo ? 1 : 0;

        if($nome === ''){
            session()->flash('mensagem_erro', 'Informe o nome da forma de pagamento.');
            return redirect()->back();
        }

        $data = [
            'usuario_id' => $usuarioId,
            'nome' => $nome,
            'codigo' => $codigo ?: '99',
            'tecla' => $tecla,
            'ordem' => $ordem,
            'ativo' => $ativo,
        ];

        if($id > 0){
            $f = FormaPagamentoCaixa::where('id', $id)->where('usuario_id', $usuarioId)->first();
            if($f){
                foreach($data as $k=>$v){ if($k != 'usuario_id') $f->$k = $v; }
                $f->save();
                session()->flash('mensagem_sucesso', 'Forma de pagamento atualizada!');
            }
        }else{
            FormaPagamentoCaixa::create($data);
            session()->flash('mensagem_sucesso', 'Forma de pagamento cadastrada!');
        }
        return redirect()->back();
    }

    public function formaPagamentoDelete($id){
        $f = FormaPagamentoCaixa::where('id', $id)->where('usuario_id', get_id_user())->first();
        if($f){
            $f->delete();
            session()->flash('mensagem_sucesso', 'Forma de pagamento removida!');
        }
        return redirect()->back();
    }

    public function configSave(Request $request){
        try {
            $config = \App\Models\ConfigCaixa::where('usuario_id', get_id_user())->first();

            $nomeImp = trim((string)($request->impressora_nome ?? ''));
            try {
                if (!\Illuminate\Support\Facades\Schema::hasColumn('config_caixas', 'imprimir_delivery_faturar')) {
                    \Illuminate\Support\Facades\Schema::table('config_caixas', function ($table) {
                        $table->tinyInteger('imprimir_delivery_faturar')->default(1);
                    });
                }
            } catch (\Exception $e) {}
            $imprimirDeliveryFaturar = $request->has('imprimir_delivery_faturar') ? 1 : 0;
            $dataBase = [
                'finalizar' => $request->finalizar ?? '',
                'reiniciar' => $request->reiniciar ?? '',
                'editar_desconto' => $request->editar_desconto ?? '',
                'editar_acrescimo' => $request->editar_acrescimo ?? '',
                'editar_observacao' => $request->editar_observacao ?? '',
                'setar_valor_recebido' => $request->setar_valor_recebido ?? '',
                'forma_pagamento_dinheiro' => $request->forma_pagamento_dinheiro ?? '',
                'forma_pagamento_debito' => $request->forma_pagamento_debito ?? '',
                'forma_pagamento_credito' => $request->forma_pagamento_credito ?? '',
                'forma_pagamento_pix' => $request->forma_pagamento_pix ?? '',
                'setar_leitor' => $request->setar_leitor ?? '',
                'impressora_modelo' => (int)($request->impressora_modelo ?? 80),
                'modelo_pdv' => $request->modelo_pdv ?? 0,
                'valor_recebido_automatico' => $request->has('valor_recebido_automatico') ? 1 : 0,
                'qz_ativo' => $nomeImp !== '' ? 1 : 0,
                'impressora_nome' => $nomeImp,
                'impressora_marca' => $request->impressora_marca ?? 'generica',
                'qz_offset_x' => (float)($request->qz_offset_x ?? 0),
                'qz_margin_left' => (float)($request->qz_margin_left ?? 0),
                'qz_margin_right' => (float)($request->qz_margin_right ?? 0),
                'qz_margin_top' => (float)($request->qz_margin_top ?? 0),
                'imprimir_delivery_faturar' => $imprimirDeliveryFaturar,
            ];

            if($config == null){
                $dataBase['usuario_id'] = get_id_user();
                $config = \App\Models\ConfigCaixa::create($dataBase);
            } else {
                foreach($dataBase as $k => $v){
                    try { $config->$k = $v; } catch (\Exception $e) {}
                }
                $config->save();
            }

            try {
                \Illuminate\Support\Facades\DB::table('config_caixas')
                    ->where('id', $config->id)
                    ->update([
                        'impressora_nome' => $nomeImp,
                        'impressora_marca' => $dataBase['impressora_marca'],
                        'impressora_modelo' => $dataBase['impressora_modelo'],
                        'qz_ativo' => $dataBase['qz_ativo'],
                        'valor_recebido_automatico' => $dataBase['valor_recebido_automatico'],
                        'finalizar' => $dataBase['finalizar'],
                        'reiniciar' => $dataBase['reiniciar'],
                        'modelo_pdv' => $dataBase['modelo_pdv'],
                        'imprimir_delivery_faturar' => $imprimirDeliveryFaturar,
                    ]);
            } catch (\Exception $e) {
                session()->flash('mensagem_erro', 'Salvo parcial. Verifique colunas SQL da impressora. '.$e->getMessage());
                return redirect('/frenteCaixa/config');
            }

            session()->flash('mensagem_sucesso', 'Configuracao salva!'.($nomeImp ? ' Impressora: '.$nomeImp : ''));
        } catch (\Exception $e) {
            session()->flash('mensagem_erro', 'Erro ao salvar: '.$e->getMessage());
        }
        return redirect('/frenteCaixa/config');
    }

    public function flagImprimirDelivery(){
        $config = \App\Models\ConfigCaixa::where('usuario_id', get_id_user())->first();
        $on = 1;
        if($config){
            $raw = $config->getAttribute('imprimir_delivery_faturar');
            if($raw !== null && $raw !== ''){
                $on = ((int)$raw) === 1 ? 1 : 0;
            }
        }
        return response((string)$on, 200)->header('Content-Type', 'text/plain');
    }

    public function saveItemPedido(Request $request){
        $this->_validateItem($request);

        $comanda = Pedido::
        where('comanda', $request->id)
        ->where('desativado', false)
        ->first();

        if($comanda == null){
            $res = Pedido::create([
                'comanda' => $request->id,
                'observacao' => $request->observacao ?? '',
                'status' => false,
                'nome' => '',
                'rua' => '',
                'numero' => '',
                'bairro_id' => null,
                'referencia' => '',
                'telefone' => '',
                'fechar_mesa' => false,
                'desativado' => false,
                'mesa_id' => $request->mesa_id != 'null' ? $request->mesa_id : null
            ]);
            if($res) {
                $result = ItemPedido::create([
                    'pedido_id' => $res->id,
                    'produto_id' => $request->produto,
                    'quantidade' => str_replace(",", ".", $request->quantidade),
                    'status' => false,
                    'tamanho_pizza_id' => $request->tamanho_pizza_id ?? NULL,
                    'observacao' => $request->observacao ?? '',
                    'valor' => str_replace(",", ".", $request->valor),
                    'impresso' => 0, 
                    'usuario_id' => get_id_user()
                ]);

                if($request->adicional > 0){
                    $item = ItemPedidoComplementoLocal::create([
                        'item_pedido' => $result->id,
                        'complemento_id' => $request->adicional,
                        'quantidade' => str_replace(",", ".", $request->quantidade),
                    ]);
                }
                session()->flash('mensagem_sucesso', 'Comanda aberta com sucesso!');
                return redirect('/frenteCaixa/comPedido/'.$res->id);

            }
        }else{
            $result = ItemPedido::create([
                'pedido_id' => $comanda->id,
                'produto_id' => $request->produto,
                'quantidade' => str_replace(",", ".", $request->quantidade),
                'status' => false,
                'tamanho_pizza_id' => $request->tamanho_pizza_id ?? NULL,
                'observacao' => $request->observacao ?? '',
                'valor' => str_replace(",", ".", $request->valor),
                'impresso' => 0, 
                'usuario_id' => get_id_user()
            ]);

            if($request->adicional > 0){
                $item = ItemPedidoComplementoLocal::create([
                    'item_pedido' => $result->id,
                    'complemento_id' => $request->adicional,
                    'quantidade' => str_replace(",", ".", $request->quantidade),
                ]);
            }
            // session()->flash('mensagem_erro', 'Esta comanda encontra-se ativa!');
            // return redirect()->back();
            session()->flash('mensagem_sucesso', 'Item adicionado com sucesso!');
            return redirect('/frenteCaixa/comPedido/'.$comanda->id);
        }
    }

    private function _validateItem(Request $request){
        $validaTamanho = false;

        $rules = [
            'id' => 'required',
            'produto' => 'required|numeric|min:1',
            'quantidade' => 'required',
            'valor' => 'required',
        ];

        $messages = [
            'id.required' => 'Campo obrigatório.',
            'produto.required' => 'O campo produto é obrigatório.',
            'produto.numeric' => 'O campo produto é obrigatório.',
            'produto.min' => 'O campo produto é obrigatório.',
            'quantidade.required' => 'O campo quantidade é obrigatório.',
            'valor.required' => 'O campo valor é obrigatório.',
        ];

        $this->validate($request, $rules, $messages);
    }

    public function deleteItemPedido($id){
        $item = ItemPedido::
        where('id', $id)
        ->first();

        PedidoDelete::create(
            [
                'pedido_id' => $item->pedido_id,
                'produto' => $item->nomeDoProduto(),
                'quantidade' => $item->quantidade,
                'valor' => $item->valor,
                'data_insercao' => \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i:s')
            ]
        );

        if($item->delete()){
            session()->flash('mensagem_sucesso', 'Item removido!');
        }else{
            session()->flash('mensagem_erro', 'Erro');
        }
        return redirect()->back();
    }

    public function deletePedido($id){
        $pedido = Pedido::
        where('id', $id)
        ->first();

        if($pedido->delete()){
            session()->flash('mensagem_sucesso', 'Pedido removido!');
        }else{
            session()->flash('mensagem_erro', 'Erro');
        }
        return redirect('/frenteCaixa');
    }


    /**
     * Download / entrega do certificado público QZ Tray
     */
/**
     * Download do certificado público QZ Tray
     */


    public function qzCertificate()
    {
        $paths = [
            storage_path('app/qz/digital-certificate.txt'),
            public_path('qz/digital-certificate.txt'),
            base_path('storage/app/qz/digital-certificate.txt'),
            base_path('public/qz/digital-certificate.txt'),
        ];
        $cert = null;
        foreach ($paths as $p) {
            if (is_file($p) && is_readable($p)) {
                $tmp = file_get_contents($p);
                if ($tmp && strpos($tmp, 'BEGIN CERTIFICATE') !== false) {
                    $cert = $tmp;
                    break;
                }
            }
        }
        if (!$cert) {
            return response('Certificado QZ nao encontrado', 404)
                ->header('Content-Type', 'text/plain; charset=UTF-8');
        }
        return response($cert, 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'no-store');
    }

    public function qzSign(Request $request)
    {
        $toSign = $request->input('request');
        if (($toSign === null || $toSign === '') && $request->getContent()) {
            $json = json_decode($request->getContent(), true);
            if (is_array($json) && isset($json['request'])) {
                $toSign = $json['request'];
            }
        }
        if ($toSign === null || $toSign === '') {
            return response('Missing request data', 400)
                ->header('Content-Type', 'text/plain; charset=UTF-8');
        }

        $keyPaths = [
            storage_path('app/qz/private-key.pem'),
            base_path('storage/app/qz/private-key.pem'),
        ];
        $keyPem = null;
        foreach ($keyPaths as $p) {
            if (is_file($p) && is_readable($p)) {
                $keyPem = file_get_contents($p);
                break;
            }
        }
        if (!$keyPem) {
            return response('Private key not found in storage/app/qz/private-key.pem', 500)
                ->header('Content-Type', 'text/plain; charset=UTF-8');
        }

        $privateKey = openssl_pkey_get_private($keyPem);
        if (!$privateKey) {
            return response('Invalid private key', 500)
                ->header('Content-Type', 'text/plain; charset=UTF-8');
        }

        $signature = '';
        $ok = openssl_sign($toSign, $signature, $privateKey, OPENSSL_ALGO_SHA512);
        if (!$ok) {
            $ok = openssl_sign($toSign, $signature, $privateKey, 'sha512');
        }
        if (!$ok || $signature === '') {
            return response('openssl_sign failed', 500)
                ->header('Content-Type', 'text/plain; charset=UTF-8');
        }

        return response(base64_encode($signature), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'no-store');
    }

    public function qzGerarCertificado()
    {
        $dir = storage_path('app/qz');
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $keyFile = $dir . '/private-key.pem';
        $certFile = $dir . '/digital-certificate.txt';

        if (!function_exists('openssl_pkey_new')) {
            session()->flash('mensagem_erro', 'Extensao OpenSSL do PHP nao esta ativa.');
            return redirect()->back();
        }

        $sslConfig = [
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
            'digest_alg' => 'sha256',
        ];
        $res = openssl_pkey_new($sslConfig);
        if (!$res) {
            session()->flash('mensagem_erro', 'Nao foi possivel gerar a chave.');
            return redirect()->back();
        }
        $dn = [
            'countryName' => 'BR',
            'organizationName' => 'DTech Informatica',
            'commonName' => 'DTech PDV QZ Tray',
        ];
        $csr = openssl_csr_new($dn, $res, $sslConfig);
        $cert = openssl_csr_sign($csr, null, $res, 3650, $sslConfig);
        $keyOut = '';
        $certOut = '';
        openssl_pkey_export($res, $keyOut);
        openssl_x509_export($cert, $certOut);
        if (!$keyOut || !$certOut) {
            session()->flash('mensagem_erro', 'Falha ao exportar certificado.');
            return redirect()->back();
        }
        file_put_contents($keyFile, $keyOut);
        @chmod($keyFile, 0640);
        file_put_contents($certFile, $certOut);
        $pubDir = public_path('qz');
        if (!is_dir($pubDir)) {
            @mkdir($pubDir, 0755, true);
        }
        file_put_contents($pubDir . '/digital-certificate.txt', $certOut);

        session()->flash('mensagem_sucesso', 'Certificado gerado! Baixe e importe no QZ Tray.');
        return redirect()->back();
    }



    /** Detalhes da venda (itens) para modal da lista */
    public function detalheVenda($id){
        $venda = VendaCaixa::with(['itens.produto', 'cliente', 'usuario'])->find($id);
        if(!$venda){
            return response()->json(['ok' => false, 'msg' => 'Venda não encontrada.'], 404);
        }

        $itens = [];
        foreach($venda->itens as $it){
            $nome = '';
            try {
                $nome = $it->produto->nome ?? ($it->produto->produto->nome ?? 'Item');
            } catch (\Throwable $e) {
                $nome = 'Item #'.$it->produto_id;
            }
            $itens[] = [
                'produto' => $nome,
                'quantidade' => (float)$it->quantidade,
                'valor' => (float)$it->valor,
                'subtotal' => (float)$it->quantidade * (float)$it->valor,
                'observacao' => $it->observacao ?? '',
            ];
        }

        $clienteNome = 'Consumidor';
        try {
            if($venda->cliente){
                $clienteNome = $venda->cliente->razao_social ?? ($venda->cliente->nome ?? 'Consumidor');
            } elseif(!empty($venda->nome)){
                $clienteNome = $venda->nome;
            }
        } catch (\Throwable $e) {}

        $usuarioNome = '';
        try { $usuarioNome = $venda->usuario->nome ?? ''; } catch (\Throwable $e) {}

        return response()->json([
            'ok' => true,
            'id' => $venda->id,
            'cliente' => $clienteNome,
            'data' => $venda->created_at ? date('d/m/Y H:i:s', strtotime($venda->created_at)) : '',
            'forma_pagamento' => $venda->forma_pagamento ?? '',
            'tipo_pagamento' => $venda->tipo_pagamento ?? '',
            'tipo_pagamento_label' => VendaCaixa::getTipoPagamento($venda->tipo_pagamento ?? '') ?: ($venda->forma_pagamento ?? ''),
            'estado' => $venda->estado ?? '',
            'valor_total' => (float)$venda->valor_total,
            'desconto' => (float)($venda->desconto ?? 0),
            'acrescimo' => (float)($venda->acrescimo ?? 0),
            'troco' => (float)($venda->troco ?? 0),
            'observacao' => $venda->observacao ?? '',
            'usuario' => $usuarioNome,
            'itens' => $itens,
        ]);
    }

}
