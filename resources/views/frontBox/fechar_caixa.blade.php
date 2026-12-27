@extends('default.layout')
@section('content')
<style>
.fxc-page{max-width:860px;margin:0 auto;padding:8px 10px 28px}
.fxc-head h3{margin:0 0 4px;font-size:22px;font-weight:800}
.fxc-head p{margin:0 0 16px;color:#7E8299;font-weight:600}
.fxc-card{background:#fff;border:1px solid #E8ECF3;border-radius:14px;padding:16px;margin-bottom:14px}
.fxc-row{display:grid;grid-template-columns:1.4fr 1fr 1fr;gap:10px;align-items:end;padding:10px 0;border-bottom:1px solid #F1F3F8}
@media(max-width:700px){.fxc-row{grid-template-columns:1fr}}
.fxc-row:last-child{border-bottom:0}
.fxc-lab{font-size:11px;font-weight:800;color:#7E8299;text-transform:uppercase}
.fxc-sis{font-size:18px;font-weight:800;color:#3699FF}
.fxc-row input{height:42px;border:1.5px solid #E4E8F0;border-radius:10px;padding:0 10px;font-weight:800;font-size:16px;width:100%}
.fxc-note{font-size:12px;color:#7E8299;margin-top:4px}
.fxc-actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:8px}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
	<div class="fxc-page">
		<div class="fxc-head">
			<h3>Fechar caixa</h3>
			<p>Informe o valor conferido em cada forma. No dinheiro, informe o valor que está no caixa agora.</p>
		</div>
		<form method="post" action="/frenteCaixa/fecharPost" id="form-fechar-caixa">
			@csrf
			<input type="hidden" name="abertura_id" value="{{ $abertura->id }}">
			<div class="fxc-card">
				<div class="fxc-lab">Fundo de caixa (abertura)</div>
				<div class="fxc-sis">R$ {{ number_format((float)($abertura->valor ?? $fundo ?? 0), 2, ',', '.') }}</div>
				<div class="fxc-note">Esse valor entra na conferência do dinheiro.</div>
			</div>
			@php
				$fundoCalc = (float)($abertura->valor ?? ($fundo ?? 0));
				$dinRecebido = 0.0;
				$trocoVendas = 0.0;
				$vendasDinheiro = 0.0;
				foreach(($vendas ?? []) as $vx){
					$din = 0.0; $outros = 0.0;
					foreach([1,2,3] as $n){
						$tp = trim((string)($vx->{'tipo_pagamento_'.$n} ?? ''));
						$vl = (float) str_replace(',', '.', (string)($vx->{'valor_pagamento_'.$n} ?? 0));
						if($tp === '' || abs($vl) < 0.0001) continue;
						if($tp === '1' || $tp === '01') $din += $vl;
						else $outros += $vl;
					}
					$rec = (float) str_replace(',', '.', (string)($vx->dinheiro_recebido ?? 0));
					$tipo = trim((string)($vx->tipo_pagamento ?? ''));
					$ehDin = ($din > 0) || $tipo === '01' || $tipo === '1';
					if(!$ehDin) continue;
					$nota = $din > 0 ? $din : $rec;
					$troco = (float) str_replace(',', '.', (string)($vx->troco ?? 0));
					if($troco < 0) $troco = 0;
					$vendaVal = (float) str_replace(',', '.', (string)($vx->valor_total ?? 0));
					if($troco <= 0.009 && $nota > $vendaVal + 0.009 && $vendaVal > 0){
						$troco = $nota - $vendaVal;
					}
					if($troco > $nota) $troco = 0;
					$ficou = $nota - $troco;
					if($outros > 0 && $vendaVal > 0){
						$parte = $vendaVal - $outros;
						if($parte < 0) $parte = 0;
						if($ficou > $parte) $ficou = $parte;
					}
					if($ficou < 0) $ficou = 0;
					$dinRecebido += $nota;
					$trocoVendas += $troco;
					$vendasDinheiro += $ficou;
				}
				$caixaEsperado = $fundoCalc + $dinRecebido - $trocoVendas;
				if($caixaEsperado < 0) $caixaEsperado = 0;
			@endphp
			<div class="fxc-card">
				@foreach($somas as $code => $row)
				<div class="fxc-row">
					<div>
						<div class="fxc-lab">{{ $row['nome'] }}</div>
						<div class="fxc-note">
							@if($code==='01')
							Caixa esperado (fundo + recebido - troco): R$ {{ number_format($caixaEsperado, 2, ',', '.') }}
							<div>Fundo R$ {{ number_format($fundoCalc, 2, ',', '.') }} + recebido R$ {{ number_format($dinRecebido, 2, ',', '.') }} - troco R$ {{ number_format($trocoVendas, 2, ',', '.') }}</div>
							@else
							Sistema: R$ {{ number_format($row['sistema'], 2, ',', '.') }}
							@endif
						</div>
					</div>
					<div>
						<div class="fxc-lab">{{ $code==='01' ? 'Valor no caixa' : 'Valor conferido' }}</div>
						<input type="text" name="inf_{{ $code }}" inputmode="decimal" placeholder="0,00" required>
					</div>
					<div>
						<div class="fxc-lab">Código</div>
						<div style="font-weight:800;padding-top:8px">{{ $code }}</div>
					</div>
				</div>
				@endforeach
			</div>
			<div class="fxc-actions">
				<a class="btn btn-danger" href="/frenteCaixa">Cancelar</a>
				<button class="btn btn-success" type="submit">Conferir e fechar</button>
			</div>
		</form>
	</div>
</div>

<script>
(function(){
  var form=document.getElementById('form-fechar-caixa');
  if(!form) return;
  form.addEventListener('submit', function(e){
    e.preventDefault();
    var btn=form.querySelector('button[type="submit"]');
    if(btn) btn.disabled=true;
    fetch('/frenteCaixa/pedidosPendentes', {credentials:'same-origin'})
      .then(function(r){ return r.json(); })
      .then(function(d){
        if(d && d.total > 0){
          var msg='Nao e possivel fechar o caixa. Ha '+d.total+' pedido(s) em aberto';
          var parts=[];
          if(d.comandas) parts.push(d.comandas+' comanda(s)');
          if(d.qrcode) parts.push(d.qrcode+' QRCode');
          if(d.auto) parts.push(d.auto+' autoatendimento');
          if(parts.length) msg += ': '+parts.join(', ');
          msg += '. Finalize ou aponte no PDV antes de fechar.';
          if(window.swal) swal('Pedidos pendentes', msg, 'warning');
          else alert(msg);
          if(btn) btn.disabled=false;
          return;
        }
        form.submit();
      })
      .catch(function(){
        if(btn) btn.disabled=false;
        form.submit();
      });
  });
})();
</script>
@endsection
