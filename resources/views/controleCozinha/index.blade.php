@extends('default.layout')
@section('content')

<style>
	.cozinha-header {
		display: flex;
		flex-wrap: wrap;
		justify-content: space-between;
		align-items: center;
		margin-bottom: 12px;
		gap: 8px;
	}
	.cozinha-title {
		font-size: 16px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		color: #181C32;
		margin: 0;
	}
	.badge-contador {
		display: inline-flex;
		align-items: center;
		padding: 5px 10px;
		border-radius: 8px;
		font-weight: 700;
		font-size: 11px;
		text-transform: uppercase;
		margin-right: 6px;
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

	/* Pedidos prioritarios - borda diferenciada */
	.item-card.pedido-prioritario {
		border: 2.5px solid #F64E60 !important;
		box-shadow: 0 0 0 3px rgba(246, 78, 96, 0.18), 0 4px 12px rgba(246, 78, 96, 0.12) !important;
		border-radius: 8px;
	}
	.item-card.pedido-prioritario .item-header {
		background: #FFE2E5 !important;
		color: #F64E60 !important;
		font-weight: 800;
	}


	/* Tela cheia cozinha */
	body.cozinha-fs #kt_header,
	body.cozinha-fs #kt_aside,
	body.cozinha-fs #kt_subheader,
	body.cozinha-fs .kt-header,
	body.cozinha-fs .kt-aside,
	body.cozinha-fs header,
	body.cozinha-fs .aside,
	body.cozinha-fs #kt_scrolltop {
		display: none !important;
	}
	body.cozinha-fs #kt_wrapper,
	body.cozinha-fs #kt_content,
	body.cozinha-fs .kt-content,
	body.cozinha-fs .content {
		padding: 0 !important;
		margin: 0 !important;
	}
	body.cozinha-fs #kt_content > .container,
	body.cozinha-fs #kt_content > .container-fluid,
	body.cozinha-fs .d-flex.flex-column-fluid {
		padding: 0 !important;
		margin: 0 !important;
		max-width: 100% !important;
	}
	body.cozinha-fs .card.card-custom {
		border: none !important;
		border-radius: 0 !important;
		margin: 0 !important;
		box-shadow: none !important;
		min-height: 100vh;
	}
	body.cozinha-fs .card-body {
		padding: 10px 12px !important;
	}
	body.cozinha-fs #itens {
		min-height: calc(100vh - 70px);
	}
	#btn-sair-fs { display: none; }
	body.cozinha-fs #btn-sair-fs { display: inline-flex !important; }
	body.cozinha-fs #btn-entrar-fs { display: none !important; }

</style>

<div class="card card-custom gutter-b">
	<div class="card-body" style="padding: 12px 16px;">

		<div class="cozinha-header">
			<div>
				<h3 class="cozinha-title">Controle de Cozinha</h3>
				@if(isset($tela))
				<small class="text-muted" style="font-size: 11px;">Tela: <strong>{{ $tela }}</strong></small>
				@endif
			</div>

			<div class="d-flex flex-wrap align-items-center">
				<span class="badge-contador badge-delivery">
					Delivery: <span id="contDelivery">0</span>
				</span>
				<span class="badge-contador badge-comanda">
					Comanda: <span id="contComanda">0</span>
				</span>

				<button type="button" id="btn-desfazer" class="btn btn-warning btn-sm" onclick="desfazerUltimo()" style="font-size:11px;font-weight:700;">
					<i class="la la-undo"></i> DESFAZER ÚLTIMO
				</button>
				<button type="button" id="btn-entrar-fs" class="btn btn-dark btn-sm" onclick="cozinhaTelaCheia(true)" style="font-size:11px;font-weight:700;">
					<i class="la la-expand"></i> TELA CHEIA
				</button>
				<button type="button" id="btn-sair-fs" class="btn btn-light-danger btn-sm" onclick="cozinhaTelaCheia(false)" style="font-size:11px;font-weight:700;">
					<i class="la la-compress"></i> SAIR TELA CHEIA
				</button>
			</div>
		</div>

		<input type="hidden" id="tela" value="{{ $id ?? 0 }}">

		<div class="progresso">
			<div class="spinner spinner-track spinner-primary spinner-lg"></div>
		</div>

		<div class="row" id="itens"></div>

		<div id="sem-itens" class="text-center py-4" style="display: none;">
			<div style="font-size: 36px; color: #B5B5C3; margin-bottom: 6px;">
				<i class="la la-check-circle"></i>
			</div>
			<h5 class="text-muted" style="text-transform: uppercase; font-size: 13px;">Nenhum pedido pendente</h5>
		</div>

	</div>
</div>


<script>
function cozinhaTelaCheia(entrar) {
	if (entrar) {
		document.body.classList.add('cozinha-fs');
		try {
			var el = document.documentElement;
			if (el.requestFullscreen) el.requestFullscreen();
			else if (el.webkitRequestFullscreen) el.webkitRequestFullscreen();
			else if (el.msRequestFullscreen) el.msRequestFullscreen();
		} catch (e) {}
		try { localStorage.setItem('cozinha_fs', '1'); } catch (e) {}
	} else {
		document.body.classList.remove('cozinha-fs');
		try {
			if (document.exitFullscreen) document.exitFullscreen();
			else if (document.webkitExitFullscreen) document.webkitExitFullscreen();
			else if (document.msExitFullscreen) document.msExitFullscreen();
		} catch (e) {}
		try { localStorage.setItem('cozinha_fs', '0'); } catch (e) {}
	}
}
document.addEventListener('DOMContentLoaded', function () {
	try {
		if (localStorage.getItem('cozinha_fs') === '1') {
			document.body.classList.add('cozinha-fs');
		}
	} catch (e) {}
	document.addEventListener('fullscreenchange', function () {
		if (!document.fullscreenElement) {
			document.body.classList.remove('cozinha-fs');
			try { localStorage.setItem('cozinha_fs', '0'); } catch (e) {}
		}
	});
});
</script>

@endsection
