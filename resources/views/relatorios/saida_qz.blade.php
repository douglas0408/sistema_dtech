<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="utf-8">
	<title>{{ $titulo ?? 'Relatorio' }}</title>
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>
	<script src="/js/qz-pdv.js"></script>
	<style>
		body{margin:0;background:#111827;color:#F9FAFB;font-family:Arial,Helvetica,sans-serif}
		.box{max-width:720px;margin:30px auto;background:#1F2937;padding:22px;border-radius:16px}
		button{border:0;border-radius:10px;padding:10px 14px;font-weight:800;cursor:pointer;margin-right:8px}
		.ok{background:#22C55E;color:#052e16}
		.back{background:#E5E7EB;color:#111}
		pre{white-space:pre-wrap;background:#0B1220;padding:12px;border-radius:10px;font-size:12px;max-height:280px;overflow:auto}
		.preview{background:#fff;color:#111;padding:12px;border-radius:10px;margin-top:12px;max-height:360px;overflow:auto}
	</style>
</head>
<body>
	<div class="box">
		<h2>{{ $titulo ?? 'Relatorio' }} — {{ $largura ?? 80 }}mm</h2>
		<p id="st">Preparando impressao QZ Tray...</p>
		<button class="ok" type="button" onclick="imprimirAgora()">Imprimir agora</button>
		<a class="back" href="/relatorios" style="display:inline-block;padding:10px 14px;border-radius:10px;background:#E5E7EB;color:#111;text-decoration:none;font-weight:800">Voltar</a>
		<div class="preview">{!! $html !!}</div>
	</div>
	<script>
	function textoRelatorio(){
		var el = document.querySelector('.preview');
		var t = (el ? el.innerText : document.body.innerText) || '';
		t = t.replace(/\r/g,'').replace(/[ \t]+\n/g,'\n').replace(/\n{3,}/g,'\n\n');
		return t.trim();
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
	function imprimirAgora(){
		var st = document.getElementById('st');
		st.textContent = 'Enviando para QZ Tray...';
		var raw = rawEscPos(textoRelatorio(), {{ (int)($largura ?? 80) }});
		if(window.QzPdv && typeof QzPdv.printRaw === 'function'){
			return QzPdv.printRaw(raw).then(function(){ st.textContent = 'Enviado para impressora.'; })
				.catch(function(e){ st.textContent = 'Falha QZ: '+(e && e.message ? e.message : e); });
		}
		if(typeof qz === 'undefined'){
			st.textContent = 'QZ Tray nao carregado neste computador.';
			return;
		}
		qz.websocket.connect().then(qz.printers.getDefault).then(function(p){
			var cfg = qz.configs.create(p);
			return qz.print(cfg, [{ type:'raw', format:'command', data: raw }]);
		}).then(function(){ st.textContent = 'Enviado para impressora.'; })
		.catch(function(e){ st.textContent = 'Falha QZ: '+(e && e.message ? e.message : e); });
	}
	window.addEventListener('load', function(){ setTimeout(imprimirAgora, 400); });
	</script>
</body>
</html>
