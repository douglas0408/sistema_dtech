<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\PedidoMercado;
use Illuminate\Support\Facades\Schema;
class MercadoPedidoController extends Controller {
  public function __construct(){ $this->middleware(function($r,$n){ if(!session('user_logged')) return redirect('/login'); return $n($r); }); }
  private function filtro($e,$i,$f){
    try{
      $q=PedidoMercado::with(['itens','cliente'])->where('estado',$e);
      if(Schema::hasColumn('pedidos_mercado','data_registro')) $q->whereBetween('data_registro',[$i,$f]);
      else $q->whereBetween('created_at',[$i,$f]);
      return $q->orderByDesc('id')->get();
    }catch(\Throwable $ex){ return collect([]); }
  }
  public function index(Request $request){
    $i=($request->data_inicial?:date('Y-m-d')).' 00:00:00'; $f=($request->data_final?:date('Y-m-d')).' 23:59:59';
    $novos=$this->filtro('nv',$i,$f); $ap=$this->filtro('ap',$i,$f); $rp=$this->filtro('rp',$i,$f); $fz=$this->filtro('fz',$i,$f);
    $rec=collect([]);
    if($novos->isEmpty()&&$ap->isEmpty()&&$rp->isEmpty()&&$fz->isEmpty()){
      try{ $rec=PedidoMercado::with(['itens','cliente'])->orderByDesc('id')->limit(50)->get(); }catch(\Throwable $e){}
    }
    return view('mercado.pedido.list',['pedidosNovo'=>$novos,'pedidosAprovado'=>$ap,'pedidosReprovado'=>$rp,'pedidosFinalizado'=>$fz,'pedidosRecentes'=>$rec,'data_inicial'=>substr($i,0,10),'data_final'=>substr($f,0,10),'title'=>'Pedidos Mercado']);
  }
  public function ver($id){
    try{ $p=PedidoMercado::with(['itens','cliente'])->findOrFail($id); }catch(\Throwable $e){ $p=PedidoMercado::findOrFail($id); }
    return view('mercado.pedido.ver',['pedido'=>$p,'title'=>'Pedido #'.$id]);
  }
  public function alterarStatus(Request $request,$id){
    $p=PedidoMercado::findOrFail($id);
    if($request->motoboy_id && Schema::hasColumn('pedidos_mercado','motoboy_id')){ $p->motoboy_id=$request->motoboy_id; $p->save(); }
    $t=$request->get('tipo');
    if(in_array($t,['nv','ap','rp','rc','fz','fd'],true)){ $p->estado=$t; $p->save(); session()->flash('mensagem_sucesso','Status: '.strtoupper($t)); }
    return redirect('/mercadoPedido/ver/'.$id);
  }
}
