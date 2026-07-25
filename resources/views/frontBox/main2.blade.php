<!DOCTYPE html>

<html lang="br">
<!-- begin::Head -->

<head>
	<meta charset="utf-8" />

	<title>{{$title}}</title>
	<meta name="description" content="Updates and statistics">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<!--begin::Fonts -->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700|Roboto:300,400,500,600,700">

	<link href="/metronic/css/fullcalendar.bundle.css" rel="stylesheet" type="text/css" />
	<!-- <link href="/metronic/css/uppy.bundle.css" rel="stylesheet" type="text/css" /> -->
	<link href="/metronic/css/wizard.css" rel="stylesheet" type="text/css" />

	<link href="/css/style.css" rel="stylesheet" type="text/css" />

	<!--end::Page Vendors Styles -->
	@if($tema == 2)
	<link href="/css/escuro.css" rel="stylesheet" type="text/css" />
	@endif

	<!--begin::Global Theme Styles(used by all pages) -->
	<link href="/metronic/css/plugins.bundle.css" rel="stylesheet" type="text/css" />
	<link href="/metronic/css/prismjs.bundle.css" rel="stylesheet" type="text/css" />
	<link href="/metronic/css/style.bundle.css" rel="stylesheet" type="text/css" />

	<link href="/metronic/css/pricing.css" rel="stylesheet" type="text/css" />
	<!--end::Global Theme Styles -->

	<!--begin::Layout Skins(used by all pages) -->

	<link href="/metronic/css/light.css" rel="stylesheet" type="text/css" />
	<link href="/metronic/css/light-menu.css" rel="stylesheet" type="text/css" />
	<link href="/metronic/css/dark-brand.css" rel="stylesheet" type="text/css" />
	<link href="/metronic/css/dark-aside.css" rel="stylesheet" type="text/css" />

	<link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">

	<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

	
	<script>
		(function(h, o, t, j, a, r) {
			h.hj = h.hj || function() {
				(h.hj.q = h.hj.q || []).push(arguments)
			};
			h._hjSettings = {
				hjid: 1070954,
				hjsv: 6
			};
			a = o.getElementsByTagName('head')[0];
			r = o.createElement('script');
			r.async = 1;
			r.src = t + h._hjSettings.hjid + j + h._hjSettings.hjsv;
			a.appendChild(r);
		})(window, document, 'https://static.hotjar.com/c/hotjar-', '.js?sv=');
	</script>
	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async="async" src="https://www.googletagmanager.com/gtag/js?id=UA-37564768-1"></script>
	<script>
		window.dataLayer = window.dataLayer || [];

		function gtag() {
			dataLayer.push(arguments);
		}
		gtag('js', new Date());
		gtag('config', 'UA-37564768-1');
	</script>


	<style type="text/css">
		.select2-selection__arrow:before {
			content: "";
			position: absolute;
			right: 7px;
			top: 42%;
			border-top: 5px solid #888;
			border-left: 4px solid transparent;
			border-right: 4px solid transparent;
		}
		.no-padding{
			padding-left: 0 !important;
			padding-right: 0 !important;
		}
		.ativo{
			background-color: #55C6BD;
			color: #fff;
		}
		.desativo{
			background-color: #EBEDF3;
			color: #000;
		}
		.img-prod{
			height: 100px;
			border-radius: 50%;
			margin-top: 5px;
		}
		@media only screen and (max-width: 1000px) {
			#div-categorias{
				display: none;
			}
		}
		@media only screen and (min-width: 1001px) and (max-width: 3000px){
			#div-categorias{
				display: inline
			}
		}
		#atalho_add:hover{
			cursor: pointer;
		}

		.money-cel{
			width: 120px;
			height: 50px;
		}

		.money-moeda{
			width: 80px;
		}

		#focus-codigo:hover{
			cursor: pointer
		}

	
.pdv-mini-bar{
	display:flex;flex-wrap:wrap;align-items:center;gap:10px 14px;
	padding:8px 10px;margin-top:8px;
	background:#F8F9FC;border:1px solid var(--pdv-border);border-radius:10px;
}
.pdv-mini-bar .item{display:inline-flex;align-items:center;gap:4px;font-size:12px;font-weight:700;color:#3F4254;}
.pdv-mini-bar .item strong{color:#1B1D29;}
.pdv-mini-bar .btn-edit{
	border:none;background:transparent;color:#3699FF;padding:2px 4px;cursor:pointer;
}
.pdv-mini-bar select{min-height:34px!important;padding:4px 8px!important;font-size:12px!important;max-width:180px;}
.pdv-itens-body{height:calc(100vh - 360px)!important;min-height:240px;max-height:480px;padding-bottom:6px!important;}
.pdv-paybar .pdv-section-title{display:none;}
.pdv-paybar .form-group{margin-bottom:0!important;}
.pdv-paybar .pdv-label{margin-bottom:4px;}
.pdv-card .card-header{padding:10px 12px!important;}
.pdv-card .card-body{padding:10px 12px!important;}
.pdv-prod-col{padding:4px!important;}
#atalho_add{margin-bottom:6px;}
.pdv-shell hr{display:none;}

.pdv-cats-wrap{
	display:flex!important;flex-wrap:wrap!important;
	max-height:64px;overflow-y:auto;overflow-x:hidden;
	width:100%;white-space:normal!important;height:auto!important;
	align-content:flex-start;padding:2px 0;
}
.pdv-cats-wrap .form-group{margin:0!important;width:100%;display:flex;flex-wrap:wrap;gap:4px;}
.pdv-cat{
	height:auto!important;min-height:28px!important;min-width:auto!important;
	padding:5px 10px!important;margin:0!important;font-size:11px!important;
	line-height:1.2!important;
}
#div-categorias .card-header{padding:8px 10px!important;min-height:auto!important;}
#div-categorias .card-body{
	height:calc(100vh - 200px)!important;max-height:calc(100vh - 200px)!important;overflow-y:auto;
}
.pdv-itens-body{height:calc(100vh - 250px)!important;min-height:180px;max-height:calc(100vh - 230px);padding-bottom:4px!important;overflow:hidden!important;}
.pdv-shell .container{max-width:100%!important;padding-left:8px;padding-right:8px;}
.pdv-paybar .pdv-btn{font-size:11px!important;padding:7px 10px!important;min-height:36px;}
.pdv-paybar #valor_recebido{font-size:13px;font-weight:700;}


html, body#kt_body{height:100%;overflow:hidden!important;}
.pdv-shell{height:100vh;display:flex;flex-direction:column;}
.pdv-shell > .col-lg-12{flex:1;min-height:0;display:flex;flex-direction:column;}
.pdv-shell .container{flex:1;min-height:0;max-width:100%!important;padding-bottom:70px!important;}
.pdv-main-row{flex:1;min-height:0;}
.pdv-table-wrap{max-height:calc(100vh - 320px)!important;min-height:140px;}
#codBarras{
	position:fixed!important;left:0;top:0;width:1px!important;height:1px!important;
	opacity:0.01;z-index:9999;border:none!important;padding:0!important;margin:0!important;
}

</style>
	<style t
</style>
	<style type="text/css">
		.select2-selection__arroww:before {
			content: "";
			position: absolute;
			right: 7px;
			top: 42%;
			border-top: 5px solid #888;
			border-left: 4px solid transparent;
			border-right: 4px solid transparent;
		}
	</style>

