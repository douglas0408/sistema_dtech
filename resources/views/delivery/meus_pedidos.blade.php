@extends('delivery.default')
@section('content')

<style>
.ped-page{
  min-height: calc(100dvh - 56px);
  min-height: calc(100vh - 56px);
  background:#f6f7fb;
  box-sizing:border-box;
}
.ped-wrap{
  max-width:720px;
  margin:0 auto;
  padding:16px 14px 36px;
  width:100%;
  box-sizing:border-box;
}
.ped-hero{text-align:center;padding:4px 0 14px;}
.ped-hero h1{margin:0 0 6px;font-size:26px;font-weight:900;color:#12121f;}
.ped-hero p{margin:0 0 12px;font-size:14px;color:#6b7280;font-weight:600;}
.ped-back{
  display:flex;align-items:center;justify-content:center;gap:8px;
  width:100%;min-height:48px;border-radius:14px;border:2px solid #e5e7eb;
  background:#fff;color:#12121f !important;font-weight:900;font-size:14px;
  text-decoration:none !important;margin-bottom:14px;box-sizing:border-box;
}
.pedido-card{
  background:#fff;border-radius:18px;margin-bottom:14px;overflow:hidden;
  border:3px solid #1a1a2e;box-shadow:0 6px 18px rgba(0,0,0,.06);
}
.pedido-card.status-nv{border-color:#1a1a2e;}
.pedido-card.status-ap{border-color:#FFA800;}
.pedido-card.status-fz,.pedido-card.status-fd{border-color:#0BB783;}
.pedido-card.status-rp,.pedido-card.status-rc{border-color:#F64E60;}
.pedido-card .pc-head{
  display:flex;align-items:center;justify-content:space-between;gap:12px;
  padding:16px;cursor:pointer;user-select:none;
}
.pc-num{font-size:18px;font-weight:900;color:#12121f;margin:0 0 6px;}
.pc-status{
  display:inline-block;font-size:12px;font-weight:900;padding:6px 12px;border-radius:999px;
  background:#f3f4f6;color:#12121f;text-transform:uppercase;
}
.status-ap .pc-status{background:#FFF4DE;color:#FFA800;}
.status-fz .pc-status,.status-fd .pc-status{background:#E8FFF3;color:#0BB783;}
.status-rp .pc-status,.status-rc .pc-status{background:#FFE2E5;color:#F64E60;}
.pc-toggle{
  width:40px;height:40px;border-radius:12px;border:2px solid #E4E8F0;background:#fff;
  display:inline-flex;align-items:center;justify-content:center;color:#7E8299;flex-shrink:0;
  transition:.15s;font-size:16px;
}
.pedido-card.open .pc-toggle{transform:rotate(180deg);border-color:#e11d48;color:#e11d48;}
.pc-body{display:none;border-top:1px solid #EEF1F6;padding:14px 16px 16px;background:#FCFCFD;}
.pedido-card.open .pc-body{display:block;}
.meta-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;}
@media(max-width:480px){.meta-grid{grid-template-columns:1fr;}}
.meta-item{background:#fff;border:2px solid #EEF1F6;border-radius:14px;padding:12px;}
.meta-item .lbl{display:block;font-size:11px;font-weight:800;color:#A1A5B7;margin-bottom:4px;text-transform:uppercase;}
.meta-item .val{font-size:15px;font-weight:900;color:#1a1a2e;line-height:1.3;}
.item-line{
  display:flex;justify-content:space-between;gap:10px;padding:12px 0;
  border-bottom:1px solid #EEF1F6;font-size:14px;font-weight:800;color:#12121f;
}
.item-line:last-child{border-bottom:0;}
.pc-total{
  display:flex;justify-content:space-between;align-items:center;
  padding-top:12px;font-weight:900;font-size:15px;
}
.pc-total span:last-child{color:#e11d48;font-size:22px;}
.hist-empty{
  text-align:center;padding:48px 16px;background:#fff;border-radius:18px;
  border:2px solid #e5e7eb;color:#9ca3af;font-weight:800;font-size:15px;
}
.btn-again{
  display:flex;align-items:center;justify-content:center;width:100%;
  min-height:48px;margin-top:12px;border-radius:14px;background:#0BB783;
  color:#fff !important;font-weight:900;font-size:14px;text-decoration:none !important;
  text-transform:uppercase;
}
</style>

<div class="ped-page">
<div class="ped-wrap">
	<div class="ped-hero">
		<h1>Meus Pedidos</h1>
		<p>Toque no pedido para ver os detalhes</p>
	</div>

	<a href="/info" class="ped-back"><i class="fa fa-arrow-left"></i> Voltar às minhas informações</a>

	@if(!isset($pedidos) || count($pedidos) == 0)
		<div class="hist-empty">Você ainda não possui pedidos feitos.<br><small style="font-weight:600;opacity:.8">Quando concluir uma compra, ela aparecerá aqui.</small></div>
	@else
		@foreach($pedidos as $ped)
		@php
			$st = strtolower((string)($ped->estado ?? $ped->status ?? 'nv'));
			$stLabel = [
				'nv' => 'Novo',
				'ap' => 'Aprovado / Em produção',
				'fz' => 'Finalizado',
				'fd' => 'Faturado',
				'rp' => 'Reprovado',
				'rc' => 'Recusado',
			][$st] ?? strtoupper($st);
			$pag = $ped->forma_pagamento ?? $ped->tipo_pagamento ?? '—';
			$entrega = 'Retirada no balcão';
			try {
				if(!empty($ped->endereco_id) || (!empty($ped->endereco) && is_object($ped->endereco))){
					$entrega = 'Entrega';
				}
			} catch (\Throwable $e) {}
		@endphp
		<div class="pedido-card status-{{ $st }}">
			<div class="pc-head" onclick="this.parentElement.classList.toggle('open')">
				<div>
					<div class="pc-num">Pedido #{{ $ped->id }}</div>
					<span class="pc-status">{{ $stLabel }}</span>
				</div>
				<span class="pc-toggle"><i class="fa fa-chevron-down"></i></span>
			</div>
			<div class="pc-body">
				<div class="meta-grid">
					<div class="meta-item">
						<span class="lbl">Data</span>
						<span class="val">{{ isset($ped->created_at) ? \Carbon\Carbon::parse($ped->created_at)->format('d/m/Y H:i') : '—' }}</span>
					</div>
					<div class="meta-item">
						<span class="lbl">Pagamento</span>
						<span class="val">{{ $pag }}</span>
					</div>
					<div class="meta-item">
						<span class="lbl">Entrega</span>
						<span class="val">{{ $entrega }}</span>
					</div>
					<div class="meta-item">
						<span class="lbl">Total</span>
						<span class="val">R$ {{ number_format((float)($ped->valor_total ?? 0), 2, ',', '.') }}</span>
					</div>
				</div>
				@php
					$itens = [];
					try { $itens = $ped->itens ?? []; } catch (\Throwable $e) { $itens = []; }
				@endphp
				@foreach($itens as $it)
				@php
					$nomeItem = 'Item';
					try {
						if(isset($it->produto) && is_object($it->produto)){
							if(isset($it->produto->produto) && is_object($it->produto->produto)){
								$nomeItem = $it->produto->produto->nome ?? $nomeItem;
							} else {
								$nomeItem = $it->produto->nome ?? $nomeItem;
							}
						} elseif(!empty($it->nome)) {
							$nomeItem = $it->nome;
						}
					} catch (\Throwable $e) {}
					$qtd = (float)($it->quantidade ?? 1);
					$val = (float)($it->valor ?? $it->valor_unitario ?? 0);
				@endphp
				<div class="item-line">
					<span>{{ number_format($qtd, 0, ',', '.') }}x {{ $nomeItem }}</span>
					<span>R$ {{ number_format($qtd * $val, 2, ',', '.') }}</span>
				</div>
				@endforeach
				<div class="pc-total">
					<span>Total</span>
					<span>R$ {{ number_format((float)($ped->valor_total ?? 0), 2, ',', '.') }}</span>
				</div>
				@if(in_array($st, ['fz','fd','ap']))
					<a href="/carrinho/pedir_novamente/{{ $ped->id }}" class="btn-again">Pedir novamente</a>
				@endif
			</div>
		</div>
		@endforeach
	@endif
</div>
</div>

@endsection
