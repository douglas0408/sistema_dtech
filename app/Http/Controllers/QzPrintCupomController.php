<?php
namespace App\Http\Controllers;

use App\Models\VendaCaixa;

class QzPrintCupomController extends Controller
{
	public function cupom($id)
	{
		$venda = VendaCaixa::find($id);
		if(!$venda){
			return response('VENDA NAO ENCONTRADA', 404)->header('Content-Type','text/plain; charset=ISO-8859-1');
		}
		try{ $venda->load(['itens.produto']); }catch(\Throwable $e){}

		$ESC="\x1B"; $GS="\x1D";
		$w=42;
		$sep=str_repeat('-', $w);
		$ascii=function($s){
			$map=['Á'=>'A','À'=>'A','Ã'=>'A','Â'=>'A','É'=>'E','Ê'=>'E','Í'=>'I','Ó'=>'O','Ô'=>'O','Õ'=>'O','Ú'=>'U','Ü'=>'U','Ç'=>'C',
				'á'=>'A','à'=>'A','ã'=>'A','â'=>'A','é'=>'E','ê'=>'E','í'=>'I','ó'=>'O','ô'=>'O','õ'=>'O','ú'=>'U','ü'=>'U','ç'=>'C'];
			$s=strtoupper(strtr((string)$s,$map));
			return trim(preg_replace('/[^\x20-\x7E\-]/','',$s));
		};
		$env=function($k){
			$v=getenv($k);
			if($v===false||$v===null||$v==='') $v=$_ENV[$k]??'';
			return trim((string)$v);
		};
		$pair=function($l,$r) use($w,$ascii){
			$l=$ascii($l); $r=$ascii($r);
			$sp=max(1,$w-strlen($l)-strlen($r));
			return $l.str_repeat(' ',$sp).$r;
		};

		$out=$ESC.'@'.$ESC."a\x00".$ESC."!\x00";

		// 1) CABECALHO EMPRESA
		$out.=$ESC."a\x01";
		$fantasia=$ascii($env('FANTASIA_EMPRESA')?:'ESTABELECIMENTO');
		$out.=$fantasia."\n";
		$cnpj=$ascii($env('CNPJ_E_IE_DA_EMPRESA'));
		if($cnpj!=='') $out.=$cnpj."\n";
		$end=$ascii($env('ENDERECO_EMPRESA'));
		if($end!=='') $out.=$end."\n";
		$end2=$ascii($env('ENDERECO2_EMPRESA'));
		if($end2!=='') $out.=$end2."\n";
		$tel=trim($env('TELEFONE_EMPRESA'));
		if($tel!=='') $out.=$ascii((stripos($tel,'TEL')===0)?$tel:('TEL: '.$tel))."\n";
		$out.=$ESC."a\x00";
		$out.=$sep."\n";

		// 2) TITULO
		$out.=$ESC."a\x01";
		$out.="REGISTRO DE VENDA\n";
		$hora=date('d/m/Y H:i');
		try{ $hora=\Carbon\Carbon::parse($venda->created_at??now())->format('d/m/Y H:i'); }catch(\Throwable $e){}
		$out.=$hora."\n";
		$out.=$ESC."a\x00";
		$out.=$sep."\n";

		// 3) ITENS
		$wrap=function($s,$max) use($ascii){
			$s=$ascii($s);
			$max=max(8,(int)$max);
			$words=preg_split('/\s+/',$s);
			$lines=[]; $cur='';
			foreach($words as $word){
				if($cur==='') $cur=$word;
				elseif(strlen($cur)+1+strlen($word)<=$max) $cur.=' '.$word;
				else { $lines[]=$cur; $cur=$word; }
			}
			if($cur!=='') $lines[]=$cur;
			return $lines ?: [$s];
		};
		foreach($venda->itens??[] as $item){
			$qtd=(float)($item->quantidade??1);
			$valor=(float)($item->valor??0);
			$nome='ITEM';
			try{
				if($item->produto){
					$nome=$item->produto->nome??'ITEM';
					if($valor<=0) $valor=(float)($item->produto->valor_venda??0);
				}
				$obs=trim((string)($item->observacao??''));
				if($obs!=='') $nome=$obs;
			}catch(\Throwable $e){}
			$sub=$qtd*$valor;
			$right=$ascii('R$ '.number_format($sub,2,',','.'));
			$nLines=$wrap($nome, max(10,$w-2));
			$left=$ascii(number_format($qtd,2,',','.').' X '.$nLines[0]);
			if(strlen($left)+strlen($right)+1>$w){
				$nLines=$wrap($nome, max(8,$w-strlen($right)-6));
				$left=$ascii(number_format($qtd,2,',','.').' X '.$nLines[0]);
				if(strlen($left)+strlen($right)+1>$w) $left=substr($left,0,max(8,$w-strlen($right)-1));
			}
			$sp=max(1,$w-strlen($left)-strlen($right));
			$out.=$left.str_repeat('.',$sp).$right."\n";
			for($li=1;$li<count($nLines);$li++){
				$out.='   '.$ascii($nLines[$li])."\n";
			}
		}
		$out.=$sep."\n";

		// 4) TOTAIS
		$total=(float)($venda->valor_total??0);
		$desconto=(float)($venda->desconto??0);
		$acrescimo=(float)($venda->acrescimo??0);
		$recebido=(float)($venda->dinheiro_recebido??$total);
		$troco=(float)($venda->troco??max(0,$recebido-$total));
		if($desconto>0) $out.=$pair('DESCONTO','R$ '.number_format($desconto,2,',','.'))."\n";
		if($acrescimo>0) $out.=$pair('ACRESCIMO','R$ '.number_format($acrescimo,2,',','.'))."\n";
		$out.=$pair('TOTAL','R$ '.number_format($total,2,',','.'))."\n";
		$out.=$pair('RECEBIDO','R$ '.number_format($recebido,2,',','.'))."\n";
		if($troco>0) $out.=$pair('TROCO','R$ '.number_format($troco,2,',','.'))."\n";

		// 5) PAGAMENTO (sempre no rodape, nunca no topo)
		$out.=$sep."\n";
		$out.="PAGAMENTO\n";
		$pagou=false;
		for($i=1;$i<=3;$i++){
			$tipo=trim((string)($venda->{'tipo_pagamento_'.$i}??''));
			$val=(float)($venda->{'valor_pagamento_'.$i}??0);
			if($tipo==='' && $val<=0) continue;
			$lbl=$this->labelPag($tipo);
			if($val>0) $out.=$pair($lbl,'R$ '.number_format($val,2,',','.'))."\n";
			else $out.=$ascii($lbl)."\n";
			$pagou=true;
		}
		if(!$pagou){
			$forma=trim((string)($venda->forma_pagamento??$venda->tipo_pagamento??''));
			$lbl=$this->labelPag($forma);
			if($lbl==='') $lbl='NAO INFORMADO';
			$out.=$pair($lbl,'R$ '.number_format($total,2,',','.'))."\n";
		}

		$out.=$sep."\n";
		$out.=$ESC."a\x01"."OBRIGADO PELA PREFERENCIA!\n".$ESC."a\x00";
		$out.="\n\n".$GS.'V'.chr(65).chr(3);
		return response($out)->header('Content-Type','text/plain; charset=ISO-8859-1');
	}

	private function labelPag($cod)
	{
		$cod=strtoupper(trim((string)$cod));
		$map=[
			'01'=>'DINHEIRO','02'=>'CHEQUE','03'=>'CARTAO CREDITO','04'=>'CARTAO DEBITO',
			'05'=>'CREDITO LOJA','17'=>'PIX','90'=>'SEM PAGAMENTO','99'=>'OUTROS',
			'DINHEIRO'=>'DINHEIRO','PIX'=>'PIX','CARTAO'=>'CARTAO',
			'CARTAO DE CREDITO'=>'CARTAO CREDITO','CARTAO DE DEBITO'=>'CARTAO DEBITO',
			'D'=>'DINHEIRO','C'=>'CARTAO','P'=>'PIX',
		];
		if(isset($map[$cod])) return $map[$cod];
		return $cod;
	}
}
