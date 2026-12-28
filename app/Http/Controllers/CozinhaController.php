<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ItemPedido;
use App\Models\ItemPedidoDelivery;
use App\Models\TelaPedido;
use App\Models\DeliveryConfig;
use Illuminate\Support\Facades\DB;

class CozinhaController extends Controller
{
    public function __construct(){
        $this->middleware(function ($request, $next) {
            $value = session('user_logged');
            if(!$value){
                return redirect("/login");
            }
            return $next($request);
        });
    }

    private function separarDelivery(){
        $config = DeliveryConfig::first();
        if(!$config){
            return false;
        }
        return $config->separar_cozinha_delivery == 1
            || $config->separar_cozinha_delivery === true
            || $config->separar_cozinha_delivery === '1';
    }

    private function telaAlerta($telaId, &$cache){
        $telaId = (int) $telaId;
        if($telaId <= 0) return null;
        if(!array_key_exists($telaId, $cache)){
            $cache[$telaId] = TelaPedido::find($telaId);
        }
        return $cache[$telaId];
    }

    private function corPorTempo($ts, $tela){
        if(!$tela || !$ts) return 'white';
        $dif = (int) floor(max(0, time() - (int) $ts) / 60);
        $amarelo = (int) ($tela->alerta_amarelo ?? 0);
        $vermelho = (int) ($tela->alerta_vermelho ?? 0);
        $cor = 'white';
        if($amarelo > 0 && $dif >= $amarelo) $cor = 'yellow';
        if($vermelho > 0 && $dif >= $vermelho) $cor = 'red';
        return $cor;
    }

