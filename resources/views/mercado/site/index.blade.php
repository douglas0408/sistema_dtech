<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>{{ $title ?? 'Mercado' }}</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
	<style>
		body{background:#F8FAFC;font-family:system-ui,-apple-system,sans-serif;}
		.hero{background:linear-gradient(135deg,#0EA5E9,#0369A1);color:#fff;padding:32px 16px;border-radius:0 0 20px 20px;margin-bottom:24px;}
		.hero h1{font-weight:800;font-size:1.75rem;margin:0;}
		.cat-pill{display:inline-block;padding:8px 14px;border-radius:999px;background:#fff;border:1px solid #E2E8F0;margin:4px;text-decoration:none;color:#0F172A;font-weight:600;font-size:13px;}
		.cat-pill:hover{border-color:#0EA5E9;color:#0369A1;text-decoration:none;}
		.prod-card{background:#fff;border:1px solid #E2E8F0;border-radius:14px;overflow:hidden;height:100%;transition:box-shadow .15s;}
		.prod-card:hover{box-shadow:0 8px 24px rgba(15,23,42,.08);}
		.prod-card img{width:100%;height:140px;object-fit:cover;background:#F1F5F9;}
		.prod-card .body{padding:12px;}
		.price{font-weight:800;color:#0369A1;}
	</style>
</head>
<body>
	<div class="hero">
		<div class="container">
			<h1>{{ $config->nome_exibicao ?? 'Mercado Teste' }}</h1>
			<p class="mb-1">{{ $config->descricao ?? '' }}</p>
			<small>{{ $config->funcionamento ?? '' }} @if(!empty($config->telefone)) · {{ $config->telefone }} @endif</small>
		</div>
	</div>
	<div class="container pb-5">
		<div class="mb-4">
			@foreach($categorias as $cat)
				<a class="cat-pill" href="/mercado/categoria/{{ $cat->id }}">{{ $cat->nome }}</a>
			@endforeach
		</div>
		@if(count($destaques))
		<h5 class="font-weight-bold mb-3">Destaques</h5>
		<div class="row mb-4">
			@foreach($destaques as $p)
			<div class="col-6 col-md-3 mb-3">
				<a href="/mercado/produto/{{ $p->id }}" style="text-decoration:none;color:inherit;">
					<div class="prod-card">
						@if($p->imagem)
						<img src="/imagens_produtos_mercado/{{ $p->imagem }}" alt="">
						@else
						<div style="height:140px;background:#E2E8F0;display:flex;align-items:center;justify-content:center;color:#94A3B8;">Sem foto</div>
						@endif
						<div class="body">
							<div style="font-size:13px;font-weight:600;min-height:36px;">{{ $p->nome }}</div>
							<div class="price">R$ {{ number_format($p->valor, 2, ',', '.') }}</div>
						</div>
					</div>
				</a>
			</div>
			@endforeach
		</div>
		@endif
		<h5 class="font-weight-bold mb-3">Produtos</h5>
		@if(count($produtos)==0)
			<div class="alert alert-light border">Nenhum produto cadastrado ainda. Cadastre em <strong>Produtos do Mercado</strong> no painel.</div>
		@endif
		<div class="row">
			@foreach($produtos as $p)
			<div class="col-6 col-md-3 mb-3">
				<a href="/mercado/produto/{{ $p->id }}" style="text-decoration:none;color:inherit;">
					<div class="prod-card">
						@if($p->imagem)
						<img src="/imagens_produtos_mercado/{{ $p->imagem }}" alt="">
						@else
						<div style="height:140px;background:#E2E8F0;display:flex;align-items:center;justify-content:center;color:#94A3B8;">Sem foto</div>
						@endif
						<div class="body">
							<div style="font-size:13px;font-weight:600;min-height:36px;">{{ $p->nome }}</div>
							<div class="price">R$ {{ number_format($p->valor, 2, ',', '.') }}</div>
						</div>
					</div>
				</a>
			</div>
			@endforeach
		</div>
	</div>
</body>
</html>
