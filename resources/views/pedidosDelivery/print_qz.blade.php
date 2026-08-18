<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Imprimir Pedido #{{ $pedido->id }}</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/line-awesome@1.3.0/dist/line-awesome/css/line-awesome.min.css">
</head>
<body class="bg-light">
	<div class="container py-5">
		<div class="card shadow-sm mx-auto" style="max-width:520px">
			<div class="card-body text-center p-5">
				<h4 class="mb-3">Pedido #{{ $pedido->id }}</h4>
				<p class="text-muted mb-4">Impressão direta via <strong>QZ Tray</strong>. O PDF não é aberto no navegador.</p>
				<button type="button" id="btn-imprimir-pedido-delivery" class="btn btn-danger btn-lg" onclick="imprimirPedidoDeliveryQz({{ $pedido->id }})">
					<i class="la la-print"></i> Imprimir na térmica
				</button>
				<div id="print-status" class="mt-3 text-muted small"></div>
				<a href="/pedidosDelivery/verPedido/{{ $pedido->id }}" class="btn btn-link mt-4">Voltar ao pedido</a>
			</div>
		</div>
	</div>
	<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>
	<script src="/js/qz-pdv.js"></script>
	<script>
	window.DELIVERY_IMPRESSORA = @json($impressora_nome ?? '');
	window.DELIVERY_PAPEL_MM = @json((int)($impressora_modelo ?? 80));
	function imprimirPedidoDeliveryQz(pedidoId){
		var nome = window.DELIVERY_IMPRESSORA || '';
		var papel = parseInt(window.DELIVERY_PAPEL_MM, 10) || 80;
		var url = window.location.origin + '/pedidosDelivery/print/' + pedidoId + '?pdf=1';
		var st = document.getElementById('print-status');
		var btn = document.getElementById('btn-imprimir-pedido-delivery');
		function msg(t){ if(st) st.textContent = t; }
		function restore(){ if(btn){ btn.disabled=false; btn.innerHTML='<i class="la la-print"></i> Imprimir na térmica'; } }
		if(!nome || typeof QzPdv === 'undefined'){
			msg('Configure a impressora e o QZ Tray em /frenteCaixa/config.');
			alert('QZ Tray / impressora não configurados.');
			return;
		}
		if(btn){ btn.disabled=true; btn.innerHTML='Imprimindo...'; }
		msg('Enviando para a impressora...');
		QzPdv.printPdfUrl(nome, url, papel)
			.then(function(){ msg('Impressão enviada.'); restore(); })
			.catch(function(err){ msg('Falha: '+(err&&err.message?err.message:'erro')); restore(); alert('Falha QZ: '+(err&&err.message?err.message:'')); });
	}
	document.addEventListener('DOMContentLoaded', function(){
		var p = new URLSearchParams(window.location.search);
		if(p.get('qz_print')==='1' || p.get('auto')==='1'){
			setTimeout(function(){ imprimirPedidoDeliveryQz({{ $pedido->id }}); }, 500);
		}
	});
	</script>
</body>
</html>
