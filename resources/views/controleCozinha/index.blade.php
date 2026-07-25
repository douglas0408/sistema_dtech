@extends('default.layout')
@section('content')

<style>
	.cozinha-header {
		display: flex;
		flex-wrap: wrap;
		justify-content: space-between;
		align-items: center;
		margin-bottom: 14px;
		gap: 10px;
	}
	.cozinha-title-wrap {
		width: 100%;
		text-align: center;
		margin-bottom: 8px;
	}
	.cozinha-title {
		font-size: 17px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		color: #181C32;
		margin: 0;
		line-height: 1.35;
		text-align: center;
	}
	.cozinha-title .titulo-base {
		font-weight: 700;
		color: #181C32;
	}
	.cozinha-title .titulo-sep {
		font-weight: 500;
		color: #A1A5B7;
		margin: 0 4px;
	}
	.cozinha-title .titulo-tela {
		font-weight: 800;
		font-size: 20px;
		color: #3699FF;
		letter-spacing: 0.6px;
	}
	.cozinha-title .titulo-tela.tela-delivery {
		color: #FFA800;
	}
	.cozinha-toolbar {
		display: flex;
		flex-wrap: wrap;
		align-items: center;
		justify-content: center;
		width: 100%;
		gap: 8px;
	}
	.badge-contador {
		display: inline-flex;
		align-items: center;
		padding: 5px 10px;
		border-radius: 8px;
		font-weight: 700;
		font-size: 11px;
		text-transform: uppercase;
	}
	.badge-delivery {
		background: #FFF4DE;
		color: #FFA800;
	}
	.badge-comanda {
		background: #E1F0FF;
		color: #3699FF;
	}
	.item-card {
		border: 1px solid #EBEDF3;
		border-radius: 8px;
		background: #fff;
		overflow: hidden;
		height: 100%;
		display: flex;
		flex-direction: column;
		box-shadow: 0 1px 4px rgba(0,0,0,0.04);
	}
	.item-card .item-header {
		padding: 6px 10px;
		font-weight: 700;
		font-size: 11px;
		text-transform: uppercase;
		letter-spacing: 0.3px;
		border-bottom: 1px solid rgba(0,0,0,0.06);
		line-height: 1.3;
	}
	.item-card .item-body {
		padding: 8px 10px;
		flex: 1;
	}
	.item-card .item-body h6 {
		font-size: 11px;
		color: #7E8299;
		margin-bottom: 3px;
		line-height: 1.35;
		word-break: break-word;
	}
	.item-card .item-body strong {
		color: #181C32;
		font-size: 12px;
	}
	.item-card .item-footer {
		padding: 6px 8px;
		border-top: 1px solid #EBEDF3;
	}
	.item-card .item-footer .btn {
		font-size: 11px;
		padding: 6px 8px;
		font-weight: 700;
	}
	.item-card.cor-yellow .item-header {
		background: #FFF3CD !important;
	}
	.item-card.cor-red .item-header {
		background: #F8D7DA !important;
		color: #721C24;
	}
	.item-card.cor-white .item-header {
		background: #F3F6F9;
	}
	.progresso {
		display: none;
		text-align: center;
		padding: 6px;
	}
	#itens > [class*="col-"] {
		padding-left: 6px;
		padding-right: 6px;
		margin-bottom: 10px;
	}
	/* Visível por padrão; o JS esconde quando há pedidos */
	#sem-itens {
		display: block;
		text-align: center;
		padding: 48px 16px;
		margin-top: 12px;
		border: 2px dashed #E4E6EF;
		border-radius: 14px;
		background: #F9F9FC;
	}
	#sem-itens .sem-icone {
		font-size: 52px;
		color: #B5B5C3;
		margin-bottom: 10px;
		line-height: 1;
	}
	#sem-itens .sem-titulo {
		font-size: 18px;
		font-weight: 800;
		text-transform: uppercase;
		letter-spacing: 0.6px;
		color: #5E6278;
		margin: 0 0 6px 0;
		text-align: center;
	}
	#sem-itens .sem-sub {
		font-size: 13px;
		color: #A1A5B7;
		margin: 0;
		text-align: center;
	}

	.item-card.card-prioritario {
		border: 2px solid #FFA800 !important;
		box-shadow: 0 6px 18px rgba(255,168,0,0.25) !important;
		transform: scale(1.02);
	}
	.item-card.card-prioritario .item-header {
		background: #FFF4DE !important;
		font-size: 13px !important;
	}
	.badge-prioridade {
		display: inline-block;
		background: #FFA800;
		color: #fff;
		font-size: 9px;
		font-weight: 800;
		padding: 2px 6px;
		border-radius: 4px;
		margin-right: 4px;
		letter-spacing: 0.3px;
	}
	.item-card {
		max-width: 100%;
	}
	.item-card .item-body h6 {
		font-size: 11px;
	}
	.item-card .item-footer .btn {
		font-size: 11px;
		padding: 8px 6px;
	}

</style>

@php
	$nomeTela = isset($tela) ? $tela : 'Todos';
	$isDelivery = (isset($modoDelivery) && $modoDelivery) || (isset($id) && ($id === 'delivery' || $id === 'Delivery'));
@endphp

<div class="card card-custom gutter-b">
	<div class="card-body" style="padding: 12px 16px;">

		<div class="cozinha-title-wrap">
			<h3 class="cozinha-title">
				<span class="titulo-base">Controle de Pedidos</span>
				<span class="titulo-sep">-</span>
				<span class="titulo-tela {{ $isDelivery ? 'tela-delivery' : '' }}">{{ $nomeTela }}</span>
			</h3>
		</div>

		<div class="cozinha-toolbar mb-3">
			<span class="badge-contador badge-delivery">
				Delivery: <span id="contDelivery">0</span>
			</span>
			<span class="badge-contador badge-comanda">
				Comanda: <span id="contComanda">0</span>
			</span>
			<button type="button" id="btn-desfazer" class="btn btn-warning btn-sm" onclick="desfazerUltimo()" style="font-size:11px;font-weight:700;">
				<i class="la la-undo"></i> DESFAZER EXCLUSÃO DO ULTIMO PEDIDO
			</button>
		</div>

		<input type="hidden" id="tela" value="{{ $id ?? 0 }}">

		<div class="progresso">
			<div class="spinner spinner-track spinner-primary spinner-lg"></div>
		</div>

		<div class="row" id="itens"></div>

		<div id="sem-itens">
			<div class="sem-icone"><i class="la la-inbox"></i></div>
			<p class="sem-titulo">Nenhum pedido pendente</p>
			<p class="sem-sub">Quando houver pedidos nesta tela, eles aparecerão aqui.</p>
		</div>

	</div>
</div>

@endsection
