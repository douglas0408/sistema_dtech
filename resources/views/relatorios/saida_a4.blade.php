<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="utf-8">
	<title>{{ $titulo ?? 'Relatorio' }}</title>
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta name="qz-printer" content="{{ $qzImpressora ?? '' }}">
	<meta name="qz-papel" content="{{ $qzPapel ?? 80 }}">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>
	<script src="/js/qz-pdv.js"></script>
	<style>
		*{box-sizing:border-box}
		body{margin:0;background:#EEF1F6;font-family:Arial,Helvetica,sans-serif;color:#1F2937}
		.bar{position:sticky;top:0;z-index:20;padding:12px 16px;background:#111827;color:#fff}
		.bar-top{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
		.bar-top b{margin-right:auto;font-size:15px}
		.bar a,.bar button{border:0;border-radius:9px;padding:9px 12px;font-weight:800;cursor:pointer;text-decoration:none;color:#111;font-size:13px}
		.b-a4{background:#FBBF24}
		.b-80{background:#34D399}
		.b-58{background:#6EE7B7}
		.b-pdf{background:#93C5FD}
		.b-back{background:#E5E7EB}
		.hint{margin-top:8px;font-size:12px;color:#D1D5DB}
		#st{margin-top:6px;font-size:12px;color:#FDE68A;min-height:16px}
		.sheet{max-width:920px;margin:18px auto 40px;background:#fff;padding:22px 24px;border-radius:14px;box-shadow:0 10px 28px rgba(15,23,42,.08);overflow:auto}
		.sheet-label{font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#6B7280;margin-bottom:12px}
		.preview h3,.preview h4{margin:0 0 10px;text-align:left}
		.preview table{width:100%;border-collapse:collapse;font-size:13px}
		.preview th,.preview td{border-bottom:1px solid #E5E7EB;padding:8px 6px;text-align:left}
		.preview thead th{background:#F3F4F6}
		.preview canvas{max-width:100%!important;height:auto!important;margin:12px 0 0!important}
		@page{size:A4;margin:12mm}
		@media print{
			.bar{display:none!important}
			body{background:#fff}
			.sheet{margin:0;box-shadow:none;border-radius:0;max-width:none;padding:0}
			.sheet-label{display:none}
		}
	</style>
</head>
<body>
	<div class="bar">
		<div class="bar-top">
			<b>Previa — {{ $titulo ?? 'Relatorio' }}</b>
			<button type="button" class="b-a4" onclick="window.print()">Imprimir A4</button>
			<button type="button" class="b-80" onclick="imprimirQz(80)">QZ 80mm</button>
			<button type="button" class="b-58" onclick="imprimirQz(58)">QZ 56/58mm</button>
			<button type="button" class="b-pdf" onclick="gerarPdf()">Gerar PDF</button>
			<a class="b-back" href="/relatorios">Voltar</a>
		</div>
		<div class="hint">Confira o relatorio abaixo e escolha a saida.</div>
		<div id="st"></div>
	</div>
	<div class="sheet">
		<div class="sheet-label">Pre-visualizacao</div>
		<div class="preview">{!! $html !!}</div>
	</div>
	<script>
	function textoRelatorio(){
		var el = document.querySelector('.preview');
		var t = (el ? el.innerText : '') || '';
		return t.replace(/\r/g,'').replace(/[ \t]+\n/g,'\n').replace(/\n{3,}/g,'\n\n').trim();
	}
	function rawEscPos(txt, mm){
		var ESC = '\x1B', GS = '\x1D';
		var w = (parseInt(mm,10) === 58 || parseInt(mm,10) === 56) ? 32 : 48;
		function wrap(line){
			line = String(line||'');
			if(line.length <= w) return line;
			var out=[], i=0;
			while(i < line.length){ out.push(line.substr(i,w)); i+=w; }
			return out.join('\n');
		}
		var lines = txt.split('\n').map(wrap);
		return ESC+'@'+ESC+'a\x00'+ESC+'!\x00'+lines.join('\n')+'\n\n\n'+GS+'V\x00';
	}
	function status(msg){ document.getElementById('st').textContent = msg || ''; }
	function imprimirQz(mm){
		var impressora = (document.querySelector('meta[name="qz-printer"]') || {}).content || '';
		var papel = parseInt(mm || ((document.querySelector('meta[name="qz-papel"]') || {}).content || 80), 10) || 80;
		if(!impressora){
			status('Selecione a impressora em /frenteCaixa/config (mesmo local do delivery).');
			return;
		}
		if(typeof QzPdv === 'undefined' || typeof QzPdv.printPdfUrl !== 'function'){
			status('QZ do PDV nao carregou. Abra o PDV uma vez e volte.');
			return;
		}
		status('Imprimindo em '+impressora+'...');
		var u = new URL(window.location.href);
		u.searchParams.set('saida', 'qzraw');
		u.searchParams.set('mm', String(papel));
		QzPdv.printPdfUrl(impressora, u.toString(), papel)
			.then(function(){ status('Enviado para '+impressora+'.'); })
			.catch(function(e){ status('Falha QZ: '+(e && e.message ? e.message : e)); });
	}
	function gerarPdf(){
		var u = new URL(window.location.href);
		u.searchParams.set('saida', 'pdf');
		window.location.href = u.toString();
	}
	</script>
</body>
</html>
