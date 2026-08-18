<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\MercadoConfig;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
class MercadoConfigController extends Controller {
  public function __construct(){ $this->middleware(function($r,$n){ if(!session('user_logged')) return redirect('/login'); return $n($r); }); }
  public function index(){ return view('mercado.config.index',['config'=>MercadoConfig::first(),'title'=>'Config Mercado']); }
  public function save(Request $request){
    $data=['email'=>$request->email,'funcionamento'=>$request->funcionamento,'descricao'=>$request->descricao,
      'nome_exibicao'=>$request->nome_exibicao??'Mercado','telefone'=>$request->telefone??'','endereco'=>$request->endereco??'',
      'total_de_produtos'=>(int)($request->total_de_produtos??0),'total_de_clientes'=>(int)($request->total_de_clientes??0),'total_de_funcionarios'=>(int)($request->total_de_funcionarios??0)];
    $c=MercadoConfig::first();
    if($request->hasFile('banner')){ @mkdir(public_path('imagens_mercado'),0755,true); $nome='banner_'.Str::random(12).'.'.$request->file('banner')->getClientOriginalExtension(); $request->file('banner')->move(public_path('imagens_mercado'),$nome); $data['banner']=$nome; }
    if($request->get('remover_banner')=='1') $data['banner']='';
    try{ $cols=Schema::getColumnListing((new MercadoConfig)->getTable()); $data=array_intersect_key($data,array_flip($cols)); }catch(\Throwable $e){}
    if($c){$c->fill($data);$c->save();} else MercadoConfig::create($data);
    session()->flash('mensagem_sucesso','Salvo.'); return redirect('/configMercado');
  }
}
