<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>{{ $title }}</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
	<style>
		body{background:#F8FAFC;}
		.prod-card{background:#fff;border:1px solid #E2E8F0;border-radius:14px;overflow:hidden;height:100%;}
		.prod-card img{width:100%;height:140px;object-fit:cover;}
		.price{font-weight:800;color:#0369A1;}
	</style>
</head>
<body>
	<div class="container py-4">
		<a href="/mercado" class="btn btn-sm btn-outline-secondary mb-3">← Voltar</a>
		<h2 style="font-weight:800;">{{ $categoria->nome }}</h2>
		<div class="row mt-3">
			@forelse($produtos as $p)
			<div class="col-6 col-md-3 mb-3">
				<a href="/mercado/produto/{{ $p->id }}" style="text-decoration:none;color:inherit;">
					<div class="prod-card">
						@if($p->imagem)<img src="/imagens_produtos_mercado/{{ $p->imagem }}">@endif
						<div class="p-2">
							<div style="font-size:13px;font-weight:600;">{{ $p->nome }}</div>
							<div class="price">R$ {{ number_format($p->valor, 2, ',', '.') }}</div>
						</div>
					</div>
				</a>
			</div>
			@empty
			<div class="col-12"><div class="alert alert-light border">Nenhum produto nesta categoria.</div></div>
			@endforelse
		</div>
	</div>
</body>
</html>
