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
        $modoImpressao = $cfgDel && (($cfgDel->modo_controle_pedido ?? 'tela') === 'impressao');
        if($modoImpressao){
            return response()->json([]);
        }

        $itens = ItemPedido::with(['produto','pedido.mesa','itensAdicionais.adicional.categoria','sabores.produto.produto','tamanho'])->where('status', false)->whereNotNull('lote_token')->where('lote_token', '!=', '')->whereHas('pedido', function($q){ $q->where('imprimir', true)->where('desativado', false); })->orderBy('enviado_cozinha_at', 'desc')->get();
        $itensDelivery = ItemPedidoDelivery::where('status', false)->orderBy('created_at', 'asc')->get();

        $tipoTela = ($telaId > 0) ? TelaPedido::find($telaId) : null;
        $arr = [];

        // ========== COMANDA / MESA ==========
        if(!($separar && $modoDeliveryOnly)){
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
                foreach($i->itensAdicionais as $key => $a){
                    if(isset($a->adicional->categoria->adicional) && $a->adicional->categoria->adicional){
                        $adicionais .= $a->adicional->nome . " | ";
                    }
                }
                if(strlen($adicionais) > 0) $adicionais = substr($adicionais, 0, -2);

                $saboresPizza = "";
                foreach($i->sabores as $key => $s){
                    $saboresPizza .= ($s->produto->produto->nome ?? '') . ($key < count($i->sabores)-1 ? " | " : "");
                }

                $nome = $pTemp->nome ?? '';
                if(!$nome && isset($pTemp->produto)) $nome = $pTemp->produto->nome ?? '';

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

                $dif = (int)((time() - ($lotes[$token]['enviado_ts']))/60);
                if($tipoTela && $dif > $tipoTela->alerta_amarelo) $lotes[$token]['cor'] = 'yellow';
                if($tipoTela && $dif > $tipoTela->alerta_vermelho) $lotes[$token]['cor'] = 'red';
            }
            uasort($lotes, function($a,$b){ return ($a['enviado_ts'] ?? 0) <=> ($b['enviado_ts'] ?? 0); }); // mais antigos na frente
            foreach($lotes as $lote){
                $arr[] = $lote;
            }
        }

        // ========== DELIVERY ==========
        if($separar && $modoDeliveryOnly){
            $grupos = [];
            $estadosCount = [];
            $amostraPendentes = [];

            foreach($itensDelivery as $i){
                $pedido = $i->pedido;
                $estado = $pedido ? trim((string)($pedido->estado ?? '')) : 'SEM_PEDIDO';

                // Conta estados dos pendentes
                if(!isset($estadosCount[$estado])) $estadosCount[$estado] = 0;
                $estadosCount[$estado]++;

                // Amostra dos 10 primeiros pendentes
                if(count($amostraPendentes) < 10){
                    $amostraPendentes[] = [
                        'item_id' => $i->id,
                        'pedido_id' => $i->pedido_id,
                        'status_item' => $i->status,
                        'estado_pedido' => $estado,
                        'tem_pedido' => $pedido ? true : false
                    ];
                }

                // Só aprovados
                if($estado !== 'ap') continue;

                $pedidoId = (int)$i->pedido_id;
                if($pedidoId <= 0) continue;

                $nome = 'Produto';
                if($i->produto){
                    if(!empty($i->produto->nome)){
                        $nome = $i->produto->nome;
                    }elseif(isset($i->produto->produto) && !empty($i->produto->produto->nome)){
                        $nome = $i->produto->produto->nome;
                    }
                }

                $adicionais = "";
                foreach($i->itensAdicionais as $key => $a){
                    $adicionais .= ($a->adicional->nome ?? '') . ($key < count($i->itensAdicionais)-1 ? " | " : "");
                }

                $saboresPizza = "";
                foreach($i->sabores as $key => $s){
                    $saboresPizza .= ($s->produto->produto->nome ?? '') . ($key < count($i->sabores)-1 ? " | " : "");
                }

                $tamanhoPizza = false;
                if($i->tamanho != null){
                    $tamanhoPizza = $i->tamanho->nome();
                }

                if(!isset($grupos[$pedidoId])){
                    $clienteNome = '';
                    try {
                        if($pedido && $pedido->cliente){
                            $clienteNome = $pedido->cliente->nome ?? '';
                        }
                    } catch (\Exception $e) {}

                    $dif = (int)((time() - strtotime($i->created_at))/60);
                    $cor = "white";
                    if($dif > 10) $cor = 'yellow';
                    if($dif > 20) $cor = 'red';

                    $grupos[$pedidoId] = [
                        'id' => $pedidoId,
                        'pedido_id' => $pedidoId,
                        'comanda' => null,
                        'agrupado' => 1,
                        'cliente' => $clienteNome,
                        'data' => \Carbon\Carbon::parse($i->created_at)->format('d/m H:i'),
                        'cor' => $cor,
                        'mesa' => '',
                        'observacao' => $pedido->observacao ?? '',
                        'itens' => [],
                        'created_at' => (string)$i->created_at
                    ];
                }

                $grupos[$pedidoId]['itens'][] = [
                    'id' => $i->id,
                    'nome' => $nome,
                    'quantidade' => $i->quantidade,
                    'adicionais' => $adicionais,
                    'saboresPizza' => $saboresPizza,
                    'tamanhoPizza' => $tamanhoPizza,
                    'observacao' => $i->observacao ?? ''
                ];
            }

            foreach($grupos as $g){
                $arr[] = $g;
            }

            // Se vazio, devolve diagnóstico detalhado
            if(count($arr) === 0){
                // Conta quantos itens (qualquer status) estão em pedidos ap
                $qtdApPendentes = 0;
                try {
                    $qtdApPendentes = ItemPedidoDelivery::where('status', false)
                        ->whereHas('pedido', function($q){
                            $q->where('estado', 'ap');
                        })->count();
                } catch (\Exception $e) {
                    $qtdApPendentes = -1; // erro na relation
                }

                return response()->json([
                    '_debug' => true,
                    'separar' => $separar,
                    'tela' => $tela,
                    'itens_pendentes_status_false' => $itensDelivery->count(),
                    'estados_dos_pendentes' => $estadosCount,
                    'qtd_pendentes_com_pedido_ap' => $qtdApPendentes,
                    'amostra_pendentes' => $amostraPendentes,
                    'dados' => []
                ], 200);
            }

        } elseif($separar && $telaId > 0){
            // Botão ligado + Cozinha/Bar: não mostra delivery

        } else {
            // Botão desligado: comportamento original
            foreach($itensDelivery as $i){
                $pedido = $i->pedido;
                if(!$pedido) continue;

                $estado = trim((string)($pedido->estado ?? ''));
                if($estado !== 'ap') continue;

                $prodBase = null;
                if($i->produto && isset($i->produto->produto)){
                    $prodBase = $i->produto->produto;
                }
                if(!$prodBase) continue;

                $i->comanda = null;
                $adicionais = "";
                foreach($i->itensAdicionais as $key => $a){
                    $adicionais .= ($a->adicional->nome ?? '') . ($key < count($i->itensAdicionais)-1 ? " | " : "");
                }
                $saboresPizza = "";
                foreach($i->sabores as $key => $s){
                    $saboresPizza .= ($s->produto->produto->nome ?? '') . ($key < count($i->sabores)-1 ? " | " : "");
                }

                $i->tamanhoPizza = ($i->tamanho != null) ? $i->tamanho->nome() : false;
                $i->adicionais = $adicionais;
                $i->saboresPizza = $saboresPizza;
                $i->data = \Carbon\Carbon::parse($i->created_at)->format('d/m H:i');
                $i->agrupado = 0;
                $i->mesa = "";

                $dif = (int)((time() - strtotime($i->created_at))/60);
                $i->cor = "white";
                if($tipoTela && $dif > $tipoTela->alerta_amarelo) $i->cor = 'yellow';
                if($tipoTela && $dif > $tipoTela->alerta_vermelho) $i->cor = 'red';

                if($telaId == 0 || $prodBase->tela_id == $telaId){
                    $arr[] = $i;
                }
            }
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

        return response()->json(array_values($arr), 200);
    }

    public function concluido(Request $request){
        if($request->ehDelivery == 1){
            $item = ItemPedidoDelivery::find($request->id);
            $item->status = true;
            return response()->json($item->save(), 200);
        }
        $item = ItemPedido::find($request->id);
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

}