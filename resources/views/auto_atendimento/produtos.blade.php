@extends('auto_atendimento.default')
@section('content')
<div class="aa-main">
	<div style="display:flex;align-items:center;justify-content:center;gap:14px;flex-wrap:wrap;margin:0 0 18px">
		<a href="/atendimento" class="aa-btn aa-btn-ghost" style="margin:0"><i class="fa fa-th-large"></i> Categorias</a>
		<h2 style="margin:0;font-weight:800;font-size:1.45rem;text-align:center">{{ $categoria->nome ?? 'Produtos' }}</h2>
	</div>
	<div class="aa-grid aa-grid-3">
		@foreach($produtos as $p)
			@php
				$pd = $p->produto ?? null;
				$nome = $pd->nome ?? ($p->nome ?? 'Produto');
				$valor = $p->valor ?? ($pd->valor_venda ?? 0);
				$imgPath = '';
				if(isset($p->galeria) && count($p->galeria) > 0){
					$imgPath = $p->galeria[0]->path ?? '';
				}
			@endphp
			<a class="aa-prod" href="/atendimento/adicionais/{{ $p->id }}">
				<div class="img-wrap">
					@if($imgPath)
						<img src="/imagens_produtos/{{ $imgPath }}" alt="{{ $nome }}"
							onerror="this.onerror=null;this.src='/imagens/sem-imagem.png';">
					@else
						<img src="/imagens/sem-imagem.png" alt="">
					@endif
				</div>
				<span>{{ $nome }}</span>
				<div class="price">R$ {{ number_format((float)$valor, 2, ',', '.') }}</div>
			</a>
		@endforeach
	</div>
</div>
@endsection
