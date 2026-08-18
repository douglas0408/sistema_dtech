<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>{{ $produto->nome }}</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body style="background:#F8FAFC;">
	<div class="container py-4" style="max-width:720px;">
		<a href="/mercado" class="btn btn-sm btn-outline-secondary mb-3">← Voltar</a>
		<div class="card" style="border-radius:14px;">
			@if($produto->imagem)
			<img src="/imagens_produtos_mercado/{{ $produto->imagem }}" class="card-img-top" style="max-height:280px;object-fit:cover;">
			@endif
			<div class="card-body">
				<h3 style="font-weight:800;">{{ $produto->nome }}</h3>
				<p class="text-muted">{{ $produto->categoria->nome ?? '' }}</p>
				<h4 style="color:#0369A1;font-weight:800;">R$ {{ number_format($produto->valor, 2, ',', '.') }}</h4>
				<p>{{ $produto->descricao }}</p>
				<p class="text-muted small">Carrinho online do mercado em evolução — use o painel para pedidos manuais em Pedidos do Mercado.</p>
			</div>
		</div>
	</div>
</body>
</html>
