@extends('delivery.default')
@section('content')

<style>
.hist-wrap{max-width:820px;margin:0 auto;padding:12px 10px 28px;}
.hist-title{font-size:22px;font-weight:800;color:#1a1a2e;margin:0 0 6px;}
.hist-sub{font-size:13px;color:#7E8299;margin:0 0 14px;}

.hist-search{
	display:flex;gap:8px;margin-bottom:14px;align-items:stretch;
}
.hist-search input{
	flex:1;min-height:46px;border:1.5px solid #E4E8F0;border-radius:12px;
	padding:10px 14px;font-size:15px;font-weight:600;color:#1a1a2e;outline:none;
	background:#fff;
}
.hist-search input:focus{border-color:#3699FF;box-shadow:0 0 0 3px rgba(54,153,255,.12);}
.hist-search button{
	min-width:48px;border:none;border-radius:12px;background:#3699FF;color:#fff;
	font-size:18px;cursor:pointer;padding:0 14px;font-weight:800;
}
.hist-search-hint{font-size:11px;color:#A1A5B7;font-weight:600;margin:-8px 0 14px;}
.hist-empty-filter{
	text-align:center;padding:24px 12px;color:#7E8299;font-weight:700;font-size:14px;
	display:none;
}

.hist-empty{
	text-align:center;padding:40px 16px;background:#fff;border-radius:16px;
	border:1px solid #E8ECF3;box-shadow:0 4px 16px rgba(0,0,0,.04);
}
.hist-empty h3{font-size:18px;font-weight:800;color:#F64E60;margin:0 0 14px;}
.hist-empty a{
	display:inline-block;padding:12px 20px;border-radius:12px;background:#0BB783;
	color:#fff!important;font-weight:800;text-decoration:none;
}

.pedido-card{
	background:#fff;border-radius:16px;margin-bottom:12px;overflow:hidden;
	border:2.5px solid #1a1a2e;
	box-shadow:0 6px 18px rgba(0,0,0,.06);
}
.pedido-card.status-nv{border-color:#1a1a2e;}
.pedido-card.status-ap{border-color:#FFA800;box-shadow:0 6px 18px rgba(255,168,0,.18);}
.pedido-card.status-fz{border-color:#0BB783;box-shadow:0 6px 18px rgba(11,183,131,.16);}
.pedido-card.status-rp,
.pedido-card.status-rc{border-color:#F64E60;box-shadow:0 6px 18px rgba(246,78,96,.14);}

.pedido-card .pc-head{
	display:flex;align-items:center;justify-content:space-between;gap:10px;
	padding:14px;cursor:pointer;user-select:none;
}
.pedido-card .pc-head:hover{background:#FAFBFC;}
.pedido-card .pc-left{min-width:0;flex:1;}
.pedido-card .pc-num{
	font-size:16px;font-weight:800;color:#1a1a2e;margin:0;
}
.pedido-card .pc-num strong{color:#3699FF;}

.badge-status{
	display:inline-flex;align-items:center;gap:6px;
	padding:7px 12px;border-radius:999px;font-size:12px;font-weight:800;
	white-space:nowrap;letter-spacing:.2px;
}
.badge-status .dot{width:8px;height:8px;border-radius:50%;background:currentColor;}
.badge-nv{background:#EEF0F4;color:#1a1a2e;}
.badge-ap{background:#FFF4DE;color:#FFA800;}
.badge-fz{background:#E8FFF3;color:#0BB783;}
.badge-rp,.badge-rc{background:#FFE2E5;color:#F64E60;}

.pc-toggle{
	width:36px;height:36px;border-radius:10px;border:1px solid #E4E8F0;background:#fff;
	display:inline-flex;align-items:center;justify-content:center;color:#7E8299;
	transition:.2s;flex-shrink:0;font-size:12px;
}
.pedido-card.open .pc-toggle{transform:rotate(180deg);background:#F3F6F9;}

/* Tudo oculto até expandir */
.pc-body{display:none;border-top:1px solid #EEF1F6;padding:12px 14px 14px;background:#FCFCFD;}
.pedido-card.open .pc-body{display:block;}

.pc-meta{
	display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px;
}
@media (max-width:520px){
	.pc-meta{grid-template-columns:1fr;}
}
.meta-item{
	background:#F8F9FC;border:1px solid #EEF1F6;border-radius:12px;padding:10px 12px;
}
.meta-item .lbl{display:block;font-size:11px;font-weight:700;color:#A1A5B7;margin-bottom:2px;text-transform:uppercase;}
.meta-item .val{font-size:13px;font-weight:800;color:#1a1a2e;line-height:1.3;}

.pc-total-row{
	display:flex;align-items:center;justify-content:space-between;gap:10px;
	padding:8px 0 12px;border-bottom:1px solid #EEF1F6;margin-bottom:8px;
}
.pc-total-row .total-label{font-size:13px;font-weight:700;color:#7E8299;}
.pc-total-row .total-val{font-size:20px;font-weight:800;color:#F64E60;}

.item-line{
	display:flex;gap:10px;align-items:flex-start;padding:10px 0;
	border-bottom:1px solid #EEF1F6;
}
.item-line:last-of-type{border-bottom:none;}
.item-line img{
	width:54px;height:54px;border-radius:10px;object-fit:cover;background:#F3F6F9;flex-shrink:0;
}
.item-line .il-info{flex:1;min-width:0;}
.item-line .il-nome{font-size:14px;font-weight:800;color:#1a1a2e;margin:0 0 2px;}
.item-line .il-extra{font-size:12px;color:#7E8299;font-weight:600;margin:0;}
.item-line .il-qtd{font-size:12px;font-weight:800;color:#3699FF;white-space:nowrap;}
.item-line .il-preco{font-size:13px;font-weight:800;color:#1a1a2e;white-space:nowrap;}

.pc-actions{display:flex;flex-wrap:wrap;gap:8px;margin-top:12px;}
.pc-actions a{
	display:inline-flex;align-items:center;justify-content:center;
	padding:10px 14px;border-radius:10px;font-size:13px;font-weight:800;
	text-decoration:none!important;border:none;cursor:pointer;
}
.btn-again{background:#0BB783;color:#fff!important;}
.btn-tempo{
	background:#FFF4DE;color:#FFA800;border:1px solid #FFE2A8;padding:10px 14px;
	border-radius:10px;font-size:12px;font-weight:800;
}
</style>

<div class="hist-wrap">
	@if(session()->has('message_erro'))
	<div class="p-3 mb-2 bg-danger text-white" style="border-radius:12px;">{{ session()->get('message_erro') }}</div>
	@endif

	<h1 class="hist-title">Meus pedidos</h1>
	<p class="hist-sub">Toque na seta para ver os detalhes de cada pedido</p>

	@if(count($pedidos) == 0)
	<div class="hist-empty">
		<h3>Nenhum pedido realizado até o momento</h3>
		<a href="/cardapio">IR PARA O CARDÁPIO</a>
	</div>
	@else
		@foreach($pedidos as $key => $p)
		@php
			$estado = $p->estado ?? 'nv';
			$statusClass = 'status-nv';
			$badgeClass = 'badge-nv';
			$statusLabel = 'Pedido enviado · Aguardando';
			if($estado === 'ap'){
				$statusClass = 'status-ap';
				$badgeClass = 'badge-ap';
				$statusLabel = 'Aprovado · Em produção';
			}elseif($estado === 'fz'){
				$statusClass = 'status-fz';
				$badgeClass = 'badge-fz';
				$statusLabel = 'Finalizado · Aguardando caixa';
			}elseif($estado === 'fd'){
				$statusClass = 'status-fz';
				$badgeClass = 'badge-fz';
				$statusLabel = 'Faturado no caixa';
			}elseif($estado === 'rp'){
				$statusClass = 'status-rp';
				$badgeClass = 'badge-rp';
				$statusLabel = 'Reprovado';
			}elseif($estado === 'rc'){
				$statusClass = 'status-rc';
				$badgeClass = 'badge-rc';
				$statusLabel = 'Recusado';
			}

			$formaPag = $p->forma_pagamento ?? '';
			$pagLabel = 'Não informado';
			if(in_array($formaPag, ['credito','cartao'], true)) $pagLabel = 'Cartão crédito/débito';
			elseif($formaPag === 'debito') $pagLabel = 'Cartão de débito';
			elseif($formaPag === 'pix') $pagLabel = 'PIX / Carteira digital';
			elseif($formaPag === 'maquineta') $pagLabel = 'Maquineta';
			elseif($formaPag === 'dinheiro' || $formaPag === '' || $formaPag === null) $pagLabel = 'Dinheiro';
			else $pagLabel = ucfirst($formaPag);

			$entregaLabel = 'Retirada no balcão';
			$entregaDetalhe = 'O cliente retira no local';
			$entregaTipo = 'balcao retirada';
			if($p->endereco){
				$entregaLabel = 'Entrega no endereço';
				$entregaTipo = 'entrega endereco delivery';
				$cepTxt = !empty($p->endereco->cep) ? ' · CEP '.$p->endereco->cep : '';
				$bairroTxt = method_exists($p->endereco, 'bairroComValor') ? $p->endereco->bairroComValor() : ($p->endereco->bairro ?? '');
				$entregaDetalhe = $p->endereco->rua.', '.$p->endereco->numero.' - '.$bairroTxt.$cepTxt;
			}

			$dataFmt = \Carbon\Carbon::parse($p->data_registro)->format('d/m/Y H:i');
			$dataBusca = \Carbon\Carbon::parse($p->data_registro)->format('d/m/Y').' '.\Carbon\Carbon::parse($p->data_registro)->format('d-m-Y').' '.\Carbon\Carbon::parse($p->data_registro)->format('Y-m-d');
			$buscaTxt = strtolower(trim(
				$p->id.' '.$dataFmt.' '.$dataBusca.' '.$statusLabel.' '.$estado.' '.
				$entregaLabel.' '.$entregaTipo.' '.$entregaDetalhe.' '.$pagLabel
			));
		@endphp

		<div class="pedido-card {{ $statusClass }}"
			id="pedido-card-{{ $p->id }}"
			>
			<div class="pc-head" onclick="togglePedido({{ $p->id }})" role="button" aria-expanded="false">
				<div class="pc-left">
					<p class="pc-num">Pedido <strong>#{{ $p->id }}</strong></p>
				</div>
				<span class="badge-status {{ $badgeClass }}">
					<span class="dot"></span>
					{{ $statusLabel }}
				</span>
				<span class="pc-toggle" aria-hidden="true">▼</span>
			</div>

			<div class="pc-body" id="pc-body-{{ $p->id }}">
				<div class="pc-meta">
					<div class="meta-item">
						<span class="lbl">Data</span>
						<span class="val">{{ $dataFmt }}</span>
					</div>
					<div class="meta-item">
						<span class="lbl">Estado</span>
						<span class="val">{{ $statusLabel }}</span>
					</div>
					<div class="meta-item">
						<span class="lbl">Forma de entrega</span>
						<span class="val">{{ $entregaLabel }}</span>
					</div>
					<div class="meta-item">
						<span class="lbl">{{ $p->endereco ? 'Endereço' : 'Retirada' }}</span>
						<span class="val">{{ $entregaDetalhe }}</span>
					</div>
					<div class="meta-item">
						<span class="lbl">Forma de pagamento</span>
						<span class="val">{{ $pagLabel }}</span>
					</div>
				</div>

				<div class="pc-total-row">
					<span class="total-label">Total do pedido</span>
					<span class="total-val">R$ {{ number_format($p->valor_total, 2, ',', '.') }}</span>
				</div>

				@foreach($p->itens as $i)
				@php
					$total = ($i->produto->valor ?? 0) * $i->quantidade;
					if(count($i->itensAdicionais) > 0){
						foreach($i->itensAdicionais as $a){
							$total += ($a->adicional->valor ?? 0) * $i->quantidade;
						}
					}
					if(count($i->sabores) > 0){
						$maiorValor = 0;
						foreach($i->sabores as $it){
							$v = $it->maiorValor($it->produto->id, $i->tamanho_id);
							if($v > $maiorValor) $maiorValor = $v;
						}
						$total += $maiorValor * $i->quantidade;
					}
					$img = '/imgs/no_image.png';
					if(isset($i->produto->galeria[0])){
						$img = '/imagens_produtos/'.$i->produto->galeria[0]->path;
					}
				@endphp
				<div class="item-line">
					<img src="{{ $img }}" alt="">
					<div class="il-info">
						<p class="il-nome">{{ $i->produto->produto->nome ?? 'Item' }}</p>
						<p class="il-extra">
							@if(count($i->itensAdicionais) > 0)
								Adicionais:
								@foreach($i->itensAdicionais as $a)
									{{ $a->adicional->nome }}{{ !$loop->last ? ', ' : '' }}
								@endforeach
							@else
								Sem adicionais
							@endif
							@if(count($i->sabores) > 0)
								<br>Sabores:
								@foreach($i->sabores as $s)
									{{ $s->produto->produto->nome }}{{ !$loop->last ? ' | ' : '' }}
								@endforeach
							@endif
						</p>
					</div>
					<div class="il-qtd">x{{ (int)$i->quantidade }}</div>
					<div class="il-preco">R$ {{ number_format($total, 2, ',', '.') }}</div>
				</div>
				@endforeach

				<div class="pc-actions">
					@if($p->estado != 'nv')
					<a href="/carrinho/pedir_novamente/{{ $p->id }}" class="btn-again">Pedir novamente</a>
					@endif
					@if($p->estado == 'nv' || $p->estado == 'ap')
					<span class="btn-tempo">Tempo médio: {{ $config->tempo_medio_entrega ?? '--' }}</span>
					@endif
				</div>
			</div>
		</div>
		@endforeach
	@endif
</div>

<script>
function togglePedido(id){
	var card = document.getElementById('pedido-card-' + id);
	if(!card) return;
	card.classList.toggle('open');
}

</script>
@endsection
