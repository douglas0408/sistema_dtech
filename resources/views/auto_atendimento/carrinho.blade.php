@extends('auto_atendimento.default')
@section('content')
<div class="aa-main">
	<h2 style="font-weight:800;margin:0 0 16px">Meu pedido</h2>
	@if(!$pedido || !count($pedido->itens ?? []))
		<div class="aa-card" style="text-align:center;padding:40px 20px">
			<p style="font-weight:700;color:#64748b;margin-bottom:20px">Nenhum item ainda.</p>
			<a href="/atendimento" class="aa-btn aa-btn-lg aa-btn-primary">Ir ao cardápio</a>
		</div>
	@else
		<div class="aa-card" style="margin-bottom:16px;padding:0;overflow:hidden">
			@foreach($pedido->itens as $item)
				@php
					$nome = $item->produto->nome ?? 'Item';
					$sub = (float)$item->quantidade * (float)$item->valor;
				@endphp
				<div style="display:flex;justify-content:space-between;gap:12px;padding:16px;border-bottom:1px solid #f1f5f9;align-items:center">
					<div style="flex:1;min-width:0">
						<div style="font-weight:800;font-size:1.05rem">{{ number_format((float)$item->quantidade,0) }}x {{ $nome }}</div>
						@if($item->observacao)
							<div style="color:#64748b;font-size:.9rem">{{ $item->observacao }}</div>
						@endif
					</div>
					<div style="display:flex;align-items:center;gap:10px;flex-shrink:0">
						<div style="font-weight:800;color:#16a34a;white-space:nowrap">R$ {{ number_format($sub, 2, ',', '.') }}</div>
						<a href="/atendimento/removerItem/{{ $item->id }}" class="aa-btn aa-btn-ghost"
							style="padding:10px 12px;background:#fee2e2;color:#b91c1c"
							onclick="return confirm('Remover este item do pedido?');">Remover</a>
					</div>
				</div>
			@endforeach
		</div>
		@php $total = method_exists($pedido,'somaItems') ? $pedido->somaItems() : 0; @endphp
		<div class="aa-card" style="margin-bottom:16px;display:flex;justify-content:space-between;align-items:center">
			<span style="font-weight:800;font-size:1.15rem">Total</span>
			<strong style="font-size:1.4rem;color:#16a34a">R$ {{ number_format((float)$total, 2, ',', '.') }}</strong>
		</div>
		<a href="/atendimento/pagamento" class="aa-btn aa-btn-xl aa-btn-primary" style="margin-bottom:12px">Pagar e finalizar</a>
		<a href="/atendimento" class="aa-btn aa-btn-lg aa-btn-ghost">Continuar pedindo</a>
	@endif
</div>
@endsection
