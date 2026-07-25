@extends('default.layout')
@section('content')

<style>
	.mesa-card {
		border: 1px solid #EBEDF3;
		border-radius: 12px;
		background: #fff;
		transition: all 0.2s ease;
		height: 100%;
		display: flex;
		flex-direction: column;
		overflow: hidden;
	}
	.mesa-card:hover {
		border-color: #3699FF;
		box-shadow: 0 8px 20px rgba(54,153,255,0.15);
		transform: translateY(-3px);
	}
	.mesa-card.ocupada {
		border-left: 4px solid #1BC5BD;
		background: #F0FDFB;
	}
	.mesa-card .mesa-icon {
		width: 70px;
		height: 70px;
		border-radius: 50%;
		background: #E1F0FF;
		display: flex;
		align-items: center;
		justify-content: center;
		margin: 0 auto 12px;
		font-size: 32px;
		color: #3699FF;
	}
	.mesa-card.ocupada .mesa-icon {
		background: #C9F7F5;
		color: #1BC5BD;
	}
	.mesa-card .mesa-nome {
		font-size: 18px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		color: #181C32;
		margin-bottom: 12px;
	}
	.mesa-card .info {
		font-size: 13px;
		color: #7E8299;
		line-height: 1.8;
	}
	.mesa-card .info strong {
		color: #181C32;
	}
	.section-title {
		font-size: 20px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		color: #181C32;
	}
</style>

<div class="card card-custom gutter-b">
	<div class="card-body">

		{{-- CABEÇALHO --}}
		<div class="d-flex flex-wrap justify-content-between align-items-center mb-5">
			<div>
				<h3 class="section-title mb-1">Mesas</h3>
				<small class="text-muted">Mesas com pedidos em aberto</small>
			</div>
			<div>
				<a href="/pedidos" class="btn btn-light-primary btn-sm">
					<i class="la la-arrow-left"></i> VOLTAR
				</a>
			</div>
		</div>

		@if(count($pedidos) > 0)
		<div class="row">
			@foreach($pedidos as $p)
			<div class="col-sm-6 col-md-4 col-xl-3 mb-4">
				<div class="mesa-card @if($p->status) ocupada @endif">
					
					<div class="p-4 text-center flex-grow-1">
						{{-- Ícone da mesa (pode trocar pela imagem se preferir) --}}
						<div class="mesa-icon">
							<i class="la la-utensils"></i>
						</div>

						{{-- Se preferir manter a imagem original, descomente a linha abaixo e comente o ícone acima --}}
						{{-- <img src="/imgs/mesa.png" alt="Mesa" style="width: 70px; height: 70px; object-fit: contain; margin-bottom: 12px;"> --}}

						<div class="mesa-nome">{{ $p->mesa->nome }}</div>

						<div class="info text-left">
							Total: <strong class="text-success">R$ {{ $p->mesa->somaItens() }}</strong><br>
							Abertura: <strong>{{ \Carbon\Carbon::parse($p->data_registro)->format('H:i') }}</strong><br>
							Comandas: <strong class="text-danger">{{ $p->mesa->comandas() }}</strong>
						</div>
					</div>

					<a href="/pedidos/verMesa/{{ $p->mesa->id }}" class="btn btn-success btn-block" style="border-radius: 0 0 12px 12px;">
						<i class="la la-eye"></i> VISUALIZAR
					</a>
				</div>
			</div>
			@endforeach
		</div>
		@else
		<div class="text-center py-5">
			<div style="font-size: 48px; color: #B5B5C3; margin-bottom: 16px;">
				<i class="la la-utensils"></i>
			</div>
			<h4 class="text-muted" style="text-transform: uppercase;">Nenhuma mesa aberta!</h4>
			<a href="/pedidos" class="btn btn-primary mt-3">
				<i class="la la-arrow-left"></i> VOLTAR PARA COMANDAS
			</a>
		</div>
		@endif

	</div>
</div>

@endsection