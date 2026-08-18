<?php
namespace App\Helpers;
use App\Models\ProdutoMercado;
class MercadoCarrinho {
    const KEY = 'mercado_carrinho';
    public static function itens(){ return session(self::KEY, []); }
    public static function salvar(array $i){ session([self::KEY=>$i]); }
    public static function limpar(){ session()->forget(self::KEY); }
    public static function adicionar($id,$qtd=1,$obs=''){
        $p = ProdutoMercado::where('status',1)->find($id); if(!$p) return false;
        $qtd=max(0.001,(float)$qtd); $itens=self::itens(); $k=(string)$id;
        if(isset($itens[$k])){ $itens[$k]['quantidade']=(float)$itens[$k]['quantidade']+$qtd; if($obs!=='')$itens[$k]['observacao']=$obs; }
        else { $itens[$k]=['produto_id'=>$p->id,'nome'=>$p->nome,'valor'=>(float)$p->valor,'quantidade'=>$qtd,'observacao'=>$obs,'imagem'=>$p->imagem,'unidade'=>$p->unidade?:'UN']; }
        self::salvar($itens); return true;
    }
    public static function atualizar($id,$qtd){ $i=self::itens(); $k=(string)$id; if(!isset($i[$k]))return false; if((float)$qtd<=0)unset($i[$k]); else $i[$k]['quantidade']=(float)$qtd; self::salvar($i); return true; }
    public static function remover($id){ $i=self::itens(); unset($i[(string)$id]); self::salvar($i); }
    public static function total(){ $t=0; foreach(self::itens() as $i)$t+=$i['quantidade']*$i['valor']; return $t; }
    public static function quantidade(){ $q=0; foreach(self::itens() as $i)$q+=$i['quantidade']; return $q; }
    public static function cliente(){ return session('mercado_cliente'); }
    public static function setCliente(array $d){ session(['mercado_cliente'=>$d]); }
    public static function logoutCliente(){ session()->forget('mercado_cliente'); }
}
