@extends('default.layout')
@section('content')

<style>
	.section-title{font-size:20px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#181C32}
	.tela-card{border:1px solid #EBEDF3;border-radius:14px;background:#fff;padding:22px 16px;text-align:center;height:100%;transition:all .2s ease;display:flex;flex-direction:column;align-items:center;justify-content:center;text-decoration:none!important;color:inherit}
	.tela-card:hover{transform:translateY(-3px);color:inherit}
	.tela-card .icone{width:64px;height:64px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:28px;margin-bottom:12px}
	.tela-card .nome{font-size:14px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#181C32;margin-bottom:4px}
	.tela-card .desc{font-size:12px;color:#7E8299}
	.card-todos .icone{background:#E8FFF3;color:#1BC5BD}
	.card-todos:hover{border-color:#1BC5BD;box-shadow:0 8px 20px rgba(27,197,189,.15)}
	.card-delivery .icone{background:#FFF4DE;color:#FFA800}
	.card-delivery:hover{border-color:#FFA800;box-shadow:0 8px 20px rgba(255,168,0,.15)}
	.card-tela .icone{background:#E1F0FF;color:#3699FF}
	.card-tela:hover{border-color:#3699FF;box-shadow:0 8px 20px rgba(54,153,255,.15)}
	.mgmt-card{border:1px solid #EBEDF3;border-radius:12px;background:#fff;padding:16px;margin-bottom:12px}
	.mgmt-card label{font-size:11px;font-weight:600;color:#7E8299;text-transform:uppercase}
	.badge-alerta{font-size:11px;padding:3px 8px;border-radius:6px;font-weight:600}
	.badge-am{background:#FFF4DE;color:#FFA800}
	.badge-vm{background:#FFE2E5;color:#F64E60}
</style>

<div class="card card-custom gutter-b">
	<div class="card-body">

		@if(session('mensagem_sucesso'))
		<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
		@endif
		@if(session('mensagem_erro'))
		<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
		@endif

		<div class="d-flex flex-wrap justify-content-between align-items-center mb-5">
			<div>
				<h3 class="section-title mb-1">Controle de Cozinha</h3>
				<small class="text-muted">Selecione a tela ou gerencie as telas e alertas</small>
			</div>
			<form method="post" action="/controleCozinha/salvarConfigAgrupa" class="d-flex flex-wrap align-items-end" style="gap:10px;">
				@csrf
				<div>
					<label class="mb-1" style="font-size:11px;font-weight:600;text-transform:uppercase;color:#7E8299;">Agrupar novos itens (minutos)</label>
					<input type="number" min="1" max="120" name="minutos_agrupa_comanda" class="form-control form-control-sm"
						value="{{ isset($minutos_agrupa_comanda) ? $minutos_agrupa_comanda : (($config->minutos_agrupa_comanda ?? 2)) }}" style="width:90px;">
				</div>
				<div>
					<label class="mb-1" style="font-size:11px;font-weight:600;text-transform:uppercase;color:#7E8299;">Pedidos prioritários (qtd)</label>
					<input type="number" min="0" max="50" name="qtd_pedidos_prioritarios" class="form-control form-control-sm"
						value="{{ isset($qtd_pedidos_prioritarios) ? $qtd_pedidos_prioritarios : (($config->qtd_pedidos_prioritarios ?? 5)) }}" style="width:90px;"
						title="Os N pedidos mais antigos ficam em destaque prioritario na tela">
				</div>
				<button type="submit" class="btn btn-sm btn-primary"><i class="la la-save"></i> Salvar</button>
			</form>
		</div>

		{{-- CARDS DE ACESSO --}}
		<div class="row mb-4">
			<div class="col-sm-6 col-md-4 col-xl-3 mb-3">
				<a href="/controleCozinha/controle" class="tela-card card-todos">
					<div class="icone"><i class="la la-th-large"></i></div>
					<div class="nome">Todos</div>
					<div class="desc">Exibir todos os pedidos</div>
				</a>
			</div>

			@if(isset($separar) && $separar)
			<div class="col-sm-6 col-md-4 col-xl-3 mb-3">
				<a href="/controleCozinha/controle/delivery" class="tela-card card-delivery">
					<div class="icone"><i class="la la-motorcycle"></i></div>
					<div class="nome">Delivery</div>
					<div class="desc">
						Pedidos delivery
						@if(isset($config))
						<br>
						<span class="badge-alerta badge-am">{{ $config->alerta_amarelo_delivery ?? 10 }} min</span>
						<span class="badge-alerta badge-vm">{{ $config->alerta_vermelho_delivery ?? 20 }} min</span>
						@endif
					</div>
				</a>
			</div>
			@endif

			@foreach($telas as $t)
			<div class="col-sm-6 col-md-4 col-xl-3 mb-3">
				<a href="/controleCozinha/controle/{{ $t->id }}" class="tela-card card-tela">
					<div class="icone"><i class="la la-utensils"></i></div>
					<div class="nome">{{ $t->nome }}</div>
					<div class="desc">
						@if(isset($separar) && $separar)
							Comandas / mesas
						@else
							Pedidos da tela
						@endif
						<br>
						<span class="badge-alerta badge-am">{{ $t->alerta_amarelo }} min</span>
						<span class="badge-alerta badge-vm">{{ $t->alerta_vermelho }} min</span>
					</div>
				</a>
			</div>
			@endforeach
		</div>

		<hr class="my-5">

		{{-- GERENCIAR TELAS --}}
		<div class="row">
			<div class="col-lg-6 mb-5">
				<h5 style="font-weight:700;text-transform:uppercase;font-size:13px;color:#7E8299;letter-spacing:.5px" class="mb-3">
					Cadastrar nova tela
				</h5>
				<div class="mgmt-card">
					<form method="POST" action="/controleCozinha/tela/salvar">
						@csrf
						<div class="form-group">
							<label>Nome da tela</label>
							<input type="text" name="nome" class="form-control" maxlength="20" required placeholder="Ex: Cozinha, Bar, Pizza">
						</div>
						<div class="row">
							<div class="col-6">
								<div class="form-group">
									<label>Alerta amarelo (min)</label>
									<input type="number" name="alerta_amarelo" class="form-control" min="0" value="10" required>
								</div>
							</div>
							<div class="col-6">
								<div class="form-group">
									<label>Alerta vermelho (min)</label>
									<input type="number" name="alerta_vermelho" class="form-control" min="0" value="20" required>
								</div>
							</div>
						</div>
						<button type="submit" class="btn btn-primary btn-block">
							<i class="la la-plus"></i> Criar tela
						</button>
					</form>
				</div>
			</div>

			<div class="col-lg-6 mb-5">
				@if(isset($separar) && $separar)
				<h5 style="font-weight:700;text-transform:uppercase;font-size:13px;color:#7E8299;letter-spacing:.5px" class="mb-3">
					Alertas da tela Delivery
				</h5>
				<div class="mgmt-card">
					<form method="POST" action="/controleCozinha/delivery/alertas">
						@csrf
						<div class="row">
							<div class="col-6">
								<div class="form-group">
									<label>Alerta amarelo (min)</label>
									<input type="number" name="alerta_amarelo_delivery" class="form-control" min="0"
										value="{{ $config->alerta_amarelo_delivery ?? 10 }}" required>
								</div>
							</div>
							<div class="col-6">
								<div class="form-group">
									<label>Alerta vermelho (min)</label>
									<input type="number" name="alerta_vermelho_delivery" class="form-control" min="0"
										value="{{ $config->alerta_vermelho_delivery ?? 20 }}" required>
								</div>
							</div>
						</div>
						<button type="submit" class="btn btn-warning btn-block">
							<i class="la la-save"></i> Salvar alertas Delivery
						</button>
					</form>
				</div>
				@endif
			</div>
		</div>

		@if(count($telas) > 0)
		<h5 style="font-weight:700;text-transform:uppercase;font-size:13px;color:#7E8299;letter-spacing:.5px" class="mb-3">
			Editar telas existentes
		</h5>
		@foreach($telas as $t)
		<div class="mgmt-card">
			<form method="POST" action="/controleCozinha/tela/atualizar" class="mb-0">
				@csrf
				<input type="hidden" name="id" value="{{ $t->id }}">
				<div class="row align-items-end">
					<div class="col-md-3">
						<div class="form-group mb-md-0">
							<label>Nome</label>
							<input type="text" name="nome" class="form-control" maxlength="20" value="{{ $t->nome }}" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group mb-md-0">
							<label>Amarelo (min)</label>
							<input type="number" name="alerta_amarelo" class="form-control" min="0" value="{{ $t->alerta_amarelo }}" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group mb-md-0">
							<label>Vermelho (min)</label>
							<input type="number" name="alerta_vermelho" class="form-control" min="0" value="{{ $t->alerta_vermelho }}" required>
						</div>
					</div>
					<div class="col-md-5">
						<button type="submit" class="btn btn-light-primary mr-2">
							<i class="la la-save"></i> Salvar
						</button>
						<a href="/controleCozinha/tela/delete/{{ $t->id }}" class="btn btn-light-danger"
							onclick="return confirm('Remover a tela {{ $t->nome }}?')">
							<i class="la la-trash"></i> Excluir
						</a>
						<a href="/controleCozinha/controle/{{ $t->id }}" class="btn btn-light-success">
							<i class="la la-play"></i> Abrir
						</a>
					</div>
				</div>
			</form>
		</div>
		@endforeach
		@endif

	</div>
</div>

@endsection