    private function cardsDeliveryPendentes($itensDelivery, $telaId, $modoDeliveryOnly, $tipoTela = null){
        $grupos = [];
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('item_pedido_deliveries')
                || !\Illuminate\Support\Facades\Schema::hasTable('pedido_deliveries')) {
                return [];
            }
            $rows = \Illuminate\Support\Facades\DB::table('item_pedido_deliveries as i')
                ->join('pedido_deliveries as pe', 'pe.id', '=', 'i.pedido_id')
                ->leftJoin('produto_deliveries as pd', 'pd.id', '=', 'i.produto_id')
                ->leftJoin('produtos as p', 'p.id', '=', 'pd.produto_id')
                ->leftJoin('produtos as p2', 'p2.id', '=', 'i.produto_id')
                ->where(function ($w) {
                    $w->where('i.status', 0)->orWhere('i.status', false)->orWhereNull('i.status')->orWhere('i.status', '');
                })
                ->whereRaw("LOWER(TRIM(COALESCE(pe.estado, ''))) = 'ap'")
                ->orderBy('i.created_at', 'asc')
                ->get([
                    'i.id', 'i.pedido_id', 'i.quantidade', 'i.observacao', 'i.created_at',
                    'pe.observacao as obs_pedido', 'pe.cliente_id',
                    \Illuminate\Support\Facades\DB::raw('COALESCE(p.nome, p2.nome) as produto_nome'),
                    \Illuminate\Support\Facades\DB::raw('COALESCE(p.tela_id, p2.tela_id, 0) as tela_id'),
                ]);
        } catch (\Throwable $e) {
            return [];
        }

        $ids = [];
        foreach ($rows as $i) { $ids[] = (int) $i->id; }
        $extras = $this->extrasItensDelivery($ids);
        $telasCache = [];
        if($tipoTela) $telasCache[(int) $tipoTela->id] = $tipoTela;

        foreach ($rows as $i) {
            $itemTela = (int) ($i->tela_id ?? 0);
            if (!$modoDeliveryOnly && (int) $telaId > 0 && $itemTela > 0 && $itemTela !== (int) $telaId) {
                continue;
            }
            $pedidoId = (int) $i->pedido_id;
            if ($pedidoId <= 0) continue;

            if (!isset($grupos[$pedidoId])) {
                $clienteNome = '';
                try {
                    if (!empty($i->cliente_id) && \Illuminate\Support\Facades\Schema::hasTable('cliente_deliveries')) {
                        $cli = \Illuminate\Support\Facades\DB::table('cliente_deliveries')->where('id', $i->cliente_id)->first();
                        if ($cli) {
                            $clienteNome = trim((string) (($cli->nome ?? '') . ' ' . ($cli->sobre_nome ?? '')));
                        }
                    }
                } catch (\Throwable $e) {}
                $ts = !empty($i->created_at) ? (strtotime((string) $i->created_at) ?: time()) : time();
                $telaCor = $tipoTela ?: $this->telaAlerta($itemTela, $telasCache);
                $cor = $this->corPorTempo($ts, $telaCor);
                $grupos[$pedidoId] = [
                    'id' => $pedidoId,
                    'pedido_id' => $pedidoId,
                    'tipo' => 'delivery',
                    'lote_token' => '',
                    'comanda' => null,
                    'agrupado' => 1,
                    'cliente' => $clienteNome,
                    'data' => $i->created_at ? date('d/m H:i', $ts) : '',
                    'cor' => $cor,
                    'mesa' => '',
                    'observacao' => $i->obs_pedido ?? '',
                    'itens' => [],
                    'created_at' => (string) $i->created_at,
                    'enviado_ts' => $ts,
                ];
            }

            $grupos[$pedidoId]['itens'][] = [
                'id' => (int) $i->id,
                'nome' => $i->produto_nome ?: 'Produto',
                'quantidade' => $i->quantidade,
                'adicionais' => $extras['adicionais'][(int)$i->id] ?? '',
                'saboresPizza' => $extras['sabores'][(int)$i->id] ?? '',
                'tamanhoPizza' => false,
                'observacao' => $i->observacao ?? '',
            ];
        }
        return array_values($grupos);
    }

    private function extrasItensDelivery(array $ids){
        $out = ['adicionais' => [], 'sabores' => []];
        $ids = array_values(array_filter(array_map('intval', $ids)));
        if (!count($ids)) return $out;
        try {
            foreach (['item_pedido_complemento_deliveries', 'item_pedido_complementos_delivery'] as $tb) {
                if (!\Illuminate\Support\Facades\Schema::hasTable($tb)) continue;
                $fk = \Illuminate\Support\Facades\Schema::hasColumn($tb, 'item_pedido_id') ? 'item_pedido_id' : (\Illuminate\Support\Facades\Schema::hasColumn($tb, 'item_pedido') ? 'item_pedido' : null);
                if (!$fk || !\Illuminate\Support\Facades\Schema::hasTable('complemento_deliveries')) continue;
                $ads = \Illuminate\Support\Facades\DB::table($tb.' as c')
                    ->leftJoin('complemento_deliveries as a', 'a.id', '=', 'c.complemento_id')
                    ->whereIn('c.'.$fk, $ids)
                    ->get(['c.'.$fk.' as item_id', 'a.nome', 'c.quantidade']);
                foreach ($ads as $r) {
                    $nome = trim((string)($r->nome ?? ''));
                    if ($nome === '') continue;
                    if (strpos($nome, '>') !== false) {
                        $partes = explode('>', $nome);
                        $nome = trim((string)end($partes));
                    }
                    $qtd = (float)($r->quantidade ?? 1);
                    $txt = ($qtd > 1 ? ((int)$qtd).'x ' : '').$nome;
                    $iid = (int)$r->item_id;
                    if (!isset($out['adicionais'][$iid])) $out['adicionais'][$iid] = [];
                    $out['adicionais'][$iid][] = $txt;
                }
                break;
            }
        } catch (\Throwable $e) {}
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('item_pizza_pedidos')) {
                $sabs = \Illuminate\Support\Facades\DB::table('item_pizza_pedidos as s')
                    ->leftJoin('produto_deliveries as pd', 'pd.id', '=', 's.sabor_id')
                    ->leftJoin('produtos as p', 'p.id', '=', 'pd.produto_id')
                    ->whereIn('s.item_pedido', $ids)
                    ->get(['s.item_pedido', 'p.nome']);
                foreach ($sabs as $s) {
                    $nome = trim((string)($s->nome ?? ''));
                    if ($nome === '') continue;
                    $iid = (int)$s->item_pedido;
                    if (!isset($out['sabores'][$iid])) $out['sabores'][$iid] = [];
                    $out['sabores'][$iid][] = $nome;
                }
            }
        } catch (\Throwable $e) {}
        foreach ($out['adicionais'] as $k => $lista) $out['adicionais'][$k] = implode(' | ', $lista);
        foreach ($out['sabores'] as $k => $lista) $out['sabores'][$k] = implode(' | ', $lista);
        return $out;
    }

    public function index($id = NULL){
        $tela = 'Todos';
        $modoDelivery = false;

        if($id === 'delivery' || $id === 'Delivery'){
            $tela = 'Delivery';
            $modoDelivery = true;
            $id = 'delivery';
        }elseif($id != null){
            $t = TelaPedido::find($id);
            $tela = $t ? $t->nome : 'Todos';
        }

        return view('controleCozinha/index')
        ->with('cozinhaJs', true)
        ->with('id', $id)
        ->with('tela', $tela)
        ->with('modoDelivery', $modoDelivery)
        ->with('title', 'Controle de Pedidos');
    }

    public function buscar(Request $request){
        $separar = $this->separarDelivery();
        $tela = trim((string)$request->tela);
        $modoDeliveryOnly = ($tela === 'delivery');
        $telaId = is_numeric($tela) ? (int)$tela : 0;

        // Se configurado para trabalhar com IMPRESSAO, nao alimenta a tela de producao
        $cfgDel = DeliveryConfig::first();
        $modo = strtolower(trim((string)($cfgDel->modo_controle_pedido ?? 'tela')));
        $modoImpressao = ($modo === 'impressao');
        if($modoImpressao){
            return response()->json([]);
        }

        $itens = ItemPedido::with(['produto','pedido.mesa','itensAdicionais.adicional.categoria','sabores.produto.produto','tamanho'])->where('status', false)->whereNotNull('lote_token')->where('lote_token', '!=', '')->whereHas('pedido', function($q){ $q->where('imprimir', true)->where('desativado', false); })->orderBy('enviado_cozinha_at', 'desc')->get();
        $itensDelivery = ItemPedidoDelivery::with(['pedido.cliente','produto.produto','itensAdicionais.adicional','sabores.produto.produto','tamanho'])
            ->where(function($q){
                $q->where('status', 0)->orWhere('status', false)->orWhereNull('status');
            })
            ->orderBy('created_at', 'asc')
            ->get();

        $tipoTela = ($telaId > 0) ? TelaPedido::find($telaId) : null;
        $arr = [];

        // ========== COMANDA / MESA ==========
        if(!($separar && $modoDeliveryOnly)){
        $telasCache = [];
        if($tipoTela) $telasCache[(int)$tipoTela->id] = $tipoTela;
        $lotes = [];
            foreach($itens as $i){
                $pTemp = $i->produto;
                if(!$pTemp) continue;
                if($telaId > 0 && $pTemp->tela_id != $telaId) continue;

                $token = $i->lote_token ?: ('item_'.$i->id);
                if(!isset($lotes[$token])){
                    $lotes[$token] = [
                        'agrupado' => 1,
                        'tipo' => 'comanda',
                        'lote_token' => $token,
                        'pedido_id' => $i->pedido_id,
                        'comanda' => $i->pedido->comanda ?? '',
                        'mesa' => (isset($i->pedido->mesa_id) && $i->pedido->mesa_id) ? ($i->pedido->mesa->nome ?? '') : '',
                        'eh_reforco' => !empty($i->eh_reforco) ? 1 : 0,
                        'data' => $i->enviado_cozinha_at ? \Carbon\Carbon::parse($i->enviado_cozinha_at)->format('d/m H:i') : \Carbon\Carbon::parse($i->created_at)->format('d/m H:i'),
                        'cor' => 'white',
                        'itens' => [],
                        'enviado_ts' => $i->enviado_cozinha_at ? strtotime($i->enviado_cozinha_at) : strtotime($i->created_at),
                    ];
                }
                if(!empty($i->eh_reforco)) $lotes[$token]['eh_reforco'] = 1;

                $adicionais = "";
                foreach($i->itensAdicionais as $a){
                    $nomeAd = '';
                    try { $nomeAd = trim((string)($a->adicional->nome ?? '')); } catch (\Throwable $e) {}
                    if($nomeAd === '') continue;
                    if(strpos($nomeAd, '>') !== false){
                        $partes = explode('>', $nomeAd);
                        $nomeAd = trim((string)end($partes));
                    }
                    $adicionais .= $nomeAd . " | ";
                }
                if(strlen($adicionais) > 0) $adicionais = substr($adicionais, 0, -2);

                $saboresPizza = "";
                foreach($i->sabores as $key => $s){
                    $saboresPizza .= ($s->produto->produto->nome ?? '') . ($key < count($i->sabores)-1 ? " | " : "");
                }

                $nome = $pTemp->nome ?? '';
                if(!$nome && isset($pTemp->produto)) $nome = $pTemp->produto->nome ?? '';

                $difTs = $i->enviado_cozinha_at ? strtotime($i->enviado_cozinha_at) : strtotime($i->created_at);
                $telaCor = $tipoTela ?: $this->telaAlerta($pTemp->tela_id ?? 0, $telasCache);

                $lotes[$token]['itens'][] = [
                    'id' => $i->id,
                    'nome' => $nome,
                    'quantidade' => $i->quantidade,
                    'adicionais' => $adicionais,
                    'saboresPizza' => $saboresPizza,
                    'tamanhoPizza' => ($i->tamanho != null) ? $i->tamanho->nome() : false,
                    'observacao' => $i->observacao,
                    'eh_reforco' => !empty($i->eh_reforco) ? 1 : 0,
                ];

                $lotes[$token]['cor'] = $this->corPorTempo($difTs ?: ($lotes[$token]['enviado_ts'] ?? time()), $telaCor);
            }
            uasort($lotes, function($a,$b){ return ($a['enviado_ts'] ?? 0) <=> ($b['enviado_ts'] ?? 0); }); // mais antigos na frente
            foreach($lotes as $lote){
                $arr[] = $lote;
            }
        }

        // Pedido do frente (delivery aprovado): entra na tela do produto.
        // Sem tela no produto, entra na tela aberta para nao sumir.
        foreach($this->cardsDeliveryPendentes($itensDelivery, $telaId, ($separar && $modoDeliveryOnly), $tipoTela) as $card){
            $arr[] = $card;
        }

        usort($arr, function($a, $b){
            $ca = is_array($a) ? ($a['created_at'] ?? '') : ($a->created_at ?? '');
            $cb = is_array($b) ? ($b['created_at'] ?? '') : ($b->created_at ?? '');
            return strcmp((string)$ca, (string)$cb);
        });

        
        // Ordena mais antigos primeiro e marca prioritarios
        $qtdPrior = 5;
        try {
            $cfgP = \App\Models\DeliveryConfig::first();
            if($cfgP && isset($cfgP->qtd_pedidos_prioritarios)){
                $qtdPrior = max(0, (int)$cfgP->qtd_pedidos_prioritarios);
            }
        } catch (\Exception $e) {}

        usort($arr, function($a, $b){
            $ta = is_array($a) ? ($a['enviado_ts'] ?? strtotime($a['created_at'] ?? $a['data'] ?? 'now')) : strtotime($a->created_at ?? 'now');
            $tb = is_array($b) ? ($b['enviado_ts'] ?? strtotime($b['created_at'] ?? $b['data'] ?? 'now')) : strtotime($b->created_at ?? 'now');
            if(!is_numeric($ta)) $ta = 0;
            if(!is_numeric($tb)) $tb = 0;
            return $ta <=> $tb; // antigos primeiro
        });

        $idx = 0;
        foreach($arr as $k => $item){
            $isPrior = ($idx < $qtdPrior);
            if(is_array($item)){
                $arr[$k]['prioritario'] = $isPrior ? 1 : 0;
                unset($arr[$k]['enviado_ts']);
            } else {
                $item->prioritario = $isPrior ? 1 : 0;
                $arr[$k] = $item;
            }
            $idx++;
        }

        if(!$modoDeliveryOnly){
            try {
                $avisos = \App\Http\Controllers\Api\GarcomApiController::listarCancelamentosTela($telaId);
                foreach(array_reverse($avisos) as $av){
                    array_unshift($arr, $av);
                }
            } catch (\Throwable $e) {}
        }

        try {
            $norm = [];
            foreach($arr as $item){
                if(is_array($item)){
                    if(empty($item['tipo'])){
                        if(!empty($item['lote_token'])) $item['tipo'] = 'comanda';
                        elseif(!isset($item['comanda']) || $item['comanda'] === null || $item['comanda'] === '') $item['tipo'] = 'delivery';
                    }
                    if(($item['tipo'] ?? '') === 'delivery' && !array_key_exists('lote_token', $item)) $item['lote_token'] = '';
                    $norm[] = $item;
                } else {
                    $norm[] = $item;
                }
            }
            $arr = \App\Http\Controllers\Api\GarcomApiController::aplicarEstadoProducao($norm);
        } catch (\Throwable $e) {}

        return response()->json(array_values($arr), 200);
    }

    public function concluido(Request $request){
        $idRaw = (string)$request->id;
        if(strpos($idRaw, 'cancel_') === 0){
            \App\Http\Controllers\Api\GarcomApiController::vistoCancelamento($idRaw);
            return response()->json(true, 200);
        }
        if($request->ehDelivery == 1){
            $item = ItemPedidoDelivery::find($request->id);
            if(!$item) return response()->json(false, 404);
            $item->status = true;
            return response()->json($item->save(), 200);
        }
        $item = ItemPedido::find($request->id);
        if(!$item) return response()->json(false, 404);
        $item->status = true;
        return response()->json($item->save(), 200);
    }

    public function concluidoPedido(Request $request){
        $itens = ItemPedidoDelivery::where('pedido_id', $request->pedido_id)
            ->where('status', false)->get();
        foreach($itens as $item){
            $item->status = true;
            $item->save();
        }
        return response()->json(true, 200);
    }

    public function desfazer(Request $request){
        if($request->pedido_id && $request->ehDelivery == 1){
            foreach(ItemPedidoDelivery::where('pedido_id', $request->pedido_id)->get() as $item){
                $item->status = false;
                $item->save();
            }
            return response()->json(true, 200);
        }
        if($request->ehDelivery == 1){
            $item = ItemPedidoDelivery::find($request->id);
        }else{
            $item = ItemPedido::find($request->id);
        }
        if(!$item) return response()->json(['erro' => 'Item não encontrado'], 404);
        $item->status = false;
        return response()->json($item->save(), 200);
    }

    public function selecionar(){
        $telas = TelaPedido::all();
        $separar = $this->separarDelivery();
        if(sizeof($telas) > 0 || $separar){
            $cfg = \App\Models\DeliveryConfig::first();
            $minutosAgrupa = ($cfg && isset($cfg->minutos_agrupa_comanda) && (int)$cfg->minutos_agrupa_comanda > 0)
                ? (int)$cfg->minutos_agrupa_comanda : 2;
            return view('controleCozinha/selecionar')
                ->with('telas', $telas)
                ->with('separar', $separar)
                ->with('minutos_agrupa_comanda', $minutosAgrupa)
                ->with('qtd_pedidos_prioritarios', ($cfg && isset($cfg->qtd_pedidos_prioritarios)) ? (int)$cfg->qtd_pedidos_prioritarios : 5)
                ->with('title', 'Tipo de controle');
        }
        return redirect('/controleCozinha/controle');
    }

    public function salvarConfigAgrupa(Request $request){
        $minutos = max(1, min(120, (int)($request->minutos_agrupa_comanda ?? 2)));
        $qtdPrior = max(0, min(50, (int)($request->qtd_pedidos_prioritarios ?? 5)));
        $cfg = \App\Models\DeliveryConfig::first();
        if($cfg){
            $cfg->minutos_agrupa_comanda = $minutos;
            $cfg->qtd_pedidos_prioritarios = $qtdPrior;
            $cfg->save();
        }
        session()->flash('mensagem_sucesso', 'Configuracao salva: agrupamento '.$minutos.' min | prioritarios: '.$qtdPrior);
        return redirect('/controleCozinha/selecionar');
    }

    public function concluidoLote(Request $request){
        $token = $request->lote_token;
        if(!$token) return response()->json(['erro' => 'Lote invalido'], 400);
        $itens = ItemPedido::where('lote_token', $token)->where('status', false)->get();
        foreach($itens as $item){
            $item->status = true;
            $item->save();
        }
        return response()->json(true, 200);
    }

    public function producaoEstado(Request $request){
        $ids = preg_split('/[,\s]+/', (string)$request->input('item_ids', ''));
        $ids = array_values(array_filter(array_map('intval', (array)$ids)));
        $res = \App\Http\Controllers\Api\GarcomApiController::acaoProducao(
            (string)$request->input('acao', ''),
            (string)$request->input('tipo', 'comanda'),
            (string)$request->input('lote_token', ''),
            (int)$request->input('pedido_id', 0),
            (string)$request->input('parte_id', ''),
            $ids
        );
        return response()->json($res, !empty($res['ok']) ? 200 : 422);
    }

}