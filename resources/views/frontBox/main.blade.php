
<style>
.pdv-btn-troco{
	background: linear-gradient(135deg, #1BC5BD 0%, #0BB7AF 100%) !important;
	color: #fff !important;
	border: none !important;
	animation: pdvTrocoPulse 1s ease-in-out infinite alternate;
	font-weight: 800 !important;
	letter-spacing: .3px;
}
@keyframes pdvTrocoPulse{
	from{ box-shadow: 0 0 0 0 rgba(27,197,189,.55); }
	to{ box-shadow: 0 0 0 10px rgba(27,197,189,0); }
}

.pdv-apont-modal .modal-content{border:none;border-radius:16px;overflow:hidden;box-shadow:0 20px 50px rgba(27,29,41,.2);}
.pdv-apont-modal .modal-header{border:none;padding:16px 18px;background:#F8F9FC;}
.pdv-apont-modal .modal-header .modal-title{font-weight:800;font-size:16px;color:#1B1D29;}
.pdv-apont-modal .modal-body{padding:16px 18px;}
.pdv-apont-busca{display:flex;gap:8px;align-items:stretch;margin-bottom:14px;}
.pdv-apont-busca input{
	flex:1;min-height:48px!important;font-size:18px!important;font-weight:700!important;
	border-radius:12px!important;border:2px solid #E4E8F0!important;padding:8px 14px!important;
}
.pdv-apont-busca input:focus{border-color:#3699FF!important;box-shadow:0 0 0 3px rgba(54,153,255,.15)!important;}
.pdv-apont-busca .btn-apontar{
	min-width:120px;border-radius:12px!important;font-weight:800!important;font-size:14px!important;
}
.pdv-apont-lista{
	max-height:340px;overflow-y:auto;border:1px solid #E4E8F0;border-radius:12px;background:#F8F9FC;
}
.pdv-apont-item{
	display:flex;align-items:center;justify-content:space-between;gap:10px;
	padding:12px 14px;border-bottom:1px solid #E4E8F0;cursor:pointer;background:#fff;
	transition:background .12s ease;
}
.pdv-apont-item:last-child{border-bottom:none;}
.pdv-apont-item:hover{background:#EEF6FF;}
.pdv-apont-item .left strong{display:block;font-size:14px;font-weight:800;color:#1B1D29;}
.pdv-apont-item .left small{display:block;font-size:12px;color:#7E8299;margin-top:2px;}
.pdv-apont-item .right{text-align:right;white-space:nowrap;}
.pdv-apont-item .right .val{font-size:14px;font-weight:800;color:#1BC5BD;}
.pdv-apont-item .right .badge-soft{
	display:inline-block;font-size:10px;font-weight:700;padding:3px 8px;border-radius:999px;
	background:#E1F0FF;color:#3699FF;margin-top:4px;
}
.pdv-apont-empty{padding:28px 16px;text-align:center;color:#7E8299;font-size:13px;}
.pdv-apont-hint{font-size:12px;color:#7E8299;margin:0 0 10px;}
.pdv-atalho-lbl{opacity:.85;font-weight:700;font-size:11px;}


/* Ajuda PDV + gestão delivery minimalista */
.pdv-help-modal .modal-dialog{max-width:640px;}
.pdv-help-modal .modal-header{background:linear-gradient(135deg,#3699FF,#1B4F9C);color:#fff;border:0;}
.pdv-help-modal .modal-title{font-weight:800;font-size:16px;}
.pdv-help-table{width:100%;border-collapse:collapse;}
.pdv-help-table th,.pdv-help-table td{padding:10px 12px;border-bottom:1px solid #EEF1F6;font-size:13px;text-align:left;}
.pdv-help-table th{background:#F8F9FC;font-weight:800;color:#7E8299;text-transform:uppercase;font-size:11px;}
.pdv-help-table .tecla{display:inline-block;min-width:42px;padding:4px 8px;border-radius:8px;background:#1B1D29;color:#fff;font-weight:800;font-size:12px;text-align:center;}
.pdv-help-table .desc{color:#3F4254;font-weight:600;}


.pdv-ws-tabs-deliv .pdv-ws-tab{
	border-radius:10px;font-weight:800;font-size:12px;min-height:34px;padding:6px 12px;
}
.pdv-ws-tabs-deliv .pdv-ws-tab.btn-primary,
.pdv-ws-tabs-deliv .pdv-ws-tab.active{
	background:#3699FF;border-color:#3699FF;color:#fff;
}

.pdv-deliv-workspace{
	position:absolute;inset:0;z-index:20;background:#fff;border-radius:12px;
	border:1px solid #E4E8F0;display:flex;flex-direction:column;overflow:hidden;
	box-shadow:0 8px 24px rgba(0,0,0,.08);
}
#div-categorias{position:relative;}
.pdv-deliv-ws-head{
	display:flex;justify-content:space-between;align-items:center;gap:8px;
	padding:10px 12px;background:linear-gradient(135deg,#FFA800,#F1A000);color:#fff;
}
.pdv-deliv-ws-head strong{font-size:14px;font-weight:800;}
.pdv-deliv-ws-head small{display:block;font-size:11px;opacity:.9;font-weight:600;}
.pdv-deliv-ws-close{
	border:0;background:rgba(255,255,255,.2);color:#fff;border-radius:8px;
	padding:6px 10px;font-weight:800;font-size:12px;cursor:pointer;
}
/* Temas por módulo: Delivery (laranja), Comandas (verde), Autoatendimento (roxo) */
#pdv-deliv-workspace.pdv-ws-theme-delivery .pdv-deliv-ws-head{
	background:linear-gradient(135deg,#FFA800,#F1A000)!important;
}
#pdv-deliv-workspace.pdv-ws-theme-comanda .pdv-deliv-ws-head{
	background:linear-gradient(135deg,#1BC5BD,#0BB7AF)!important;
}
#pdv-deliv-workspace.pdv-ws-theme-delivery .pdv-deliv-ws-search{
	background:#FFF8EE!important;border-bottom:1px solid #FFE2A8!important;
}
#pdv-deliv-workspace.pdv-ws-theme-comanda .pdv-deliv-ws-search{
	background:#E8FAF8!important;border-bottom:1px solid #B5EFEA!important;
}
#pdv-auto-workspace{
	z-index:45!important;
}
#pdv-auto-workspace .pdv-deliv-ws-head{
	background:linear-gradient(135deg,#8950FC,#6F42C1)!important;
}
#pdv-auto-workspace .pdv-deliv-ws-search{
	background:#F3EEFF!important;border-bottom:1px solid #D4C4F7!important;
}
#pdv-deliv-workspace{
	z-index:40!important;
}

.pdv-deliv-ws-search{
	display:flex;gap:6px;padding:8px 10px;background:#FFF8EE;border-bottom:1px solid #FFE2A8;align-items:center;
}
.pdv-deliv-ws-search input{flex:1;min-height:36px;border-radius:8px;border:1.5px solid #E4E8F0;font-weight:700;font-size:13px;}
.pdv-deliv-btn-busca,.pdv-deliv-btn-apontar{
	min-height:36px;border:0;border-radius:8px;padding:0 12px;font-weight:800;font-size:12px;cursor:pointer;color:#fff;white-space:nowrap;
}
.pdv-deliv-btn-busca{background:#3699FF;}
.pdv-deliv-btn-apontar{background:#0BB783;}
#btn-pdv-delivery.pdv-deliv-pulse{animation:pdvDelivPulse 0.6s ease 3;}
.pdv-deliv-detail-box .acts .fat{background:#FFA800;flex:2.4;min-height:48px;font-size:15px;}

.pdv-deliv-ws-body{display:flex;flex:1;min-height:0;overflow:hidden;}
.pdv-deliv-ws-list{
	width:42%;min-width:140px;overflow:auto;border-right:1px solid #EEF1F6;padding:8px;background:#F8F9FC;
}
.pdv-deliv-ws-detail{flex:1;overflow:auto;padding:12px;}
.pdv-deliv-item{
	border:1px solid #E4E8F0;border-radius:10px;padding:8px 10px;margin-bottom:8px;background:#fff;cursor:pointer;
	transition:.12s;
}
.pdv-deliv-item:hover,.pdv-deliv-item.active{border-color:#FFA800;box-shadow:0 0 0 2px rgba(255,168,0,.2);}
.pdv-deliv-item .top{display:flex;justify-content:space-between;font-weight:800;font-size:12px;color:#1a1a2e;}
.pdv-deliv-item .meta{font-size:11px;color:#7E8299;font-weight:600;margin-top:4px;}
.pdv-deliv-detail-empty{color:#A1A5B7;font-weight:600;font-size:13px;padding:24px 8px;text-align:center;}
.pdv-deliv-detail-box h5{font-size:15px;font-weight:800;margin:0 0 8px;color:#1a1a2e;}
.pdv-deliv-detail-box .line{font-size:12px;font-weight:600;color:#3F4254;margin:3px 0;}
.pdv-deliv-detail-box .itens{margin-top:10px;border-top:1px solid #EEF1F6;padding-top:8px;}
.pdv-deliv-detail-box .item-row{
	display:flex;justify-content:space-between;gap:8px;font-size:12px;font-weight:700;
	padding:6px 0;border-bottom:1px dashed #EEF1F6;
}
.pdv-deliv-detail-box .acts{display:flex;flex-wrap:wrap;gap:6px;margin-top:12px;}
.pdv-deliv-detail-box .acts button{
	flex:1;min-width:90px;min-height:36px;border:0;border-radius:10px;font-size:12px;font-weight:800;color:#fff;cursor:pointer;
}
.pdv-deliv-detail-box .acts .ap{background:#0BB783;}
.pdv-deliv-detail-box .acts .rp{background:#F64E60;flex:1;min-height:40px;font-size:12px;}
.pdv-deliv-detail-box .acts .fz{background:#3699FF;flex:2.4;min-height:48px;font-size:15px;}
#btn-pdv-pedidos-deliv.pdv-deliv-pulse{animation:pdvDelivPulse 0.6s ease 3;}
@keyframes pdvDelivPulse{0%,100%{transform:scale(1);}50%{transform:scale(1.06);}}


</style>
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
			/* estilo base; cards PDV sobrescrevem */
			height: auto;
			border-radius: 0;
			margin-top: 0;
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
	
/* painel logo (modo cardápio desligado) */
.pdv-logo-panel{
	height:100%;min-height:480px;display:flex;align-items:center;justify-content:center;
	background:#fff;border-radius:12px;padding:16px;
}
.pdv-logo-panel img{
	max-width:100%;max-height:460px;width:auto;height:auto;object-fit:contain;
}
.pdv-logo-panel .pdv-logo-empty{
	text-align:center;color:#7E8299;font-size:13px;padding:24px;
}

</style>

<style id="pdv-fix-enter-css">

.pdv-painel-pagamento{
	display:none;
	padding:4px 2px 8px;
}
.pdv-pay-header{
	display:flex;align-items:center;justify-content:space-between;gap:10px;
	margin-bottom:12px;padding-bottom:10px;border-bottom:1px solid #E4E8F0;
}
.pdv-pay-header strong{display:block;font-size:16px;font-weight:800;color:#1B1D29;}
.pdv-pay-header small{display:block;font-size:12px;color:#7E8299;}
body.pdv-modo-pagamento #pdv-painel-itens{display:none!important;}
body.pdv-modo-pagamento #pdv-painel-pagamento{display:block!important;}
body.pdv-modo-pagamento #codBarras{pointer-events:none;}


.pdv-lista-row{
	display:flex;align-items:center;gap:8px;margin-top:8px;
}
.pdv-lista-label{font-size:11px;font-weight:700;color:#7E8299;white-space:nowrap;margin:0;}
.pdv-lista-select{
	max-width:220px;min-height:34px!important;padding:4px 8px!important;font-size:12px!important;
	border-radius:8px!important;border:1.5px solid #E4E8F0!important;
}
/* mais altura na tabela de itens (liberou espaço da mini-bar) */
.pdv-table-wrap,
#kt_datatable.pdv-table-wrap{
	height:460px!important;
	min-height:460px!important;
	max-height:460px!important;
}
/* altura controlada no bloco de cards */
.pdv-paybar-actions{display:flex;flex-wrap:wrap;gap:8px;align-items:center;}
.pdv-paybar-actions .pdv-btn{padding:10px 14px;font-size:13px;}

.pdv-table-wrap,
#kt_datatable.pdv-table-wrap{
	height:420px!important;
	min-height:420px!important;
	max-height:420px!important;
	overflow-y:auto!important;
	overflow-x:hidden!important;
	border:1px solid #E4E8F0;
	border-radius:12px;
	background:#fff;
}
.pdv-codigo-total-row{
	display:flex;align-items:stretch;gap:10px;margin:10px 0 8px;
}
.pdv-codigo-wrap{position:relative;flex:1 1 auto;max-width:420px;}
.pdv-codigo-wrap .input-group-text{
	border-radius:10px 0 0 10px;border:1.5px solid #E4E8F0;background:#F8F9FC;padding:0 10px;
}
#codBarras.pdv-codigo-input, .pdv-codigo-input{
	height:40px!important;min-height:40px!important;
	border:1.5px solid #E4E8F0!important;border-radius:0 10px 10px 0!important;
	padding:6px 12px!important;font-size:16px!important;font-weight:700!important;
	background:#fff!important;
}
.pdv-codigo-input:focus{border-color:#3699FF!important;box-shadow:0 0 0 3px rgba(54,153,255,.15)!important;}
.pdv-total-box{
	min-width:160px;padding:6px 14px;border-radius:10px;
	background:linear-gradient(135deg,#E8FFF3,#F0FFF8);
	border:1.5px solid #B5F0D3;display:flex;flex-direction:column;justify-content:center;align-items:flex-end;
}
.pdv-total-box span{font-size:10px;font-weight:800;color:#7E8299;letter-spacing:.4px;}
.pdv-total-box strong{font-size:20px;font-weight:800;color:#0BB783;line-height:1.1;}
.pdv-mini-bar{
	display:flex;flex-wrap:wrap;align-items:center;gap:10px 14px;
	padding:8px 10px;background:#F8F9FC;border:1px solid #E4E8F0;border-radius:10px;
}
.pdv-mini-bar .item{display:inline-flex;align-items:center;gap:4px;font-size:12px;font-weight:700;color:#3F4254;}
.pdv-mini-bar .btn-edit{border:none;background:transparent;color:#3699FF;padding:2px 4px;cursor:pointer;}
.pdv-mini-bar select{min-height:34px!important;padding:4px 8px!important;font-size:12px!important;max-width:180px;}
.pdv-sugestoes{
	position:absolute;left:0;right:0;bottom:100%;z-index:50;margin-bottom:4px;
	background:#fff;border:1px solid #E4E8F0;border-radius:10px;
	box-shadow:0 8px 20px rgba(0,0,0,.12);max-height:220px;overflow-y:auto;
}
.pdv-sugestoes .sug-item{padding:10px 12px;cursor:pointer;border-bottom:1px solid #F1F3F8;font-size:13px;font-weight:600;}
.pdv-sugestoes .sug-item:hover{background:#F1F8FF;color:#3699FF;}

.pdv-sugestoes .sug-item.ativo{
	background:#E8F4FF!important;color:#1B1D29!important;
	border-left:3px solid #3699FF;
}
.pdv-sugestoes .sug-item.ativo small{color:#5E6278!important;}

.pdv-sugestoes .sug-item small{display:block;font-weight:500;color:#7E8299;font-size:11px;}
tr.pdv-item-novo{animation:pdvFlash .45s ease;}
@keyframes pdvFlash{0%{background:#E8FFF3;}100%{background:transparent;}}

/* coluna direita alinhada com a esquerda */
.pdv-main-row{align-items:stretch!important;}
#div-categorias > .card{
	height:100%;
	display:flex;
	flex-direction:column;
	margin-bottom:8px;
}
.pdv-cat-header{
	padding:8px 10px!important;
	min-height:auto!important;
	border-bottom:1px solid #E4E8F0;
	overflow:visible!important;
}
.pdv-cats-wrap{
	display:flex;flex-wrap:wrap;gap:5px 6px;
	max-height:58px; /* ~2 linhas de categorias */
	overflow-y:auto;
	overflow-x:hidden;
	align-content:flex-start;
	padding:2px 0;
}
.pdv-cat{
	display:inline-flex;align-items:center;justify-content:center;
	padding:5px 10px;border-radius:999px;font-size:11px;font-weight:700;
	border:1.5px solid #E4E8F0;background:#fff;color:#7E8299;
	text-decoration:none!important;white-space:nowrap;
	line-height:1.2;max-width:100%;
}
.pdv-cat.ativo, .pdv-cat:hover{
	background:#3699FF!important;color:#fff!important;border-color:#3699FF!important;
}
.pdv-produtos-body{
	/* altura para ~4 linhas de cards (16 itens em 4 colunas) sem cortar */
	height:480px!important;
	max-height:480px!important;
	min-height:480px!important;
	overflow-y:auto!important;
	overflow-x:hidden!important;
	padding:8px 6px!important;
	flex:1 1 auto;
}
/* grid: 4 colunas — 16 itens = 4 linhas */
.pdv-produtos-body > .row{
	margin-left:-4px!important;
	margin-right:-4px!important;
	display:flex;
	flex-wrap:wrap;
	align-content:flex-start;
}
.pdv-prod-col{
	padding:4px!important;
	margin-bottom:0!important;
	flex:0 0 25%;
	max-width:25%;
}
@media (max-width: 1200px){
	.pdv-prod-col{flex:0 0 33.333%;max-width:33.333%;}
}
.pdv-prod-card{
	border:1px solid #E4E8F0;border-radius:10px;overflow:hidden;cursor:pointer;
	background:#E8ECF3;height:112px;
	position:relative;
	display:block;
	transition:transform .12s ease, box-shadow .12s ease;
}
.pdv-prod-card:hover{transform:translateY(-2px);box-shadow:0 6px 14px rgba(0,0,0,.1);}
/* foto ocupa o card inteiro */
.pdv-prod-card .img-prod,
.pdv-produtos-body .img-prod,
.pdv-prod-card img.img-prod{
	position:absolute!important;
	inset:0!important;
	width:100%!important;
	height:100%!important;
	object-fit:cover!important;
	object-position:center!important;
	background:#E8ECF3!important;
	display:block!important;
	margin:0!important;
	border-radius:0!important;
	z-index:1;
}
/* nome bem embaixo, sobre a foto */
.pdv-prod-card .meta{
	position:absolute;
	left:0;right:0;bottom:0;
	z-index:2;
	padding:18px 6px 6px;
	text-align:center;
	display:flex;flex-direction:column;justify-content:flex-end;align-items:center;
	/* degradê sutil para leitura */
	background:linear-gradient(to top, rgba(0,0,0,.55) 0%, rgba(0,0,0,.25) 55%, transparent 100%);
	pointer-events:none;
}
.pdv-prod-card .meta h6{
	font-size:11px;font-weight:800;margin:0;color:#fff;
	line-height:1.2;
	max-height:2.5em;
	overflow:hidden;
	text-overflow:ellipsis;
	display:-webkit-box;
	-webkit-line-clamp:2;
	-webkit-box-orient:vertical;
	width:100%;
	text-align:center;
	word-break:break-word;
	/* contorno para o nome não sumir na foto */
	text-shadow:
		0 0 2px rgba(0,0,0,.95),
		0 1px 2px rgba(0,0,0,.9),
		1px 0 2px rgba(0,0,0,.9),
		-1px 0 2px rgba(0,0,0,.9),
		0 -1px 2px rgba(0,0,0,.9),
		1px 1px 2px rgba(0,0,0,.85),
		-1px 1px 2px rgba(0,0,0,.85);
}
/* preço oculto no card */
.pdv-prod-card .meta .preco{
	display:none!important;
}
.pdv-card{height:100%;}


/* barra inferior moderna */
.pdv-paybar{
	position:relative;z-index:20;
	background:rgba(255,255,255,.98);
	border:1px solid #E4E8F0;border-radius:14px;
	box-shadow:0 -4px 18px rgba(27,29,41,.08);
	padding:12px 14px;margin-top:10px;margin-bottom:8px;
}
.pdv-actions-wrap{display:flex;flex-wrap:wrap;align-items:center;gap:6px;}
.pdv-btn{
	display:inline-flex!important;align-items:center;justify-content:center;gap:6px;
	border:none!important;border-radius:10px!important;font-weight:800!important;
	padding:8px 12px!important;min-height:40px;font-size:12px;letter-spacing:.2px;
	box-shadow:0 4px 12px rgba(0,0,0,.08);text-decoration:none!important;color:#fff!important;
	transition:transform .12s ease, filter .12s ease;white-space:nowrap;cursor:pointer;
}
.pdv-btn:hover{transform:translateY(-1px);filter:brightness(1.05);color:#fff!important;}
.pdv-btn-success{background:linear-gradient(135deg,#0BB783,#089A6E)!important;}
.pdv-btn-primary{background:linear-gradient(135deg,#3699FF,#2A7DE1)!important;}
.pdv-btn-danger{background:linear-gradient(135deg,#F64E60,#E03A4C)!important;}
.pdv-btn-info{background:linear-gradient(135deg,#8950FC,#6F42C1)!important;}
.pdv-btn-warning{background:linear-gradient(135deg,#FFA800,#F1A000)!important;}
.pdv-btn-teal{background:linear-gradient(135deg,#1BC5BD,#0BB7AF)!important;}
.pdv-btn-light{background:#EEF0F8!important;color:#3F4254!important;box-shadow:none!important;}
.pdv-btn-finalizar{
	background:#3699FF!important;background-image:none!important;color:#fff!important;
	font-size:15px!important;min-height:52px!important;border-radius:12px!important;
	box-shadow:0 4px 12px rgba(54,153,255,.28)!important;width:100%;
	letter-spacing:.3px;text-transform:uppercase;
}
.pdv-btn-finalizar:not(:disabled){animation:none;}
.pdv-btn-finalizar:disabled{opacity:.55;box-shadow:none!important;animation:none;cursor:not-allowed;}
@keyframes pdvPulse{
	0%,100%{box-shadow:0 8px 22px rgba(11,183,131,.35);}
	50%{box-shadow:0 8px 28px rgba(11,183,131,.55);}
}
/* cards gerais */
.pdv-card{border:1px solid #E4E8F0!important;border-radius:14px!important;box-shadow:0 8px 24px rgba(27,29,41,.06)!important;}
body#kt_body{background:#F4F6FB!important;}
.pdv-shell-pad{padding:8px 12px;}

/* esconde select2 residual de produto */
.pdv-itens-body > .select2-container,
span.select2-container[data-select2-id] + #kt_datatable{ }
#kt_select2_1, #kt_select2_1 + .select2-container{display:none!important;}
.select2-container .select2-selection__placeholder{ }
</style>

<link rel="stylesheet" href="/css/pdv-finalizar-azul.css?v=1">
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
	<input type="hidden" id="ATALHOS" value='{!! json_encode($atalhos ?? (object)[]) !!}'>
	<input type="hidden" id="FORMAS_PAGAMENTO" value='{!! json_encode(isset($formasPagamento) ? $formasPagamento->map(function($f){ return ["id"=>$f->id,"nome"=>$f->nome,"codigo"=>$f->codigo,"tecla"=>$f->tecla]; })->values() : []) !!}'>

	<input type="hidden" id="QZ_ATIVO" value="1">
	<input type="hidden" id="IMPRIMIR_DELIVERY_FATURAR" value="{{ isset($atalhos) && isset($atalhos->imprimir_delivery_faturar) ? (int)$atalhos->imprimir_delivery_faturar : 1 }}">
	<input type="hidden" id="IMPRESSORA_NOME" value="{{ isset($atalhos) ? ($atalhos->impressora_nome ?? '') : '' }}">
	<input type="hidden" id="IMPRESSORA_MODELO" value="{{ isset($atalhos) ? ($atalhos->impressora_modelo ?? 80) : 80 }}">
	<input type="hidden" id="MODO_CARDAPIO" value="{{ isset($atalhos) && isset($atalhos->modo_cardapio) ? (int)$atalhos->modo_cardapio : 1 }}">
	<input type="hidden" id="LOGO_PDV" value="{{ isset($atalhos) && !empty($atalhos->logo_pdv) ? $atalhos->logo_pdv : '' }}">
	
<input type="hidden" id="MODO_CONTROLE_PEDIDO" value="{{ optional(\App\Models\DeliveryConfig::first())->modo_controle_pedido ?? 'tela' }}">
<script>
window.MODO_CONTROLE_PEDIDO = document.getElementById('MODO_CONTROLE_PEDIDO') ? document.getElementById('MODO_CONTROLE_PEDIDO').value : 'tela';
window.IMPRESSORA_NOME = window.IMPRESSORA_NOME || @json(optional($atalhos)->impressora_nome ?? '');
window.IMPRESSORA_MODELO = window.IMPRESSORA_MODELO || @json((int)(optional($atalhos)->impressora_modelo ?? 80));
window.DELIVERY_IMPRESSORA = window.DELIVERY_IMPRESSORA || window.IMPRESSORA_NOME;
window.DELIVERY_PAPEL_MM = window.DELIVERY_PAPEL_MM || window.IMPRESSORA_MODELO;
</script>

<input type="hidden" id="GESTAO_DELIVERY_PDV" value="{{ !empty($gestaoDeliveryPdv) ? 1 : 0 }}">
	<input type="hidden" id="IMPRESSORA_MARCA" value="{{ isset($atalhos) ? ($atalhos->impressora_marca ?? 'generica') : 'generica' }}">


	<input type="hidden" id="ID_COD_BARRAS_BALANCA" value="{{ getenv('ID_COD_BARRAS_BALANCA') }}">
	<input type="hidden" id="IMPRIMIR_CUPOM_AUTOMATICO" value="{{ getenv('IMPRIMIR_CUPOM_AUTOMATICO') }}">

	<div class="card card-custom gutter-b example example-compact">
		<div class="col-lg-12">
			<div class="container">
				
			<span id="timer" style="display:none;">00:00:00</span>
			<div class="row pdv-main-row">

				<div class="col-sm-12 col-lg-7 col-md-12 col-12">
					<div class="card card-custom gutter-b example example-compact pdv-card" style="margin-bottom:8px;height:100%;">
						<div class="card-body pdv-itens-body" style="padding:12px;">
							<input type="hidden" id="valor_item" value="0.00">
							<input type="hidden" id="quantidade" value="1">
							<button type="button" id="adicionar-item" style="display:none;"></button>

							<div id="pdv-painel-itens">
							<div id="kt_datatable" class="datatable pdv-table-wrap datatable-bordered datatable-head-custom datatable-default datatable-primary datatable-loaded">
								<table class="datatable-table" style="max-width:100%;">
									<thead class="datatable-head">
										<tr class="datatable-row">
											<th class="datatable-cell"><span style="width:220px;">PRODUTO</span></th>
											<th class="datatable-cell"><span style="width:100px;">QTD</span></th>
											<th class="datatable-cell"><span style="width:100px;">VALOR</span></th>
											<th class="datatable-cell"><span style="width:110px;">SUBTOTAL</span></th>
										</tr>
									</thead>
									<tbody class="datatable-body" id="body"></tbody>
								</table>
							</div>

							<div class="pdv-codigo-total-row">
								<div class="pdv-codigo-wrap">
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text" id="focus-codigo"><i class="la la-barcode"></i></span>
										</div>
										<input type="text" id="codBarras" class="form-control pdv-codigo-input" autocomplete="off" autofocus placeholder="">
									</div>
									<div id="pdv-sugestoes" class="pdv-sugestoes" style="display:none;"></div>
								</div>
								<div class="pdv-total-box">
									<span>TOTAL</span>
									<strong id="total-venda">R$ 0,00</strong>
								</div>
							</div>

							<div class="pdv-lista-row">
								<span style="display:none;">
									<strong id="valor_desconto">0,00</strong>
									<strong id="valor_acrescimo">0,00</strong>
								</span>
								<label class="pdv-lista-label">Lista de preços</label>
								@if(isset($listaPreco))
								<select class="custom-select form-control pdv-lista-select" id="lista_id" name="lista_id">
									<option value="0">Padrão</option>
									@foreach($listaPreco as $l)
									<option value="{{$l->id}}">{{$l->nome}} - {{$l->percentual_alteracao}}%</option>
									@endforeach
								</select>
								@else
								<select class="custom-select form-control pdv-lista-select" id="lista_id" name="lista_id">
									<option value="0">Padrão</option>
								</select>
								@endif
							</div>
							</div>

							<!-- PAINEL PAGAMENTO INLINE -->
							<div id="pdv-painel-pagamento" class="pdv-painel-pagamento" style="display:none;">
								<div class="pdv-pay-header">
									<div>
										<strong>Pagamento da venda</strong>
										<small>Digite o valor + tecla da forma | número + (−) desconto | número + (+) acréscimo</small>
									</div>
									<button type="button" class="btn btn-sm btn-light-danger" onclick="pdvFecharPagamento()">
										<i class="la la-arrow-left"></i> Voltar aos itens
									</button>
								</div>

								<div class="pdv-pay-resumo">
									<div class="item">
										<span>Subtotal</span>
										<strong id="pdv-pay-subtotal">R$ 0,00</strong>
									</div>
									<div class="item">
										<span>Desconto</span>
										<strong id="pdv-pay-desconto" class="text-danger">- R$ 0,00</strong>
									</div>
									<div class="item">
										<span>Acréscimo</span>
										<strong id="pdv-pay-acrescimo">R$ 0,00</strong>
									</div>
									<div class="item total">
										<span>Total</span>
										<strong id="pdv-pay-total">R$ 0,00</strong>
									</div>
									<div class="item restante">
										<span>Restante</span>
										<strong id="pdv-pay-restante">R$ 0,00</strong>
									</div>
								</div>

								<div class="pdv-pay-actions-top">
									<button type="button" class="btn btn-sm btn-light-primary" onclick="pdvPayDesconto()"><i class="la la-percent"></i> Desconto</button>
									<button type="button" class="btn btn-sm btn-light-warning" onclick="pdvPayAcrescimo()"><i class="la la-plus"></i> Acréscimo</button>
									<button type="button" class="btn btn-sm btn-light-danger" onclick="pdvResetPagamentos()"><i class="la la-undo"></i> Limpar pagamentos</button>
								</div>

								<div class="pdv-pay-input-row">
									<div class="form-group mb-0" style="flex:1;">
										<label class="font-weight-bold mb-1">Valor a pagar agora</label>
										<input type="text" id="pdv-pay-valor" class="form-control form-control-lg" inputmode="decimal" autocomplete="off" placeholder="0,00" style="font-size:22px;font-weight:800;height:52px;">
									</div>
									<div class="form-group mb-0" style="min-width:140px;">
										<label class="font-weight-bold mb-1">&nbsp;</label>
										<button type="button" class="btn btn-secondary btn-block" style="height:52px;" onclick="pdvPayUsarRestante()">Usar restante</button>
									</div>
								</div>

								<label class="font-weight-bold mt-3 mb-2 d-block">Forma de pagamento</label>
								<div class="pdv-pay-methods" id="pdv-pay-methods">
									@if(isset($formasPagamento) && count($formasPagamento) > 0)
										@foreach($formasPagamento as $fp)
										<button type="button" class="pdv-pay-method" data-tipo="{{ $fp->codigo }}" data-nome="{{ $fp->nome }}" data-tecla="{{ $fp->tecla }}" onclick="pdvAddPagamento('{{ $fp->codigo }}','{{ $fp->nome }}')">
											<span class="code">@if($fp->tecla){{ strtoupper($fp->tecla) }}@else{{ $fp->codigo }}@endif</span>
											<span class="name">{{ $fp->nome }}</span>
										</button>
										@endforeach
									@else
										@foreach(App\Models\VendaCaixa::tiposPagamento() as $key => $t)
											@if($key != '90')
											<button type="button" class="pdv-pay-method" data-tipo="{{$key}}" data-nome="{{$t}}" onclick="pdvAddPagamento('{{$key}}','{{$t}}')">
												<span class="code">{{$key}}</span>
												<span class="name">{{$t}}</span>
											</button>
											@endif
										@endforeach
									@endif
								</div>

								<label class="font-weight-bold mt-3 mb-2 d-block">Pagamentos aplicados</label>
								<div id="pdv-pay-lista" class="pdv-pay-lista">
									<div class="empty">Nenhum pagamento aplicado</div>
								</div>

								<div id="pdv-pay-finalizar-wrap" style="display:none;margin-top:12px;">
									<div class="alert alert-success py-2 px-3 mb-0" style="font-weight:700;">
										<i class="la la-check-circle"></i> Valor coberto — finalizando e imprimindo cupom...
									</div>
									<button type="button" id="btn_nao_fiscal" style="display:none;"></button>
								</div>
								<div id="pdv-pay-pendente" class="alert alert-warning py-2 px-3 mt-2 mb-0" style="font-weight:600;">
									Informe o valor e a forma de pagamento. Ao completar o total, a venda finaliza e imprime automaticamente.
								</div>
							</div>

						</div>
					</div>
				</div>

				<div class="col-sm-5 col-lg-5 col-md-12 col-12" id="div-categorias">

					{{-- Workspace controle Delivery (usa area do logo/cardapio) --}}
					<div id="pdv-deliv-workspace" class="pdv-deliv-workspace" style="display:none;">
						<div class="pdv-deliv-ws-head">
							<div style="flex:1;min-width:0;">
								<strong id="pdv-deliv-ws-title"><i class="la la-motorcycle"></i> Controle de pedidos</strong>
								{{-- 3 listas delivery: Novos / Aprovados / Finalizados --}}
								<div class="pdv-ws-tabs pdv-ws-tabs-deliv" id="pdv-ws-tabs-deliv" style="display:flex;gap:8px;margin-top:10px;flex-wrap:wrap;">
									<button type="button" class="btn btn-sm btn-primary pdv-ws-tab active" data-tab="novos" data-modo="delivery">Pedidos Novos</button>
									<button type="button" class="btn btn-sm btn-light-primary pdv-ws-tab" data-tab="aprovados" data-modo="delivery">Pedidos Aprovados</button>
									<button type="button" class="btn btn-sm btn-light-primary pdv-ws-tab" data-tab="finalizados" data-modo="delivery">Pedidos Finalizados</button>
								</div>
								@php
									$__pdvPedido = $__pdvPedido ?? (getenv('PEDIDO') == 1 || getenv('PEDIDO') === '1' || getenv('PEDIDO_LOCAL') == 1 || getenv('PEDIDO_LOCAL') === '1');
									$__pdvQr = $__pdvQr ?? (getenv('PEDIDO_QRCODE') == 1 || getenv('PEDIDO_QRCODE') === '1');
									$__pdvAuto = $__pdvAuto ?? (getenv('AUTOATENDIMENTO') == 1 || getenv('AUTOATENDIMENTO') === '1');
								@endphp
								<div class="pdv-ws-tabs pdv-ws-tabs-local" id="pdv-ws-tabs-local" style="display:none;gap:6px;margin-top:10px;flex-wrap:nowrap;">
									@if($__pdvPedido)
									<button type="button" class="btn btn-sm btn-light-primary pdv-ws-tab" data-tab="comanda" data-modo="local">Comandas</button>
									@endif
									@if($__pdvQr)
									<button type="button" class="btn btn-sm btn-light-primary pdv-ws-tab" data-tab="qrcode" data-modo="local">QRCode</button>
									@endif
									@if($__pdvAuto)
									<button type="button" class="btn btn-sm btn-light-primary pdv-ws-tab" data-tab="auto" data-modo="local">AutoAtendimento</button>
									@endif
								</div>
							</div>
							<button type="button" id="pdv-deliv-ws-close" class="pdv-deliv-ws-close" title="Voltar ao cardápio/logo">&times; Fechar</button>
						</div>
						<div class="pdv-deliv-ws-search">
							<input type="text" id="pdv-deliv-busca" class="form-control" placeholder="Nº delivery / comanda / mesa..." autocomplete="off">
							<button type="button" id="pdv-deliv-btn-buscar" class="pdv-deliv-btn-busca">Buscar</button>
							<button type="button" id="pdv-deliv-btn-apontar-cod" class="pdv-deliv-btn-apontar">Apontar nº</button>
						</div>
						<div class="pdv-deliv-ws-body">
							<div class="pdv-deliv-ws-list" id="pdv-deliv-list">
								<div class="text-muted" style="padding:12px;font-size:12px;font-weight:600;">Carregando...</div>
							</div>
							<div class="pdv-deliv-ws-detail" id="pdv-deliv-detail">
								<div class="pdv-deliv-detail-empty">Selecione um pedido ou busque pelo número.</div>
							</div>
						</div>
					</div>

					{{-- Workspace SEPARADO Autoatendimento — não altera Delivery/Comandas --}}
					<div id="pdv-auto-workspace" class="pdv-deliv-workspace" style="display:none;">
						<div class="pdv-deliv-ws-head">
							<div>
								<strong><i class="la la-qrcode"></i> QRCode</strong>
								<small>Pedidos feitos por QR Code da mesa</small>
							</div>
							<button type="button" id="pdv-auto-ws-close" class="pdv-deliv-ws-close" title="Fechar">&times; Fechar</button>
						</div>
						<div class="pdv-deliv-ws-search">
							<input type="text" id="pdv-auto-busca" class="form-control" placeholder="Nº mesa ou pedido..." autocomplete="off">
							<button type="button" id="pdv-auto-btn-buscar" class="pdv-deliv-btn-busca">Buscar</button>
						</div>
						<div class="pdv-deliv-ws-body">
							<div class="pdv-deliv-ws-list" id="pdv-auto-list">
								<div class="text-muted" style="padding:12px;font-size:12px;font-weight:600;">Carregando...</div>
							</div>
							<div class="pdv-deliv-ws-detail" id="pdv-auto-detail">
								<div class="pdv-deliv-detail-empty">Selecione um pedido da lista.</div>
							</div>
						</div>
					</div>

					@php
						$modoCardapio = isset($atalhos) ? (int)($atalhos->modo_cardapio ?? 1) : 1;
						$logoPdv = isset($atalhos) && !empty($atalhos->logo_pdv) ? $atalhos->logo_pdv : '';
						$primeiraCat = (isset($categorias) && count($categorias)) ? $categorias[0] : null;
					@endphp
					@if($modoCardapio)
					<div class="card card-custom gutter-b pdv-card">
						<div class="card-header pdv-cat-header">
							<div class="pdv-cats-wrap">
								@foreach($categorias as $i => $c)
								<a href="#!" id="cat_{{$c->id}}" onclick="categoria('{{$c->id}}')" class="pdv-cat {{ $i === 0 ? 'ativo' : '' }}">{{$c->nome}}</a>
								@endforeach
							</div>
						</div>
						<div class="card-body pdv-produtos-body">
							<div class="row" id="prods">
								@php
									$prodsIni = isset($atalhos) && $primeiraCat
										? $atalhosProdutos = collect($produtos ?? [])->filter(function($p) use ($primeiraCat){ return (int)$p->categoria_id === (int)$primeiraCat->id; })
										: collect($produtos ?? []);
								@endphp
								@foreach(($produtos ?? []) as $p)
									@if($primeiraCat && (int)$p->categoria_id !== (int)$primeiraCat->id)
										@continue
									@endif
								<div class="col-6 col-md-4 col-xl-3 pdv-prod-col" id="atalho_add" onclick="adicionarProdutoRapido('{{$p}}')">
									<div class="pdv-prod-card">
										@php
											$srcCard = !empty($p->imagem_cardapio) ? $p->imagem_cardapio : (!empty($p->imagem) ? '/imgs_produtos/'.$p->imagem : '/imgs/no_image.png');
										@endphp
										<img class="img-prod" src="{{ $srcCard }}" alt="">
										<div class="meta">
											<h6>{{$p->nome}}</h6>
										</div>
									</div>
								</div>
								@endforeach
							</div>
						</div>
					</div>
					@else
					<div class="card card-custom gutter-b pdv-card">
						<div class="card-body pdv-logo-panel">
							@if($logoPdv)
							<img src="{{ $logoPdv }}" alt="Logo">
							@else
							<div class="pdv-logo-empty">
								<strong>Modo cardápio desativado</strong><br>
								Configure o logotipo em <em>Configuração do PDV</em>.
							</div>
							@endif
						</div>
					</div>
					@endif
				</div>


			</div>

			<div class="row">
				<div class="col-12">
					<div class="pdv-paybar">
						<div class="row align-items-center no-gutters" style="margin:0 -4px;">
							<div class="col-12 col-lg-7 px-1 mb-1 mb-lg-0">
								<div class="pdv-actions-wrap">
									<button id="click-client" type="button" class="pdv-btn pdv-btn-danger">
										<i class="la la-user"></i> Cliente
									</button>
									<button type="button" onclick="setaObservacao()" class="pdv-btn pdv-btn-primary">
										<i class="la la-edit"></i> Obs.
									</button>
									@php
										$__pdvPedido = (getenv('PEDIDO') == 1 || getenv('PEDIDO') === '1' || getenv('PEDIDO_LOCAL') == 1 || getenv('PEDIDO_LOCAL') === '1');
										$__pdvQr = (getenv('PEDIDO_QRCODE') == 1 || getenv('PEDIDO_QRCODE') === '1');
										$__pdvAuto = (getenv('AUTOATENDIMENTO') == 1 || getenv('AUTOATENDIMENTO') === '1');
										$__pdvDeliv = (getenv('DELIVERY') == 1 || getenv('DELIVERY') === '1');
										$__pdvLocal = $__pdvPedido || $__pdvQr || $__pdvAuto;
									@endphp
									@if($__pdvLocal)
									<button type="button" id="btn-pdv-comanda-mesa" class="pdv-btn pdv-btn-teal" title="Controle de Comandas / QR / Autoatendimento" >
										<i class="la la-clipboard-list"></i> Comandas
										<span class="pdv-atalho-lbl" id="lbl-atalho-comanda"></span>
									</button>
									@endif
									@if($__pdvDeliv)
									<button type="button" id="btn-pdv-delivery" class="pdv-btn pdv-btn-warning" title="Pedidos Novos / Aprovados / Finalizados" >
										<i class="la la-motorcycle"></i> Delivery
										<span class="pdv-atalho-lbl" id="lbl-atalho-delivery"></span>
										<span class="badge-n" id="pdv-deliv-count" style="display:none;background:#fff;color:#F1A000;border-radius:8px;padding:1px 6px;font-weight:900;margin-left:4px;">0</span>
									</button>
									@endif
									<input type="hidden" id="PDV_MODULO_PEDIDO" value="{{ $__pdvPedido ? 1 : 0 }}">
									<input type="hidden" id="PDV_MODULO_QRCODE" value="{{ $__pdvQr ? 1 : 0 }}">
									<input type="hidden" id="PDV_MODULO_AUTO" value="{{ $__pdvAuto ? 1 : 0 }}">
									<input type="hidden" id="PDV_MODULO_DELIVERY" value="{{ $__pdvDeliv ? 1 : 0 }}">
									@isset($orcamentos)
									<button type="button" data-toggle="modal" data-target="#modal-orcamento" class="pdv-btn pdv-btn-warning">
										<i class="las la-clipboard-list"></i> Orçam.
									</button>
									@endisset
									<div class="dropdown dropdown-inline">
										<a href="#" class="pdv-btn pdv-btn-light" data-toggle="dropdown" style="color:#3F4254!important;">
											Menu Administrativo <i class="la la-angle-down"></i>
										</a>
										<div class="dropdown-menu dropdown-menu-md dropdown-menu-right p-0 m-0">
											<ul class="navi navi-hover">
												<li class="navi-item"><a href="/frenteCaixa/list" class="navi-link"><span class="navi-text">Lista de vendas</span></a></li>
												<li class="navi-item"><a href="/frenteCaixa/devolucao" class="navi-link"><span class="navi-text">Devolução</span></a></li>
												<li class="navi-item"><a data-toggle="modal" href="#!" data-target="#modal2" class="navi-link"><span class="navi-text">Sangria</span></a></li>
												<li class="navi-item"><a data-toggle="modal" href="#!" data-target="#modal-supri" class="navi-link"><span class="navi-text">Suprimento</span></a></li>
												<li class="navi-item"><a data-toggle="modal" href="#!" data-target="#modal3" onclick="fluxoDiario()" class="navi-link"><span class="navi-text">Fluxo Diário</span></a></li>
												<li class="navi-item"><a href="/frenteCaixa/fechar" class="navi-link"><span class="navi-text">Fechar Caixa</span></a></li>
												<li class="navi-item"><a href="/frenteCaixa/config" class="navi-link"><span class="navi-text">Configuração</span></a></li>
											</ul>
										</div>
									</div>
									<button type="button" id="btn-pdv-ajuda" class="pdv-btn pdv-btn-info" title="Ajuda do PDV (F1)">
										<i class="la la-question-circle"></i> Ajuda <span class="pdv-atalho-lbl">(F1)</span>
									</button>
									<a href="/frenteCaixa/list" class="pdv-btn pdv-btn-danger">
										<i class="la la-arrow-left"></i> Voltar ao Painel
									</a>
								</div>
							</div>
							<div class="col-12 col-lg-5 px-1">
								<button id="finalizar-venda" type="button" class="pdv-btn pdv-btn-finalizar" style="background:#3699FF!important;background-image:none!important;color:#fff!important;box-shadow:0 4px 12px rgba(54,153,255,.28)!important;" disabled>
									<i class="la la-check-circle"></i>
									FINALIZAR VENDA
									<strong id="total-venda-btn" style="margin-left:8px;">R$ 0,00</strong>
								</button>
								<input type="hidden" id="valor_recebido" name="valor_recebido" value="">
								<select id="tipo-pagamento" name="tipo-pagamento" style="display:none;">
									<option value="--">Selecione</option>
									@foreach($tiposPagamento as $key => $tp)
									<option @if($config->tipo_pagamento_padrao == $key) selected @endif value="{{$key}}">{{$key}} - {{$tp}}</option>
									@endforeach
								</select>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>


		<!-- Modals -->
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

		
		<!-- campos legados de pagamento (invisíveis) — preenchidos pelo pagamento inline -->
		<input type="hidden" id="tipo_pagamento_1" value="">
		<input type="hidden" id="tipo_pagamento_2" value="">
		<input type="hidden" id="tipo_pagamento_3" value="">
		<input type="hidden" id="valor_pagamento_1" value="">
		<input type="hidden" id="valor_pagamento_2" value="">
		<input type="hidden" id="valor_pagamento_3" value="">
		<input type="hidden" id="v-multi" value="">

		</div>

				<!-- modal-venda removido: pagamento inline no PDV -->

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

		
		<div class="modal fade pdv-apont-modal" id="modal-comanda" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document" style="max-width:520px;">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title"><i class="la la-clipboard-list"></i> Apontar comanda</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">×</button>
					</div>
					<div class="modal-body">
						<p class="pdv-apont-hint">Digite o código e pressione Enter, ou selecione na lista abaixo.</p>
						<div class="pdv-apont-busca">
							<input type="text" id="cod-comanda" autofocus class="form-control" placeholder="Nº da comanda" autocomplete="off">
							<button type="button" class="btn btn-success btn-apontar" onclick="apontarComanda()">APONTAR</button>
						</div>
						<div class="pdv-apont-lista" id="lista-comandas">
							<div class="pdv-apont-empty">Carregando...</div>
						</div>
					</div>
				</div>
			</div>
		</div>

<!-- botao APONTAR antigo (width 100%) removido - usa o botao do modal moderno -->

				</div>
			</div>
		</div>

		
		
		<div class="modal fade pdv-apont-modal" id="modal-delivery" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document" style="max-width:520px;">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title"><i class="la la-motorcycle"></i> Apontar pedido Delivery</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">×</button>
					</div>
					<div class="modal-body">
						<p class="pdv-apont-hint">Digite o código e pressione Enter, ou selecione na lista abaixo.</p>
						<div class="pdv-apont-busca">
							<input type="text" id="cod-delivery" autofocus class="form-control" placeholder="Nº do pedido" autocomplete="off">
							<button type="button" class="btn btn-warning btn-apontar" onclick="apontarDelivery()">APONTAR</button>
						</div>
						<div class="pdv-apont-lista" id="lista-delivery">
							<div class="pdv-apont-empty">Carregando...</div>
						</div>
					</div>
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
								<div id="kt_datatable" class="datatable datatable-bordered datatable-head-custom datatable-default datatable-primary datatable-loaded">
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
<!-- botao APONTAR2 antigo (width 100%) removido - usa o botao do modal moderno -->

				</div>
			</div>
		</div>

		
		<div class="modal fade pdv-apont-modal" id="modal-mesa" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document" style="max-width:560px;">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title"><i class="la la-table"></i> Apontar mesa</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">×</button>
					</div>
					<div class="modal-body">
						<p class="pdv-apont-hint">Digite o código da mesa e pressione Enter, ou selecione na lista.</p>
						<div class="pdv-apont-busca">
							<input type="text" id="cod-mesa" autofocus class="form-control" placeholder="Código / nome da mesa" autocomplete="off">
							<button type="button" class="btn btn-info btn-apontar" onclick="apontarMesaPorCodigo()">APONTAR</button>
						</div>
						<div id="body-mesas">
							<div class="pdv-apont-lista" id="lista-mesas">
								<div class="pdv-apont-empty">Carregando mesas...</div>
							</div>
						</div>
						<div id="comandas-mesa" style="display:none;"></div>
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
		
<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>
<script src="/js/qz-pdv.js"></script>
<script src="/js/garcom-print-poll.js?v=4"></script>

<script type="text/javascript" src="/js/frenteCaixa.js"></script>

		<script>

			jQuery(document).ready(function() {
				KTSelect2.init();
				try{
					if($('#kt_select2_1').length){
						try{ $('#kt_select2_1').select2('destroy'); }catch(e){}
						$('#kt_select2_1').remove();
					}
					$('.select2-container').each(function(){
						var txt = ($(this).find('.select2-selection__placeholder').text() || '');
						if(txt.indexOf('Select a state') >= 0 && !$(this).closest('.modal').length){
							$(this).remove();
						}
					});
				}catch(e){}
				setTimeout(function(){ if(typeof focarCodigoBarras==='function') focarCodigoBarras(); }, 300);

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



		</script>

	
{{-- Modal Ajuda PDV (F1) --}}
<div class="modal fade pdv-help-modal" id="modal-pdv-ajuda" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><i class="la la-question-circle"></i> Ajuda do PDV — Atalhos</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body" style="padding:0;">
				<table class="pdv-help-table">
					<thead>
						<tr><th>Tecla</th><th>Função</th></tr>
					</thead>
					<tbody id="pdv-help-body">
						<tr><td><span class="tecla">F1</span></td><td class="desc">Abrir este menu de ajuda (fixo)</td></tr>
					</tbody>
				</table>
				<div style="padding:12px 14px;font-size:12px;color:#7E8299;font-weight:600;line-height:1.45;">
					<strong>Lançar itens:</strong> digite código, nome ou barras e pressione Enter.
					Quantidade: <code>4*2</code> ou <code>4*coca</code>.
					No pagamento: digite o valor e a tecla da forma (ex.: D = dinheiro).
					<code>-</code> desconto · <code>+</code> acréscimo.
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Fechar</button>
			</div>
		</div>
	</div>
</div>

<!-- painel flutuante delivery removido: usa workspace na area logo -->
</div>

<script src="/js/pdv-autoatendimento.js?v=1"></script>
<script src="/js/pdv-comandas-modulos.js?v=finazul"></script>
</body>


	</html>