<style id="pdv-moderno-css">
:root{
	--pdv-bg:#F4F6FB;
	--pdv-card:#ffffff;
	--pdv-border:#E4E8F0;
	--pdv-text:#1B1D29;
	--pdv-muted:#7E8299;
	--pdv-primary:#3699FF;
	--pdv-success:#0BB783;
	--pdv-danger:#F64E60;
	--pdv-warning:#FFA800;
	--pdv-info:#8950FC;
	--pdv-teal:#1BC5BD;
	--pdv-radius:14px;
	--pdv-shadow:0 8px 24px rgba(27,29,41,.08);
}
body#kt_body{
	background:var(--pdv-bg)!important;
	font-family:Poppins,Roboto,sans-serif!important;
}
.pdv-shell{padding:4px 8px 4px;overflow:hidden;}
.pdv-card{
	background:var(--pdv-card);
	border:1px solid var(--pdv-border);
	border-radius:var(--pdv-radius);
	box-shadow:var(--pdv-shadow);
	overflow:hidden;
}
.pdv-card .card-header{
	background:#fff!important;
	border-bottom:1px solid var(--pdv-border)!important;
	padding:14px 16px!important;
	min-height:auto!important;
}
.pdv-card .card-body{padding:14px 16px!important;}
.pdv-label{
	display:block;font-size:11px;font-weight:700;color:var(--pdv-muted);
	text-transform:uppercase;letter-spacing:.4px;margin-bottom:6px;
}
.pdv-input,.pdv-select, .pdv-card .form-control, .pdv-card .custom-select, .pdv-card .select2-container--default .select2-selection--single{
	border:1.5px solid var(--pdv-border)!important;
	border-radius:10px!important;
	min-height:40px!important;
	padding:8px 12px!important;
	font-weight:600!important;
	color:var(--pdv-text)!important;
	background:#fff!important;
	box-shadow:none!important;
	transition:border-color .15s ease, box-shadow .15s ease;
}
.pdv-card .form-control:focus, .pdv-card .custom-select:focus{
	border-color:var(--pdv-primary)!important;
	box-shadow:0 0 0 3px rgba(54,153,255,.15)!important;
}
.pdv-card .select2-container--default .select2-selection--single{
	display:flex;align-items:center;
}
.pdv-card .select2-container--default .select2-selection--single .select2-selection__rendered{
	line-height:40px!important;padding-left:8px!important;font-weight:600!important;
}
.pdv-card .select2-container--default .select2-selection--single .select2-selection__arrow{
	height:40px!important;
}
.pdv-btn{
	display:inline-flex!important;align-items:center;justify-content:center;gap:6px;
	border:none!important;border-radius:10px!important;font-weight:800!important;
	padding:8px 12px!important;min-height:40px;letter-spacing:.2px;font-size:12px;
	transition:transform .12s ease, box-shadow .12s ease, filter .12s ease;
	box-shadow:0 4px 12px rgba(0,0,0,.08);
	white-space:nowrap;
}
.pdv-btn:hover{transform:translateY(-1px);filter:brightness(1.05);}
.pdv-btn:active{transform:translateY(0);}
.pdv-btn-success{background:linear-gradient(135deg,#0BB783,#089A6E)!important;color:#fff!important;}
.pdv-btn-primary{background:linear-gradient(135deg,#3699FF,#2A7DE1)!important;color:#fff!important;}
.pdv-btn-danger{background:linear-gradient(135deg,#F64E60,#E03A4C)!important;color:#fff!important;}
.pdv-btn-info{background:linear-gradient(135deg,#8950FC,#6F42C1)!important;color:#fff!important;}
.pdv-btn-warning{background:linear-gradient(135deg,#FFA800,#F1A000)!important;color:#fff!important;}
.pdv-btn-teal{background:linear-gradient(135deg,#1BC5BD,#0BB7AF)!important;color:#fff!important;}
.pdv-btn-dark{background:#1B1B2F!important;color:#fff!important;}
.pdv-btn-light{background:#EEF0F8!important;color:#3F4254!important;box-shadow:none!important;}
.pdv-btn-finalizar{
	background:linear-gradient(135deg,#0BB783,#07A56F)!important;color:#fff!important;
	font-size:13px!important;min-height:40px!important;border-radius:10px!important;
	box-shadow:0 4px 12px rgba(11,183,131,.3)!important;width:100%;
}
.pdv-btn-finalizar:disabled{opacity:.55;box-shadow:none!important;transform:none!important;}
.pdv-paybar{
	position:fixed;left:12px;right:12px;bottom:6px;z-index:40;
	background:rgba(255,255,255,.98);backdrop-filter:blur(8px);
	border:1px solid var(--pdv-border);border-radius:12px;
	box-shadow:0 -4px 18px rgba(27,29,41,.12);padding:8px 10px;margin:0;
}
.pdv-paybar .action-grid{
	display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;
}
@media(max-width:991px){
	.pdv-paybar .action-grid{grid-template-columns:repeat(2,minmax(0,1fr));}
}
.pdv-cat{
	display:inline-flex;align-items:center;justify-content:center;
	padding:10px 14px;margin:0 6px 6px 0;border-radius:999px;
	font-weight:700;font-size:12px;border:1.5px solid var(--pdv-border);
	background:#fff;color:var(--pdv-muted);text-decoration:none!important;
	transition:all .15s ease;
}
.pdv-cat.ativo, .pdv-cat:hover{
	background:var(--pdv-primary)!important;color:#fff!important;border-color:var(--pdv-primary)!important;
}
.pdv-prod-card{
	border:1px solid var(--pdv-border);border-radius:14px;overflow:hidden;cursor:pointer;
	background:#fff;transition:transform .12s ease, box-shadow .12s ease;height:100%;
}
.pdv-prod-card:hover{transform:translateY(-2px);box-shadow:0 10px 20px rgba(27,29,41,.1);}
.pdv-prod-card img{width:100%;height:48px;object-fit:cover;background:#f0f2f7;}
.pdv-prod-card .meta{padding:6px 8px;}
.pdv-prod-card .meta h6{font-size:11px;font-weight:700;margin:0 0 2px;color:var(--pdv-text);line-height:1.25;max-height:2.5em;overflow:hidden;}
.pdv-prod-card .meta .preco{font-size:13px;font-weight:800;color:var(--pdv-danger);margin:0;}
.pdv-table-wrap{
	border:1px solid var(--pdv-border);border-radius:12px;overflow:auto;max-height:calc(100vh - 420px);min-height:220px;background:#fff;
}
.pdv-table-wrap .datatable-table{width:100%!important;}
.pdv-table-wrap .datatable-head{background:#F8F9FC!important;}
.pdv-table-wrap .datatable-row{border-bottom:1px solid #EEF0F8!important;}
.pdv-topbar{
	display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px;
	padding:10px 14px;margin-bottom:8px;
	background:linear-gradient(135deg,#1B1B2F 0%,#2A2A45 100%);
	border-radius:16px;color:#fff;box-shadow:0 10px 28px rgba(27,29,41,.18);
}
.pdv-topbar .empresa{font-size:18px;font-weight:800;letter-spacing:.3px;text-transform:uppercase;line-height:1.2;}
.pdv-topbar .empresa small{display:block;font-size:11px;font-weight:600;opacity:.75;text-transform:none;letter-spacing:0;}
.pdv-topbar .timer-box{
	display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.1);
	padding:8px 14px;border-radius:12px;font-size:16px;font-weight:700;
}
.pdv-topbar .acoes-pdv{display:flex;flex-wrap:wrap;align-items:center;gap:8px;}
.pdv-section-title{
	font-size:13px;font-weight:800;color:var(--pdv-text);text-transform:uppercase;letter-spacing:.4px;
	margin:0 0 10px;
}
.img-prod{width:100%!important;height:48px!important;object-fit:cover!important;}
#div-categorias .card-body{height:calc(100vh - 280px);max-height:520px;overflow-y:auto;}
label.label-xl.label-inline{border-radius:999px!important;}
</style>

</head>


<!-- end::Head -->

<!-- begin::Body -->

<body id="kt_body" class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">

	<input type="hidden" id="produtos" value="{{json_encode($produtos)}}" name="">
	<input type="hidden" id="categorias" value="{{json_encode($categorias)}}" name="">
	<input type="hidden" id="clientes" value="{{json_encode($clientes)}}" name="">
	<input type="hidden" id="agendamento_id" value="{{$agendamento_id ?? 0}}" name="">

	<input type="hidden" id="_token" value="{{ csrf_token() }}">

	<input type="hidden" id="valor_entrega" @if(isset($valor_entrega)) value="{{$valor_entrega}}" @else value='0' @endif>
	
	@if(isset($itens))
	<input type="hidden" id="itens_pedido" value="{{json_encode($itens)}}">
	<input type="hidden" id="valor_total" @if(isset($valor_total)) value="{{$valor_total}}" @else value='0' @endif>
	<input type="hidden" id="delivery_id" @if(isset($delivery_id)) value="{{$delivery_id}}" @else value='0' @endif>
	<input type="hidden" id="bairro" @if(isset($bairro)) value="{{$bairro}}" @else value='0' @endif>
	
	@endif

	<input type="hidden" id="codigo_comanda_hidden" @if(isset($cod_comanda)) value="{{$cod_comanda}}" @else value='0' @endif name="">

	<input type="hidden" id="PDV_VALOR_RECEBIDO" @if(isset($atalhos)) value="{{$atalhos->valor_recebido_automatico}}" @else value='0' @endif>
	<input type="hidden" id="ATALHOS" value="{{ json_encode($atalhos) }}">

	<input type="hidden" id="ID_COD_BARRAS_BALANCA" value="{{ getenv('ID_COD_BARRAS_BALANCA') }}">
	<input type="hidden" id="IMPRIMIR_CUPOM_AUTOMATICO" value="{{ getenv('IMPRIMIR_CUPOM_AUTOMATICO') }}">

	<div class="pdv-shell">
		<div class="col-lg-12">
			<div class="container">
			<span id="timer" style="display:none;">00:00:00</span>

			<input autofocus type="" style="border: none; width: 0px; height: 0px; " id="codBarras" name="">


			<hr>
			<div class="row">

				<div class="col-sm-12 col-lg-7 col-md-12 col-12">
					<div class="card card-custom example example-compact pdv-card" style="margin-bottom:8px;">
						
						<div class="card-header">
							<div class="pdv-section-title"><i class="la la-barcode"></i> Adicionar produto</div>
							<div class="row align-items-end">
								<div class="form-group validated col-sm-6 col-lg-6 col-12 mb-2">
									<label class="pdv-label">Produto / código de barras</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text" id="focus-codigo" style="border-radius:12px 0 0 12px;border:1.5px solid #E4E8F0;background:#F8F9FC;">
												<i class="la la-barcode"></i>
											</span>
										</div>
										<select class="form-control select2" id="kt_select2_1" name="produto">
											<option>Selecione um produto, ou use código de barra</option>
											@foreach($produtos as $p)
											<option value="{{$p->id}}">{{$p->id}} - {{$p->nome}}</option>
											@endforeach
										</select>
									</div>
								</div>
								<div class="form-group validated col-sm-2 col-lg-2 col-5 mb-2">
									<label class="pdv-label">Valor unit.</label>
									<input id="valor_item" placeholder="0,00" type="text" class="form-control" name="valor" value="0.00">
								</div>
								<div class="form-group validated col-sm-2 col-lg-2 col-3 mb-2">
									<label class="pdv-label">Qtd</label>
									<input id="quantidade" placeholder="1" type="text" class="form-control" name="quantidade" value="1">
								</div>
								<div class="form-group validated col-sm-2 col-lg-2 col-4 mb-2">
									<label class="pdv-label">&nbsp;</label>
									<button id="adicionar-item" type="submit" class="pdv-btn pdv-btn-success" style="width:100%;">
										<i class="la la-plus"></i> Adicionar
									</button>
								</div>
							</div>
						</div>

						<div class="card-body pdv-itens-body">

							<div class="col-xl-12">
								<div class="row">
									<div class="col-xl-12">
										<div id="kt_datatable" class="datatable pdv-table-wrap datatable-bordered datatable-head-custom datatable-default datatable-primary datatable-loaded" >

											<table class="datatable-table" style="max-width: 100%; overflow: auto; max-height: 100%;">
												<thead class="datatable-head">
													<tr class="datatable-row" style="left: 0px;">
														<th data-field="OrderID" class="datatable-cell datatable-cell-sort"><span style="width: 50px;">ITEM</span></th>
														<th data-field="Country" class="datatable-cell datatable-cell-sort"><span style="width: 50px;">ID</span></th>
														<th data-field="ShipDate" class="datatable-cell datatable-cell-sort"><span style="width: 200px;">PRODUTO</span></th>
														<th data-field="CompanyName" class="datatable-cell datatable-cell-sort"><span style="width: 120px;">QTD</span></th>
														<th data-field="CompanyName" class="datatable-cell datatable-cell-sort"><span style="width: 120px;">VALOR</span></th>
														<th data-field="CompanyName" class="datatable-cell datatable-cell-sort"><span style="width: 120px;">SUBTOTAL</span></th>
													</tr>
												</thead>
												<tbody class="datatable-body" id="body">


												</tbody>

											</table>

										</div>
									</div>
								</div>

							</div>
						</div>


							<div class="pdv-mini-bar">
								<div class="item">
									Desconto: R$ <strong id="valor_desconto">0,00</strong>
									<button type="button" onclick="setaDesconto()" class="btn-edit" title="Editar desconto"><i class="la la-edit"></i></button>
								</div>
								<div class="item">
									Acréscimo: R$ <strong id="valor_acrescimo">0,00</strong>
									<button type="button" onclick="setaAcresicmo()" class="btn-edit" title="Editar acréscimo"><i class="la la-edit"></i></button>
								</div>
								<div class="item">
									<span style="margin-right:4px;">Lista</span>
									@if(isset($listaPreco))
									<select class="custom-select form-control" id="lista_id" name="lista_id">
										<option value="0">Padrão</option>
										@foreach($listaPreco as $l)
										<option value="{{$l->id}}">{{$l->nome}} - {{$l->percentual_alteracao}}%</option>
										@endforeach
									</select>
									@else
									<select class="custom-select form-control" id="lista_id" name="lista_id">
										<option value="0">Padrão</option>
									</select>
									@endif
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-sm-5 col-lg-5 col-md-12 col-12" id="div-categorias">
					<div class="card card-custom example example-compact pdv-card" style="margin-bottom:8px;">
						<div class="card-header">
							<div class="row pdv-cats-wrap">
								<div class="form-group validated col-sm-12 col-lg-12 col-12 col-sm-12" style="margin-top: 10px;">
									
									<div class="row">

										<div class="form-group validated col-sm-4 col-lg-4 col-4">

											<select id="tipo-pesquisa-pedido" class="custom-select">
												<option value="comanda">Comanda</option>
												<option value="mesa">Mesa</option>
											</select>

										</div>
										<div class="form-group validated col-sm-5 col-lg-5 col-5">

											<input type="text" placeholder="Buscar" id="cod-comanda2" name="cod-comanda2" class="form-control" value="">

										</div>
										<div class="form-group validated col-sm-3 col-lg-3 col-3">
											<button id="btn-apontar2" class="btn btn-info">Apontar</button>
										</div>
									</div>
								</div>

							</div>
						</div>
						<div class="card-body" style="height: calc(100vh - 280px); max-height: 520px; overflow-y: auto;">
							<div class="row" id="">
								
								@if(session()->has('mensagem_sucesso'))
								<div class="row" style="background: #fff; height: 80px; width: 100%; margin-top: -25px">
									<div class="container">
										<div class="alert alert-custom alert-success fade show" role="alert" style="margin-top: 10px;">
											<div class="alert-icon"><i class="la la-check"></i></div>
											<div class="alert-text">{{ session()->get('mensagem_sucesso') }}</div>
											<div class="alert-close">
												<button type="button" class="close" data-dismiss="alert" aria-label="Close">
													<span aria-hidden="true"><i class="la la-close"></i></span>
												</button>
											</div>
										</div>
									</div>
								</div>
								@endif

								@if(session()->has('mensagem_erro'))
								<div class="row" style="background: #fff; height: 80px; margin-top: -25px">
									<div class="container">
										<div class="alert alert-custom alert-danger fade show" role="alert" style="margin-top: 10px;">
											<div class="alert-icon"><i class="la la-check"></i></div>
											<div class="alert-text">{{ session()->get('mensagem_erro') }}</div>
											<div class="alert-close">
												<button type="button" class="close" data-dismiss="alert" aria-label="Close">
													<span aria-hidden="true"><i class="la la-close"></i></span>
												</button>
											</div>
										</div>
									</div>
								</div>

								@endif
								<form class="row" method="post" action="/frenteCaixa/saveItemPedido">

									@if($pedido == null)
									<div class="form-group col-lg-3 col-md-2 col-sm-6 col-6">
										<label class="col-form-label">Comanda</label>
										<div class="">
											<div class="input-group">
												<input type="text" value="{{old('id')}}" name="id" class="form-control @if($errors->has('id')) is-invalid @endif" id="id"/>
												@if($errors->has('id'))
												<div class="invalid-feedback">
													{{ $errors->first('id') }}
												</div>
												@endif
											</div>
										</div>
									</div>

									<div class="form-group validated col-sm-6 col-lg-5 col-12">
										<label class="col-form-label" id="">Mesa</label><br>
										<select class="form-control custom-select" style="width: 100%" name="mesa_id">
											<option value="null">Selecione a mesa</option>
											@foreach($mesas as $p)
											<option @if(old('mesa_id') == $p->id) selected @endif value="{{$p->id}}">{{$p->id}} - {{$p->nome}}</option>
											@endforeach
										</select>
										@if($errors->has('mesa_id'))
										<div class="invalid-feedback">
											{{ $errors->first('mesa_id') }}
										</div>
										@endif
									</div>
									@else

									<div class="col-12">
										<h4>Comanda: <strong class="text-info">{{$pedido->comanda}}</strong></h4>
									</div>
									<input type="hidden" id="pedido_id" name="id" @if($pedido != null) value="{{$pedido->comanda}}" @else value="0" @endif>

									@endif
									<input type="hidden" name="_token" value="{{ csrf_token() }}">
									<div class="form-group validated col-sm-6 col-lg-5 col-12">
										<label class="col-form-label" id="">Produto</label><br>
										<select class="form-control select2" style="width: 100%" id="kt_select2_4" name="produto">
											<option value="0">Selecione o produto</option>
											@foreach($produtos as $p)
											<option @if(old('produto') == $p->id) selected @endif value="{{$p->id}}">{{$p->id}} - {{$p->nome}}</option>
											@endforeach
										</select>
										@if($errors->has('produto'))
										<div class="invalid-feedback">
											{{ $errors->first('produto') }}
										</div>
										@endif
									</div>
									<div class="form-group validated col-sm-5 col-lg-5 col-12">
										<label class="col-form-label" id="">Adicionais</label><br>
										<select class="form-control select2" style="width: 100%" id="kt_select2_2" name="adicional">
											<option value="0">Selecione o adicional</option>
											@foreach($adicionais as $a)
											<option value="{{$a->id}}">{{$a->id}} - {{$a->nome}} - R${{$a->valor}}</option>
											@endforeach
										</select>
									</div>
									<div class="form-group col-lg-2 col-md-2 col-sm-6 col-6">
										<label class="col-form-label">Quantidade</label>
										<div class="">
											<div class="input-group">
												<input type="text" value="1.000" name="quantidade" class="form-control @if($errors->has('quantidade')) is-invalid @endif" id="quantidade"/>
												@if($errors->has('quantidade'))
												<div class="invalid-feedback">
													{{ $errors->first('quantidade') }}
												</div>
												@endif
											</div>
										</div>
									</div>
									<div style="margin-top: -20px;" class="form-group col-lg-3 col-md-2 col-sm-6 col-6">
										<label class="col-form-label">Valor</label>
										<div class="">
											<div class="input-group">
												<input type="text" value="0" name="valor" class="form-control @if($errors->has('valor')) is-invalid @endif" id="valor"/>
												@if($errors->has('valor'))
												<div class="invalid-feedback">
													{{ $errors->first('valor') }}
												</div>
												@endif
											</div>
										</div>
									</div>
									<div style="margin-top: -20px;" class="form-group col-lg-6 col-md-2 col-sm-6 col-6">
										<label class="col-form-label">Observação</label>
										<div class="">
											<div class="input-group">
												<input type="text" value="" name="observacao" class="form-control @if($errors->has('observacao')) is-invalid @endif" id="valor"/>
												@if($errors->has('observacao'))
												<div class="invalid-feedback">
													{{ $errors->first('observacao') }}
												</div>
												@endif
											</div>
										</div>
									</div>
									<div style="margin-top: -20px;" class="col-lg-2 col-md-2 col-sm-6 col-6">
										<br>
										<button style="margin-top: 17px;" value="0" type="submit" class="pdv-btn pdv-btn-success" style="width:100%;"><i class="la la-plus"></i> Adicionar</button>
									</div>
								</form>

							</div>
							@if($pedido != null)

							<div class="row">
								@foreach($pedido->itens as $i)
								<div class="col-6 col-md-4 col-xl-3 pdv-prod-col" id="atalho_add">
									<div class="card card-custom example example-compact pdv-card" style="margin-bottom:8px;">
										<div class="card-body" >

											<div class="meta">
												<h6 class="kt-widget__label">
													{{$i->produto->nome}}
													@if($i->observacao != "")
													| OBS: {{$i->observacao}}
													@endif
													<?php $somaAdicionais = 0; ?>
													@foreach($i->itensAdicionais as $key => $a)
													{{$a->adicional->nome()}}
													<?php $somaAdicionais += $a->adicional->valor * $i->quantidade?>
													@if($key < count($i->itensAdicionais)-1)
													| 
													@endif
													@endforeach
												</h6>
												<h6 class="preco text-info">
													R$ {{number_format((($i->valor * $i->quantidade) + $somaAdicionais), 2, ',', '.')}}
												</h6>
												<a href="/frenteCaixa/deleteItemPedido/{{$i->id}}" class="pdv-btn pdv-btn-danger" style="min-height:34px;padding:6px 10px!important;font-size:12px;">
													<i class="la la-trash"></i> Remover
												</a>
											</div>
										</div>
									</div>
								</div>
								@endforeach
							</div>
							<a onclick="apontarComanda3('{{$pedido->comanda}}')" class="pdv-btn pdv-btn-teal">Apontar e finalizar</a>

							<a href="/frenteCaixa/deletePedido/{{$pedido->id}}" class="pdv-btn pdv-btn-danger">Apagar pedido</a>
							@endif
						</div>
					</div>
				</div>

			</div>

			<div class="row">
				<div class="col-12">
					<div class="pdv-paybar">
						<div class="row align-items-end no-gutters" style="margin:0 -3px;">
							<div class="form-group col-4 col-md-1 px-1 mb-0">
								<label class="pdv-label">Recebido</label>
								<input type="text" placeholder="0,00" id="valor_recebido" name="valor_recebido" class="form-control money" value="">
							</div>
							<div class="form-group col-8 col-md-2 px-1 mb-0">
								<label class="pdv-label">Pagamento</label>
								<select class="custom-select form-control" id="tipo-pagamento" name="tipo-pagamento">
									<option value="--">Selecione</option>
									@foreach($tiposPagamento as $key => $t)
									<option @if($config->tipo_pagamento_padrao == $key) selected @endif value="{{$key}}">{{$key}} - {{$t}}</option>
									@endforeach
								</select>
							</div>
							<div class="form-group col-12 col-md-4 px-1 mb-0">
								<label class="pdv-label">Venda</label>
								<div style="display:flex;flex-wrap:wrap;gap:5px;">
									<button id="click-client" type="button" class="pdv-btn pdv-btn-danger">
										<i class="la la-user"></i> Cliente
									</button>
									<button id="click-multi" type="button" class="pdv-btn pdv-btn-info">
										<i class="la la-list"></i> Múltiplo
									</button>
									<button type="button" onclick="setaObservacao()" class="pdv-btn pdv-btn-primary">
										<i class="la la-edit"></i> Obs.
									</button>
									@isset($orcamentos)
									<button type="button" data-toggle="modal" data-target="#modal-orcamento" class="pdv-btn pdv-btn-warning">
										<i class="las la-clipboard-list"></i> Orçam.
									</button>
									@endisset
								</div>
							</div>
							<div class="form-group col-12 col-md-3 px-1 mb-0">
								<label class="pdv-label">Atalhos</label>
								<div style="display:flex;flex-wrap:wrap;gap:5px;">
									<a data-toggle="modal" href="#!" data-target="#modal-comanda" class="pdv-btn pdv-btn-teal">
										<i class="la la-clipboard-list"></i> Apontar Comanda
									</a>
									@if(getenv("APONTARMENSA") == 1)
									<a data-toggle="modal" id="btn-modal-mesa" data-target="#modal-mesa" class="pdv-btn pdv-btn-info">
										<i class="la la-table"></i> Mesa
									</a>
									@endif
									<div class="dropdown dropdown-inline">
										<a href="#" class="pdv-btn pdv-btn-light" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="color:#3F4254!important;">
											Ações <i class="la la-angle-down"></i>
										</a>
										<div class="dropdown-menu dropdown-menu-md dropdown-menu-right p-0 m-0">
											<ul class="navi navi-hover">
												<li class="navi-header font-weight-bold py-3 px-4"><span class="font-size-lg">Selecione:</span></li>
												<li class="navi-separator mb-2 opacity-70"></li>
												<li class="navi-item"><a href="/frenteCaixa/list" class="navi-link"><span class="navi-text">Lista de vendas</span></a></li>
												<li class="navi-item"><a href="/frenteCaixa/devolucao" class="navi-link"><span class="navi-text">Devolução</span></a></li>
												<li class="navi-item"><a data-toggle="modal" href="#!" data-target="#modal3" onclick="fluxoDiario()" class="navi-link"><span class="navi-text">Fluxo Diário</span></a></li>
												<li class="navi-item"><a href="/frenteCaixa/fechar" class="navi-link"><span class="navi-text">Fechar Caixa</span></a></li>
												<li class="navi-item"><a href="/frenteCaixa/config" class="navi-link"><span class="navi-text">Configuração</span></a></li>
											</ul>
										</div>
									</div>
									<a href="/frenteCaixa/list" class="pdv-btn pdv-btn-danger">
										<i class="la la-arrow-left"></i> Voltar ao Painel
									</a>
								</div>
							</div>
							<div class="form-group col-12 col-md-2 px-1 mb-0">
								<label class="pdv-label">Total</label>
								<button id="finalizar-venda" type="button" class="pdv-btn pdv-btn-finalizar" disabled>
									<i class="la la-check-circle"></i>
									Finalizar · <strong id="total-venda">R$ 0,00</strong>
								</button>
							</div>
						</div>
					</div>
				</div>
			</div>


		<input type="hidden" id="_token" value="{{csrf_token()}}" name="">

		<div class="modal fade" id="modal1" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog modal-sm" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">É necessário abrir o caixa com um valor</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							x
						</button>
					</div>
					<div class="modal-body">
						<div class="row">
							<div class="form-group validated col-sm-12 col-lg-12">
								<label class="col-form-label" id="">Valor</label>
								<div class="">
									<input type="text" id="valor" name="valor" class="form-control money" value="">
								</div>
							</div>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Fechar</button>
						<button type="button" onclick="abrirCaixa()" class="btn btn-light-success font-weight-bold">Abrir</button>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="modal-pag-mult" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">PAGAMENTO MULTIPLO R$ <strong class="text-danger" id="v-multi"></strong></h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							x
						</button>
					</div>
					<div class="modal-body">
						<div class="row">
							<div class="form-group validated col-sm-6 col-lg-6">
								<label class="col-form-label" id="">Tipo de pagamento 1</label>
								<select class="custom-select form-control" id="tipo_pagamento_1" name="tipo_pagamento_1">
									@foreach(App\Models\VendaCaixa::tiposPagamento() as $key => $t)
									<option value="{{$key}}">{{$t}}</option>
									@endforeach
								</select>
							</div>

							<div class="form-group validated col-sm-6 col-lg-6">
								<label class="col-form-label" id="">Valor de pagamento 1</label>
								<input type="text" placeholder="Valor" id="valor_pagamento_1" name="valor_pagamento_1" class="form-control money" value="">
							</div>
						</div>

						<div class="row">
							<div class="form-group validated col-sm-6 col-lg-6">
								<label class="col-form-label" id="">Tipo de pagamento 2</label>
								<select class="custom-select form-control" id="tipo_pagamento_2" name="tipo_pagamento_2">
									@foreach(App\Models\VendaCaixa::tiposPagamento() as $key => $t)
									<option value="{{$key}}">{{$t}}</option>
									@endforeach
								</select>
							</div>

							<div class="form-group validated col-sm-6 col-lg-6">
								<label class="col-form-label" id="">Valor de pagamento 2</label>
								<input type="text" placeholder="Valor" id="valor_pagamento_2" name="valor_pagamento_2" class="form-control money" value="">
							</div>
						</div>

						<div class="row">
							<div class="form-group validated col-sm-6 col-lg-6">
								<label class="col-form-label" id="">Tipo de pagamento 3</label>
								<select class="custom-select form-control" id="tipo_pagamento_3" name="tipo_pagamento_3">
									@foreach(App\Models\VendaCaixa::tiposPagamento() as $key => $t)
									<option value="{{$key}}">{{$t}}</option>
									@endforeach
								</select>
							</div>

							<div class="form-group validated col-sm-6 col-lg-6">
								<label class="col-form-label" id="">Valor de pagamento 3</label>
								<input type="text" placeholder="Valor" id="valor_pagamento_3" name="valor_pagamento_3" class="form-control money" value="">
							</div>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Fechar</button>
						<button type="button" id="btn-ok-multi" class="btn btn-light-success font-weight-bold" disabled="">OK</button>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="modal-venda" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">FINALIZAR VENDA</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							x
						</button>
					</div>
					<div class="modal-body">
						<div class="row">
							<div class="form-group validated col-sm-4 col-lg-4 col-12 @if($certificado == null) disabled @endif">
								<button @if($certificado == null) disabled @endif class="btn btn-success" onclick="verificaCliente()" style="height: 50px; width: 100%">
									CUPOM FISCAL
									@if($certificado == null)
									<br>
									<b class="text-danger">Sem certificado</b>
									@endif
								</button>
							</div>
							@if($usuario->venda_nao_fiscal == 1)
							<div class="form-group validated col-sm-4 col-lg-4 col-12">
								<button class="btn btn-info" id="btn_nao_fiscal" onclick="finalizarVenda('nao_fiscal')" style="height: 50px; width: 100%">
									CUPOM NÃO FISCAL
								</button>
							</div>
							@endif

							<div class="form-group validated col-sm-4 col-lg-4 col-12">
								<button class="btn btn-warning disabled" id="conta_credito-btn" onclick="finalizarVenda('credito')" style="height: 50px; width: 100%">
									CONTA CRÉDITO
								</button>
							</div>


						</div>


					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="modal-cpf-nota" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog modal-md" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">CPF/CNPJ NA NOTA?</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							x
						</button>
					</div>
					<input type="hidden" id="nome" name="nome" class="form-control money" value="">
					<div class="modal-body">
						<div class="row">
							<div class="form-group validated col-sm-4 col-lg-4 col-12">
								<label class="col-form-label">TIPO</label>
								<select class="custom-select" id="select-doc">
									<option selected value="CPF">CPF</option>
									<option value="CNPJ">CNPJ</option>
								</select>
							</div>
							<div class="form-group validated col-sm-8 col-lg-8 col-12">
								<label class="col-form-label" id="tipo-doc">CPF</label>
								<input type="text" placeholder="CPF" id="cpf" name="cpf" class="form-control pula" value="">
							</div>
						</div>

						<div class="row">
							<div class="form-group validated col-12">
								<label class="col-form-label">Nome (opcional)</label>
								<input type="text" placeholder="Nome" id="nome-cpf" name="nome" class="form-control pula" value="">
							</div>
						</div>

					</div>
					<div class="modal-footer">
						<button style="width: 100%" id="btn-cpf" type="button" onPress="finalizarVenda('fiscal')" onclick="finalizarVenda('fiscal')" class="btn btn-success font-weight-bold spinner-white spinner-right pula">EMITIR</button>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="modal-cliente" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">SELECIONAR CLIENTE</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							x
						</button>
					</div>
					<input type="hidden" id="nome" name="nome" class="form-control money" value="">
					<div class="modal-body">
						<div class="row">
							<div class="form-group validated col-sm-12 col-lg-12 col-12">
								<label class="col-form-label" id="">Cliente</label><br>
								<select class="form-control select2" style="width: 100%" id="kt_select2_3" name="cliente">
									<option value="null">Selecione o cliente</option>
									@foreach($clientes as $c)
									<option value="{{$c->id}}">{{$c->id}} - {{$c->razao_social}}</option>
									@endforeach
								</select>
							</div>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Fechar</button>
						<button type="button" onclick="selecionarCliente()" class="btn btn-light-success font-weight-bold">OK</button>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="modal2" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">SANGRIA DE CAIXA</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							x
						</button>
					</div>
					<div class="modal-body">
						<div class="row">
							<div class="form-group validated col-sm-6 col-lg-6 col-6">
								<label class="col-form-label" id="">Valor</label>
								<input type="text" placeholder="Valor" id="valor_sangria" name="valor_sangria" class="form-control" value="">
							</div>
						</div>

						<div class="row">
							<div class="form-group validated col-sm-12 col-lg-12 col-12">
								<label class="col-form-label" id="">Observação</label>
								<input type="text" placeholder="Observação" id="obs_sangria" name="obs" class="form-control" value="">
							</div>
						</div>

					</div>
					<div class="modal-footer">
						<button style="width: 100%" type="button" onclick="sangriaCaixa()" class="btn btn-success font-weight-bold">OK</button>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="modal-supri" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">SUPRIMENTO DE CAIXA</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							x
						</button>
					</div>
					<div class="modal-body">
						<div class="row">
							<div class="form-group validated col-sm-6 col-lg-6 col-6">
								<label class="col-form-label" id="">Valor</label>
								<input type="text" placeholder="Valor" id="valor_suprimento" name="valor_sangria" class="form-control money" value="">
							</div>
						</div>

						<div class="row">
							<div class="form-group validated col-sm-12 col-lg-12 col-12">
								<label class="col-form-label" id="">Observação</label>
								<input type="text" placeholder="Observação" id="obs_suprimento" name="obs" class="form-control" value="">
							</div>
						</div>

					</div>
					<div class="modal-footer">
						<button style="width: 100%" type="button" onclick="suprimentoCaixa()" class="btn btn-success font-weight-bold">OK</button>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="modal3" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">FLUXO DIÁRIO</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							x
						</button>
					</div>

					<div class="modal-body">

						<div class="row" style="height: 350px; overflow-y: auto;">
							<div class="col-sm-12 col-lg-12 col-12">
								<h5>Abertura de Caixa:</h5>
								<div id="fluxo_abertura_caixa"></div>
							</div>

							<div class="col-sm-12 col-lg-12 col-12">
								<h5>Sangrias:</h5>
								<div id="fluxo_sangrias"></div>
							</div>

							<div class="col-sm-12 col-lg-12 col-12">
								<h5>Suprimentos:</h5>
								<div id="fluxo_suprimentos"></div>
							</div>

							<div class="col-sm-12 col-lg-12 col-12">
								<h5>Vendas:</h5>
								<div id="fluxo_vendas"></div>
							</div>

							<div class="col-sm-12 col-lg-12 col-12">
								<h5>Total em caixa: 
									<strong id="total_caixa" class="text-success"></strong></h5>
								</div>
							</div>
						</div>


					</div>

				</div>
			</div>
		</div>

		<div class="modal fade" id="modal4" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">SUGESTÃO DE TROCO</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							x
						</button>
					</div>

					<div class="modal-body">
						<h2>Valor do troco: <strong id="valor_troco" class="text-danger">0,00</strong></h2>

						<div class="row" style="height: 460px; overflow-y: auto;">
							<div class="col-sm-12 col-lg-12 col-12">

								<div class="row 100_reais" style="display: none">
									<div class="col-sm-3 col-lg-3 col-3">
										<img class="money-cel" src="/imgs/100_reais.png"> 
									</div>
									<div class="col-sm-3 col-lg-3 col-3">
										<h4 id="qtd_100_reais"></h4>
									</div>
								</div>

								<div class="row 50_reais" style="display: none">
									<div class="col-sm-3 col-lg-3 col-3">
										<img class="money-cel" src="/imgs/50_reais.jpeg"> 
									</div>
									<div class="col-sm-3 col-lg-3 col-3">
										<h4 id="qtd_50_reais"></h4>
									</div>
								</div>
								<div class="row 20_reais" style="display: none">
									<div class="col-sm-3 col-lg-3 col-3">
										<img class="money-cel" src="/imgs/20_reais.jpeg"> 
									</div>
									<div class="col-sm-3 col-lg-3 col-3">
										<h4 id="qtd_20_reais"></h4>
									</div>
								</div>

								<div class="row 10_reais" style="display: none">
									<div class="col-sm-3 col-lg-3 col-3">
										<img class="money-cel" src="/imgs/10_reais.jpeg"> 
									</div>
									<div class="col-sm-3 col-lg-3 col-3">
										<h4 id="qtd_10_reais"></h4>
									</div>
								</div>

								<div class="row 5_reais" style="display: none">
									<div class="col-sm-3 col-lg-3 col-3">
										<img class="money-cel" src="/imgs/5_reais.jpeg"> 
									</div>
									<div class="col-sm-3 col-lg-3 col-3">
										<h4 id="qtd_5_reais"></h4>
									</div>
								</div>

								<div class="row 2_reais" style="display: none">

									<div class="col-sm-3 col-lg-3 col-3">
										<img class="money-cel" src="/imgs/2_reais.jpeg"> 
									</div>
									<div class="col-sm-3 col-lg-3 col-3">
										<h4 id="qtd_2_reais"></h4>
									</div>
								</div>

								<div class="row 1_real" style="display: none">
									<div class="col-sm-3 col-lg-3 col-3">
										<img class="money-moeda" src="/imgs/1_real.png"> 
									</div>
									<div class="col-sm-3 col-lg-3 col-3">
										<h4 id="qtd_1_real"></h4>
									</div>
								</div>

								<div class="row 50_centavo" style="display: none">
									<div class="col-sm-3 col-lg-3 col-3">
										<img class="money-moeda" src="/imgs/50_centavo.png"> 
									</div>
									<div class="col-sm-3 col-lg-3 col-3">
										<h4 id="qtd_50_centavos"></h4>
									</div>
								</div>

								<div class="row 25_centavo" style="display: none">
									<div class="col-sm-3 col-lg-3 col-3">
										<img class="money-moeda" src="/imgs/25_centavo.png"> 
									</div>
									<div class="col-sm-3 col-lg-3 col-3">
										<h4 id="qtd_25_centavos"></h4>
									</div>
								</div>

								<div class="row 10_centavo" style="display: none">
									<div class="col-sm-3 col-lg-3 col-3">
										<img class="money-moeda" src="/imgs/10_centavo.png"> 
									</div>
									<div class="col-sm-3 col-lg-3 col-3">
										<h4 id="qtd_10_centavos"></h4>
									</div>
								</div>


								<div class="row 5_centavo" style="display: none">
									<div class="col-sm-3 col-lg-3 col-3">
										<img class="money-moeda" src="/imgs/5_centavo.png"> 
									</div>
									<div class="col-sm-3 col-lg-3 col-3">
										<h4 id="qtd_5_centavos"></h4>
									</div>
								</div>
							</div>
						</div>


					</div>

				</div>
			</div>
		</div>

		<div id="modal4" class="modal">
			<div class="modal-content">
				<div class="row">
					<h4>Valor do troco: <strong id="valor_troco" class="orange-text">0,00</strong></h4>

					<h5>Sugestão:</h5>
					<div class="row 50_reais" style="display: none">
						<div class="col s3">
							<img class="money-cel" src="/imgs/50_reais.jpeg"> 
						</div>
						<div class="col s3">
							<h4 id="qtd_50_reais"></h4>
						</div>
					</div>
					<div class="row 20_reais" style="display: none">
						<div class="col s3">
							<img class="money-cel" src="/imgs/20_reais.jpeg"> 
						</div>
						<div class="col s3">
							<h4 id="qtd_20_reais"></h4>
						</div>
					</div>

					<div class="row 10_reais" style="display: none">
						<div class="col s3">
							<img class="money-cel" src="/imgs/10_reais.jpeg"> 
						</div>
						<div class="col s3">
							<h4 id="qtd_10_reais"></h4>
						</div>
					</div>

					<div class="row 5_reais" style="display: none">
						<div class="col s3">
							<img class="money-cel" src="/imgs/5_reais.jpeg"> 
						</div>
						<div class="col s3">
							<h4 id="qtd_5_reais"></h4>
						</div>
					</div>

					<div class="row 2_reais" style="display: none">
						<div class="col s3">
							<img class="money-cel" src="/imgs/2_reais.jpeg"> 
						</div>
						<div class="col s3">
							<h4 id="qtd_2_reais"></h4>
						</div>
					</div>

					<div class="row 1_real" style="display: none">
						<div class="col s3">
							<img class="money-moeda" src="/imgs/1_real.png"> 
						</div>
						<div class="col s3">
							<h4 id="qtd_1_real"></h4>
						</div>
					</div>

					<div class="row 50_centavo" style="display: none">
						<div class="col s3">
							<img class="money-moeda" src="/imgs/50_centavo.png"> 
						</div>
						<div class="col s3">
							<h4 id="qtd_50_centavos"></h4>
						</div>
					</div>

					<div class="row 25_centavo" style="display: none">
						<div class="col s3">
							<img class="money-moeda" src="/imgs/25_centavo.png"> 
						</div>
						<div class="col s3">
							<h4 id="qtd_25_centavos"></h4>
						</div>
					</div>

					<div class="row 10_centavo" style="display: none">
						<div class="col s3">
							<img class="money-moeda" src="/imgs/10_centavo.png"> 
						</div>
						<div class="col s3">
							<h4 id="qtd_10_centavos"></h4>
						</div>
					</div>


					<div class="row 5_centavo" style="display: none">
						<div class="col s3">
							<img class="money-moeda" src="/imgs/5_centavo.png"> 
						</div>
						<div class="col s3">
							<h4 id="qtd_5_centavos"></h4>
						</div>
					</div>

				</div>
			</div>
			<div class="modal-footer">
				<div class="modal-footer">
					<a href="#!" class="modal-action modal-close waves-effect waves-green btn-flat">Fechar</a>
				</div>

			</div>
		</div>

		<div class="modal fade" id="modal-cartao" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">INFORME OS DADOS DO CARTÃO</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							x
						</button>
					</div>
					<div class="modal-body">
						<div class="row">
							<div class="form-group validated col-sm-3 col-lg-3 col-6">
								<label class="col-form-label">Bandeira</label>
								<select class="custom-select" id="bandeira_cartao">
									<option value="">--</option>
									@foreach(App\Models\VendaCaixa::bandeiras() as $key => $b)
									<option value="{{$key}}">{{$b}}</option>
									@endforeach
								</select>
							</div>
							<div class="form-group validated col-sm-4 col-lg-4 col-6">
								<label class="col-form-label">Código autorização(opcional)</label>
								<input type="text" placeholder="Código autorização" id="cAut_cartao" class="form-control" value="">
							</div>

							<div class="form-group validated col-sm-4 col-lg-5 col-12">
								<label class="col-form-label">CNPJ(opcional)</label>
								<input type="text" placeholder="CNPJ" id="cnpj_cartao" data-mask="00.000.000/0000-00" name="cnpj_cartao" class="form-control" value="">
							</div>
						</div>

					</div>
					<div class="modal-footer">
						<button style="width: 100%" type="button" data-dismiss="modal" class="btn btn-success font-weight-bold">Salvar</button>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="modal-pag-outros" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">INFORME A DESCRIÇAO DO TIPO DE PAGAMENTO OUTROS</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							x
						</button>
					</div>
					<div class="modal-body">
						<div class="row">


							<div class="form-group validated col-12">
								<label class="col-form-label">Descrição</label>
								<input type="text" placeholder="Descrição" id="descricao_pag_outros" name="descricao_pag_outros" class="form-control" value="">
							</div>
						</div>

					</div>
					<div class="modal-footer">
						<button style="width: 100%" type="button" data-dismiss="modal" class="btn btn-success font-weight-bold">Salvar</button>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="modal-comanda" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog modal-sm" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">INFORME O CÓDIGO DA COMANDA</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							x
						</button>
					</div>
					<div class="modal-body">
						<div class="row">
							<div class="form-group validated col-sm-12 col-lg-12 col-12">
								<label class="col-form-label" id="">Código da comanda</label>
								<input type="text" placeholder="Comanda" id="cod-comanda" name="cod-comanda" class="form-control" value="">
							</div>
						</div>
					</div>

					<div class="modal-footer">
						<button style="width: 100%" type="button" onclick="apontarComanda()" class="btn btn-success font-weight-bold">APONTAR</button>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="modal-itens" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">ITENS DA COMANDA</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							x
						</button>
					</div>
					<div class="modal-body">

						<div class="row">
							<div class="col-12">
								<div id="kt_datatable" class="datatable pdv-table-wrap datatable-bordered datatable-head-custom datatable-default datatable-primary datatable-loaded">
									<table>
										<thead class="datatable-table" style="max-width: 100%; overflow: scroll">
											<tr class="datatable-row" style="left: 0px;">
												<th class="datatable-cell datatable-cell-sort" style="width: 300px;">Produto</th>
												<th class="datatable-cell datatable-cell-sort" style="width: 120px;">Qtd</th>
												<th class="datatable-cell datatable-cell-sort" style="width: 120px;">Valor Unit.</th>
												<th class="datatable-cell datatable-cell-sort" style="width: 120px;">Subtotal</th>
											</tr>
										</thead>

										<tbody id="table-itens" class="datatable-body">

										</tbody>

									</table>
								</div>

							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button style="width: 100%" type="button" onclick="apontarComanda2()" class="btn btn-success font-weight-bold">APONTAR</button>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="modal-mesa" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">MESAS ABERTAS</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							x
						</button>
					</div>
					<div class="modal-body">
						<div class="row prt">

							<div class="col-6">
								<input placeholder="pesquise a mesa..." type="" class="form-control" id="pesquisa-mesa" name="">
							</div>
						</div>

						<br>
						<div class="row">
							<div class="col-12" id="body-mesas">

							</div>

							<div class="col-12" id="comandas-mesa">

							</div>
						</div>
					</div>

				</div>
			</div>
		</div>

		<div class="modal fade" id="modal-obs" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">OBSERVAÇÃO</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							x
						</button>
					</div>
					<div class="modal-body">
						<div class="row">
							<div class="form-group validated col-sm-12 col-lg-12 col-12">
								<label class="col-form-label" id="">Observação</label>
								<input type="text" placeholder="Observação" id="obs" class="form-control" @if(isset($observacao)) value="{{$observacao}}" @endif>
							</div>
						</div>

					</div>
					<div class="modal-footer">
						<button style="width: 100%" type="button" onclick="apontarObs()" class="btn btn-success font-weight-bold">OK</button>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="modal-orcamento" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">Busca Orçamento</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							x
						</button>
					</div>
					<div class="modal-body">
						<div class="row">
							<div class="form-group validated col-sm-12 col-lg-12 col-12">
								<label class="col-form-label" id="">Orçamento</label>
								<br>
								<select style="width: 100%" class="form-control select2" id="kt_select2_4" name="orcamento_id">
									<option value="">Selecione um orçamento</option>
									@isset($orcamentos)
									@foreach($orcamentos as $o)
									<option value="{{$o->id}}">({{$o->id}}) OBS: {{$o->observacao}}, Valor: R$ {{$o->valor_total}}, Cliente: {{$o->cliente->razao_social}}</option>
									@endforeach
									@endisset
								</select>
							</div>
						</div>

					</div>
					<div class="modal-footer">
						<button style="width: 100%" type="button" onclick="apontarOrcamento()" class="btn btn-success font-weight-bold">Apontar</button>
					</div>
				</div>
			</div>
		</div>


		<script>
			var KTAppSettings = {
				"breakpoints": {
					"sm": 576,
					"md": 768,
					"lg": 992,
					"xl": 1200,
					"xxl": 1400
				},
				"colors": {
					"theme": {
						"base": {
							"white": "#ffffff",
							"primary": "#3699FF",
							"secondary": "#E5EAEE",
							"success": "#1BC5BD",
							"info": "#8950FC",
							"warning": "#FFA800",
							"danger": "#F64E60",
							"light": "#E4E6EF",
							"dark": "#181C32"
						},
						"light": {
							"white": "#ffffff",
							"primary": "#E1F0FF",
							"secondary": "#EBEDF3",
							"success": "#C9F7F5",
							"info": "#EEE5FF",
							"warning": "#FFF4DE",
							"danger": "#FFE2E5",
							"light": "#F3F6F9",
							"dark": "#D6D6E0"
						},
						"inverse": {
							"white": "#ffffff",
							"primary": "#ffffff",
							"secondary": "#3F4254",
							"success": "#ffffff",
							"info": "#ffffff",
							"warning": "#ffffff",
							"danger": "#ffffff",
							"light": "#464E5F",
							"dark": "#ffffff"
						}
					},
					"gray": {
						"gray-100": "#F3F6F9",
						"gray-200": "#EBEDF3",
						"gray-300": "#E4E6EF",
						"gray-400": "#D1D3E0",
						"gray-500": "#B5B5C3",
						"gray-600": "#7E8299",
						"gray-700": "#5E6278",
						"gray-800": "#3F4254",
						"gray-900": "#181C32"
					}
				},
				"font-family": "Poppins"
			};
		</script>

		<!-- end::Global Config -->
		<!--begin::Global Theme Bundle(used by all pages) -->
		<script src="/metronic/js/plugins.bundle.js" type="text/javascript"></script>
		<script src="/metronic/js/prismjs.bundle.js" type="text/javascript"></script>
		<script src="/metronic/js/scripts.bundle.js" type="text/javascript"></script>
		<script src="/metronic/js/wizard.js" type="text/javascript"></script>

		<script src="/metronic/js/fullcalendar.bundle.js" type="text/javascript"></script>
		<script src="//maps.google.com/maps/api/js?key=AIzaSyBTGnKT7dt597vo9QgeQ7BFhvSRP4eiMSM" type="text/javascript"></script>
		<script src="/metronic/js/gmaps.js" type="text/javascript"></script>
		<script type="text/javascript" src="/js/jquery.mask.min.js"></script>
		<script type="text/javascript" src="/js/mascaras.js"></script>
		<script src="/metronic/js/select2.js" type="text/javascript"></script>
		<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script> -->
		<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

		<?php $path = getenv('PATH_URL') . "/"; ?>
		<script type="text/javascript">
			let prot = window.location.protocol;
			let host = window.location.host;
			const path = prot + "//" + host + "/";
		</script>

		<script type="text/javascript" src="/js/mousetrap.js"></script>
		<script type="text/javascript" src="/js/frenteCaixa.js"></script>

		<script>

			jQuery(document).ready(function() {

				KTSelect2.init();

				// $('.select2-selection__rendered').html('Selecione')
				// let t = $('.select2-selection__rendered').attr('placeholder', 'esdsd')
				// $('#kt_select2_4').val('')
				// $('#kt_select2_2').val('')
				
				

				$('.select2-selection__arrow').addClass('select2-selection__arroww')
				$('.select2-selection__arrow').removeClass('select2-selection__arrow')
				var KTBootstrapDatepicker = function() {

					var arrows;
					if (KTUtil.isRTL()) {
						arrows = {
							leftArrow: '<i class="la la-angle-right"></i>',
							rightArrow: '<i class="la la-angle-left"></i>'
						}
					} else {
						arrows = {
							leftArrow: '<i class="la la-angle-left"></i>',
							rightArrow: '<i class="la la-angle-right"></i>'
						}
					}

					// Private functions
					var demos = function() {

						// minimum setup
						$('#kt_datepicker_1').datepicker({
							rtl: KTUtil.isRTL(),
							todayHighlight: true,
							orientation: "bottom left",
							templates: arrows
						});

						// minimum setup for modal demo
						$('#kt_datepicker_1_modal').datepicker({
							rtl: KTUtil.isRTL(),
							todayHighlight: true,
							orientation: "bottom left",
							templates: arrows
						});

						// input group layout
						$('#kt_datepicker_2').datepicker({
							rtl: KTUtil.isRTL(),
							todayHighlight: true,
							orientation: "bottom left",
							templates: arrows
						});

						// input group layout for modal demo
						$('#kt_datepicker_2_modal').datepicker({
							rtl: KTUtil.isRTL(),
							todayHighlight: true,

							orientation: "bottom left",
							templates: arrows
						});

						// enable clear button
						$('#kt_datepicker_3, #kt_datepicker_3_validate').datepicker({
							rtl: KTUtil.isRTL(),
							todayBtn: "linked",
							clearBtn: false,
							format: 'dd/mm/yyyy',
							todayHighlight: false,
							templates: arrows
						});

						// enable clear button for modal demo
						$('#kt_datepicker_3_modal').datepicker({
							rtl: KTUtil.isRTL(),
							todayBtn: "linked",
							clearBtn: false,
							format: 'dd/mm/yyyy',
							todayHighlight: false,
							templates: arrows
						});

						// orientation
						$('#kt_datepicker_4_1').datepicker({
							rtl: KTUtil.isRTL(),
							orientation: "top left",
							todayHighlight: true,
							templates: arrows
						});

						$('#kt_datepicker_4_2').datepicker({
							rtl: KTUtil.isRTL(),
							orientation: "top right",
							todayHighlight: true,
							templates: arrows
						});

						$('#kt_datepicker_4_3').datepicker({
							rtl: KTUtil.isRTL(),
							orientation: "bottom left",
							todayHighlight: true,
							templates: arrows
						});


					}


					return {

						init: function() {
							demos();
						}
					};
				}();

				KTBootstrapDatepicker.init({
					format: 'dd/mm/yyyy'
				});

			});

			setInterval(() => {
				let hora = formatar(new Date())
				$('#timer').html(hora)
			}, 1000)

			const formatar = (data) => {
				const hora = data.getHours() < 10 ? '0'+data.getHours() : data.getHours();
				const min = data.getMinutes() < 10 ? '0'+data.getMinutes() : data.getMinutes();
				const seg = data.getSeconds() < 10 ? '0'+data.getSeconds() : data.getSeconds();

				return `${hora}:${min}:${seg}`;
			};

			$('#kt_select2_4').change(() => {

				let id = $('#kt_select2_4').val()
				PRODUTOS.map((p) => {
					if(id == p.id){
						PRODUTO = p
						if(p.delivery && p.delivery.pizza.length > 0){
							setaTamanhosPizza(p.delivery)
						}else{
							$('#valor').val(p.valor_venda)
							$('#sabores-pizza').css('display', 'none')
							$('#tamanhos-pizza').css('display', 'none')
							$('#btn-add-sabor').css('display', 'none')

						}
					}
				})
			})



		</script>

	</body>


	</html>