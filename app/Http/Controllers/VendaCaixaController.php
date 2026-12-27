<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VendaCaixa;
use App\Helpers\StockMove;
use App\Models\ItemVendaCaixa;
use App\Models\CreditoVenda;
use App\Models\ConfigNota;
use App\Models\PedidoDelivery;
use App\Models\Produto;
use App\Models\ProdutoPizza;
use App\Models\Pedido;
use App\Models\AberturaCaixa;
use App\Models\Usuario;
use App\Models\Agendamento;
use App\Models\ComissaoVenda;
use App\Models\Orcamento;

class VendaCaixaController extends Controller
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
  
  public function save(Request $request){
    try {

    $venda = $request->venda;
    if(is_string($venda)){
      $decoded = json_decode($venda, true);
      if(is_array($decoded)) $venda = $decoded;
    }
    if(!is_array($venda)){
      $venda = $request->input('venda', []);
    }
    // Resolve delivery id
    $deliveryId = 0;
    foreach(['delivery_id', 'pedido_delivery_id', 'pedidoDeliveryId'] as $k){
      if(!empty($venda[$k]) && $venda[$k] !== '0' && $venda[$k] !== 0){
        $deliveryId = (int)$venda[$k];
        break;
      }
    }
    if($deliveryId <= 0){
      $extra = $request->input('delivery_id', $request->input('pedido_delivery_id', 0));
      if(!empty($extra) && $extra !== '0') $deliveryId = (int)$extra;
    }
    if($deliveryId <= 0 && !empty($venda['observacao']) && preg_match('/Pedido:\s*(\d+)/', (string)$venda['observacao'], $mObs)){
      $cand = (int)$mObs[1];
      if($cand > 0){
        try {
          if(\DB::table('pedido_deliveries')->where('id', $cand)->exists()){
            $deliveryId = $cand;
          }
        } catch (\Throwable $e) {}
      }
    }
    if($deliveryId > 0){
      $venda['delivery_id'] = $deliveryId;
    }

    $agendamento_id = $venda['agendamento_id'] ?? 0;

    $config = ConfigNota::first();

    if($venda['orcamento_id'] > 0){
      $orcamento = Orcamento::find($venda['orcamento_id']);
      $orcamento->estado = 'APROVADO';
      $orcamento->save();
    }

    $totalVenda = str_replace(",", ".", $venda['valor_total']) + str_replace(",", ".", $venda['acrescimo']) - str_replace(",", ".", $venda['desconto']);
    $result = VendaCaixa::create([
      'cliente_id' => (function() use ($venda, $deliveryId) {
        $cid = $venda['cliente'] ?? null;
        if($cid === '' || $cid === 'null' || $cid === '0' || $cid === 0 || $cid === null){
          return null;
        }
        $cid = (int)$cid;
        if($cid <= 0) return null;
        // Cliente do delivery NAO e o mesmo da tabela clientes (FK)
        try {
          $ok = \DB::table('clientes')->where('id', $cid)->exists();
          if(!$ok) return null;
        } catch (\Throwable $e) {
          if($deliveryId > 0) return null;
        }
        return $cid;
      })(),
      'usuario_id' => get_id_user(),
      'natureza_id' => $config->nat_op_padrao,
      'valor_total' => $totalVenda,
      'acrescimo' => str_replace(",", ".", $venda['acrescimo']),
      'troco' => str_replace(",", ".", $venda['troco']),
      'dinheiro_recebido' => str_replace(",", ".", $venda['dinheiro_recebido']),
      'forma_pagamento' => $venda['acao'] == 'credito' ? 'credito' : " ",
      'tipo_pagamento' => $venda['tipo_pagamento_1'] ? '99' : $venda['tipo_pagamento'],
      'estado' => 'DISPONIVEL',
      'NFcNumero' => 0,
      'chave' => '',
      'path_xml' => '',
      'nome' => $venda['nome'] ?? '',
      'cpf' => $venda['cpf'] ?? '',
      'observacao' => $venda['observacao'] ?? '',
      'desconto' => $venda['desconto'],
      'pedido_delivery_id' => isset($venda['delivery_id']) ? $venda['delivery_id'] : 0,
      'tipo_pagamento_1' => $venda['tipo_pagamento_1'] ?? '', 
      'valor_pagamento_1' => $venda['valor_pagamento_1'] ?? 0,
      'tipo_pagamento_2' => $venda['tipo_pagamento_2'] ?? '',
      'valor_pagamento_2' => $venda['valor_pagamento_2'] ?? 0,
      'tipo_pagamento_3' => $venda['tipo_pagamento_3'] ?? '',
      'valor_pagamento_3' => $venda['valor_pagamento_3'] ?? 0
    ]);

    if($venda['codigo_comanda'] > 0){
      $pedido = Pedido::withoutGlobalScopes()
      ->where('id', $venda['codigo_comanda'])
      ->where(function ($w) {
        $w->where('status', 0)->orWhere('status', false)->orWhereNull('status');
      })
      ->where(function ($w) {
        $w->where('desativado', 0)->orWhere('desativado', false)->orWhereNull('desativado');
      })
      ->first();

      if($pedido){
        foreach($pedido->itens as $i){
          $i->status = 1;
          $i->save();
        }

        $pedido->status = 1;
        $pedido->desativado = 1;
        $pedido->save();
      }
    }

    $itens = $venda['itens'];
    $stockMove = new StockMove();

    foreach ($itens as $i) {

      $produtoId = (int)($i['id'] ?? $i['produto_id'] ?? 0);
      if($produtoId <= 0){
        throw new \Exception('Item sem produto_id valido (id produto). Verifique o vinculo delivery -> produtos.');
      }
      // item_pedido_id e FK de item_pedidos (mesa/comanda). Delivery NAO usa.
      $itemPedidoId = null;
      if($deliveryId <= 0){
        $ip = $i['itemPedido'] ?? ($i['item_pedido_id'] ?? null);
        if($ip !== null && $ip !== '' && $ip !== 'null' && $ip !== '0' && (int)$ip > 0){
          try {
            if(\DB::table('item_pedidos')->where('id', (int)$ip)->exists()){
              $itemPedidoId = (int)$ip;
            }
          } catch (\Throwable $e) {
            $itemPedidoId = null;
          }
        }
      }

      ItemVendaCaixa::create([
        'venda_caixa_id' => $result->id,
        'produto_id' => $produtoId,
        'quantidade' => (float) str_replace(",", ".", (string)($i['quantidade'] ?? 1)),
        'valor' => (float) str_replace(",", ".", (string)($i['valor'] ?? 0)),
        'item_pedido_id' => $itemPedidoId,
        'observacao' => $i['obs'] ?? ($i['observacao'] ?? '')
      ]);


      if(!isset($venda['delivery_id']) || $venda['delivery_id'] == 0){

        $prod = Produto
        ::where('id', $i['id'])
        ->first();

        if(isset($venda['pizza']) && $i['pizza'] == 1){
          $sabores = explode(" | ", $i['nome']);
          $totalSabores = count($sabores);
          foreach($sabores as $sb){

            $produto = Produto::
            where('nome', $sb)
            ->first();

            $produtoPizza = ProdutoPizza::
            where('produto_id', $i['id'])
            ->where('valor', $i['valor'])
            ->first();


            if(!empty($produto->receita)){
              $receita = $produto->receita;
              foreach($receita->itens as $rec){

                $stockMove->downStock(
                  $rec->produto_id, 
                  (float) str_replace(",", ".", $i['quantidade']) 
                      * 
                  ((($rec->quantidade/$totalSabores)/$receita->pedacos)*$produtoPizza->tamanho->pedacos)/$receita->rendimento
                );
              }
            }


          }

        }else if(!empty($prod->receita)){


          $receita = $prod->receita; 

          foreach($receita->itens as $rec){


            if(!empty($rec->produto->receita)){


              $receita2 = $rec->produto->receita; 

              foreach($receita2->itens as $rec2){
                $stockMove->downStock(
                  $rec2->produto_id, 
                  (float) str_replace(",", ".", $i['quantidade']) * 
                  ($rec2->quantidade/$receita2->rendimento)
                );
              }
            }else{


              $stockMove->downStock(
                $rec->produto_id, 
                (float) str_replace(",", ".", $i['quantidade']) * 
                ($rec->quantidade/$receita->rendimento)
              );
            }
          }

        }else{
          $stockMove->downStock(
            (int) $i['id'], 
            (float) str_replace(",", ".", $i['quantidade'])
          );
        }
      }

    }

        //DELIVERY
    if(isset($venda['delivery_id']) && $venda['delivery_id'] > 0){
      $pedidoDelivery = PedidoDelivery
      ::where('id', $venda['delivery_id'])
      ->first();

      foreach($pedidoDelivery->itens as $i){

        if(count($i->sabores) > 0){

          $totalSabores = count($i->sabores);
          foreach($i->sabores as $sb){
            if(!empty($sb->produto->produto->receita)){
              $receita = $sb->produto->produto->receita;
              foreach($receita->itens as $rec){

                $stockMove->downStock(
                  $rec->produto_id, 
                  (float) str_replace(",", ".", $i['quantidade']) 
                      * 
                  ((($rec->quantidade/$totalSabores)/$receita->pedacos)*$i->tamanho->pedacos)/$receita->rendimento
                );
              }
            }
          }
        }else{

          if(!empty($i->produto->produto->receita)){
            $receita = $i->produto->produto->receita; 
            foreach($receita->itens as $rec){

              if(!empty($rec->produto->receita)){ 

                $receita2 = $rec->produto->receita; 

                foreach($receita2->itens as $rec2){
                  $stockMove->downStock(
                    $rec2->produto_id, 
                    (float) str_replace(",", ".", $i['quantidade']) * 
                    ($rec2->quantidade/$receita2->rendimento)
                  );
                }
              }else{


                $stockMove->downStock(
                  $rec->produto_id, 
                  (float) str_replace(",", ".", $i['quantidade']) * 
                  ($rec->quantidade/$receita->rendimento)
                );
              }
            }



          }else{

            $stockMove->downStock(
              $i->produto->produto->id, 
              (float) str_replace(",", ".", $i['quantidade'])
            );
          }
        }

      }
    }

    
    // FATURADO no caixa: pedido delivery → status fd
    try {
      $pdId = 0;
      if(isset($venda['delivery_id']) && (int)$venda['delivery_id'] > 0){
        $pdId = (int)$venda['delivery_id'];
      } elseif(isset($venda['pedido_delivery_id']) && (int)$venda['pedido_delivery_id'] > 0){
        $pdId = (int)$venda['pedido_delivery_id'];
      } elseif(!empty($result->pedido_delivery_id)){
        $pdId = (int)$result->pedido_delivery_id;
      }
      if($pdId > 0){
        \DB::table('pedido_deliveries')->where('id', $pdId)->update([
          'estado' => 'fd',
          'updated_at' => date('Y-m-d H:i:s')
        ]);
        if(is_object($result)){
          $result->pedido_delivery_id = $pdId;
          $result->delivery_status_fd = true;
        }
      }
    } catch (\Throwable $e) {
      try {
        if(!empty($venda['delivery_id'])){
          $pd = PedidoDelivery::find($venda['delivery_id']);
          if($pd){ $pd->estado = 'fd'; $pd->save(); }
        }
      } catch (\Throwable $e2) {}
    }

$usuario = Usuario::find(get_id_user());
    if(isset($usuario->funcionario)){
      $percentual_comissao = $usuario->funcionario->percentual_comissao;
      $valorComissao = ($totalVenda * $percentual_comissao) / 100;
      ComissaoVenda::create(
        [
          'funcionario_id' => $usuario->funcionario->id,
          'venda_id' => $result->id,
          'tabela' => 'venda_caixas',
          'valor' => $valorComissao,
          'status' => 0
        ]
      );
    }

    if($agendamento_id > 0){

      $agendamento = Agendamento::find($agendamento_id);
      $valorComissao = $this->calculaComissao($agendamento);
      $agendamento->valor_comissao = $valorComissao;
      $agendamento->status = 1;
      $agendamento->save();
    }

    return response()->json($result);
    } catch (\Throwable $e) {
      \Log::error('vendasCaixa/save: '.$e->getMessage());
      return response()->json([
        'erro' => true,
        'msg' => $e->getMessage(),
      ], 500);
    }
  }

  private function calculaComissao($agendamento){
    $soma = 0;
    $somaDesconto = 0;
    $total = $agendamento->total + $agendamento->desconto;
    foreach($agendamento->itens as $key => $i){
      $tempDesc = 0;
      $valorServico = $i->servico->valor;
      
      if($key < sizeof($agendamento->itens)-1){

        $media = (((($valorServico - $total)/$total))*100);
        
        $media = 100 - ($media * -1);
        $tempDesc = ($agendamento->desconto*$media)/100;

        $somaDesconto += $tempDesc;

      }else{
        $tempDesc = $agendamento->desconto - $somaDesconto;
      }

      $comissao = $i->servico->comissao;

      $valorComissao = ($valorServico - $tempDesc) * ($comissao/100);
      $soma += $valorComissao;
    }

    return number_format($soma,2);
  }

  public function diaria(){
    $ab = AberturaCaixa::where('ultima_venda', 0)->orderBy('id', 'desc')->first();

    date_default_timezone_set('America/Sao_Paulo');
    $hoje = date("Y-m-d") . " 00:00:00";
    $amanha = date('Y-m-d', strtotime('+1 days')). " 00:00:00";
    $vendas = VendaCaixa::
    whereBetween('data_registro', [$ab->created_at, 
     $amanha])
    ->get();
    echo json_encode($vendas);
  }
}
