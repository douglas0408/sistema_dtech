<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>{{ $titulo ?? 'QR Codes das Mesas' }}</title>
	<style>
		*{box-sizing:border-box}
		body{
			margin:0;padding:16px;
			font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
			background:#F1F5F9;color:#0B1220;
		}
		.toolbar{
			max-width:210mm;margin:0 auto 16px;display:flex;flex-wrap:wrap;gap:10px;
			align-items:center;justify-content:space-between;
			background:#fff;border:1px solid #E2E8F0;border-radius:14px;padding:12px 16px;
		}
		.toolbar h1{margin:0;font-size:18px;font-weight:800}
		.toolbar p{margin:2px 0 0;font-size:13px;color:#64748B}
		.toolbar .btns{display:flex;gap:8px;flex-wrap:wrap}
		.btn{
			border:0;border-radius:10px;padding:10px 16px;font-weight:700;font-size:14px;
			cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px;
		}
		.btn-print{background:#2563EB;color:#fff}
		.btn-back{background:#EEF2FF;color:#3730A3}
		.sheet{
			max-width:210mm;margin:0 auto;background:#fff;
			border:1px solid #E2E8F0;border-radius:8px;padding:12mm 10mm;
			min-height:297mm;
		}
		.grid{
			display:grid;
			grid-template-columns:repeat(2, 1fr);
			gap:10mm 8mm;
		}
		.card{
			border:1.5px solid #CBD5E1;border-radius:12px;padding:8mm 6mm;
			text-align:center;page-break-inside:avoid;break-inside:avoid;
			display:flex;flex-direction:column;align-items:center;justify-content:center;
			min-height:95mm;
		}
		.card img{
			width:55mm;height:55mm;object-fit:contain;
			image-rendering:pixelated;
		}
		.card .nome{
			margin-top:5mm;font-size:16pt;font-weight:800;letter-spacing:-.02em;
			line-height:1.2;
		}
		.card .hint{
			margin-top:2mm;font-size:9pt;color:#64748B;font-weight:600;
		}
		.card .id{font-size:8pt;color:#94A3B8;margin-top:1mm}
		@media print{
			body{background:#fff;padding:0}
			.toolbar{display:none!important}
			.sheet{
				max-width:none;margin:0;border:0;border-radius:0;
				padding:8mm 10mm;min-height:auto;box-shadow:none;
			}
			.grid{gap:8mm 6mm}
			.card{border-color:#94A3B8}
			@page{size:A4 portrait;margin:8mm}
		}
		/* 3 colunas se muitas mesas */
		@if(isset($mesas) && count($mesas) > 6)
		.grid{grid-template-columns:repeat(3, 1fr)}
		.card{min-height:70mm;padding:5mm 4mm}
		.card img{width:42mm;height:42mm}
		.card .nome{font-size:12pt;margin-top:3mm}
		@endif
	</style>
</head>
<body>
	<div class="toolbar">
		<div>
			<h1>{{ $titulo ?? 'QR Codes das Mesas' }}</h1>
			<p>{{ count($mesas) }} código(s) · Formato A4 · Use a impressora do navegador</p>
		</div>
		<div class="btns">
			<button type="button" class="btn btn-print" onclick="window.print()">🖨 Imprimir A4</button>
			<a class="btn btn-back" href="/mesas">← Voltar</a>
		</div>
	</div>

	<div class="sheet">
		<div class="grid">
			@foreach($mesas as $m)
			<div class="card">
				<img src="/mesas/issue2/{{ $m->id }}" alt="QR {{ $m->nome }}">
				<div class="nome">{{ $m->nome }}</div>
				<div class="hint">Escaneie para pedir</div>
				<div class="id">Mesa #{{ $m->id }}</div>
			</div>
			@endforeach
		</div>
	</div>

	<script>
		// Opcional: auto-foco para impressão rápida
		// window.addEventListener('load', function(){ setTimeout(function(){ window.print(); }, 400); });
	</script>
</body>
</html>
